
<?php

require_once "../includes/auth.php";
checkRole('staff');

// Accept only POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: billing.php");
    exit();
}

// Get submitted details
$customerName = trim($_POST['customer_name'] ?? '');
$productIds = $_POST['product_id'] ?? [];
$quantities = $_POST['quantity'] ?? [];

// Validate customer name
if (strlen($customerName) > 100) {
    header("Location: billing.php?error=customer");
    exit();
}

// Use a default name if customer name is empty
if ($customerName === '') {
    $customerName = "Walk-in Customer";
}

// Check product and quantity arrays
if (
    !is_array($productIds) ||
    !is_array($quantities) ||
    count($productIds) === 0 ||
    count($productIds) !== count($quantities)
) {
    header("Location: billing.php?error=empty");
    exit();
}

// Validate all submitted values
$items = [];
$seenProducts = [];

foreach ($productIds as $index => $productId) {

    $id = filter_var($productId, FILTER_VALIDATE_INT);
    $quantity = filter_var(
        $quantities[$index] ?? null,
        FILTER_VALIDATE_INT
    );

    if (
        $id === false || $id === null || $id <= 0 ||
        $quantity === false || $quantity === null || $quantity <= 0
    ) {
        header("Location: billing.php?error=invalid");
        exit();
    }

    // Prevent the same product from being submitted twice
    if (isset($seenProducts[$id])) {
        header("Location: billing.php?error=duplicate");
        exit();
    }

    $seenProducts[$id] = true;

    $items[] = [
        'product_id' => $id,
        'quantity' => $quantity
    ];
}

// Start database transaction
try {

    $conn->beginTransaction();

    $totalAmount = 0;
    $saleItems = [];

    // Check stock and get actual prices
    foreach ($items as $item) {

        $stmt = $conn->prepare(
            "SELECT id, name, price, quantity
             FROM products
             WHERE id = ? AND status = 1
             FOR UPDATE"
        );

        $stmt->execute([$item['product_id']]);

        $product = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$product) {
            throw new Exception("A selected product is unavailable.");
        }

        if ($item['quantity'] > $product['quantity']) {
            throw new Exception(
                "Insufficient stock for " . $product['name']
            );
        }

        $price = (float)$product['price'];
        $quantity = $item['quantity'];
        $subtotal = round($price * $quantity, 2);

        $totalAmount = round($totalAmount + $subtotal, 2);

        $saleItems[] = [
            'product_id' => $product['id'],
            'product_name' => $product['name'],
            'unit_price' => $price,
            'quantity' => $quantity,
            'subtotal' => $subtotal
        ];
    }

    // Generate invoice number
    $invoiceNo = "SN-" . date("Ymd") . "-" .
                 strtoupper(bin2hex(random_bytes(4)));

    // Save sale details
    $stmt = $conn->prepare(
        "INSERT INTO sales
         (invoice_no, customer_name, user_id, total_amount)
         VALUES (?, ?, ?, ?)"
    );

    $stmt->execute([
        $invoiceNo,
        $customerName,
        $_SESSION['user_id'],
        $totalAmount
    ]);

    $saleId = $conn->lastInsertId();

    // Save sale items and reduce stock
    foreach ($saleItems as $item) {

        $stmt = $conn->prepare(
            "INSERT INTO sale_items
             (sale_id, product_id, product_name,
              unit_price, quantity, subtotal)
             VALUES (?, ?, ?, ?, ?, ?)"
        );

        $stmt->execute([
            $saleId,
            $item['product_id'],
            $item['product_name'],
            $item['unit_price'],
            $item['quantity'],
            $item['subtotal']
        ]);

        // Reduce product quantity
        $stmt = $conn->prepare(
            "UPDATE products
             SET quantity = quantity - ?
             WHERE id = ? AND quantity >= ?"
        );

        $stmt->execute([
            $item['quantity'],
            $item['product_id'],
            $item['quantity']
        ]);

        if ($stmt->rowCount() !== 1) {
            throw new Exception("Unable to update product stock.");
        }
    }

    // Save all changes
    $conn->commit();

    // Open receipt page
    header("Location: receipt.php?id=" . $saleId);
    exit();

} catch (Throwable $e) {

    // Undo all changes if something goes wrong
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }

    error_log("StockNest sale error: " . $e->getMessage());

    // Show a general error message on the billing page
    header("Location: billing.php?error=failed");
    exit();
}

?>


<?php

require_once "../includes/auth.php";
checkRole('staff');

// Get sale ID
$saleId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$saleId || $saleId <= 0) {
    header("Location: dashboard.php");
    exit();
}

// Get sale details belonging to the logged-in staff member
$stmt = $conn->prepare(
    "SELECT sales.*, users.name AS staff_name
     FROM sales
     JOIN users ON sales.user_id = users.id
     WHERE sales.id = ? AND sales.user_id = ?"
);

$stmt->execute([$saleId, $_SESSION['user_id']]);

$sale = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$sale) {
    header("Location: dashboard.php");
    exit();
}

// Get purchased products
$stmt = $conn->prepare(
    "SELECT product_name, unit_price, quantity, subtotal
     FROM sale_items
     WHERE sale_id = ?"
);

$stmt->execute([$saleId]);

$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Check whether receipt contains products
if (empty($items)) {
    header("Location: dashboard.php");
    exit();
}

?>

<!DOCTYPE html>
<html>
<head>

    <title>StockNest - Receipt</title>

    <link rel="stylesheet" href="../css/style.css">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

</head>

<body>

<div class="receipt-page">

    <div class="receipt-card">

        <!-- Store Header -->
        <div class="receipt-header">

            <h1>StockNest</h1>

            <p>Stationery Store Management System</p>

            <h2>Customer Receipt</h2>

        </div>

        <hr>

        <!-- Invoice Details -->
        <div class="receipt-details">

            <p>
                <strong>Invoice Number:</strong>
                <?php echo htmlspecialchars($sale['invoice_no']); ?>
            </p>

            <p>
                <strong>Customer Name:</strong>
                <?php echo htmlspecialchars($sale['customer_name']); ?>
            </p>

            <p>
                <strong>Staff Name:</strong>
                <?php echo htmlspecialchars($sale['staff_name']); ?>
            </p>

            <p>
                <strong>Date:</strong>
                <?php
                echo date(
                    "d-m-Y h:i A",
                    strtotime($sale['created_at'])
                );
                ?>
            </p>

        </div>

        <hr>

        <!-- Purchased Products -->
        <div class="table-container">

            <table class="receipt-table">

                <thead>

                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Qty</th>
                        <th>Subtotal</th>
                    </tr>

                </thead>

                <tbody>

                    <?php foreach ($items as $item): ?>

                        <tr>

                            <td>
                                <?php
                                echo htmlspecialchars($item['product_name']);
                                ?>
                            </td>

                            <td>
                                ₹<?php
                                echo number_format(
                                    (float)$item['unit_price'],
                                    2
                                );
                                ?>
                            </td>

                            <td>
                                <?php echo (int)$item['quantity']; ?>
                            </td>

                            <td>
                                ₹<?php
                                echo number_format(
                                    (float)$item['subtotal'],
                                    2
                                );
                                ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

        <!-- Total Amount -->
        <div class="receipt-total">

            <h2>
                Total Amount:
                ₹<?php
                echo number_format(
                    (float)$sale['total_amount'],
                    2
                );
                ?>
            </h2>

        </div>

        <!-- Receipt Footer -->
        <div class="receipt-footer">

            <p>Thank you for shopping with StockNest!</p>

            <p>Visit Again.</p>

        </div>

        <!-- Buttons -->
        <div class="receipt-actions">

            <button
                onclick="window.print()"
                class="generate-button"
                type="button">
                Print Receipt
            </button>

            <a href="billing.php" class="cancel-link">
                Create New Bill
            </a>

            <a href="dashboard.php" class="cancel-link">
                Dashboard
            </a>

        </div>

    </div>

</div>

</body>
</html>

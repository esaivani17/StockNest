
<?php

require_once "../includes/auth.php";
checkRole('admin');

// Get product ID
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: products.php");
    exit();
}

// Get product details
$stmt = $conn->prepare(
    "SELECT * FROM products WHERE id = ? AND status = 1"
);

$stmt->execute([$id]);

$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    header("Location: products.php");
    exit();
}

$message = "";

// Update product
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $lowStock = $_POST['low_stock_limit'];

    if (
        $name == "" ||
        !is_numeric($price) ||
        $price <= 0 ||
        filter_var($quantity, FILTER_VALIDATE_INT) === false ||
        $quantity < 0 ||
        filter_var($lowStock, FILTER_VALIDATE_INT) === false ||
        $lowStock < 0
    ) {
        $message = "Please enter valid product details.";

    } else {

        $stmt = $conn->prepare(
            "UPDATE products
             SET name = ?, price = ?, quantity = ?,
                 low_stock_limit = ?
             WHERE id = ? AND status = 1"
        );

        $stmt->execute([
            $name,
            $price,
            $quantity,
            $lowStock,
            $id
        ]);

        header("Location: products.php?updated=success");
        exit();
    }
}

?>

<!DOCTYPE html>
<html>

<head>

    <title>StockNest - Edit Product</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

<div class="dashboard">

    <!-- Sidebar -->
    <aside class="sidebar">

        <h2>StockNest</h2>

        <p class="sidebar-subtitle">Management System</p>

        <nav>

            <a href="dashboard.php">Dashboard</a>

            <a href="products.php" class="active">Products</a>

            <a href="staff.php">Staff</a>

            <a href="sales.php">Sales</a>

            <a href="../logout.php">Logout</a>

        </nav>

        <div class="sidebar-bottom">

            <p>Logged in as</p>

            <strong>
                <?php echo htmlspecialchars($_SESSION['name']); ?>
            </strong>

            <small>Administrator</small>

        </div>

    </aside>


    <!-- Main Content -->
    <main class="main-content">

        <header class="topbar">

            <h1>Edit Product</h1>

            <p>Update the selected product details.</p>

        </header>


        <?php if ($message != ""): ?>

            <p class="error">
                <?php echo htmlspecialchars($message); ?>
            </p>

        <?php endif; ?>


        <!-- Edit Product Form -->
        <section class="content-card">

            <form method="POST" class="product-form">

                <div class="form-grid">

                    <div>

                        <label>Product Name</label>

                        <input
                            type="text"
                            name="name"
                            maxlength="150"
                            value="<?php echo htmlspecialchars($product['name']); ?>"
                            required
                        >

                    </div>


                    <div>

                        <label>Price (₹)</label>

                        <input
                            type="number"
                            name="price"
                            min="0.01"
                            step="0.01"
                            value="<?php echo htmlspecialchars($product['price']); ?>"
                            required
                        >

                    </div>


                    <div>

                        <label>Quantity</label>

                        <input
                            type="number"
                            name="quantity"
                            min="0"
                            step="1"
                            value="<?php echo (int)$product['quantity']; ?>"
                            required
                        >

                    </div>


                    <div>

                        <label>Low Stock Limit</label>

                        <input
                            type="number"
                            name="low_stock_limit"
                            min="0"
                            step="1"
                            value="<?php echo (int)$product['low_stock_limit']; ?>"
                            required
                        >

                    </div>

                </div>


                <button type="submit">
                    Update Product
                </button>


                <a href="products.php" class="cancel-link">
                    Cancel
                </a>

            </form>

        </section>

    </main>

</div>

</body>

</html>

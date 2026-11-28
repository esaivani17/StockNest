
<?php

require_once "../includes/auth.php";
checkRole('admin');

$message = "";

// Add new product
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_product'])) {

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
            "INSERT INTO products
            (name, price, quantity, low_stock_limit)
            VALUES (?, ?, ?, ?)"
        );

        $stmt->execute([
            $name,
            $price,
            $quantity,
            $lowStock
        ]);

        $message = "Product added successfully!";
    }
}

// Get active products
$stmt = $conn->query(
    "SELECT * FROM products
     WHERE status = 1
     ORDER BY id DESC"
);

$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html>

<head>
    <title>StockNest - Products</title>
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
            <strong><?php echo htmlspecialchars($_SESSION['name']); ?></strong>
            <small>Administrator</small>
        </div>

    </aside>


    <!-- Main Content -->
    <main class="main-content">

        <header class="topbar">
            <h1>Product Management</h1>
            <p>Add and manage your stationery products.</p>
        </header>


        <!-- Success and Error Messages -->

        <?php if (isset($_GET['updated']) && $_GET['updated'] == 'success'): ?>

            <p class="success">Product updated successfully!</p>

        <?php endif; ?>


        <?php if (isset($_GET['deactivated']) && $_GET['deactivated'] == 'success'): ?>

            <p class="success">Product deactivated successfully!</p>

        <?php endif; ?>


        <?php if ($message != ""): ?>

            <p class="success">
                <?php echo htmlspecialchars($message); ?>
            </p>

        <?php endif; ?>


        <!-- Add Product Form -->
        <section class="content-card">

            <div class="section-heading">
                <h2>Add New Product</h2>
            </div>

            <form method="POST" class="product-form">

                <div class="form-grid">

                    <div>
                        <label>Product Name</label>

                        <input
                            type="text"
                            name="name"
                            maxlength="150"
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
                            value="5"
                            required
                        >
                    </div>

                </div>


                <button type="submit" name="add_product">
                    Add Product
                </button>

            </form>

        </section>


        <!-- Product List -->
        <section class="content-card product-list">

            <div class="section-heading">
                <h2>Available Products</h2>

                <span>
                    <?php echo count($products); ?> Products
                </span>
            </div>


            <div class="table-container">

                <table>

                    <thead>

                        <tr>
                            <th>ID</th>
                            <th>Product Name</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Low Stock Limit</th>
                            <th>Actions</th>
                        </tr>

                    </thead>


                    <tbody>

                    <?php if (count($products) > 0): ?>

                        <?php foreach ($products as $product): ?>

                            <tr>

                                <td>
                                    <?php echo $product['id']; ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($product['name']); ?>
                                </td>

                                <td>
                                    ₹<?php echo number_format((float)$product['price'], 2); ?>
                                </td>

                                <td>
                                    <?php echo $product['quantity']; ?>
                                </td>

                                <td>
                                    <?php echo $product['low_stock_limit']; ?>
                                </td>

                                <td>

                                    <!-- Edit Button -->
                                    <a
                                        href="edit-product.php?id=<?php echo $product['id']; ?>"
                                        class="edit-link"
                                    >
                                        Edit
                                    </a>


                                    <!-- Deactivate Button -->
                                    <form
                                        method="POST"
                                        action="deactivate-product.php"
                                        style="display:inline;"
                                        onsubmit="return confirm('Are you sure you want to deactivate this product?');"
                                    >

                                        <input
                                            type="hidden"
                                            name="id"
                                            value="<?php echo $product['id']; ?>"
                                        >

                                        <button
                                            type="submit"
                                            class="delete-button"
                                        >
                                            Deactivate
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6">
                                No products added yet.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>

    </main>

</div>

</body>
</html>

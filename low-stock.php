
<?php

require_once "../includes/auth.php";
checkRole('admin');

// Get products that have reached their low-stock limit
$stmt = $conn->query(
    "SELECT *
     FROM products
     WHERE status = 1
     AND quantity <= low_stock_limit
     ORDER BY quantity ASC"
);

$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html>

<head>

    <title>StockNest - Low Stock Alerts</title>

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

            <a href="products.php">Products</a>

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

            <h1>Low Stock Alerts</h1>

            <p>Monitor products that need restocking.</p>

        </header>


        <!-- Alert Summary -->
        <section class="content-card">

            <div class="section-heading">

                <h2>Stock Alert Summary</h2>

                <span>
                    <?php echo count($products); ?> Products Need Attention
                </span>

            </div>


            <?php if (count($products) > 0): ?>

                <p class="low-stock-notice">

                    Some products have reached or fallen below their
                    minimum stock limit. Please review them.

                </p>

            <?php else: ?>

                <p class="stock-ok-notice">

                    All products currently have sufficient stock.

                </p>

            <?php endif; ?>

        </section>


        <!-- Low Stock Product List -->
        <section class="content-card product-list">

            <div class="section-heading">

                <h2>Products Requiring Restock</h2>

            </div>


            <div class="table-container">

                <table>

                    <thead>

                        <tr>

                            <th>ID</th>

                            <th>Product Name</th>

                            <th>Price</th>

                            <th>Available Quantity</th>

                            <th>Low Stock Limit</th>

                            <th>Status</th>

                            <th>Action</th>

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
                                        <?php echo (int)$product['quantity']; ?>
                                    </td>

                                    <td>
                                        <?php echo (int)$product['low_stock_limit']; ?>
                                    </td>

                                    <td>

                                        <?php if ((int)$product['quantity'] == 0): ?>

                                            <span class="out-of-stock-label">
                                                Out of Stock
                                            </span>

                                        <?php else: ?>

                                            <span class="low-stock-label">
                                                Low Stock
                                            </span>

                                        <?php endif; ?>

                                    </td>

                                    <td>

                                        <a
                                            href="edit-product.php?id=<?php echo $product['id']; ?>"
                                            class="edit-link"
                                        >
                                            Update Stock
                                        </a>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>

                                <td colspan="7">
                                    No low-stock products found.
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

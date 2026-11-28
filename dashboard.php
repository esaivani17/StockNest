
<?php

require_once "../includes/auth.php";
checkRole('staff');

// Get available stock
$stmt = $conn->query(
    "SELECT id, name, price, quantity
     FROM products
     WHERE status = 1 AND quantity > low_stock_limit
     ORDER BY name"
);

$availableProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get low stock products
$stmt = $conn->query(
    "SELECT id, name, quantity, low_stock_limit
     FROM products
     WHERE status = 1 AND quantity <= low_stock_limit
     ORDER BY quantity ASC"
);

$lowStockProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html>
<head>

    <title>StockNest - Staff Dashboard</title>

    <link rel="stylesheet" href="../css/style.css">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

</head>

<body>

<div class="dashboard">

    <!-- Sidebar -->
    <div class="sidebar">

        <div class="sidebar-header">
            <h2>StockNest</h2>
            <p>Staff Panel</p>
        </div>

        <ul class="sidebar-menu">

            <li>
                <a href="dashboard.php" class="active">
                    Dashboard
                </a>
            </li>

            <li>
                <a href="billing.php">
                    Generate Bill
                </a>
            </li>

            <li>
                <a href="../logout.php">
                    Logout
                </a>
            </li>

        </ul>

    </div>

    <!-- Main Content -->
    <div class="main-content">

        <div class="topbar">
            <h1>Staff Dashboard</h1>
        </div>

        <!-- Available Stock -->
        <div class="content-card">

            <div class="section-heading">
                <h2>Available Stock</h2>
            </div>

            <div class="table-container">

                <table>

                    <thead>
                        <tr>
                            <th>Product ID</th>
                            <th>Product Name</th>
                            <th>Price</th>
                            <th>Available Quantity</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (empty($availableProducts)): ?>

                            <tr>
                                <td colspan="4">No available products found.</td>
                            </tr>

                        <?php else: ?>

                            <?php foreach ($availableProducts as $product): ?>

                                <tr>
                                    <td><?php echo (int)$product['id']; ?></td>

                                    <td>
                                        <?php echo htmlspecialchars($product['name']); ?>
                                    </td>

                                    <td>
                                        ₹<?php echo number_format((float)$product['price'], 2); ?>
                                    </td>

                                    <td>
                                        <?php echo (int)$product['quantity']; ?>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

        <!-- Low Stock -->
        <div class="content-card staff-low-stock">

            <div class="section-heading">
                <h2>Low Stock</h2>
            </div>

            <div class="table-container">

                <table>

                    <thead>
                        <tr>
                            <th>Product ID</th>
                            <th>Product Name</th>
                            <th>Available Quantity</th>
                            <th>Low Stock Limit</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (empty($lowStockProducts)): ?>

                            <tr>
                                <td colspan="5">No low stock products.</td>
                            </tr>

                        <?php else: ?>

                            <?php foreach ($lowStockProducts as $product): ?>

                                <tr>

                                    <td><?php echo (int)$product['id']; ?></td>

                                    <td>
                                        <?php echo htmlspecialchars($product['name']); ?>
                                    </td>

                                    <td>
                                        <?php echo (int)$product['quantity']; ?>
                                    </td>

                                    <td>
                                        <?php echo (int)$product['low_stock_limit']; ?>
                                    </td>

                                    <td>

                                        <?php if ((int)$product['quantity'] === 0): ?>

                                            <span class="out-of-stock-label">
                                                Out of Stock
                                            </span>

                                        <?php else: ?>

                                            <span class="status-badge inactive">
                                                Low Stock
                                            </span>

                                        <?php endif; ?>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

        <!-- Generate Bill Section -->
        <div class="content-card staff-billing-card">

            <div class="section-heading">
                <h2>Generate New Bill</h2>
            </div>

            <p>
                Select products, enter quantities and generate a customer bill.
            </p>

            <a href="billing.php" class="add-button">
                Generate Bill
            </a>

        </div>

    </div>

</div>

</body>
</html>


<?php
require_once "../includes/auth.php";
checkRole('admin');

// Get all sales
$stmt = $conn->query(
    "SELECT
        sales.id,
        sales.invoice_no,
        sales.customer_name,
        sales.total_amount,
        sales.created_at,
        users.name AS staff_name,
        (
            SELECT COUNT(*)
            FROM sale_items
            WHERE sale_items.sale_id = sales.id
        ) AS total_items
     FROM sales
     JOIN users ON sales.user_id = users.id
     ORDER BY sales.id DESC"
);

$sales = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate total sales amount
$totalSales = $conn->query(
    "SELECT COALESCE(SUM(total_amount), 0) FROM sales"
)->fetchColumn();

// Count completed bills
$totalBills = $conn->query(
    "SELECT COUNT(*) FROM sales"
)->fetchColumn();
?>

<!DOCTYPE html>
<html>
<head>
    <title>StockNest - Sales History</title>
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
            <a href="sales.php" class="active">Sales</a>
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
            <h1>Sales History</h1>
            <p>View and monitor all customer transactions.</p>
        </header>

        <!-- Sales Summary -->
        <section class="stats-grid">

            <div class="stat-card">
                <p>Total Bills</p>
                <h2><?php echo $totalBills; ?></h2>
            </div>

            <div class="stat-card">
                <p>Total Sales Amount</p>
                <h2>
                    ₹<?php echo number_format((float)$totalSales, 2); ?>
                </h2>
            </div>

        </section>

        <!-- Sales Table -->
        <section class="content-card">

            <div class="section-heading">
                <h2>All Transactions</h2>
                <span><?php echo count($sales); ?> Records</span>
            </div>

            <div class="table-container">

                <table>

                    <thead>
                        <tr>
                            <th>Invoice No.</th>
                            <th>Customer Name</th>
                            <th>Staff Name</th>
                            <th>Total Items</th>
                            <th>Total Amount</th>
                            <th>Date</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (count($sales) > 0): ?>

                        <?php foreach ($sales as $sale): ?>

                            <tr>

                                <td>
                                    <?php echo htmlspecialchars($sale['invoice_no']); ?>
                                </td>

                                <td>
                                    <?php
                                    echo htmlspecialchars(
                                        $sale['customer_name'] ?: 'Walk-in Customer'
                                    );
                                    ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($sale['staff_name']); ?>
                                </td>

                                <td>
                                    <?php echo $sale['total_items']; ?>
                                </td>

                                <td>
                                    ₹<?php echo number_format(
                                        (float)$sale['total_amount'],
                                        2
                                    ); ?>
                                </td>

                                <td>
                                    <?php echo date(
                                        'd M Y, h:i A',
                                        strtotime($sale['created_at'])
                                    ); ?>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6">No sales records available yet.</td>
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

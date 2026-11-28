
<?php
require_once "../includes/auth.php";
checkRole('admin');

// Get all staff members
$stmt = $conn->query(
    "SELECT id, name, username, status, created_at
     FROM users
     WHERE role = 'staff'
     ORDER BY id DESC"
);

$staffMembers = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>StockNest - Staff Management</title>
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
            <a href="staff.php" class="active">Staff</a>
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
            <h1>Staff Management</h1>
            <p>View and manage your store employees.</p>
        </header>

        <!-- Success Messages -->
        <?php if (isset($_GET['added']) && $_GET['added'] == 'success'): ?>
            <p class="success">Staff account created successfully!</p>
        <?php endif; ?>

        <?php if (isset($_GET['status']) && $_GET['status'] == 'updated'): ?>
            <p class="success">Staff account status updated successfully!</p>
        <?php endif; ?>

        <!-- Staff List -->
        <section class="content-card">

            <div class="section-heading">
                <h2>Staff Members</h2>

                <a href="add-staff.php" class="add-button">
                    + Add Staff
                </a>
            </div>

            <div class="table-container">

                <table>

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Staff Name</th>
                            <th>Username</th>
                            <th>Status</th>
                            <th>Date Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (count($staffMembers) > 0): ?>

                        <?php foreach ($staffMembers as $staff): ?>

                            <tr>

                                <td>
                                    <?php echo $staff['id']; ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($staff['name']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($staff['username']); ?>
                                </td>

                                <td>
                                    <?php if ($staff['status'] == 1): ?>
                                        <span class="status-active">Active</span>
                                    <?php else: ?>
                                        <span class="status-inactive">Inactive</span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <?php echo date(
                                        'd M Y',
                                        strtotime($staff['created_at'])
                                    ); ?>
                                </td>

                                <td>

                                    <form method="POST"
                                          action="toggle-staff.php"
                                          style="display:inline;"
                                          onsubmit="return confirm('Are you sure you want to change this staff account status?');">

                                        <input type="hidden"
                                               name="id"
                                               value="<?php echo $staff['id']; ?>">

                                        <?php if ($staff['status'] == 1): ?>

                                            <button type="submit"
                                                    class="delete-button">
                                                Deactivate
                                            </button>

                                        <?php else: ?>

                                            <button type="submit"
                                                    class="activate-button">
                                                Activate
                                            </button>

                                        <?php endif; ?>

                                    </form>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6">No staff members found.</td>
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

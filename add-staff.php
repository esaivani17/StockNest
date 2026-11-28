
<?php
require_once "../includes/auth.php";
checkRole('admin');

$message = "";
$messageType = "";

// Add staff member
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if ($name == "" || $username == "" || $password == "") {

        $message = "Please fill in all fields.";
        $messageType = "error";

    } elseif (strlen($password) < 8) {

        $message = "Password must contain at least 8 characters.";
        $messageType = "error";

    } else {

        $hashedPassword = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        try {

            $stmt = $conn->prepare(
                "INSERT INTO users (name, username, password, role)
                 VALUES (?, ?, ?, 'staff')"
            );

            $stmt->execute([
                $name,
                $username,
                $hashedPassword
            ]);

            header("Location: staff.php?added=success");
            exit();

        } catch (PDOException $e) {

            if ($e->getCode() == '23000') {
                $message = "Username already exists. Choose another username.";
            } else {
                $message = "Unable to create staff account. Please try again.";
            }

            $messageType = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>StockNest - Add Staff</title>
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
            <h1>Add Staff Member</h1>
            <p>Create a new employee account.</p>
        </header>

        <?php if ($message != ""): ?>
            <p class="<?php echo $messageType; ?>">
                <?php echo htmlspecialchars($message); ?>
            </p>
        <?php endif; ?>

        <section class="content-card">

            <div class="section-heading">
                <h2>Staff Account Details</h2>
            </div>

            <form method="POST" class="product-form">

                <div class="form-grid">

                    <div>
                        <label>Staff Name</label>
                        <input type="text"
                               name="name"
                               placeholder="Enter staff name"
                               required>
                    </div>

                    <div>
                        <label>Username</label>
                        <input type="text"
                               name="username"
                               placeholder="Create username"
                               required>
                    </div>

                    <div>
                        <label>Password</label>
                        <input type="password"
                               name="password"
                               placeholder="Create password"
                               minlength="8"
                               required>
                    </div>

                </div>

                <button type="submit">Create Staff Account</button>

                <a href="staff.php" class="cancel-link">Cancel</a>

            </form>

        </section>

    </main>

</div>

</body>
</html>

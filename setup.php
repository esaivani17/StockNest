
<?php
require_once "config/database.php";

session_start();

// Check whether an Admin account already exists
$stmt = $conn->query(
    "SELECT COUNT(*) FROM users WHERE role = 'admin'"
);

$adminExists = $stmt->fetchColumn() > 0;

// Redirect if Admin already exists
if ($adminExists) {
    header("Location: login.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);
    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    if ($name == "" || $username == "" || $password == "") {
        $message = "Please fill all fields.";
    } elseif (strlen($password) < 8) {
        $message = "Password must contain at least 8 characters.";
    } else {

        $hashedPassword = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        try {
            $stmt = $conn->prepare(
                "INSERT INTO users (name, username, password, role)
                 VALUES (?, ?, ?, 'admin')"
            );

            $stmt->execute([
                $name,
                $username,
                $hashedPassword
            ]);

            header("Location: login.php?setup=success");
            exit();

        } catch (PDOException $e) {
            $message = "Username already exists. Please choose another.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>StockNest - Admin Setup</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="login-container">

    <div class="login-card">

        <h1>StockNest</h1>

        <p class="subtitle">Smart Stationery Store Management</p>

        <h2>Create Administrator Account</h2>

        <p class="description">
            Set up your first Admin account to get started.
        </p>

        <?php if ($message != ""): ?>
            <p class="error">
                <?php echo htmlspecialchars($message); ?>
            </p>
        <?php endif; ?>

        <form method="POST">

            <label>Admin Name</label>
            <input type="text" name="name" required>

            <label>Username</label>
            <input type="text" name="username" required>

            <label>Password</label>
            <input type="password" name="password"
                   minlength="8" required>

            <button type="submit">Create Admin Account</button>

        </form>

        <p class="login-footer">StockNest © 2026</p>

    </div>

</div>

</body>
</html>

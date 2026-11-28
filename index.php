
<?php

session_start();

require_once "config/database.php";

// Check whether an Admin account exists
$stmt = $conn->query(
    "SELECT COUNT(*) FROM users WHERE role = 'admin'"
);

$adminExists = $stmt->fetchColumn() > 0;

// Redirect logged-in users
if (isset($_SESSION['user_id'])) {

    if ($_SESSION['role'] == 'admin') {
        header("Location: admin/dashboard.php");
    } else {
        header("Location: staff/dashboard.php");
    }

    exit();
}

// Redirect according to Admin setup status
if ($adminExists) {
    header("Location: login.php");
} else {
    header("Location: setup.php");
}

exit();

?>

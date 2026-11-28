
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check whether the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

// Check whether the account is still active
require_once __DIR__ . "/../config/database.php";

$stmt = $conn->prepare(
    "SELECT status FROM users WHERE id = ?"
);

$stmt->execute([$_SESSION['user_id']]);
$status = $stmt->fetchColumn();

if ($status === false || $status != 1) {
    session_unset();
    session_destroy();

    header("Location: ../login.php");
    exit();
}

// Check the user's role
function checkRole($role) {

    if (!isset($_SESSION['role']) || $_SESSION['role'] != $role) {
        header("Location: ../index.php");
        exit();
    }
}

?>

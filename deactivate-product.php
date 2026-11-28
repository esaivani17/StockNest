
<?php
require_once "../includes/auth.php";
checkRole('admin');

// Allow only POST requests
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: products.php");
    exit();
}

// Get product ID
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: products.php");
    exit();
}

// Deactivate product
$stmt = $conn->prepare(
    "UPDATE products SET status = 0 WHERE id = ? AND status = 1"
);

$stmt->execute([$id]);

header("Location: products.php?deactivated=success");
exit();
?>

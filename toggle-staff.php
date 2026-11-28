
<?php
require_once "../includes/auth.php";
checkRole('admin');

// Allow only POST requests
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: staff.php");
    exit();
}

// Get staff ID
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    header("Location: staff.php");
    exit();
}

try {

    // Toggle staff account status
    $stmt = $conn->prepare(
        "UPDATE users
         SET status = CASE
             WHEN status = 1 THEN 0
             ELSE 1
         END
         WHERE id = ? AND role = 'staff'"
    );

    $stmt->execute([$id]);

    if ($stmt->rowCount() > 0) {
        header("Location: staff.php?status=updated");
    } else {
        header("Location: staff.php");
    }

    exit();

} catch (PDOException $e) {

    error_log($e->getMessage());

    header("Location: staff.php");
    exit();
}
?>

<?php
require_once 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$service_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$user_id = $_SESSION['user_id'];
$role = $_SESSION['user_role'];

// Check permission and get image
if ($role == 'admin') {
    $stmt = mysqli_prepare($conn, "SELECT image FROM services WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $service_id);
} else {
    $stmt = mysqli_prepare($conn, "SELECT image FROM services WHERE id = ? AND user_id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $service_id, $user_id);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$service = mysqli_fetch_assoc($result);

if ($service) {
    // Delete image file
    if ($service['image'] && file_exists("uploads/" . $service['image'])) {
        unlink("uploads/" . $service['image']);
    }
    
    // Delete from database
    $stmt = mysqli_prepare($conn, "DELETE FROM services WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $service_id);
    mysqli_stmt_execute($stmt);
}

header("Location: dashboard.php");
exit();
?>
<?php
require_once 'config/db.php';

$query = isset($_POST['query']) ? $_POST['query'] : '';

if (!empty($query)) {
    $searchTerm = "%$query%";
    $stmt = mysqli_prepare($conn, 
        "SELECT services.*, users.name as owner_name 
         FROM services 
         JOIN users ON services.user_id = users.id 
         WHERE services.title LIKE ? OR services.description LIKE ? 
         ORDER BY services.created_at DESC");
    mysqli_stmt_bind_param($stmt, "ss", $searchTerm, $searchTerm);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    $result = mysqli_query($conn, 
        "SELECT services.*, users.name as owner_name 
         FROM services 
         JOIN users ON services.user_id = users.id 
         ORDER BY services.created_at DESC");
}

$services = [];
while ($row = mysqli_fetch_assoc($result)) {
    $services[] = [
        'id' => $row['id'],
        'title' => htmlspecialchars($row['title']),
        'description' => htmlspecialchars($row['description']),
        'price' => $row['price'],
        'image' => $row['image'],
        'owner_name' => htmlspecialchars($row['owner_name'])
    ];
}

header('Content-Type: application/json');
echo json_encode($services);
?>
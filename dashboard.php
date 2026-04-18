<?php
require_once 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['user_role'];

if ($role == 'admin') {
    $sql = "SELECT services.*, users.name as owner_name 
            FROM services 
            JOIN users ON services.user_id = users.id 
            ORDER BY services.created_at DESC";
    $result = mysqli_query($conn, $sql);
} else {
    $stmt = mysqli_prepare($conn, "SELECT * FROM services WHERE user_id = ? ORDER BY created_at DESC");
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
}

include 'includes/header.php';
?>

<h2>My Dashboard</h2>
<p>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?> (<?php echo ucfirst($role); ?>)</p>

<?php if($role == 'admin'): ?>
    <div class="alert alert-info">Admin Mode: You can view and manage all services.</div>
<?php endif; ?>

<div class="table-responsive">
    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Title</th>
                <th>Price</th>
                <?php if($role == 'admin'): ?>
                    <th>Owner</th>
                <?php endif; ?>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while($service = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo $service['id']; ?></td>
                    <td>
                        <?php if($service['image']): ?>
                            <img src="uploads/<?php echo htmlspecialchars($service['image']); ?>" width="50" height="50" style="object-fit:cover;">
                        <?php else: ?>
                            No Image
                        <?php endif; ?>
                    </td>
                    <td><?php echo htmlspecialchars($service['title']); ?></td>
                    <td>$<?php echo htmlspecialchars($service['price']); ?></td>
                    <?php if($role == 'admin'): ?>
                        <td><?php echo htmlspecialchars($service['owner_name']); ?></td>
                    <?php endif; ?>
                    <td>
                        <a href="edit_service.php?id=<?php echo $service['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="delete_service.php?id=<?php echo $service['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>
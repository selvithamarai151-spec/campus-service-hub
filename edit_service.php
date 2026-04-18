<?php
require_once 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$service_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$user_id = $_SESSION['user_id'];
$role = $_SESSION['user_role'];

// Check permission
if ($role == 'admin') {
    $stmt = mysqli_prepare($conn, "SELECT * FROM services WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $service_id);
} else {
    $stmt = mysqli_prepare($conn, "SELECT * FROM services WHERE id = ? AND user_id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $service_id, $user_id);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$service = mysqli_fetch_assoc($result);

if (!$service) {
    header("Location: dashboard.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $price = trim($_POST['price']);
    
    if (empty($title) || empty($description) || empty($price)) {
        $error = "All fields are required!";
    } elseif (!is_numeric($price) || $price <= 0) {
        $error = "Price must be a positive number!";
    } else {
        $image_name = $service['image'];
        
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $allowed = ['jpg', 'jpeg', 'png'];
            $file_name = $_FILES['image']['name'];
            $file_tmp = $_FILES['image']['tmp_name'];
            $file_size = $_FILES['image']['size'];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            
            if (!in_array($file_ext, $allowed)) {
                $error = "Only JPG, JPEG, PNG files are allowed!";
            } elseif ($file_size > 2 * 1024 * 1024) {
                $error = "File size must be less than 2MB!";
            } else {
                if ($image_name && file_exists("uploads/" . $image_name)) {
                    unlink("uploads/" . $image_name);
                }
                $image_name = time() . "_" . uniqid() . "." . $file_ext;
                move_uploaded_file($file_tmp, "uploads/" . $image_name);
            }
        }
        
        if (empty($error)) {
            $stmt = mysqli_prepare($conn, "UPDATE services SET title=?, description=?, price=?, image=? WHERE id=?");
            mysqli_stmt_bind_param($stmt, "ssdsi", $title, $description, $price, $image_name, $service_id);
            
            if (mysqli_stmt_execute($stmt)) {
                $success = "Service updated successfully!";
                // Refresh data
                $service['title'] = $title;
                $service['description'] = $description;
                $service['price'] = $price;
                $service['image'] = $image_name;
            } else {
                $error = "Failed to update service!";
            }
            mysqli_stmt_close($stmt);
        }
    }
}

include 'includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-warning">
                <h4 class="mb-0">Edit Service</h4>
            </div>
            <div class="card-body">
                <?php if($error): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                <?php if($success): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
                <?php endif; ?>
                
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label>Title</label>
                        <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($service['title']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label>Description</label>
                        <textarea name="description" class="form-control" rows="4" required><?php echo htmlspecialchars($service['description']); ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label>Price ($)</label>
                        <input type="number" step="0.01" name="price" class="form-control" value="<?php echo htmlspecialchars($service['price']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label>Current Image</label><br>
                        <?php if($service['image']): ?>
                            <img src="uploads/<?php echo htmlspecialchars($service['image']); ?>" width="150" class="mb-2">
                        <?php else: ?>
                            <p>No image</p>
                        <?php endif; ?>
                        <input type="file" name="image" class="form-control" accept="image/jpeg,image/png">
                        <small>Leave empty to keep current image</small>
                    </div>
                    <button type="submit" class="btn btn-warning">Update Service</button>
                    <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
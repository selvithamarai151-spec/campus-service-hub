<?php
require_once 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $price = trim($_POST['price']);
    $user_id = $_SESSION['user_id'];
    
    // Server-side validation
    if (empty($title) || empty($description) || empty($price)) {
        $error = "All fields are required!";
    } elseif (!is_numeric($price) || $price <= 0) {
        $error = "Price must be a positive number!";
    } else {
        // File upload handling
        $image_name = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $allowed = ['jpg', 'jpeg', 'png'];
            $file_name = $_FILES['image']['name'];
            $file_tmp = $_FILES['image']['tmp_name'];
            $file_size = $_FILES['image']['size'];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            
            if (!in_array($file_ext, $allowed)) {
                $error = "Only JPG, JPEG, PNG files are allowed!";
            } elseif ($file_size > 2 * 1024 * 1024) { // 2MB limit
                $error = "File size must be less than 2MB!";
            } else {
                $image_name = time() . "_" . uniqid() . "." . $file_ext;
                $upload_path = "uploads/" . $image_name;
                
                if (!is_dir('uploads')) {
                    mkdir('uploads', 0777, true);
                }
                
                if (!move_uploaded_file($file_tmp, $upload_path)) {
                    $error = "Failed to upload image!";
                }
            }
        }
        
        if (empty($error)) {
            $stmt = mysqli_prepare($conn, "INSERT INTO services (user_id, title, description, price, image) VALUES (?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "issds", $user_id, $title, $description, $price, $image_name);
            
            if (mysqli_stmt_execute($stmt)) {
                $success = "Service added successfully!";
                // Clear form
                $_POST = [];
            } else {
                $error = "Failed to add service!";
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
            <div class="card-header bg-success text-white">
                <h4 class="mb-0">Add New Service</h4>
            </div>
            <div class="card-body">
                <?php if($error): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                <?php if($success): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
                <?php endif; ?>
                
                <form method="POST" enctype="multipart/form-data" id="serviceForm">
                    <div class="mb-3">
                        <label>Title *</label>
                        <input type="text" name="title" class="form-control" id="title" value="<?php echo isset($_POST['title']) ? htmlspecialchars($_POST['title']) : ''; ?>" required>
                        <small class="text-danger" id="titleError"></small>
                    </div>
                    <div class="mb-3">
                        <label>Description *</label>
                        <textarea name="description" class="form-control" id="description" rows="4" required><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
                        <small class="text-danger" id="descError"></small>
                    </div>
                    <div class="mb-3">
                        <label>Price ($) *</label>
                        <input type="number" step="0.01" name="price" class="form-control" id="price" value="<?php echo isset($_POST['price']) ? htmlspecialchars($_POST['price']) : ''; ?>" required>
                        <small class="text-danger" id="priceError"></small>
                    </div>
                    <div class="mb-3">
                        <label>Image (JPG/PNG, Max 2MB)</label>
                        <input type="file" name="image" class="form-control" id="image" accept="image/jpeg,image/png">
                        <small class="text-danger" id="imageError"></small>
                    </div>
                    <button type="submit" class="btn btn-success">Add Service</button>
                    <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('serviceForm').addEventListener('submit', function(e) {
    let valid = true;
    const title = document.getElementById('title').value;
    const description = document.getElementById('description').value;
    const price = document.getElementById('price').value;
    const image = document.getElementById('image').files[0];
    
    if(title.trim() === '') {
        document.getElementById('titleError').innerText = 'Title is required';
        valid = false;
    } else {
        document.getElementById('titleError').innerText = '';
    }
    
    if(description.trim() === '') {
        document.getElementById('descError').innerText = 'Description is required';
        valid = false;
    } else {
        document.getElementById('descError').innerText = '';
    }
    
    if(price === '' || parseFloat(price) <= 0) {
        document.getElementById('priceError').innerText = 'Valid price is required';
        valid = false;
    } else {
        document.getElementById('priceError').innerText = '';
    }
    
    if(image) {
        const allowed = ['image/jpeg', 'image/png'];
        if(!allowed.includes(image.type)) {
            document.getElementById('imageError').innerText = 'Only JPG and PNG files allowed';
            valid = false;
        } else if(image.size > 2 * 1024 * 1024) {
            document.getElementById('imageError').innerText = 'File size must be less than 2MB';
            valid = false;
        } else {
            document.getElementById('imageError').innerText = '';
        }
    }
    
    if(!valid) e.preventDefault();
});
</script>

<?php include 'includes/footer.php'; ?>
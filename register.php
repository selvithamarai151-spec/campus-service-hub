<?php
require_once 'config/db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Server-side validation
    if (empty($name) || empty($email) || empty($password)) {
        $error = "All fields are required!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format!";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters!";
    } elseif ($password != $confirm_password) {
        $error = "Passwords do not match!";
    } else {
        // Check if email exists
        $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        
        if (mysqli_stmt_num_rows($stmt) > 0) {
            $error = "Email already registered!";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $role = 'user'; // Default role
            
            $stmt = mysqli_prepare($conn, "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $hashed_password, $role);
            
            if (mysqli_stmt_execute($stmt)) {
                $success = "Registration successful! <a href='login.php'>Login here</a>";
            } else {
                $error = "Registration failed!";
            }
        }
        mysqli_stmt_close($stmt);
    }
}
?>

<?php include 'includes/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Register</h4>
            </div>
            <div class="card-body">
                <?php if($error): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                <?php if($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>
                
                <form method="POST" id="registerForm">
                    <div class="mb-3">
                        <label>Full Name</label>
                        <input type="text" name="name" class="form-control" id="name" required>
                        <small class="text-danger" id="nameError"></small>
                    </div>
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" id="email" required>
                        <small class="text-danger" id="emailError"></small>
                    </div>
                    <div class="mb-3">
                        <label>Password (min 6 characters)</label>
                        <input type="password" name="password" class="form-control" id="password" required>
                        <small class="text-danger" id="passwordError"></small>
                    </div>
                    <div class="mb-3">
                        <label>Confirm Password</label>
                        <input type="password" name="confirm_password" class="form-control" id="confirm_password" required>
                        <small class="text-danger" id="confirmError"></small>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Register</button>
                </form>
                <p class="mt-3 text-center">Already have an account? <a href="login.php">Login</a></p>
            </div>
        </div>
    </div>
</div>

<script>
// Client-side validation
document.getElementById('registerForm').addEventListener('submit', function(e) {
    let valid = true;
    const name = document.getElementById('name').value;
    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;
    const confirm = document.getElementById('confirm_password').value;
    
    if(name.trim() === '') {
        document.getElementById('nameError').innerText = 'Name is required';
        valid = false;
    } else {
        document.getElementById('nameError').innerText = '';
    }
    
    if(email.trim() === '') {
        document.getElementById('emailError').innerText = 'Email is required';
        valid = false;
    } else if(!email.includes('@')) {
        document.getElementById('emailError').innerText = 'Valid email required';
        valid = false;
    } else {
        document.getElementById('emailError').innerText = '';
    }
    
    if(password.length < 6) {
        document.getElementById('passwordError').innerText = 'Password must be at least 6 characters';
        valid = false;
    } else {
        document.getElementById('passwordError').innerText = '';
    }
    
    if(password !== confirm) {
        document.getElementById('confirmError').innerText = 'Passwords do not match';
        valid = false;
    } else {
        document.getElementById('confirmError').innerText = '';
    }
    
    if(!valid) e.preventDefault();
});
</script>

<?php include 'includes/footer.php'; ?>
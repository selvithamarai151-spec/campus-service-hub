<?php
require_once 'config/db.php';
include 'includes/header.php';

// Fetch all services with user details using JOIN
$sql = "SELECT services.*, users.name as owner_name 
        FROM services 
        JOIN users ON services.user_id = users.id 
        ORDER BY services.created_at DESC";
$result = mysqli_query($conn, $sql);
?>

<h1 class="text-center mb-4">Welcome to Campus Service Hub</h1>
<p class="text-center lead">Find and offer services within your campus community</p>

<!-- AJAX Live Search -->
<div class="row mb-4">
    <div class="col-md-8 mx-auto">
        <div class="input-group">
            <input type="text" id="searchInput" class="form-control form-control-lg" placeholder="🔍 Live search services...">
            <span class="input-group-text"><i class="fas fa-search"></i></span>
        </div>
    </div>
</div>

<div id="searchResults">
    <div class="row">
        <?php if(mysqli_num_rows($result) > 0): ?>
            <?php while($service = mysqli_fetch_assoc($result)): ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow">
                        <?php if($service['image']): ?>
                            <img src="uploads/<?php echo htmlspecialchars($service['image']); ?>" class="card-img-top" alt="Service Image">
                        <?php else: ?>
                            <img src="https://via.placeholder.com/300x200?text=No+Image" class="card-img-top" alt="No Image">
                        <?php endif; ?>
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($service['title']); ?></h5>
                            <p class="card-text"><?php echo substr(htmlspecialchars($service['description']), 0, 100); ?>...</p>
                            <p class="card-text"><strong>Price:</strong> $<?php echo htmlspecialchars($service['price']); ?></p>
                            <p class="card-text"><small>Posted by: <?php echo htmlspecialchars($service['owner_name']); ?></small></p>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-info">No services available yet.</div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
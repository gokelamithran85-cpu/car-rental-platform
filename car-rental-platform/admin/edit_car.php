<?php
require_once '../includes/auth.php';
$auth = new Auth();

if(!$auth->isLoggedIn() || !$auth->isAdmin()) {
    header('Location: ../login.php');
    exit();
}

$db = new Database();
$conn = $db->getConnection();

if(!isset($_GET['id'])) {
    header('Location: manage_cars.php');
    exit();
}

$car_id = intval($_GET['id']);
$error = '';
$success = '';

// Get car data
$car_query = "SELECT * FROM cars WHERE car_id = $car_id";
$car_result = $conn->query($car_query);

if($car_result->num_rows == 0) {
    header('Location: manage_cars.php');
    exit();
}

$car = $car_result->fetch_assoc();

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $car_name = $db->escapeString($_POST['car_name']);
    $brand = $db->escapeString($_POST['brand']);
    $model = $db->escapeString($_POST['model']);
    $year = intval($_POST['year']);
    $price_per_day = floatval($_POST['price_per_day']);
    $price_per_bulk = !empty($_POST['price_per_bulk']) ? floatval($_POST['price_per_bulk']) : 'NULL';
    $min_bulk_days = !empty($_POST['min_bulk_days']) ? intval($_POST['min_bulk_days']) : 1;
    $category = $db->escapeString($_POST['category']);
    $description = $db->escapeString($_POST['description']);
    $is_available = isset($_POST['is_available']) ? 1 : 0;
    
    // Handle image upload if new image is provided
    if($_FILES['image']['size'] > 0) {
        $target_dir = "../assets/images/";
        $image_name = time() . '_' . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $image_name;
        $image_url = "assets/images/" . $image_name;
        
        if(move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            // Delete old image
            if(file_exists("../" . $car['image_url'])) {
                unlink("../" . $car['image_url']);
            }
            $image_update = ", image_url = '$image_url'";
        } else {
            $error = "Failed to upload image.";
        }
    } else {
        $image_update = "";
    }
    
    if(empty($error)) {
        $update_query = "UPDATE cars SET 
                        car_name = '$car_name',
                        brand = '$brand',
                        model = '$model',
                        year = $year,
                        price_per_day = $price_per_day,
                        price_per_bulk = $price_per_bulk,
                        min_bulk_days = $min_bulk_days,
                        category = '$category',
                        description = '$description',
                        is_available = $is_available
                        $image_update
                        WHERE car_id = $car_id";
        
        if($conn->query($update_query)) {
            $_SESSION['success'] = "Car updated successfully!";
            header('Location: manage_cars.php');
            exit();
        } else {
            $error = "Failed to update car.";
        }
    }
}

require_once '../includes/header.php';
?>

<div class="admin-form-container">
    <h1>Edit Car</h1>
    
    <?php if($error): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <form method="POST" action="" enctype="multipart/form-data" class="admin-form">
        <div class="form-grid">
            <div class="form-group">
                <label for="car_name">Car Name *</label>
                <input type="text" id="car_name" name="car_name" value="<?php echo htmlspecialchars($car['car_name']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="brand">Brand *</label>
                <input type="text" id="brand" name="brand" value="<?php echo htmlspecialchars($car['brand']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="model">Model</label>
                <input type="text" id="model" name="model" value="<?php echo htmlspecialchars($car['model']); ?>">
            </div>
            
            <div class="form-group">
                <label for="year">Year *</label>
                <input type="number" id="year" name="year" min="2000" max="<?php echo date('Y') + 1; ?>" value="<?php echo $car['year']; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="price_per_day">Price per Day ($) *</label>
                <input type="number" id="price_per_day" name="price_per_day" min="0" step="0.01" value="<?php echo $car['price_per_day']; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="category">Category *</label>
                <select id="category" name="category" required>
                    <option value="single" <?php echo $car['category'] == 'single' ? 'selected' : ''; ?>>Single Car</option>
                    <option value="bulk" <?php echo $car['category'] == 'bulk' ? 'selected' : ''; ?>>Bulk Booking</option>
                </select>
            </div>
            
            <div class="form-group bulk-field" style="<?php echo $car['category'] == 'bulk' ? 'display: block;' : 'display: none;'; ?>">
                <label for="price_per_bulk">Bulk Price per Day ($)</label>
                <input type="number" id="price_per_bulk" name="price_per_bulk" min="0" step="0.01" value="<?php echo $car['price_per_bulk']; ?>">
            </div>
            
            <div class="form-group bulk-field" style="<?php echo $car['category'] == 'bulk' ? 'display: block;' : 'display: none;'; ?>">
                <label for="min_bulk_days">Minimum Bulk Days</label>
                <input type="number" id="min_bulk_days" name="min_bulk_days" min="1" value="<?php echo $car['min_bulk_days']; ?>">
            </div>
            
            <div class="form-group full-width">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="4"><?php echo htmlspecialchars($car['description']); ?></textarea>
            </div>
            
            <div class="form-group full-width">
                <label>Current Image</label>
                <img src="../<?php echo $car['image_url']; ?>" alt="<?php echo $car['car_name']; ?>" style="max-width: 200px; max-height: 150px; display: block; margin-bottom: 10px;">
                <label for="image">Upload New Image (optional)</label>
                <input type="file" id="image" name="image" accept="image/*">
                <small>Leave empty to keep current image</small>
            </div>
            
            <div class="form-group full-width">
                <label>
                    <input type="checkbox" name="is_available" <?php echo $car['is_available'] ? 'checked' : ''; ?>>
                    Available for Rent
                </label>
            </div>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn-submit">Update Car</button>
            <a href="manage_cars.php" class="btn-cancel">Cancel</a>
        </div>
    </form>
</div>

<script>
document.getElementById('category').addEventListener('change', function() {
    const bulkFields = document.querySelectorAll('.bulk-field');
    if(this.value === 'bulk') {
        bulkFields.forEach(field => field.style.display = 'block');
    } else {
        bulkFields.forEach(field => field.style.display = 'none');
    }
});
</script>

<?php require_once '../includes/footer.php'; ?>
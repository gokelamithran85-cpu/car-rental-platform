<?php
require_once '../includes/auth.php';
$auth = new Auth();

if(!$auth->isLoggedIn() || !$auth->isAdmin()) {
    header('Location: ../login.php');
    exit();
}

$db = new Database();
$conn = $db->getConnection();
$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Handle image upload
    $target_dir = "../assets/images/";
    $image_name = time() . '_' . basename($_FILES["image"]["name"]);
    $target_file = $target_dir . $image_name;
    $image_url = "assets/images/" . $image_name;
    
    if(move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        // Insert car data
        $car_name = $db->escapeString($_POST['car_name']);
        $brand = $db->escapeString($_POST['brand']);
        $model = $db->escapeString($_POST['model']);
        $year = intval($_POST['year']);
        $price_per_day = floatval($_POST['price_per_day']);
        $price_per_bulk = !empty($_POST['price_per_bulk']) ? floatval($_POST['price_per_bulk']) : 'NULL';
        $min_bulk_days = !empty($_POST['min_bulk_days']) ? intval($_POST['min_bulk_days']) : 1;
        $category = $db->escapeString($_POST['category']);
        $description = $db->escapeString($_POST['description']);
        
        $insert_query = "INSERT INTO cars (car_name, brand, model, year, price_per_day, price_per_bulk, min_bulk_days, category, image_url, description) 
                        VALUES ('$car_name', '$brand', '$model', $year, $price_per_day, $price_per_bulk, $min_bulk_days, '$category', '$image_url', '$description')";
        
        if($conn->query($insert_query)) {
            $_SESSION['success'] = "Car added successfully!";
            header('Location: manage_cars.php');
            exit();
        } else {
            $error = "Failed to add car to database.";
        }
    } else {
        $error = "Failed to upload image.";
    }
}

require_once '../includes/header.php';
?>

<div class="admin-form-container">
    <h1>Add New Car</h1>
    
    <?php if($error): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <form method="POST" action="" enctype="multipart/form-data" class="admin-form">
        <div class="form-grid">
            <div class="form-group">
                <label for="car_name">Car Name *</label>
                <input type="text" id="car_name" name="car_name" required>
            </div>
            
            <div class="form-group">
                <label for="brand">Brand *</label>
                <input type="text" id="brand" name="brand" required>
            </div>
            
            <div class="form-group">
                <label for="model">Model</label>
                <input type="text" id="model" name="model">
            </div>
            
            <div class="form-group">
                <label for="year">Year *</label>
                <input type="number" id="year" name="year" min="2000" max="<?php echo date('Y') + 1; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="price_per_day">Price per Day ($) *</label>
                <input type="number" id="price_per_day" name="price_per_day" min="0" step="0.01" required>
            </div>
            
            <div class="form-group">
                <label for="category">Category *</label>
                <select id="category" name="category" required>
                    <option value="single">Single Car</option>
                    <option value="bulk">Bulk Booking</option>
                </select>
            </div>
            
            <div class="form-group bulk-field">
                <label for="price_per_bulk">Bulk Price per Day ($)</label>
                <input type="number" id="price_per_bulk" name="price_per_bulk" min="0" step="0.01">
            </div>
            
            <div class="form-group bulk-field">
                <label for="min_bulk_days">Minimum Bulk Days</label>
                <input type="number" id="min_bulk_days" name="min_bulk_days" min="1" value="7">
            </div>
            
            <div class="form-group full-width">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="4"></textarea>
            </div>
            
            <div class="form-group full-width">
                <label for="image">Car Image *</label>
                <input type="file" id="image" name="image" accept="image/*" required>
                <small>Recommended size: 800x600px</small>
            </div>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn-submit">Add Car</button>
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

<style>
.admin-form-container {
    max-width: 800px;
    margin: 40px auto;
    padding: 30px;
    background: white;
    border-radius: 10px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
}

.admin-form-container h1 {
    margin-bottom: 30px;
    color: #2c3e50;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
}

.full-width {
    grid-column: span 2;
}

.bulk-field {
    display: none;
}

.form-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
    color: #34495e;
}

.form-group input[type="text"],
.form-group input[type="number"],
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 10px;
    border: 1px solid #bdc3c7;
    border-radius: 5px;
    font-size: 1rem;
}

.form-group input[type="file"] {
    padding: 10px;
    border: 1px dashed #bdc3c7;
    border-radius: 5px;
    width: 100%;
}

.form-group small {
    color: #7f8c8d;
    font-size: 0.85rem;
}

.form-actions {
    margin-top: 30px;
    display: flex;
    gap: 10px;
}

.btn-submit {
    background: #27ae60;
    color: white;
    border: none;
    padding: 12px 30px;
    border-radius: 5px;
    cursor: pointer;
    font-size: 1rem;
}

.btn-submit:hover {
    background: #229954;
}

.btn-cancel {
    background: #95a5a6;
    color: white;
    text-decoration: none;
    padding: 12px 30px;
    border-radius: 5px;
    display: inline-block;
}

.alert {
    padding: 15px;
    border-radius: 5px;
    margin-bottom: 20px;
}

.alert-error {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}
</style>

<?php require_once '../includes/footer.php'; ?>
<?php
require_once '../includes/auth.php';
$auth = new Auth();

if(!$auth->isLoggedIn() || !$auth->isAdmin()) {
    header('Location: ../login.php');
    exit();
}

$db = new Database();
$conn = $db->getConnection();

// Handle delete
if(isset($_GET['delete'])) {
    $car_id = intval($_GET['delete']);
    $delete_query = "DELETE FROM cars WHERE car_id = $car_id";
    if($conn->query($delete_query)) {
        $_SESSION['success'] = "Car deleted successfully!";
    } else {
        $_SESSION['error'] = "Failed to delete car.";
    }
    header('Location: manage_cars.php');
    exit();
}

// Get all cars
$cars_query = "SELECT * FROM cars ORDER BY car_id DESC";
$cars_result = $conn->query($cars_query);

require_once '../includes/header.php';
?>

<div class="admin-container">
    <div class="admin-header">
        <h1>Manage Cars</h1>
        <a href="add_car.php" class="btn-add">+ Add New Car</a>
    </div>
    
    <?php if(isset($_SESSION['success'])): ?>
        <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>
    
    <?php if(isset($_SESSION['error'])): ?>
        <div class="alert alert-error"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>
    
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Car Name</th>
                    <th>Brand</th>
                    <th>Year</th>
                    <th>Price/Day</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if($cars_result->num_rows > 0): ?>
                    <?php while($car = $cars_result->fetch_assoc()): ?>
                    <tr>
                        <td>#<?php echo $car['car_id']; ?></td>
                        <td>
                            <img src="../<?php echo $car['image_url']; ?>" alt="<?php echo $car['car_name']; ?>" 
                                 style="width: 60px; height: 40px; object-fit: cover; border-radius: 5px;">
                        </td>
                        <td><?php echo $car['car_name']; ?></td>
                        <td><?php echo $car['brand']; ?></td>
                        <td><?php echo $car['year']; ?></td>
                        <td>$<?php echo number_format($car['price_per_day'], 2); ?></td>
                        <td>
                            <span class="badge <?php echo $car['category']; ?>">
                                <?php echo ucfirst($car['category']); ?>
                            </span>
                        </td>
                        <td>
                            <span class="status-badge <?php echo $car['is_available'] ? 'available' : 'unavailable'; ?>">
                                <?php echo $car['is_available'] ? 'Available' : 'Unavailable'; ?>
                            </span>
                        </td>
                        <td>
                            <a href="edit_car.php?id=<?php echo $car['car_id']; ?>" class="btn-small btn-edit">Edit</a>
                            <a href="?delete=<?php echo $car['car_id']; ?>" 
                               class="btn-small btn-delete" 
                               onclick="return confirm('Are you sure you want to delete this car?')">Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="9" class="text-center">No cars found</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<style>
.admin-container {
    max-width: 1200px;
    margin: 40px auto;
    padding: 0 20px;
}

.admin-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
}

.btn-add {
    background: #27ae60;
    color: white;
    text-decoration: none;
    padding: 10px 20px;
    border-radius: 5px;
    font-weight: bold;
}

.btn-add:hover {
    background: #229954;
}

.table-responsive {
    overflow-x: auto;
}

.badge.single {
    background: #3498db;
    color: white;
    padding: 3px 8px;
    border-radius: 3px;
    font-size: 0.85rem;
}

.badge.bulk {
    background: #e74c3c;
    color: white;
    padding: 3px 8px;
    border-radius: 3px;
    font-size: 0.85rem;
}

.status-badge.available {
    background: #d4edda;
    color: #155724;
    padding: 3px 8px;
    border-radius: 3px;
    font-size: 0.85rem;
}

.status-badge.unavailable {
    background: #f8d7da;
    color: #721c24;
    padding: 3px 8px;
    border-radius: 3px;
    font-size: 0.85rem;
}

.btn-edit {
    background: #f39c12;
    color: white;
    text-decoration: none;
    padding: 5px 10px;
    border-radius: 3px;
    font-size: 0.85rem;
    margin-right: 5px;
}

.btn-delete {
    background: #e74c3c;
    color: white;
    text-decoration: none;
    padding: 5px 10px;
    border-radius: 3px;
    font-size: 0.85rem;
}

.text-center {
    text-align: center;
    padding: 30px;
}
</style>

<?php require_once '../includes/footer.php'; ?>
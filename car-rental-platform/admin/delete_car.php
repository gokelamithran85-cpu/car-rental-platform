<?php
require_once '../includes/auth.php';
$auth = new Auth();

if(!$auth->isLoggedIn() || !$auth->isAdmin()) {
    header('Location: ../login.php');
    exit();
}

if(!isset($_GET['id'])) {
    header('Location: manage_cars.php');
    exit();
}

$db = new Database();
$conn = $db->getConnection();
$car_id = intval($_GET['id']);

// Get image path before deleting
$image_query = "SELECT image_url FROM cars WHERE car_id = $car_id";
$image_result = $conn->query($image_query);
$car = $image_result->fetch_assoc();

// Delete car from database
$delete_query = "DELETE FROM cars WHERE car_id = $car_id";

if($conn->query($delete_query)) {
    // Delete image file
    if(file_exists("../" . $car['image_url'])) {
        unlink("../" . $car['image_url']);
    }
    $_SESSION['success'] = "Car deleted successfully!";
} else {
    $_SESSION['error'] = "Failed to delete car.";
}

header('Location: manage_cars.php');
exit();
?>  
<?php
require_once '../includes/auth.php';
$auth = new Auth();

if(!$auth->isLoggedIn()) {
    header('Location: ../login.php');
    exit();
}

if($_SERVER['REQUEST_METHOD'] != 'POST') {
    header('Location: ../browse_cars.php');
    exit();
}

$db = new Database();
$conn = $db->getConnection();
$user_id = $_SESSION['user_id'];

// Get and validate POST data
$car_id = intval($_POST['car_id']);
$booking_type = $db->escapeString($_POST['booking_type']);
$driver_id = isset($_POST['driver_id']) && !empty($_POST['driver_id']) ? intval($_POST['driver_id']) : 'NULL';

// Calculate dates and amount
if($booking_type == 'bulk') {
    $bulk_days = intval($_POST['bulk_days']);
    $start_date = date('Y-m-d');
    $end_date = date('Y-m-d', strtotime("+$bulk_days days"));
    $total_days = $bulk_days;
} else {
    $start_date = $db->escapeString($_POST['start_date']);
    $end_date = $db->escapeString($_POST['end_date']);
    
    // Calculate days
    $start = new DateTime($start_date);
    $end = new DateTime($end_date);
    $interval = $start->diff($end);
    $total_days = $interval->days + 1;
}

// Get car price
$car_query = "SELECT * FROM cars WHERE car_id = $car_id";
$car_result = $conn->query($car_query);
$car = $car_result->fetch_assoc();

// Calculate total amount
if($booking_type == 'bulk' && $car['category'] == 'bulk') {
    $rate = $car['price_per_bulk'];
} else {
    $rate = $car['price_per_day'];
}
$total_amount = $total_days * $rate;

// Create booking
$booking_query = "INSERT INTO bookings (user_id, car_id, driver_id, booking_type, start_date, end_date, total_days, total_amount, status) 
                  VALUES ($user_id, $car_id, $driver_id, '$booking_type', '$start_date', '$end_date', $total_days, $total_amount, 'pending')";

if($conn->query($booking_query)) {
    $booking_id = $conn->insert_id;
    $_SESSION['success'] = "Booking created successfully!";
    header("Location: my_orders.php?booking_id=$booking_id");
} else {
    $_SESSION['error'] = "Failed to create booking. Please try again.";
    header("Location: ../car_details.php?id=$car_id");
}
exit();
?>
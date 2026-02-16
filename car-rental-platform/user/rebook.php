<?php
require_once '../includes/auth.php';
$auth = new Auth();

if(!$auth->isLoggedIn()) {
    header('Location: ../login.php');
    exit();
}

if(!isset($_GET['booking_id'])) {
    header('Location: my_orders.php');
    exit();
}

$db = new Database();
$conn = $db->getConnection();
$user_id = $_SESSION['user_id'];
$booking_id = intval($_GET['booking_id']);

// Get original booking
$booking_query = "SELECT * FROM bookings WHERE booking_id = $booking_id AND user_id = $user_id";
$booking_result = $conn->query($booking_query);

if($booking_result->num_rows == 0) {
    header('Location: my_orders.php');
    exit();
}

$booking = $booking_result->fetch_assoc();

// Create new booking with same details
$new_booking_query = "INSERT INTO bookings (user_id, car_id, driver_id, booking_type, start_date, end_date, total_days, total_amount, status) 
                      SELECT user_id, car_id, driver_id, booking_type, 
                             CURDATE(), DATE_ADD(CURDATE(), INTERVAL total_days DAY),
                             total_days, total_amount, 'pending'
                      FROM bookings 
                      WHERE booking_id = $booking_id";

if($conn->query($new_booking_query)) {
    $_SESSION['success'] = "Booking recreated successfully!";
} else {
    $_SESSION['error'] = "Failed to recreate booking.";
}

header('Location: my_orders.php');
exit();
?>
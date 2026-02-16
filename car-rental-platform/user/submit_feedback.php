<?php
require_once '../includes/auth.php';
$auth = new Auth();

if(!$auth->isLoggedIn()) {
    header('Location: ../login.php');
    exit();
}

$db = new Database();
$conn = $db->getConnection();
$user_id = $_SESSION['user_id'];
$error = '';
$success = '';

if(!isset($_GET['booking_id'])) {
    header('Location: my_orders.php');
    exit();
}

$booking_id = intval($_GET['booking_id']);

// Check if booking belongs to user and is completed
$booking_query = "SELECT b.*, c.car_name, d.driver_id, d.driver_name 
                  FROM bookings b 
                  JOIN cars c ON b.car_id = c.car_id 
                  LEFT JOIN drivers d ON b.driver_id = d.driver_id 
                  WHERE b.booking_id = $booking_id AND b.user_id = $user_id";
$booking_result = $conn->query($booking_query);

if($booking_result->num_rows == 0) {
    header('Location: my_orders.php');
    exit();
}

$booking = $booking_result->fetch_assoc();

// Check if feedback already exists
$feedback_check = "SELECT * FROM feedback WHERE booking_id = $booking_id";
$feedback_result = $conn->query($feedback_check);

if($feedback_result->num_rows > 0) {
    header('Location: my_orders.php');
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $rating = intval($_POST['rating']);
    $comments = $db->escapeString($_POST['comments']);
    $driver_id = $booking['driver_id'] ? $booking['driver_id'] : 'NULL';
    
    // Insert feedback
    $feedback_query = "INSERT INTO feedback (booking_id, user_id, driver_id, rating, comments) 
                       VALUES ($booking_id, $user_id, $driver_id, $rating, '$comments')";
    
    if($conn->query($feedback_query)) {
        // Update driver rating
        if($booking['driver_id']) {
            $update_driver = "UPDATE drivers 
                             SET rating = (SELECT AVG(rating) FROM feedback WHERE driver_id = " . $booking['driver_id'] . ") 
                             WHERE driver_id = " . $booking['driver_id'];
            $conn->query($update_driver);
        }
        
        // Add loyalty points
        $points_query = "UPDATE users SET loyalty_points = loyalty_points + 10 WHERE user_id = $user_id";
        $conn->query($points_query);
        
        $success = "Thank you for your feedback! You earned 10 loyalty points.";
    } else {
        $error = "Failed to submit feedback. Please try again.";
    }
}

require_once '../includes/header.php';
?>

<div class="feedback-container">
    <div class="feedback-box">
        <h2>Submit Feedback</h2>
        
        <?php if($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
            <a href="my_orders.php" class="btn-back">Back to Orders</a>
        <?php else: ?>
        
        <div class="booking-summary">
            <h3>Booking Details</h3>
            <p><strong>Car:</strong> <?php echo $booking['car_name']; ?></p>
            <p><strong>Dates:</strong> <?php echo $booking['start_date']; ?> to <?php echo $booking['end_date']; ?></p>
            <?php if($booking['driver_name']): ?>
                <p><strong>Driver:</strong> <?php echo $booking['driver_name']; ?></p>
            <?php endif; ?>
        </div>
        
        <form method="POST" action="" class="feedback-form">
            <div class="rating-section">
                <label>Rate your experience *</label>
                <div class="star-rating">
                    <?php for($i = 5; $i >= 1; $i--): ?>
                    <input type="radio" name="rating" value="<?php echo $i; ?>" id="star<?php echo $i; ?>" required>
                    <label for="star<?php echo $i; ?>" class="star">★</label>
                    <?php endfor; ?>
                </div>
            </div>
            
            <div class="form-group">
                <label for="comments">Your Comments</label>
                <textarea name="comments" id="comments" rows="5" placeholder="Tell us about your experience..."></textarea>
            </div>
            
            <button type="submit" class="btn-submit">Submit Feedback</button>
            <a href="my_orders.php" class="btn-cancel">Cancel</a>
        </form>
        <?php endif; ?>
    </div>
</div>

<style>
.star-rating {
    display: flex;
    flex-direction: row-reverse;
    justify-content: flex-end;
    gap: 5px;
}

.star-rating input {
    display: none;
}

.star-rating .star {
    font-size: 30px;
    color: #ddd;
    cursor: pointer;
    transition: color 0.2s;
}

.star-rating input:checked ~ label,
.star-rating label:hover,
.star-rating label:hover ~ label {
    color: #ffd700;
}

.feedback-container {
    max-width: 600px;
    margin: 40px auto;
    padding: 0 20px;
}

.feedback-box {
    background: white;
    border-radius: 10px;
    padding: 30px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
}

.booking-summary {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 8px;
    margin: 20px 0;
}

.feedback-form {
    margin-top: 20px;
}

.btn-submit {
    background: #27ae60;
    color: white;
    border: none;
    padding: 12px 30px;
    border-radius: 5px;
    cursor: pointer;
    font-size: 1rem;
    margin-right: 10px;
}

.btn-cancel {
    background: #95a5a6;
    color: white;
    text-decoration: none;
    padding: 12px 30px;
    border-radius: 5px;
    display: inline-block;
}

.btn-back {
    display: inline-block;
    margin-top: 20px;
    background: #3498db;
    color: white;
    text-decoration: none;
    padding: 10px 20px;
    border-radius: 5px;
}
</style>

<?php require_once '../includes/footer.php'; ?>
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

// Handle pin/unpin
if(isset($_POST['toggle_pin'])) {
    $booking_id = intval($_POST['booking_id']);
    $pin_query = "UPDATE bookings SET is_pinned = NOT is_pinned WHERE booking_id = $booking_id AND user_id = $user_id";
    $conn->query($pin_query);
}

// Get user's bookings
$bookings_query = "SELECT b.*, c.car_name, c.image_url, d.driver_name 
                  FROM bookings b 
                  JOIN cars c ON b.car_id = c.car_id 
                  LEFT JOIN drivers d ON b.driver_id = d.driver_id 
                  WHERE b.user_id = $user_id 
                  ORDER BY b.is_pinned DESC, b.created_at DESC";
$bookings_result = $conn->query($bookings_query);

require_once '../includes/header.php';
?>

<div class="my-orders">
    <h1>My Orders</h1>
    
    <div class="orders-summary">
        <div class="summary-card">
            <h3>Total Bookings</h3>
            <p><?php echo $bookings_result->num_rows; ?></p>
        </div>
        <div class="summary-card">
            <h3>Loyalty Points</h3>
            <?php
            $points_query = "SELECT loyalty_points FROM users WHERE user_id = $user_id";
            $points_result = $conn->query($points_query);
            $points = $points_result->fetch_assoc();
            ?>
            <p><?php echo $points['loyalty_points']; ?></p>
        </div>
    </div>

    <div class="orders-list">
        <?php if($bookings_result->num_rows > 0): ?>
            <?php while($booking = $bookings_result->fetch_assoc()): ?>
                <div class="order-card <?php echo $booking['is_pinned'] ? 'pinned' : ''; ?>">
                    <div class="order-header">
                        <img src="<?php echo $booking['image_url']; ?>" alt="<?php echo $booking['car_name']; ?>">
                        <div class="order-info">
                            <h3><?php echo $booking['car_name']; ?></h3>
                            <p>Booking #<?php echo $booking['booking_id']; ?></p>
                            <p>Dates: <?php echo $booking['start_date']; ?> to <?php echo $booking['end_date']; ?></p>
                        </div>
                        <div class="order-status">
                            <span class="status-badge <?php echo $booking['status']; ?>">
                                <?php echo ucfirst($booking['status']); ?>
                            </span>
                        </div>
                    </div>
                    
                    <div class="order-details">
                        <p><strong>Type:</strong> <?php echo ucfirst($booking['booking_type']); ?> Booking</p>
                        <p><strong>Total Days:</strong> <?php echo $booking['total_days']; ?></p>
                        <p><strong>Total Amount:</strong> $<?php echo number_format($booking['total_amount'], 2); ?></p>
                        <?php if($booking['driver_name']): ?>
                            <p><strong>Driver:</strong> <?php echo $booking['driver_name']; ?></p>
                        <?php endif; ?>
                    </div>
                    
                    <div class="order-actions">
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="booking_id" value="<?php echo $booking['booking_id']; ?>">
                            <button type="submit" name="toggle_pin" class="btn-pin">
                                <?php echo $booking['is_pinned'] ? 'Unpin' : 'Pin'; ?>
                            </button>
                        </form>
                        
                        <?php if($booking['status'] == 'completed'): ?>
                            <?php
                            $feedback_check = "SELECT * FROM feedback WHERE booking_id = " . $booking['booking_id'];
                            $feedback_result = $conn->query($feedback_check);
                            if($feedback_result->num_rows == 0):
                            ?>
                            <a href="submit_feedback.php?booking_id=<?php echo $booking['booking_id']; ?>" class="btn-feedback">
                                Give Feedback
                            </a>
                            <?php endif; ?>
                        <?php endif; ?>
                        
                        <a href="rebook.php?booking_id=<?php echo $booking['booking_id']; ?>" class="btn-rebook">
                            Rebook
                        </a>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="no-orders">You haven't made any bookings yet.</p>
            <a href="../browse_cars.php" class="btn-browse">Browse Cars</a>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
<?php
require_once '../includes/auth.php';
$auth = new Auth();

if(!$auth->isLoggedIn() || !$auth->isAdmin()) {
    header('Location: ../login.php');
    exit();
}

$db = new Database();
$conn = $db->getConnection();

// Get statistics
$stats = array();

// Total revenue
$revenue_query = "SELECT SUM(total_amount) as total FROM bookings WHERE status = 'completed'";
$revenue_result = $conn->query($revenue_query);
$stats['total_revenue'] = $revenue_result->fetch_assoc()['total'] ?? 0;

// Total bookings
$bookings_query = "SELECT COUNT(*) as count FROM bookings";
$bookings_result = $conn->query($bookings_query);
$stats['total_bookings'] = $bookings_result->fetch_assoc()['count'];

// Most booked car
$popular_car_query = "SELECT c.car_name, COUNT(b.car_id) as bookings 
                      FROM bookings b 
                      JOIN cars c ON b.car_id = c.car_id 
                      GROUP BY b.car_id 
                      ORDER BY bookings DESC 
                      LIMIT 1";
$popular_car_result = $conn->query($popular_car_query);
$stats['popular_car'] = $popular_car_result->fetch_assoc();

// Top rated driver
$top_driver_query = "SELECT driver_name, rating FROM drivers ORDER BY rating DESC LIMIT 1";
$top_driver_result = $conn->query($top_driver_query);
$stats['top_driver'] = $top_driver_result->fetch_assoc();

require_once '../includes/header.php';
?>

<div class="admin-dashboard">
    <h1>Admin Dashboard</h1>
    
    <div class="stats-grid">
        <div class="stat-card">
            <h3>Total Revenue</h3>
            <p class="stat-value">$<?php echo number_format($stats['total_revenue'], 2); ?></p>
        </div>
        
        <div class="stat-card">
            <h3>Total Bookings</h3>
            <p class="stat-value"><?php echo $stats['total_bookings']; ?></p>
        </div>
        
        <div class="stat-card">
            <h3>Most Popular Car</h3>
            <p class="stat-value"><?php echo $stats['popular_car']['car_name'] ?? 'N/A'; ?></p>
        </div>
        
        <div class="stat-card">
            <h3>Top Driver</h3>
            <p class="stat-value"><?php echo $stats['top_driver']['driver_name'] ?? 'N/A'; ?></p>
            <p>Rating: <?php echo $stats['top_driver']['rating'] ?? 'N/A'; ?>/5</p>
        </div>
    </div>

    <div class="admin-actions">
        <h2>Quick Actions</h2>
        <div class="action-buttons">
            <a href="manage_cars.php" class="btn-action">Manage Cars</a>
            <a href="manage_bookings.php" class="btn-action">Manage Bookings</a>
            <a href="add_car.php" class="btn-action">Add New Car</a>
        </div>
    </div>

    <div class="recent-bookings">
        <h2>Recent Bookings</h2>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Booking ID</th>
                    <th>User</th>
                    <th>Car</th>
                    <th>Dates</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $recent_query = "SELECT b.*, u.username, c.car_name 
                                FROM bookings b 
                                JOIN users u ON b.user_id = u.user_id 
                                JOIN cars c ON b.car_id = c.car_id 
                                ORDER BY b.created_at DESC 
                                LIMIT 10";
                $recent_result = $conn->query($recent_query);
                
                while($booking = $recent_result->fetch_assoc()):
                ?>
                <tr>
                    <td>#<?php echo $booking['booking_id']; ?></td>
                    <td><?php echo $booking['username']; ?></td>
                    <td><?php echo $booking['car_name']; ?></td>
                    <td><?php echo $booking['start_date']; ?> to <?php echo $booking['end_date']; ?></td>
                    <td><span class="status-<?php echo $booking['status']; ?>"><?php echo $booking['status']; ?></span></td>
                    <td>
                        <a href="edit_booking.php?id=<?php echo $booking['booking_id']; ?>" class="btn-small">Edit</a>
                        <a href="assign_driver.php?id=<?php echo $booking['booking_id']; ?>" class="btn-small">Assign Driver</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
require_once '../includes/auth.php';  // Make sure this is includes, not incudes
// Rest of the file remains the same...
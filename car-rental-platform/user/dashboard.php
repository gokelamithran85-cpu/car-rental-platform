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

// Get user stats
$stats = array();

// Total bookings
$bookings_query = "SELECT COUNT(*) as count FROM bookings WHERE user_id = $user_id";
$bookings_result = $conn->query($bookings_query);
$stats['total_bookings'] = $bookings_result->fetch_assoc()['count'];

// Completed trips
$completed_query = "SELECT COUNT(*) as count FROM bookings WHERE user_id = $user_id AND status = 'completed'";
$completed_result = $conn->query($completed_query);
$stats['completed_trips'] = $completed_result->fetch_assoc()['count'];

// Loyalty points
$points_query = "SELECT loyalty_points FROM users WHERE user_id = $user_id";
$points_result = $conn->query($points_query);
$stats['loyalty_points'] = $points_result->fetch_assoc()['loyalty_points'];

// Get pinned favorites
$favorites_query = "SELECT b.*, c.car_name, c.image_url 
                   FROM bookings b 
                   JOIN cars c ON b.car_id = c.car_id 
                   WHERE b.user_id = $user_id AND b.is_pinned = 1 
                   ORDER BY b.created_at DESC 
                   LIMIT 5";
$favorites_result = $conn->query($favorites_query);

// Get recent bookings
$recent_query = "SELECT b.*, c.car_name, c.image_url 
                FROM bookings b 
                JOIN cars c ON b.car_id = c.car_id 
                WHERE b.user_id = $user_id 
                ORDER BY b.created_at DESC 
                LIMIT 5";
$recent_result = $conn->query($recent_query);

require_once '../includes/header.php';
?>

<div class="user-dashboard">
    <div class="dashboard-header">
        <h1>Welcome, <?php echo $_SESSION['username']; ?>!</h1>
        <p>Manage your rentals and bookings</p>
    </div>
    
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">📊</div>
            <div class="stat-details">
                <h3>Total Bookings</h3>
                <p class="stat-value"><?php echo $stats['total_bookings']; ?></p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">✅</div>
            <div class="stat-details">
                <h3>Completed Trips</h3>
                <p class="stat-value"><?php echo $stats['completed_trips']; ?></p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">⭐</div>
            <div class="stat-details">
                <h3>Loyalty Points</h3>
                <p class="stat-value"><?php echo $stats['loyalty_points']; ?></p>
            </div>
        </div>
    </div>
    
    <div class="dashboard-sections">
        <div class="section">
            <div class="section-header">
                <h2>Pinned Favorites</h2>
                <a href="my_orders.php" class="view-all">View All</a>
            </div>
            
            <?php if($favorites_result->num_rows > 0): ?>
            <div class="favorites-list">
                <?php while($fav = $favorites_result->fetch_assoc()): ?>
                <div class="favorite-item">
                    <img src="<?php echo $fav['image_url']; ?>" alt="<?php echo $fav['car_name']; ?>">
                    <div class="favorite-info">
                        <h4><?php echo $fav['car_name']; ?></h4>
                        <p>Booking #<?php echo $fav['booking_id']; ?></p>
                    </div>
                    <a href="rebook.php?booking_id=<?php echo $fav['booking_id']; ?>" class="btn-small">Rebook</a>
                </div>
                <?php endwhile; ?>
            </div>
            <?php else: ?>
            <p class="no-items">No pinned favorites yet. Pin your favorite bookings!</p>
            <?php endif; ?>
        </div>
        
        <div class="section">
            <div class="section-header">
                <h2>Recent Bookings</h2>
                <a href="my_orders.php" class="view-all">View All</a>
            </div>
            
            <?php if($recent_result->num_rows > 0): ?>
            <div class="recent-list">
                <?php while($recent = $recent_result->fetch_assoc()): ?>
                <div class="recent-item">
                    <div class="recent-header">
                        <h4><?php echo $recent['car_name']; ?></h4>
                        <span class="status-badge <?php echo $recent['status']; ?>">
                            <?php echo ucfirst($recent['status']); ?>
                        </span>
                    </div>
                    <p><?php echo $recent['start_date']; ?> to <?php echo $recent['end_date']; ?></p>
                </div>
                <?php endwhile; ?>
            </div>
            <?php else: ?>
            <p class="no-items">No bookings yet. <a href="../browse_cars.php">Browse cars</a></p>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="quick-actions">
        <h2>Quick Actions</h2>
        <div class="action-buttons">
            <a href="../browse_cars.php" class="action-card">
                <div class="action-icon">🚗</div>
                <h3>Browse Cars</h3>
                <p>Find your next rental</p>
            </a>
            
            <a href="my_orders.php" class="action-card">
                <div class="action-icon">📋</div>
                <h3>My Orders</h3>
                <p>View your bookings</p>
            </a>
            
            <a href="profile.php" class="action-card">
                <div class="action-icon">👤</div>
                <h3>Profile</h3>
                <p>Update your information</p>
            </a>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
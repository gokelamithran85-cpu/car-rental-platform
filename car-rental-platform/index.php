<?php
require_once 'includes/header.php';  // Fixed: changed from 'incudes' to 'includes'
require_once 'includes/db_connection.php';  // Fixed: changed from 'incudes' to 'includes'

$db = new Database();
$conn = $db->getConnection();

// Get featured cars
$featured_query = "SELECT * FROM cars WHERE is_available = 1 LIMIT 6";
$featured_result = $conn->query($featured_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CarGo - Car Rental Platform</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="hero-section">
        <div class="hero-content">
            <h1>Welcome to CarGo Rental System</h1>
            <p>Your trusted partner for car rentals</p>
            <?php if(!isset($_SESSION['logged_in'])): ?>
                <a href="register.php" class="btn btn-primary">Get Started</a>
                <a href="login.php" class="btn btn-secondary">Login</a>
            <?php else: ?>
                <a href="browse_cars.php" class="btn btn-primary">Browse Cars</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="features-section">
        <h2>Why Choose CarGo?</h2>
        <div class="features-grid">
            <div class="feature-card">
                <h3>Wide Selection</h3>
                <p>Choose from our diverse fleet of vehicles</p>
            </div>
            <div class="feature-card">
                <h3>Flexible Booking</h3>
                <p>Single day or bulk booking options available</p>
            </div>
            <div class="feature-card">
                <h3>Professional Drivers</h3>
                <p>Experienced and rated drivers</p>
            </div>
            <div class="feature-card">
                <h3>Loyalty Points</h3>
                <p>Earn points with every booking</p>
            </div>
        </div>
    </div>

    <div class="featured-cars">
        <h2>Featured Vehicles</h2>
        <div class="cars-grid">
            <?php if($featured_result->num_rows > 0): ?>
                <?php while($car = $featured_result->fetch_assoc()): ?>
                    <div class="car-card">
                        <img src="<?php echo $car['image_url']; ?>" alt="<?php echo $car['car_name']; ?>">
                        <h3><?php echo $car['car_name']; ?></h3>
                        <p><?php echo $car['brand']; ?> <?php echo $car['model']; ?></p>
                        <p class="price">$<?php echo $car['price_per_day']; ?>/day</p>
                        <a href="car_details.php?id=<?php echo $car['car_id']; ?>" class="btn-view">View Details</a>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="no-cars">No cars available at the moment.</p>
            <?php endif; ?>
        </div>
    </div>

    <?php require_once 'includes/footer.php'; ?>
</body>
</html>
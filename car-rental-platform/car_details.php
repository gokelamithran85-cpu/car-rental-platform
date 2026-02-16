    <?php
require_once 'includes/header.php';
require_once 'includes/db_connection.php';

if(!isset($_GET['id'])) {
    header('Location: browse_cars.php');
    exit();
}

$db = new Database();
$conn = $db->getConnection();
$car_id = intval($_GET['id']);

// Get car details
$car_query = "SELECT * FROM cars WHERE car_id = $car_id";
$car_result = $conn->query($car_query);

if($car_result->num_rows == 0) {
    header('Location: browse_cars.php');
    exit();
}

$car = $car_result->fetch_assoc();

// Get available drivers
$drivers_query = "SELECT * FROM drivers WHERE is_available = 1";
$drivers_result = $conn->query($drivers_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $car['car_name']; ?> - CarGo Rental</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="car-details-container">
        <div class="car-details-grid">
            <div class="car-image-section">
                <img src="<?php echo $car['image_url']; ?>" alt="<?php echo $car['car_name']; ?>" class="car-main-image">
            </div>
            
            <div class="car-info-section">
                <h1><?php echo $car['car_name']; ?></h1>
                <p class="car-brand"><?php echo $car['brand']; ?> - <?php echo $car['model']; ?> (<?php echo $car['year']; ?>)</p>
                
                <div class="car-pricing">
                    <div class="price-card <?php echo $car['category'] == 'single' ? 'active' : ''; ?>">
                        <h3>Single Day Rental</h3>
                        <p class="price">$<?php echo number_format($car['price_per_day'], 2); ?>/day</p>
                    </div>
                    
                    <?php if($car['category'] == 'bulk'): ?>
                    <div class="price-card bulk">
                        <h3>Bulk Booking</h3>
                        <p class="price">$<?php echo number_format($car['price_per_bulk'], 2); ?>/day</p>
                        <p class="min-days">Minimum <?php echo $car['min_bulk_days']; ?> days</p>
                    </div>
                    <?php endif; ?>
                </div>
                
                <div class="car-description">
                    <h3>Description</h3>
                    <p><?php echo $car['description']; ?></p>
                </div>
                
                <?php if(isset($_SESSION['logged_in'])): ?>
                <div class="booking-section">
                    <h3>Book This Car</h3>
                    <form action="user/book_car.php" method="POST" id="bookingForm">
                        <input type="hidden" name="car_id" value="<?php echo $car['car_id']; ?>">
                        
                        <div class="form-group">
                            <label for="booking_type">Booking Type</label>
                            <select name="booking_type" id="booking_type" required>
                                <option value="single">Single Day Rental</option>
                                <?php if($car['category'] == 'bulk'): ?>
                                <option value="bulk">Bulk Booking</option>
                                <?php endif; ?>
                            </select>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="start_date">Start Date</label>
                                <input type="date" name="start_date" id="start_date" 
                                       min="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="end_date">End Date</label>
                                <input type="date" name="end_date" id="end_date" 
                                       min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>" required>
                            </div>
                        </div>
                        
                        <div class="form-group bulk-days-field" style="display: none;">
                            <label for="bulk_days">Number of Days (Min: <?php echo $car['min_bulk_days']; ?>)</label>
                            <input type="number" name="bulk_days" id="bulk_days" 
                                   min="<?php echo $car['min_bulk_days']; ?>" value="<?php echo $car['min_bulk_days']; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="driver_id">Select Driver (Optional)</label>
                            <select name="driver_id" id="driver_id">
                                <option value="">No Driver Needed</option>
                                <?php while($driver = $drivers_result->fetch_assoc()): ?>
                                <option value="<?php echo $driver['driver_id']; ?>">
                                    <?php echo $driver['driver_name']; ?> (Rating: <?php echo $driver['rating']; ?>/5)
                                </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        
                        <div class="price-calculation">
                            <h4>Price Summary</h4>
                            <p>Days: <span id="totalDays">0</span></p>
                            <p>Rate per day: $<span id="ratePerDay"><?php echo $car['price_per_day']; ?></span></p>
                            <p class="total-price">Total: $<span id="totalPrice">0.00</span></p>
                        </div>
                        
                        <button type="submit" class="btn-book">Proceed to Booking</button>
                    </form>
                </div>
                <?php else: ?>
                <div class="login-prompt">
                    <p>Please <a href="login.php">login</a> to book this car</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const bookingType = document.getElementById('booking_type');
        const startDate = document.getElementById('start_date');
        const endDate = document.getElementById('end_date');
        const bulkDaysField = document.querySelector('.bulk-days-field');
        const bulkDays = document.getElementById('bulk_days');
        const totalDaysSpan = document.getElementById('totalDays');
        const totalPriceSpan = document.getElementById('totalPrice');
        const ratePerDaySpan = document.getElementById('ratePerDay');
        
        const baseRate = <?php echo $car['price_per_day']; ?>;
        const bulkRate = <?php echo $car['price_per_bulk'] ?? $car['price_per_day']; ?>;
        const minBulkDays = <?php echo $car['min_bulk_days']; ?>;
        
        function calculatePrice() {
            let days = 0;
            let rate = baseRate;
            
            if(bookingType.value === 'bulk') {
                rate = bulkRate;
                if(bulkDays.value) {
                    days = parseInt(bulkDays.value);
                }
            } else {
                if(startDate.value && endDate.value) {
                    const start = new Date(startDate.value);
                    const end = new Date(endDate.value);
                    const diffTime = Math.abs(end - start);
                    days = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
                }
            }
            
            totalDaysSpan.textContent = days;
            const total = days * rate;
            totalPriceSpan.textContent = total.toFixed(2);
        }
        
        bookingType.addEventListener('change', function() {
            if(this.value === 'bulk') {
                bulkDaysField.style.display = 'block';
                startDate.disabled = true;
                endDate.disabled = true;
                ratePerDaySpan.textContent = bulkRate;
                calculatePrice();
            } else {
                bulkDaysField.style.display = 'none';
                startDate.disabled = false;
                endDate.disabled = false;
                ratePerDaySpan.textContent = baseRate;
                calculatePrice();
            }
        });
        
        startDate.addEventListener('change', function() {
            endDate.min = this.value;
            calculatePrice();
        });
        
        endDate.addEventListener('change', calculatePrice);
        bulkDays.addEventListener('input', calculatePrice);
    });
    </script>
    
    <?php require_once 'includes/footer.php'; ?>
</body>
</html>
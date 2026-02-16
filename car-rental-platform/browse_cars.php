<?php
require_once 'includes/header.php';  // Changed from incudes to includes
require_once 'includes/db_connection.php';  // Changed from incudes to includes

$db = new Database();
$conn = $db->getConnection();

// Build query with filters
$query = "SELECT * FROM cars WHERE is_available = 1";
$params = array();

if(isset($_GET['search'])) {
    $search = $db->escapeString($_GET['search']);
    $query .= " AND (car_name LIKE '%$search%' OR brand LIKE '%$search%')";
}

if(isset($_GET['min_price']) && isset($_GET['max_price'])) {
    $min = floatval($_GET['min_price']);
    $max = floatval($_GET['max_price']);
    $query .= " AND price_per_day BETWEEN $min AND $max";
}

if(isset($_GET['category'])) {
    $category = $db->escapeString($_GET['category']);
    $query .= " AND category = '$category'";
}

$result = $conn->query($query);
?>

<div class="browse-container">
    <div class="filters-sidebar">
        <h3>Filter Cars</h3>
        <form method="GET" action="">
            <div class="filter-group">
                <label>Search:</label>
                <input type="text" name="search" placeholder="Car name or brand" value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
            </div>
            
            <div class="filter-group">
                <label>Price Range ($):</label>
                <div class="price-inputs">
                    <input type="number" name="min_price" placeholder="Min" min="0" step="0.01" value="<?php echo isset($_GET['min_price']) ? htmlspecialchars($_GET['min_price']) : ''; ?>">
                    <span>to</span>
                    <input type="number" name="max_price" placeholder="Max" min="0" step="0.01" value="<?php echo isset($_GET['max_price']) ? htmlspecialchars($_GET['max_price']) : ''; ?>">
                </div>
            </div>
            
            <div class="filter-group">
                <label>Category:</label>
                <select name="category">
                    <option value="">All</option>
                    <option value="single" <?php echo (isset($_GET['category']) && $_GET['category'] == 'single') ? 'selected' : ''; ?>>Single Car</option>
                    <option value="bulk" <?php echo (isset($_GET['category']) && $_GET['category'] == 'bulk') ? 'selected' : ''; ?>>Bulk Booking</option>
                </select>
            </div>
            
            <button type="submit" class="btn-filter">Apply Filters</button>
            <a href="browse_cars.php" class="btn-reset">Reset</a>
        </form>
    </div>

    <div class="cars-listing">
        <h2>Available Cars</h2>
        <?php if(isset($_GET['search']) || isset($_GET['min_price']) || isset($_GET['category'])): ?>
            <p class="filter-summary">
                Showing filtered results. 
                <a href="browse_cars.php">Clear all filters</a>
            </p>
        <?php endif; ?>
        
        <div class="cars-grid">
            <?php if($result && $result->num_rows > 0): ?>
                <?php while($car = $result->fetch_assoc()): ?>
                    <div class="car-card">
                        <img src="<?php echo $car['image_url']; ?>" alt="<?php echo $car['car_name']; ?>">
                        <h3><?php echo $car['car_name']; ?></h3>
                        <p>Brand: <?php echo $car['brand']; ?> <?php echo $car['model']; ?></p>
                        <p>Year: <?php echo $car['year']; ?></p>
                        <p class="price">$<?php echo number_format($car['price_per_day'], 2); ?>/day</p>
                        <?php if($car['category'] == 'bulk'): ?>
                            <p class="bulk-info">Bulk: $<?php echo number_format($car['price_per_bulk'], 2); ?>/day (Min. <?php echo $car['min_bulk_days']; ?> days)</p>
                        <?php endif; ?>
                        <a href="car_details.php?id=<?php echo $car['car_id']; ?>" class="btn-view">View Details</a>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="no-results">No cars found matching your criteria.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
.price-inputs {
    display: flex;
    align-items: center;
    gap: 5px;
}

.price-inputs input {
    width: 80px;
    padding: 5px;
}

.btn-reset {
    display: inline-block;
    margin-top: 10px;
    color: #7f8c8d;
    text-decoration: none;
    font-size: 0.9rem;
}

.btn-reset:hover {
    color: #e74c3c;
}

.filter-summary {
    background: #f8f9fa;
    padding: 10px 15px;
    border-radius: 5px;
    margin-bottom: 20px;
}

.filter-summary a {
    color: #3498db;
    text-decoration: none;
}

.filter-summary a:hover {
    text-decoration: underline;
}

.no-results {
    text-align: center;
    padding: 50px;
    color: #7f8c8d;
    font-size: 1.1rem;
}
</style>

<?php require_once 'includes/footer.php'; ?>
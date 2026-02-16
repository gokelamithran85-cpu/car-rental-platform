<?php
require_once '../includes/auth.php';
$auth = new Auth();

if(!$auth->isLoggedIn() || !$auth->isAdmin()) {
    header('Location: ../login.php');
    exit();
}

$db = new Database();
$conn = $db->getConnection();

// Update booking status
if(isset($_POST['update_status'])) {
    $booking_id = intval($_POST['booking_id']);
    $status = $db->escapeString($_POST['status']);
    
    $update_query = "UPDATE bookings SET status = '$status' WHERE booking_id = $booking_id";
    if($conn->query($update_query)) {
        $_SESSION['success'] = "Booking status updated!";
    }
    header('Location: manage_bookings.php');
    exit();
}

// Assign driver
if(isset($_POST['assign_driver'])) {
    $booking_id = intval($_POST['booking_id']);
    $driver_id = intval($_POST['driver_id']);
    
    $update_query = "UPDATE bookings SET driver_id = $driver_id WHERE booking_id = $booking_id";
    if($conn->query($update_query)) {
        $_SESSION['success'] = "Driver assigned successfully!";
    }
    header('Location: manage_bookings.php');
    exit();
}

// Get filter parameters
$status_filter = isset($_GET['status']) ? $db->escapeString($_GET['status']) : '';
$date_from = isset($_GET['date_from']) ? $db->escapeString($_GET['date_from']) : '';
$date_to = isset($_GET['date_to']) ? $db->escapeString($_GET['date_to']) : '';

// Build query
$query = "SELECT b.*, u.username, u.full_name, c.car_name, d.driver_name 
          FROM bookings b 
          JOIN users u ON b.user_id = u.user_id 
          JOIN cars c ON b.car_id = c.car_id 
          LEFT JOIN drivers d ON b.driver_id = d.driver_id 
          WHERE 1=1";

if($status_filter) {
    $query .= " AND b.status = '$status_filter'";
}
if($date_from) {
    $query .= " AND b.start_date >= '$date_from'";
}
if($date_to) {
    $query .= " AND b.end_date <= '$date_to'";
}

$query .= " ORDER BY b.created_at DESC";
$bookings_result = $conn->query($query);

// Get available drivers for dropdown
$drivers_query = "SELECT * FROM drivers WHERE is_available = 1";
$drivers_result = $conn->query($drivers_query);

require_once '../includes/header.php';
?>

<div class="admin-container">
    <h1>Manage Bookings</h1>
    
    <?php if(isset($_SESSION['success'])): ?>
        <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>
    
    <!-- Filters -->
    <div class="filters-card">
        <h3>Filter Bookings</h3>
        <form method="GET" action="" class="filters-form">
            <div class="filter-group">
                <label for="status">Status</label>
                <select name="status" id="status">
                    <option value="">All Status</option>
                    <option value="pending" <?php echo $status_filter == 'pending' ? 'selected' : ''; ?>>Pending</option>
                    <option value="confirmed" <?php echo $status_filter == 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                    <option value="completed" <?php echo $status_filter == 'completed' ? 'selected' : ''; ?>>Completed</option>
                    <option value="cancelled" <?php echo $status_filter == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                </select>
            </div>
            
            <div class="filter-group">
                <label for="date_from">From Date</label>
                <input type="date" name="date_from" id="date_from" value="<?php echo $date_from; ?>">
            </div>
            
            <div class="filter-group">
                <label for="date_to">To Date</label>
                <input type="date" name="date_to" id="date_to" value="<?php echo $date_to; ?>">
            </div>
            
            <div class="filter-actions">
                <button type="submit" class="btn-filter">Apply Filters</button>
                <a href="manage_bookings.php" class="btn-reset">Reset</a>
            </div>
        </form>
    </div>
    
    <!-- Bookings Table -->
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Booking ID</th>
                    <th>Customer</th>
                    <th>Car</th>
                    <th>Dates</th>
                    <th>Total</th>
                    <th>Driver</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if($bookings_result->num_rows > 0): ?>
                    <?php while($booking = $bookings_result->fetch_assoc()): ?>
                    <tr>
                        <td>#<?php echo $booking['booking_id']; ?></td>
                        <td>
                            <strong><?php echo $booking['full_name']; ?></strong><br>
                            <small><?php echo $booking['username']; ?></small>
                        </td>
                        <td><?php echo $booking['car_name']; ?></td>
                        <td>
                            <?php echo $booking['start_date']; ?> to<br>
                            <?php echo $booking['end_date']; ?>
                        </td>
                        <td>$<?php echo number_format($booking['total_amount'], 2); ?></td>
                        <td>
                            <?php if($booking['driver_name']): ?>
                                <?php echo $booking['driver_name']; ?>
                            <?php else: ?>
                                <span class="no-driver">No driver</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="status-badge <?php echo $booking['status']; ?>">
                                <?php echo ucfirst($booking['status']); ?>
                            </span>
                        </td>
                        <td>
                            <button class="btn-small btn-status" onclick="showStatusModal(<?php echo $booking['booking_id']; ?>, '<?php echo $booking['status']; ?>')">
                                Update Status
                            </button>
                            
                            <?php if(!$booking['driver_id']): ?>
                            <button class="btn-small btn-driver" onclick="showDriverModal(<?php echo $booking['booking_id']; ?>)">
                                Assign Driver
                            </button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="text-center">No bookings found</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Status Update Modal -->
<div id="statusModal" class="modal">
    <div class="modal-content">
        <h3>Update Booking Status</h3>
        <form method="POST" action="">
            <input type="hidden" name="booking_id" id="modal_booking_id">
            <div class="form-group">
                <label for="status">Select Status</label>
                <select name="status" id="modal_status" required>
                    <option value="pending">Pending</option>
                    <option value="confirmed">Confirmed</option>
                    <option value="completed">Completed</option>
                    <option value="cancelled">Cancelled</option>
                </select>
            </div>
            <div class="modal-actions">
                <button type="submit" name="update_status" class="btn-submit">Update</button>
                <button type="button" class="btn-cancel" onclick="closeModals()">Cancel</button>
            </div>
        </form>
    </div>
</div>

<!-- Driver Assignment Modal -->
<div id="driverModal" class="modal">
    <div class="modal-content">
        <h3>Assign Driver</h3>
        <form method="POST" action="">
            <input type="hidden" name="booking_id" id="driver_booking_id">
            <div class="form-group">
                <label for="driver_id">Select Driver</label>
                <select name="driver_id" id="driver_id" required>
                    <option value="">Choose a driver</option>
                    <?php 
                    $drivers_result->data_seek(0);
                    while($driver = $drivers_result->fetch_assoc()): 
                    ?>
                    <option value="<?php echo $driver['driver_id']; ?>">
                        <?php echo $driver['driver_name']; ?> (Rating: <?php echo $driver['rating']; ?>/5)
                    </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="modal-actions">
                <button type="submit" name="assign_driver" class="btn-submit">Assign</button>
                <button type="button" class="btn-cancel" onclick="closeModals()">Cancel</button>
            </div>
        </form>
    </div>
</div>

<style>
.filters-card {
    background: white;
    border-radius: 10px;
    padding: 20px;
    margin-bottom: 30px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.filters-form {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    align-items: end;
}

.filter-actions {
    display: flex;
    gap: 10px;
}

.btn-filter {
    background: #3498db;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 5px;
    cursor: pointer;
}

.btn-reset {
    background: #95a5a6;
    color: white;
    text-decoration: none;
    padding: 10px 20px;
    border-radius: 5px;
    display: inline-block;
}

.btn-status {
    background: #f39c12;
    color: white;
    border: none;
    margin-right: 5px;
}

.btn-driver {
    background: #27ae60;
    color: white;
    border: none;
}

.no-driver {
    color: #e74c3c;
    font-style: italic;
}

.modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    z-index: 1000;
}

.modal-content {
    background: white;
    width: 400px;
    margin: 100px auto;
    padding: 30px;
    border-radius: 10px;
    position: relative;
}

.modal-actions {
    display: flex;
    gap: 10px;
    margin-top: 20px;
}

.btn-submit {
    background: #27ae60;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 5px;
    cursor: pointer;
}

.btn-cancel {
    background: #95a5a6;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 5px;
    cursor: pointer;
}

.text-center {
    text-align: center;
    padding: 30px;
}
</style>

<script>
function showStatusModal(bookingId, currentStatus) {
    document.getElementById('modal_booking_id').value = bookingId;
    document.getElementById('modal_status').value = currentStatus;
    document.getElementById('statusModal').style.display = 'block';
}

function showDriverModal(bookingId) {
    document.getElementById('driver_booking_id').value = bookingId;
    document.getElementById('driverModal').style.display = 'block';
}

function closeModals() {
    document.getElementById('statusModal').style.display = 'none';
    document.getElementById('driverModal').style.display = 'none';
}

window.onclick = function(event) {
    if(event.target.classList.contains('modal')) {
        closeModals();
    }
}
</script>

<?php require_once '../includes/footer.php'; ?>
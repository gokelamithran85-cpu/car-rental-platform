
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

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Get current password hash
    $user_query = "SELECT password FROM users WHERE user_id = $user_id";
    $user_result = $conn->query($user_query);
    $user = $user_result->fetch_assoc();
    
    if(!password_verify($current_password, $user['password'])) {
        $error = "Current password is incorrect";
    } elseif($new_password !== $confirm_password) {
        $error = "New passwords do not match";
    } elseif(strlen($new_password) < 6) {
        $error = "New password must be at least 6 characters";
    } else {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $update_query = "UPDATE users SET password = '$hashed_password' WHERE user_id = $user_id";
        
        if($conn->query($update_query)) {
            $success = "Password changed successfully!";
        } else {
            $error = "Failed to change password.";
        }
    }
}

require_once '../includes/header.php';
?>

<div class="password-container">
    <div class="password-box">
        <h2>Change Password</h2>
        
        <?php if($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
            <a href="profile.php" class="btn-back">Back to Profile</a>
        <?php else: ?>
        
        <form method="POST" action="" class="password-form">
            <div class="form-group">
                <label for="current_password">Current Password</label>
                <input type="password" id="current_password" name="current_password" required>
            </div>
            
            <div class="form-group">
                <label for="new_password">New Password</label>
                <input type="password" id="new_password" name="new_password" required>
                <small>Minimum 6 characters</small>
            </div>
            
            <div class="form-group">
                <label for="confirm_password">Confirm New Password</label>
                <input type="password" id="confirm_password" name="confirm_password" required>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn-submit">Change Password</button>
                <a href="profile.php" class="btn-cancel">Cancel</a>
            </div>
        </form>
        <?php endif; ?>
    </div>
</div>

<style>
.password-container {
    max-width: 500px;
    margin: 60px auto;
    padding: 0 20px;
}

.password-box {
    background: white;
    border-radius: 10px;
    padding: 30px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
}

.password-box h2 {
    margin-bottom: 30px;
    color: #2c3e50;
    text-align: center;
}

.password-form .form-group {
    margin-bottom: 20px;
}

.password-form label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
    color: #34495e;
}

.password-form input {
    width: 100%;
    padding: 10px;
    border: 1px solid #bdc3c7;
    border-radius: 5px;
    font-size: 1rem;
}

.password-form input:focus {
    outline: none;
    border-color: #3498db;
    box-shadow: 0 0 0 3px rgba(52,152,219,0.1);
}

.password-form small {
    color: #7f8c8d;
    font-size: 0.85rem;
}

.form-actions {
    display: flex;
    gap: 10px;
    margin-top: 30px;
}

.btn-submit {
    background: #3498db;
    color: white;
    border: none;
    padding: 12px 30px;
    border-radius: 5px;
    cursor: pointer;
    font-size: 1rem;
    flex: 1;
}

.btn-submit:hover {
    background: #2980b9;
}

.btn-cancel {
    background: #95a5a6;
    color: white;
    text-decoration: none;
    padding: 12px 30px;
    border-radius: 5px;
    display: inline-block;
    text-align: center;
    flex: 1;
}

.btn-back {
    display: inline-block;
    margin-top: 20px;
    background: #3498db;
    color: white;
    text-decoration: none;
    padding: 10px 20px;
    border-radius: 5px;
    text-align: center;
    width: 100%;
}

.alert {
    padding: 15px;
    border-radius: 5px;
    margin-bottom: 20px;
}

.alert-success {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.alert-error {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}
</style>

<?php require_once '../includes/footer.php'; ?>
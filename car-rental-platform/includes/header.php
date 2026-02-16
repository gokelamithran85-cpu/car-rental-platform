<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CarGo Rental System</title>
    <link rel="stylesheet" href="<?php echo isset($base_path) ? $base_path : ''; ?>assets/css/style.css">
</head>
<body>
    <header>
        <nav>
            <a href="<?php echo isset($base_path) ? $base_path : ''; ?>index.php" class="logo">CarGo</a>
            <ul class="nav-links">
                <li><a href="<?php echo isset($base_path) ? $base_path : ''; ?>index.php">Home</a></li>
                <li><a href="<?php echo isset($base_path) ? $base_path : ''; ?>browse_cars.php">Browse Cars</a></li>
                <?php if(isset($_SESSION['logged_in']) && $_SESSION['logged_in']): ?>
                    <?php if($_SESSION['role'] == 'admin'): ?>
                        <li><a href="<?php echo isset($base_path) ? $base_path : ''; ?>admin/dashboard.php">Admin Dashboard</a></li>
                    <?php else: ?>
                        <li><a href="<?php echo isset($base_path) ? $base_path : ''; ?>user/dashboard.php">Dashboard</a></li>
                        <li><a href="<?php echo isset($base_path) ? $base_path : ''; ?>user/my_orders.php">My Orders</a></li>
                    <?php endif; ?>
                    <li class="user-menu">
                        <span>Welcome, <?php echo $_SESSION['full_name'] ?? $_SESSION['username']; ?></span>
                        <a href="<?php echo isset($base_path) ? $base_path : ''; ?>logout.php" class="btn-logout">Logout</a>
                    </li>
                <?php else: ?>
                    <li><a href="<?php echo isset($base_path) ? $base_path : ''; ?>login.php">Login</a></li>
                    <li><a href="<?php echo isset($base_path) ? $base_path : ''; ?>register.php">Register</a></li>
                <?php endif; ?>
            </ul>
            <button class="mobile-menu-btn">☰</button>
        </nav>
    </header>
    <main>
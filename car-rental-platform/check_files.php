<?php
// check_files.php - Run this to check for incorrect includes

function checkFile($filepath) {
    if(file_exists($filepath)) {
        $content = file_get_contents($filepath);
        if(strpos($content, 'includes/') !== false || strpos($content, 'includes\\') !== false) {
            echo "❌ Found 'incudes' in: $filepath\n";
            return false;
        }
        echo "✅ OK: $filepath\n";
        return true;
    } else {
        echo "⚠️ Missing: $filepath\n";
        return false;
    }
}

echo "Checking all PHP files for 'incudes' typo...\n\n";

$files = [
    'index.php',
    'browse_cars.php',
    'car_details.php',
    'register.php',
    'login.php',
    'logout.php',
    'admin/dashboard.php',
    'admin/manage_cars.php',
    'admin/add_car.php',
    'admin/edit_car.php',
    'admin/delete_car.php',
    'admin/manage_bookings.php',
    'user/dashboard.php',
    'user/my_orders.php',
    'user/book_car.php',
    'user/rebook.php',
    'user/submit_feedback.php',
    'user/profile.php',
    'user/change_password.php',
    'includes/header.php',
    'includes/footer.php',
    'includes/config.php',
    'includes/db_connection.php',
    'includes/auth.php'
];

$all_good = true;
foreach($files as $file) {
    if(!checkFile($file)) {
        $all_good = false;
    }
}

if($all_good) {
    echo "\n✅ All files are correct! The typo has been fixed.\n";
} else {
    echo "\n⚠️ Some files still have issues. Please fix them manually.\n";
}
?>
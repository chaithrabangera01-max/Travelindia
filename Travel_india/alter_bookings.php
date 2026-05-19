<?php
require 'config/db.php';

// Check if total_price column exists
$check_query = "SHOW COLUMNS FROM bookings LIKE 'total_price'";
$check_result = mysqli_query($conn, $check_query);

if (mysqli_num_rows($check_result) == 0) {
    // Columns don't exist, let's add them
    $sql = "ALTER TABLE bookings 
            ADD COLUMN total_price DECIMAL(10, 2) DEFAULT 0.00,
            ADD COLUMN payment_status ENUM('Pending', 'Paid', 'Failed') DEFAULT 'Pending',
            ADD COLUMN payment_method VARCHAR(50) DEFAULT NULL,
            ADD COLUMN transaction_id VARCHAR(100) DEFAULT NULL";
    
    if (mysqli_query($conn, $sql)) {
        echo "Database columns added successfully!";
    } else {
        echo "Error altering table: " . mysqli_error($conn);
    }
} else {
    echo "Columns already exist in the database!";
}
?>

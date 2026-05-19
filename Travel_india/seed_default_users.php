<?php
require 'config/db.php';

// 1. Ensure Admin exists
$admin_email = 'admin@travelindia.com';
$admin_check = mysqli_query($conn, "SELECT id FROM users WHERE email = '$admin_email'");

$admin_hash = password_hash('Admin@123', PASSWORD_DEFAULT);
if (mysqli_num_rows($admin_check) > 0) {
    // Update password to ensure it matches 'Admin@123'
    mysqli_query($conn, "UPDATE users SET password = '$admin_hash', role = 'admin' WHERE email = '$admin_email'");
} else {
    // Insert Admin
    mysqli_query($conn, "INSERT INTO users (full_name, email, password, role) VALUES ('System Admin', '$admin_email', '$admin_hash', 'admin')");
}

// 2. Ensure Customer exists
$customer_email = 'customer@travelindia.com';
$customer_check = mysqli_query($conn, "SELECT id FROM users WHERE email = '$customer_email'");

$customer_hash = password_hash('Customer@123', PASSWORD_DEFAULT);
if (mysqli_num_rows($customer_check) > 0) {
    // Update password to ensure it matches 'Customer@123'
    mysqli_query($conn, "UPDATE users SET password = '$customer_hash', role = 'user' WHERE email = '$customer_email'");
} else {
    // Insert Customer
    mysqli_query($conn, "INSERT INTO users (full_name, email, password, role, phone, address) VALUES ('Rahul Sharma', '$customer_email', '$customer_hash', 'user', '9876543210', '123, Park Street, Kolkata, India')");
}

echo "Database Seeded Successfully! Admin and Customer accounts are active and ready.";
?>

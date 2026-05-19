<?php
require_once 'config/db.php';

$email = 'admin@travelindia.com';
$password = 'Admin@123';
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Check if admin exists
$check = mysqli_query($conn, "SELECT id FROM users WHERE email = '$email'");

if (mysqli_num_rows($check) > 0) {
    // Update existing admin
    $sql = "UPDATE users SET password = '$hashed_password', role = 'admin' WHERE email = '$email'";
    $action = "updated";
} else {
    // Insert new admin
    $sql = "INSERT INTO users (full_name, email, password, role) VALUES ('System Admin', '$email', '$hashed_password', 'admin')";
    $action = "created";
}

if (mysqli_query($conn, $sql)) {
    echo "<div style='font-family: sans-serif; padding: 20px; background: #e8f5e9; color: #2e7d32; border-radius: 8px; margin: 20px; border: 1px solid #c8e6c9;'>
            <h3 style='margin-top:0;'>Success!</h3>
            <p>Admin account has been $action with your requested password.</p>
            <p><strong>Email:</strong> $email</p>
            <p><strong>Password:</strong> $password</p>
            <hr style='border: 0; border-top: 1px solid #c8e6c9; margin: 15px 0;'>
            <p><a href='auth/login.php' style='color: #2e7d32; font-weight: bold; text-decoration: none;'>&larr; Go to Login Page</a></p>
          </div>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>

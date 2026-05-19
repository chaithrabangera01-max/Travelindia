<?php
include '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = mysqli_real_escape_string($conn, trim($_POST['full_name']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Check if passwords match
    if ($password !== $confirm_password) {
        header("Location: ../auth/register.php?error=Passwords do not match");
        exit();
    }

    // Check if email already exists
    $check_email = "SELECT id FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $check_email);
    
    if (mysqli_num_rows($result) > 0) {
        header("Location: ../auth/register.php?error=Email address is already registered");
        exit();
    }

    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert user into database
    $sql = "INSERT INTO users (full_name, email, password) VALUES ('$full_name', '$email', '$hashed_password')";
    
    if (mysqli_query($conn, $sql)) {
        // Registration successful
        header("Location: ../auth/login.php?success=Registration successful! Please log in.");
        exit();
    } else {
        // Error inserting
        header("Location: ../auth/register.php?error=Something went wrong. Please try again later.");
        exit();
    }

} else {
    header("Location: ../auth/register.php");
    exit();
}
?>
<?php
require_once 'config/db.php';

$email = 'admin@travelindia.com';
$password = 'Admin@123';

$sql = "SELECT * FROM users WHERE email = '$email'";
$result = mysqli_query($conn, $sql);

echo "<h3>Login Debugger</h3>";

if (mysqli_num_rows($result) == 1) {
    $user = mysqli_fetch_assoc($result);
    echo "User found in database.<br>";
    echo "Email: " . $user['email'] . "<br>";
    echo "Role: " . $user['role'] . "<br>";
    
    if (password_verify($password, $user['password'])) {
        echo "<span style='color: green; font-weight: bold;'>Password is CORRECT!</span><br>";
        echo "If the login page still fails, check if your form fields match 'email' and 'password' names.";
    } else {
        echo "<span style='color: red; font-weight: bold;'>Password is INCORRECT!</span><br>";
        echo "The hash in DB is: " . $user['password'] . "<br>";
        echo "The password we tried is: " . $password . "<br>";
        echo "Try running fix_admin.php again.";
    }
} else {
    echo "<span style='color: red; font-weight: bold;'>User NOT found!</span><br>";
    echo "Make sure you have imported the database and ran fix_admin.php.";
}
?>

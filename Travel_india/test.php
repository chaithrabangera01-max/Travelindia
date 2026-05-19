<?php
error_reporting(0);
require_once 'includes/db.php';
$res = mysqli_query($conn, "SELECT * FROM users");
if (!$res) {
    echo "DB_ERROR: " . mysqli_error($conn);
} else {
    while($row = mysqli_fetch_assoc($res)) {
        echo "USER: " . $row['email'] . "\n";
    }
}
?>
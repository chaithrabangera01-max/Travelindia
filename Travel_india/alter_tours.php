<?php
require_once 'config/db.php';
$sql = "ALTER TABLE tours MODIFY COLUMN image_url TEXT NOT NULL";
if (mysqli_query($conn, $sql)) {
    echo "Tours table updated successfully!\n";
} else {
    echo "Error: " . mysqli_error($conn) . "\n";
}
?>

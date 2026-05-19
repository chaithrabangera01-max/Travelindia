<?php
require 'config/db.php';

$res = mysqli_query($conn, "DESCRIBE bookings");
while($row = mysqli_fetch_assoc($res)) {
    echo $row['Field'] . " - " . $row['Type'] . "\n";
}
?>

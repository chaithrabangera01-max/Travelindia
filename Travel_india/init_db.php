<?php
require_once 'config/db.php';

$sql = file_get_contents('databse.sql');

// Execute multi query
if (mysqli_multi_query($conn, $sql)) {
    echo "<div style='font-family: sans-serif; padding: 20px; background: #e8f5e9; color: #2e7d32; border-radius: 8px; margin: 20px; border: 1px solid #c8e6c9;'>
            <h3 style='margin-top:0;'>Database Sync Complete!</h3>
            <p>All tables and tables' constraints from <strong>databse.sql</strong> have been successfully checked and created in the database.</p>
            <p><a href='admin/dashboard.php' style='color: #2e7d32; font-weight: bold; text-decoration: none;'>&rarr; Back to Admin Dashboard</a></p>
          </div>";
} else {
    echo "<div style='font-family: sans-serif; padding: 20px; background: #ffebee; color: #c62828; border-radius: 8px; margin: 20px; border: 1px solid #ffcdd2;'>
            <h3 style='margin-top:0;'>Sync Error</h3>
            <p>" . mysqli_error($conn) . "</p>
          </div>";
}
?>

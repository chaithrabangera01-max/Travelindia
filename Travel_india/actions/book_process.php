<?php
// 1. Include the database connection
include '../config/db.php';

// 2. Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 3. Capture and sanitize data
    $user_id     = $_SESSION['user_id'];
    $tour_id     = mysqli_real_escape_string($conn, $_POST['tour_id']);
    $travel_date = mysqli_real_escape_string($conn, $_POST['travel_date']);
    $travelers   = (int)mysqli_real_escape_string($conn, $_POST['travelers']);
    
    if ($travelers <= 0) {
        $travelers = 1;
    }
    
    // Fetch tour price
    $tour_query = "SELECT price FROM tours WHERE id = '$tour_id'";
    $tour_res = mysqli_query($conn, $tour_query);
    if ($tour_res && mysqli_num_rows($tour_res) > 0) {
        $tour = mysqli_fetch_assoc($tour_res);
        $tour_price = $tour['price'];
        $total_price = $tour_price * $travelers;
    } else {
        echo "Error: Tour not found.";
        exit();
    }
    
    // Default status
    $status = "Upcoming";
    $payment_status = "Pending";

    // 4. SQL query matching your 'bookings' table schema
    $sql = "INSERT INTO bookings (user_id, tour_id, travel_date, travelers, status, total_price, payment_status) 
            VALUES ('$user_id', '$tour_id', '$travel_date', '$travelers', '$status', '$total_price', '$payment_status')";

    // 5. Execute and redirect to Checkout
    if (mysqli_query($conn, $sql)) {
        $booking_id = mysqli_insert_id($conn);
        header("Location: ../pages/checkout.php?booking_id=" . $booking_id);
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
} else {
    header("Location: ../pages/tours.php");
    exit();
}

mysqli_close($conn);
?>
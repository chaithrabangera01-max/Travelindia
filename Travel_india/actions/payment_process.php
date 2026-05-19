<?php
include '../config/db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $booking_id = (int)$_POST['booking_id'];
    $payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);
    
    // Validate booking ownership & pending state
    $sql = "SELECT b.*, t.location 
            FROM bookings b 
            JOIN tours t ON b.tour_id = t.id 
            WHERE b.id = $booking_id AND b.user_id = $user_id AND b.payment_status = 'Pending'";
    $result = mysqli_query($conn, $sql);
    
    if (!$result || mysqli_num_rows($result) == 0) {
        echo "Error: Invalid booking session.";
        exit();
    }
    
    $booking = mysqli_fetch_assoc($result);
    $transaction_id = "TXN" . strtoupper(bin2hex(random_bytes(6))); // e.g. TXNA2F83E7D
    
    // Simulate transaction status based on testing inputs
    $payment_status = 'Paid'; // Default is success
    
    if ($payment_method === 'Card') {
        $card_number = str_replace(' ', '', $_POST['card_number']);
        
        // If card ends with 9999, trigger simulated payment failure
        if (substr($card_number, -4) === '9999') {
            $payment_status = 'Failed';
        }
    }
    
    // Update booking with payment information
    if ($payment_status === 'Paid') {
        $update_sql = "UPDATE bookings 
                       SET payment_status = 'Paid', 
                           status = 'Upcoming', 
                           payment_method = '$payment_method', 
                           transaction_id = '$transaction_id' 
                       WHERE id = $booking_id";
    } else {
        $update_sql = "UPDATE bookings 
                       SET payment_status = 'Failed', 
                           status = 'Cancelled', 
                           payment_method = '$payment_method', 
                           transaction_id = '$transaction_id' 
                       WHERE id = $booking_id";
    }
    
    if (mysqli_query($conn, $update_sql)) {
        if ($payment_status === 'Paid') {
            header("Location: ../pages/payment_receipt.php?booking_id=" . $booking_id . "&status=success");
        } else {
            header("Location: ../pages/payment_receipt.php?booking_id=" . $booking_id . "&status=failed");
        }
        exit();
    } else {
        echo "Database Update Error: " . mysqli_error($conn);
    }
    
} else {
    header("Location: ../pages/tours.php");
    exit();
}

mysqli_close($conn);
?>

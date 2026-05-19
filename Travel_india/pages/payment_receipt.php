<?php
// Include global header
include '../components/header.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href='".BASE_URL."auth/login.php?msg=please_login';</script>";
    exit();
}

$user_id = $_SESSION['user_id'];
$booking_id = isset($_GET['booking_id']) ? (int)$_GET['booking_id'] : 0;
$status_param = isset($_GET['status']) ? $_GET['status'] : 'success';

// Fetch booking details
$sql = "SELECT b.*, t.location, t.duration, t.price as tour_price, u.full_name, u.email
        FROM bookings b
        JOIN tours t ON b.tour_id = t.id
        JOIN users u ON b.user_id = u.id
        WHERE b.id = $booking_id AND b.user_id = $user_id";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    echo "<div class='container' style='padding: 100px 0; text-align: center;'>
            <h3 style='color: var(--brand-blue); font-weight: 800; margin-bottom: 1rem;'>Invalid Receipt Session</h3>
            <p style='color: var(--text-gray); margin-bottom: 2rem;'>The booking receipt could not be retrieved.</p>
            <a href='bookings.php' class='btn btn-primary'>View Your Bookings</a>
          </div>";
    include '../components/footer.php';
    exit();
}

$booking = mysqli_fetch_assoc($result);

// Calculate totals
$base_amount = $booking['total_price'];
$gst_rate = 0.18;
$gst_amount = $base_amount * $gst_rate;
$final_total = $base_amount + $gst_amount;
?>

<!-- Receipt Printable Styles -->
<style>
@media print {
    body * {
        visibility: hidden;
    }
    #printableReceipt, #printableReceipt * {
        visibility: visible;
    }
    #printableReceipt {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        box-shadow: none !important;
        border: none !important;
        padding: 0 !important;
    }
    .no-print {
        display: none !important;
    }
}
</style>

<!-- 1. Receipt Section -->
<section style="padding: 80px 0; background: #f8f9fa; min-height: 90vh;">
    <div class="container" style="max-width: 700px;">
        
        <?php if ($status_param === 'success'): ?>
            <!-- Success Status Header -->
            <div class="reveal-up" style="text-align: center; margin-bottom: 2.5rem;">
                <div style="background: #28a745; color: white; width: 80px; height: 80px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2.5rem; margin: 0 auto 1.5rem; box-shadow: 0 10px 25px rgba(40,167,69,0.3); animation: scaleUp 0.5s ease;">
                    <i class="fas fa-check"></i>
                </div>
                <h2 style="font-size: 2rem; font-weight: 900; color: #1e7e34; text-transform: uppercase; margin-bottom: 0.5rem;">Booking Confirmed!</h2>
                <p style="color: var(--text-gray); font-size: 0.95rem;">Payment processed successfully. Your adventure is officially scheduled.</p>
            </div>
        <?php else: ?>
            <!-- Failed Status Header -->
            <div class="reveal-up" style="text-align: center; margin-bottom: 2.5rem;">
                <div style="background: #dc3545; color: white; width: 80px; height: 80px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2.5rem; margin: 0 auto 1.5rem; box-shadow: 0 10px 25px rgba(220,53,69,0.3); animation: scaleUp 0.5s ease;">
                    <i class="fas fa-times"></i>
                </div>
                <h2 style="font-size: 2rem; font-weight: 900; color: #bd2130; text-transform: uppercase; margin-bottom: 0.5rem;">Payment Failed!</h2>
                <p style="color: var(--text-gray); font-size: 0.95rem;">The transaction was declined by the bank. No charges were made.</p>
            </div>
        <?php endif; ?>

        <!-- 2. Invoice / Receipt Card -->
        <div id="printableReceipt" class="reveal-scale" style="background: white; border-radius: 16px; padding: 3rem; box-shadow: 0 10px 40px rgba(0,0,0,0.03); border: 1px solid #eee; position: relative;">
            
            <!-- Diagonal Invoice Status Ribbon -->
            <div style="position: absolute; top: 25px; right: 25px; padding: 6px 16px; border-radius: 20px; font-size: 0.7rem; font-weight: 900; text-transform: uppercase; letter-spacing: 1px;
                        <?php echo $status_param === 'success' ? 'background: #e2fcdb; color: #28a745;' : 'background: #fde8e8; color: #dc3545;'; ?>">
                <?php echo $status_param === 'success' ? 'Paid' : 'Failed'; ?>
            </div>

            <!-- Brand Header inside Invoice -->
            <div style="border-bottom: 2px dashed #eee; padding-bottom: 2rem; margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h3 style="font-size: 1.5rem; font-weight: 900; color: var(--brand-blue); margin: 0;">TravelIndia</h3>
                    <span style="font-size: 0.7rem; color: var(--text-gray); font-weight: 700; text-transform: uppercase; letter-spacing: 1px;">Adventure Awaits</span>
                </div>
                <div style="text-align: right;">
                    <h4 style="font-size: 0.85rem; font-weight: 800; color: var(--brand-blue); margin: 0 0 5px;">INVOICE RECEIPT</h4>
                    <span style="font-size: 0.75rem; color: var(--text-gray);">Ref: #BKG-<?php echo str_pad($booking['id'], 5, '0', STR_PAD_LEFT); ?></span>
                </div>
            </div>

            <!-- Meta Data Row -->
            <div class="grid grid-md-2 gap-6" style="margin-bottom: 2.5rem; font-size: 0.8rem;">
                <div>
                    <span style="display: block; color: var(--text-gray); font-weight: 700; text-transform: uppercase; margin-bottom: 5px; font-size: 0.65rem; letter-spacing: 1px;">Billed To</span>
                    <strong style="color: var(--brand-blue); font-size: 0.9rem;"><?php echo htmlspecialchars($booking['full_name']); ?></strong>
                    <div style="color: var(--text-gray); margin-top: 3px;"><?php echo htmlspecialchars($booking['email']); ?></div>
                </div>
                <div style="text-align: right;">
                    <span style="display: block; color: var(--text-gray); font-weight: 700; text-transform: uppercase; margin-bottom: 5px; font-size: 0.65rem; letter-spacing: 1px;">Transaction Details</span>
                    <div style="color: var(--brand-blue); font-weight: 600;">Date: <?php echo date('d M, Y', strtotime($booking['created_at'])); ?></div>
                    <div style="color: var(--brand-blue); font-weight: 600; margin-top: 3px;">Method: <?php echo htmlspecialchars($booking['payment_method'] ? $booking['payment_method'] : 'N/A'); ?></div>
                    <?php if ($booking['transaction_id']): ?>
                        <div style="color: var(--brand-orange); font-weight: 800; margin-top: 3px; font-family: monospace;">TXN: <?php echo $booking['transaction_id']; ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Product details table inside Invoice -->
            <div style="margin-bottom: 2.5rem;">
                <table style="width: 100%; border-collapse: collapse; font-size: 0.85rem; text-align: left;">
                    <thead>
                        <tr style="border-bottom: 2px solid #eee; font-weight: 800; color: var(--brand-blue);">
                            <th style="padding: 10px 0;">Description</th>
                            <th style="padding: 10px 0; text-align: center;">Qty</th>
                            <th style="padding: 10px 0; text-align: right;">Unit Price</th>
                            <th style="padding: 10px 0; text-align: right;">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr style="border-bottom: 1px solid #eee; color: var(--brand-blue); font-weight: 600;">
                            <td style="padding: 15px 0;">
                                <strong style="display: block; color: var(--brand-blue); font-size: 0.95rem;"><?php echo htmlspecialchars($booking['location']); ?> Tour Discovery</strong>
                                <span style="font-size: 0.75rem; color: var(--text-gray); font-weight: 600;">Duration: <?php echo htmlspecialchars($booking['duration']); ?> | Departure: <?php echo date('d M, Y', strtotime($booking['travel_date'])); ?></span>
                            </td>
                            <td style="padding: 15px 0; text-align: center;"><?php echo $booking['travelers']; ?></td>
                            <td style="padding: 15px 0; text-align: right;">₹<?php echo number_format($booking['tour_price'], 2); ?></td>
                            <td style="padding: 15px 0; text-align: right;">₹<?php echo number_format($base_amount, 2); ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Payment Calculation details -->
            <div style="display: flex; justify-content: flex-end; font-size: 0.85rem;">
                <div style="width: 100%; max-width: 250px; display: flex; flex-direction: column; gap: 10px;">
                    <div style="display: flex; justify-content: space-between; color: var(--text-gray);">
                        <span>Subtotal</span>
                        <span>₹<?php echo number_format($base_amount, 2); ?></span>
                    </div>
                    <div style="display: flex; justify-content: space-between; color: var(--text-gray); border-bottom: 1px solid #eee; padding-bottom: 10px;">
                        <span>GST / Tax (18%)</span>
                        <span>₹<?php echo number_format($gst_amount, 2); ?></span>
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: center; font-weight: 900; color: var(--brand-blue); font-size: 1.05rem;">
                        <span>Total Paid</span>
                        <span style="color: var(--brand-orange); font-size: 1.2rem;">₹<?php echo number_format($final_total, 2); ?></span>
                    </div>
                </div>
            </div>

        </div>

        <!-- 3. Action Control Buttons -->
        <div class="no-print reveal-up delay-1" style="display: flex; gap: 1rem; margin-top: 2.5rem; justify-content: center;">
            <?php if ($status_param === 'success'): ?>
                <a href="bookings.php" class="btn btn-primary" style="padding: 0.9rem 2rem; border-radius: 8px; font-weight: 800; display: flex; align-items: center; gap: 10px; box-shadow: 0 4px 15px rgba(255,107,0,0.3);">
                    <i class="fas fa-history"></i>
                    <span>Go to My Bookings</span>
                </a>
                <button type="button" onclick="window.print()" class="btn btn-outline" style="padding: 0.9rem 2rem; border-radius: 8px; font-weight: 800; display: flex; align-items: center; gap: 10px; background: white;">
                    <i class="fas fa-print text-brand-orange"></i>
                    <span style="color: var(--brand-blue);">Print Receipt</span>
                </button>
            <?php else: ?>
                <a href="checkout.php?booking_id=<?php echo $booking_id; ?>" class="btn btn-primary" style="padding: 0.9rem 2rem; border-radius: 8px; font-weight: 800; display: flex; align-items: center; gap: 10px; box-shadow: 0 4px 15px rgba(255,107,0,0.3);">
                    <i class="fas fa-redo"></i>
                    <span>Try Payment Again</span>
                </a>
                <a href="bookings.php" class="btn btn-outline" style="padding: 0.9rem 2rem; border-radius: 8px; font-weight: 800; display: flex; align-items: center; gap: 10px; background: white;">
                    <i class="fas fa-history text-brand-orange"></i>
                    <span style="color: var(--brand-blue);">Go to My Bookings</span>
                </a>
            <?php endif; ?>
        </div>

    </div>
</section>

<!-- Scale Animation -->
<style>
@keyframes scaleUp {
    0% { transform: scale(0.7); opacity: 0; }
    100% { transform: scale(1); opacity: 1; }
}
</style>

<?php include '../components/footer.php'; ?>

<?php 
// Include global header
include '../components/header.php'; 

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href='".BASE_URL."auth/login.php?msg=please_login';</script>";
    exit();
}

$user_id = $_SESSION['user_id'];
$filter = isset($_GET['status']) ? $_GET['status'] : 'All';

// Fetch Summary Stats
$stats_query = "SELECT 
    COUNT(*) as total,
    SUM(CASE WHEN status = 'Upcoming' THEN 1 ELSE 0 END) as upcoming,
    SUM(CASE WHEN status = 'Completed' THEN 1 ELSE 0 END) as completed,
    SUM(CASE WHEN status = 'Cancelled' THEN 1 ELSE 0 END) as cancelled
    FROM bookings WHERE user_id = $user_id";
$stats = mysqli_fetch_assoc(mysqli_query($conn, $stats_query));
?>

<!-- 1. Page Banner -->
<section class="page-banner">
    <div class="banner-bg" style="background-image: url('https://images.unsplash.com/photo-1593693397690-362cb9666fc2?auto=format&fit=crop&w=1920&q=80');"></div>
    <div class="banner-overlay"></div>
    <div class="container">
        <h2 class="reveal-left" style="font-size: 3rem; font-weight: 800; margin-bottom: 0.5rem; text-transform: uppercase;">Our Bookings</h2>
        <p class="reveal-left delay-1" style="font-size: 1rem; opacity: 0.9; max-width: 450px;">Manage your bookings, view trip details, and get ready for your next adventure.</p>
    </div>
</section>

<!-- 2. Main Content Section -->
<section style="padding: 60px 0; background: #f8f9fa;">
    <div class="container">
        <div class="grid grid-md-3 gap-8">
            
            <!-- Left Side: Bookings List -->
            <div style="grid-column: span 2;">
                <div class="reveal-up" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                    <h3 style="font-size: 1.5rem; font-weight: 800; color: var(--brand-blue);">My Bookings</h3>
                    <div class="flex gap-2">
                        <a href="?status=All" class="btn <?php echo $filter == 'All' ? 'btn-primary' : 'btn-outline'; ?>" style="font-size: 0.75rem; padding: 0.5rem 1rem;">All</a>
                        <a href="?status=Upcoming" class="btn <?php echo $filter == 'Upcoming' ? 'btn-primary' : 'btn-outline'; ?>" style="font-size: 0.75rem; padding: 0.5rem 1rem;">Upcoming</a>
                        <a href="?status=Completed" class="btn <?php echo $filter == 'Completed' ? 'btn-primary' : 'btn-outline'; ?>" style="font-size: 0.75rem; padding: 0.5rem 1rem;">Completed</a>
                    </div>
                </div>

                <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                    <?php
                    $sql = "SELECT b.*, t.location, t.image_url, t.price, t.duration 
                            FROM bookings b 
                            JOIN tours t ON b.tour_id = t.id 
                            WHERE b.user_id = $user_id";
                    
                    if ($filter != 'All') {
                        $sql .= " AND b.status = '$filter'";
                    }
                    $sql .= " ORDER BY b.travel_date DESC";
                    
                    $result = mysqli_query($conn, $sql);

                    if (mysqli_num_rows($result) > 0) {
                        $i = 1;
                        while($row = mysqli_fetch_assoc($result)) {
                            $status_color = ($row['status'] == 'Upcoming') ? '#28a745' : (($row['status'] == 'Completed') ? '#007bff' : '#dc3545');
                    ?>
                    <!-- Booking Card (Staggered Reveal) -->
                    <div class="reveal-left delay-<?php echo ($i % 3); ?>" style="background: white; border-radius: 12px; overflow: hidden; display: flex; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border: 1px solid #eee;">
                        <div style="width: 200px; min-width: 200px; height: 160px;">
                            <img src="<?php echo BASE_URL; ?>assets/images/<?php echo $row['image_url']; ?>" style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                        <div style="padding: 1.5rem; flex: 1; display: flex; justify-content: space-between; align-items: center;">
                            <div>
                                <h4 style="font-size: 1.2rem; font-weight: 800; color: var(--brand-blue); margin-bottom: 0.5rem;"><?php echo htmlspecialchars($row['location']); ?></h4>
                                <div style="display: flex; gap: 1rem; font-size: 0.75rem; color: var(--text-gray); margin-bottom: 0.5rem;">
                                    <span><i class="far fa-clock text-brand-orange"></i> <?php echo htmlspecialchars($row['duration']); ?></span>
                                    <span><i class="fas fa-users text-brand-orange"></i> <?php echo htmlspecialchars($row['travelers']); ?> Adults</span>
                                </div>
                                <div style="font-size: 0.75rem; color: var(--text-gray); margin-bottom: 0.5rem;">
                                    <span>Trip Date: <strong><?php echo date('d M, Y', strtotime($row['travel_date'])); ?></strong></span>
                                </div>
                                <?php 
                                    $inv_total = $row['total_price'] > 0 ? $row['total_price'] * 1.18 : $row['price'] * $row['travelers'] * 1.18;
                                ?>
                                <span style="font-size: 1.1rem; font-weight: 800; color: var(--brand-orange);">₹<?php echo number_format($inv_total, 2); ?></span>
                                <small style="color: var(--text-gray); font-size: 0.7rem; display: block; margin-top: 2px;">(Total Price incl. GST)</small>
                            </div>
                            <div style="text-align: right; display: flex; flex-direction: column; align-items: flex-end; gap: 8px;">
                                <div style="display: flex; gap: 5px; margin-bottom: 0.5rem;">
                                    <!-- Booking Status Badge -->
                                    <span style="display: inline-block; padding: 4px 10px; border-radius: 20px; font-size: 0.6rem; font-weight: 800; color: <?php echo $status_color; ?>; background: <?php echo $status_color; ?>15;">
                                        Trip: <?php echo htmlspecialchars($row['status']); ?>
                                    </span>
                                    <!-- Payment Status Badge -->
                                    <?php 
                                        $pay_status = $row['payment_status'] ? $row['payment_status'] : 'Pending';
                                        $pay_color = ($pay_status == 'Paid') ? '#28a745' : (($pay_status == 'Pending') ? '#ff6b00' : '#dc3545');
                                    ?>
                                    <span style="display: inline-block; padding: 4px 10px; border-radius: 20px; font-size: 0.6rem; font-weight: 800; color: <?php echo $pay_color; ?>; background: <?php echo $pay_color; ?>15;">
                                        Payment: <?php echo htmlspecialchars($pay_status); ?>
                                    </span>
                                </div>
                                
                                <?php if ($pay_status === 'Pending' && $row['status'] !== 'Cancelled'): ?>
                                    <a href="checkout.php?booking_id=<?php echo $row['id']; ?>" class="btn btn-primary" style="display: block; font-size: 0.75rem; padding: 0.5rem 1.2rem; border-radius: 4px; font-weight: 800; box-shadow: 0 4px 10px rgba(255, 107, 0, 0.2);">Pay Now</a>
                                <?php elseif ($pay_status === 'Paid'): ?>
                                    <a href="payment_receipt.php?booking_id=<?php echo $row['id']; ?>&status=success" class="btn btn-outline" style="display: block; font-size: 0.75rem; padding: 0.5rem 1.2rem; border-radius: 4px; font-weight: 800; background: white;"><i class="fas fa-file-invoice text-brand-orange" style="margin-right: 5px;"></i> View Receipt</a>
                                <?php else: ?>
                                    <a href="checkout.php?booking_id=<?php echo $row['id']; ?>" class="btn btn-outline" style="display: block; font-size: 0.75rem; padding: 0.5rem 1.2rem; border-radius: 4px; font-weight: 800; background: white;">Retry Payment</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php 
                        $i++;
                        }
                    } else {
                        echo "<div class='reveal-up' style='text-align: center; padding: 3rem; background: white; border-radius: 12px; border: 1px dashed #ccc;'>
                                <p style='color: var(--text-gray);'>No bookings found.</p>
                                <a href='tours.php' class='btn btn-primary mt-8' style='margin-top: 1rem;'>Explore Tours</a>
                              </div>";
                    }
                    ?>
                </div>
            </div>

            <!-- Right Side: Sidebar -->
            <div style="grid-column: span 1;">
                <!-- Booking Summary -->
                <div class="reveal-right" style="background: white; border-radius: 12px; padding: 2rem; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin-bottom: 2rem; border: 1px solid #eee;">
                    <h4 style="font-size: 1rem; font-weight: 800; color: var(--brand-blue); margin-bottom: 1.5rem;">Booking Summary</h4>
                    <div style="display: flex; flex-direction: column; gap: 1rem;">
                        <div style="display: flex; justify-content: space-between; align-items: center; font-size: 0.85rem;">
                            <span class="flex items-center gap-2"><i class="fas fa-users text-orange-400"></i> Total Bookings</span>
                            <span style="font-weight: 800;"><?php echo str_pad($stats['total'], 2, '0', STR_PAD_LEFT); ?></span>
                        </div>
                    </div>
                    <a href="?status=All" class="btn btn-outline" style="width: 100%; margin-top: 1.5rem; font-size: 0.75rem; padding: 0.6rem; border-radius: 4px;">View All Bookings</a>
                </div>

                <!-- Need Help -->
                <div class="reveal-right delay-1" style="background: white; border-radius: 12px; padding: 2rem; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border: 1px solid #eee;">
                    <h4 style="font-size: 1rem; font-weight: 800; color: var(--brand-blue); margin-bottom: 0.5rem;">Need Help?</h4>
                    <p style="font-size: 0.75rem; color: var(--text-gray); margin-bottom: 1.5rem;">Our travel experts are here to assist you.</p>
                    <a href="contact.php" class="btn btn-primary" style="width: 100%; font-size: 0.75rem; padding: 0.6rem; border-radius: 4px;">Contact Support</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include '../components/footer.php'; ?>
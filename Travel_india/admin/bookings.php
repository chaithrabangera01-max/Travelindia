<?php
include 'header.php';

// Handle Status Update
if (isset($_GET['id']) && isset($_GET['status'])) {
    $id = intval($_GET['id']);
    $status = mysqli_real_escape_string($conn, $_GET['status']);
    
    if (mysqli_query($conn, "UPDATE bookings SET status = '$status' WHERE id = $id")) {
        $message = "Booking status updated successfully!";
        $message_type = "success";
    } else {
        $message = "Error updating status.";
        $message_type = "error";
    }
}

// Filter by User
$user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;
$user_filter_name = '';

if ($user_id > 0) {
    $user_q = mysqli_query($conn, "SELECT full_name FROM users WHERE id = $user_id");
    if ($user_row = mysqli_fetch_assoc($user_q)) {
        $user_filter_name = $user_row['full_name'];
    }
}

// Fetch Bookings
$query = "SELECT b.*, u.full_name, u.email, u.phone, t.location, t.price, t.image_url 
    FROM bookings b 
    JOIN users u ON b.user_id = u.id 
    JOIN tours t ON b.tour_id = t.id";

if ($user_id > 0) {
    $query .= " WHERE b.user_id = $user_id";
}

$query .= " ORDER BY b.created_at DESC";
$bookings = mysqli_query($conn, $query);
?>

<!-- Page Header -->
<div class="page-header">
    <div>
        <h3 class="page-title">Booking Management</h3>
        <p class="page-subtitle">Monitor and update customer travel reservations</p>
    </div>
</div>

<!-- Filter Indicator -->
<?php if ($user_id > 0 && !empty($user_filter_name)): ?>
<div class="alert-box alert-success" style="background-color: rgba(255, 107, 0, 0.05); border-color: rgba(255, 107, 0, 0.15); color: var(--text-dark); margin-bottom: 1.5rem;">
    <i class="fas fa-filter text-brand-orange" style="color: var(--brand-orange);"></i>
    <span style="flex: 1;">Showing bookings for customer: <strong style="color: var(--brand-blue);"><?php echo htmlspecialchars($user_filter_name); ?></strong></span>
    <a href="bookings.php" class="view-action-link" style="margin-left: auto;">
        <i class="fas fa-times-circle"></i> Clear Filter
    </a>
</div>
<?php endif; ?>

<?php if(isset($message)): ?>
<div class="alert-box <?php echo $message_type == 'success' ? 'alert-success' : 'alert-danger'; ?>">
    <i class="fas <?php echo $message_type == 'success' ? 'fa-circle-check' : 'fa-circle-xmark'; ?>"></i>
    <span><?php echo $message; ?></span>
</div>
<?php endif; ?>

<div class="panel-card" style="padding: 0; overflow: hidden;">
    <div class="table-responsive">
        <table class="bookings-table">
            <thead>
                <tr>
                    <th>Booking ID</th>
                    <th>Customer</th>
                    <th>Tour Package</th>
                    <th>Travel Date</th>
                    <th>Status</th>
                    <th style="text-align: right; padding-right: 2rem;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($bookings) > 0): ?>
                    <?php while($row = mysqli_fetch_assoc($bookings)): ?>
                    <tr>
                        <td>
                            <span style="font-family: monospace; font-size: 0.75rem; color: var(--text-muted); font-weight: 700;">#BK-<?php echo str_pad($row['id'], 4, '0', STR_PAD_LEFT); ?></span>
                        </td>
                        <td>
                            <div class="customer-cell">
                                <div class="customer-avatar">
                                    <?php echo substr($row['full_name'], 0, 1); ?>
                                </div>
                                <div class="customer-meta">
                                    <p class="customer-name"><?php echo htmlspecialchars($row['full_name']); ?></p>
                                    <p class="customer-subtext"><?php echo htmlspecialchars($row['email']); ?></p>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="customer-cell">
                                <?php 
                                    $images_list = explode(',', $row['image_url']);
                                    $primary_img = !empty($images_list[0]) ? trim($images_list[0]) : 'default.jpg';
                                ?>
                                <img src="<?php echo BASE_URL; ?>assets/images/<?php echo $primary_img; ?>" style="width: 40px; height: 40px; border-radius: 8px; object-fit: cover; border: 1px solid var(--border-color);">
                                <div class="customer-meta">
                                    <p class="customer-name" style="color: var(--text-dark);"><?php echo htmlspecialchars($row['location']); ?></p>
                                    <p class="customer-subtext"><?php echo htmlspecialchars($row['phone']); ?></p>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="customer-meta">
                                <p class="customer-name" style="color: var(--text-dark); font-weight: 600;"><?php echo date('D, M d, Y', strtotime($row['travel_date'])); ?></p>
                                <p class="customer-subtext"><?php echo $row['travelers']; ?> Travelers</p>
                            </div>
                        </td>
                        <td>
                            <span class="status-pill <?php 
                                if($row['status'] == 'Upcoming') echo 'status-upcoming';
                                elseif($row['status'] == 'Completed') echo 'status-completed';
                                else echo 'status-cancelled';
                            ?>">
                                <span class="status-indicator-dot"></span>
                                <?php echo $row['status']; ?>
                            </span>
                        </td>
                        <td style="text-align: right; padding-right: 2rem;">
                            <div style="display: flex; justify-content: flex-end; gap: 0.5rem;">
                                <a href="?id=<?php echo $row['id']; ?>&status=Completed<?php echo $user_id > 0 ? '&user_id='.$user_id : ''; ?>" class="tour-btn-action edit" title="Mark as Completed" style="background-color: rgba(16, 185, 129, 0.08);">
                                    <i class="fas fa-check text-xs"></i>
                                </a>
                                <a href="?id=<?php echo $row['id']; ?>&status=Cancelled<?php echo $user_id > 0 ? '&user_id='.$user_id : ''; ?>" class="tour-btn-action delete" title="Cancel Booking" style="background-color: rgba(244, 63, 94, 0.08);">
                                    <i class="fas fa-times text-xs"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align: center; color: var(--text-muted); padding: 4rem 0;">
                            <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 0.75rem;">
                                <div class="customer-avatar" style="width: 60px; height: 60px; font-size: 1.5rem; background-color: rgba(255, 107, 0, 0.08); border-color: rgba(255, 107, 0, 0.15);">
                                    <i class="fas fa-calendar-times"></i>
                                </div>
                                <h4 style="font-weight: 800; color: var(--text-dark); margin-bottom: 0.25rem;">No Bookings Found</h4>
                                <p style="font-size: 0.85rem; color: var(--text-muted);">No bookings match this customer filter.</p>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</main>
</div>
</body>
</html>

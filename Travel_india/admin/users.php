<?php
include 'header.php';

$message = '';
$message_type = '';

// Handle Action: Delete User
if (isset($_GET['delete_user'])) {
    $delete_id = intval($_GET['delete_user']);
    
    // Safety check: Don't allow deleting admins
    $check_role = mysqli_query($conn, "SELECT role FROM users WHERE id = $delete_id");
    $user_data = mysqli_fetch_assoc($check_role);
    
    if ($user_data && $user_data['role'] === 'user') {
        if (mysqli_query($conn, "DELETE FROM users WHERE id = $delete_id")) {
            $message = "Customer account has been successfully deleted.";
            $message_type = "success";
        } else {
            $message = "Failed to delete customer: " . mysqli_error($conn);
            $message_type = "error";
        }
    } else {
        $message = "Unauthorized action. You can only delete standard customer accounts.";
        $message_type = "error";
    }
}

// Handle Action: Promote to Admin
if (isset($_GET['promote_user'])) {
    $promote_id = intval($_GET['promote_user']);
    
    if (mysqli_query($conn, "UPDATE users SET role = 'admin' WHERE id = $promote_id")) {
        $message = "User has been promoted to Administrator successfully!";
        $message_type = "success";
    } else {
        $message = "Failed to promote user: " . mysqli_error($conn);
        $message_type = "error";
    }
}

// Statistics
$total_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users WHERE role = 'user'"))['count'] ?? 0;
$active_bookers = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(DISTINCT user_id) as count FROM bookings"))['count'] ?? 0;
$new_this_month = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users WHERE role = 'user' AND MONTH(created_at) = MONTH(CURRENT_DATE()) AND YEAR(created_at) = YEAR(CURRENT_DATE())"))['count'] ?? 0;

// Search Logic
$search = '';
$search_query = "SELECT u.*, COUNT(b.id) as booking_count 
                 FROM users u 
                 LEFT JOIN bookings b ON u.id = b.user_id 
                 WHERE u.role = 'user'";

if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
    $search = mysqli_real_escape_string($conn, trim($_GET['search']));
    $search_query .= " AND (u.full_name LIKE '%$search%' OR u.email LIKE '%$search%' OR u.phone LIKE '%$search%' OR u.address LIKE '%$search%')";
}

$search_query .= " GROUP BY u.id ORDER BY u.created_at DESC";
$users = mysqli_query($conn, $search_query);
?>

<!-- Page Header & Search -->
<div class="page-header" style="flex-wrap: wrap; gap: 1rem; margin-bottom: 2rem;">
    <div>
        <h3 class="page-title">Customer Directory</h3>
        <p class="page-subtitle">View, search, and manage registered travel customers</p>
    </div>
    
    <!-- Search Bar -->
    <form action="users.php" method="GET" style="position: relative; display: flex; align-items: center; width: 300px;">
        <div style="position: absolute; left: 1rem; color: var(--text-muted);">
            <i class="fas fa-search"></i>
        </div>
        <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search by name, email, phone..." class="form-input-control" style="padding-left: 2.75rem; padding-right: 2.5rem; font-size: 0.8rem;">
        <?php if(!empty($search)): ?>
            <a href="users.php" style="position: absolute; right: 1rem; color: var(--text-muted); text-decoration: none;">
                <i class="fas fa-times"></i>
            </a>
        <?php endif; ?>
    </form>
</div>

<!-- Alert Message -->
<?php if($message): ?>
<div class="alert-box <?php echo $message_type == 'success' ? 'alert-success' : 'alert-danger'; ?>">
    <i class="fas <?php echo $message_type == 'success' ? 'fa-circle-check' : 'fa-circle-xmark'; ?>"></i>
    <span><?php echo $message; ?></span>
</div>
<?php endif; ?>

<!-- Quick Stat Cards -->
<div class="stats-grid" style="margin-bottom: 2.5rem;">
    <div class="metric-card tours-card">
        <div class="metric-card-bg-blur"></div>
        <div class="metric-icon-box">
            <i class="fas fa-users"></i>
        </div>
        <div class="metric-details">
            <p class="metric-label">Total Customers</p>
            <h4 class="metric-value"><?php echo $total_users; ?></h4>
        </div>
    </div>
    
    <div class="metric-card bookings-card">
        <div class="metric-card-bg-blur"></div>
        <div class="metric-icon-box">
            <i class="fas fa-suitcase-rolling"></i>
        </div>
        <div class="metric-details">
            <p class="metric-label">Active Bookers</p>
            <h4 class="metric-value"><?php echo $active_bookers; ?></h4>
        </div>
    </div>
    
    <div class="metric-card tasks-card">
        <div class="metric-card-bg-blur"></div>
        <div class="metric-icon-box">
            <i class="fas fa-user-plus"></i>
        </div>
        <div class="metric-details">
            <p class="metric-label">New This Month</p>
            <h4 class="metric-value"><?php echo $new_this_month; ?></h4>
        </div>
    </div>
</div>

<div class="panel-card" style="padding: 0; overflow: hidden;">
    <div class="table-responsive">
        <table class="bookings-table">
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Contact Information</th>
                    <th>Address</th>
                    <th>Bookings</th>
                    <th>Joined Date</th>
                    <th style="text-align: right; padding-right: 2rem;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if(mysqli_num_rows($users) > 0): ?>
                    <?php while($row = mysqli_fetch_assoc($users)): ?>
                    <tr>
                        <td>
                            <div class="customer-cell">
                                <div class="customer-avatar" style="overflow: hidden; width: 36px; height: 36px;">
                                    <?php if($row['profile_pic'] && $row['profile_pic'] != 'default_user.png'): ?>
                                        <img src="<?php echo BASE_URL; ?>assets/images/<?php echo $row['profile_pic']; ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                    <?php else: ?>
                                        <?php echo substr($row['full_name'], 0, 1); ?>
                                    <?php endif; ?>
                                </div>
                                <span style="font-weight: 700; color: var(--text-dark);"><?php echo htmlspecialchars($row['full_name']); ?></span>
                            </div>
                        </td>
                        <td>
                            <div class="customer-meta">
                                <p class="customer-name" style="color: var(--text-dark); font-weight: 600; font-size: 0.85rem;"><i class="far fa-envelope" style="color: var(--text-muted); margin-right: 0.25rem;"></i> <?php echo htmlspecialchars($row['email']); ?></p>
                                <p class="customer-subtext"><i class="fas fa-phone" style="color: var(--text-muted); margin-right: 0.25rem;"></i> <?php echo htmlspecialchars($row['phone'] ?? 'Not provided'); ?></p>
                            </div>
                        </td>
                        <td>
                            <p style="font-size: 0.75rem; color: var(--text-muted); max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="<?php echo htmlspecialchars($row['address'] ?? 'No address'); ?>">
                                <?php echo htmlspecialchars($row['address'] ?? 'No address'); ?>
                            </p>
                        </td>
                        <td>
                            <?php if ($row['booking_count'] > 0): ?>
                                <a href="bookings.php?user_id=<?php echo $row['id']; ?>" class="status-pill status-upcoming" style="text-decoration: none; font-weight: 700;">
                                    <span class="status-indicator-dot"></span>
                                    <?php echo $row['booking_count']; ?> Bookings
                                </a>
                            <?php else: ?>
                                <span class="status-pill status-cancelled" style="background-color: #f1f5f9; color: #94a3b8; border-color: #e2e8f0;">
                                    <span class="status-indicator-dot" style="background-color: #cbd5e1;"></span>
                                    No Bookings
                                </span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span style="font-size: 0.75rem; color: var(--text-muted); font-weight: 600;"><?php echo date('M d, Y', strtotime($row['created_at'])); ?></span>
                        </td>
                        <td style="text-align: right; padding-right: 2rem;">
                            <div style="display: flex; justify-content: flex-end; gap: 0.5rem;">
                                <a href="?promote_user=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to promote this customer to Admin?')" class="tour-btn-action edit" title="Promote to Admin" style="background-color: rgba(79, 70, 229, 0.08); color: var(--indigo);">
                                    <i class="fas fa-user-shield text-xs"></i>
                                </a>
                                <a href="?delete_user=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this customer account permanently? All their bookings will also be deleted.')" class="tour-btn-action delete" title="Delete Customer" style="background-color: rgba(244, 63, 94, 0.08);">
                                    <i class="fas fa-trash text-xs"></i>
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
                                    <i class="fas fa-users-slash"></i>
                                </div>
                                <h4 style="font-weight: 800; color: var(--text-dark); margin-bottom: 0.25rem;">No Customers Found</h4>
                                <p style="font-size: 0.85rem; color: var(--text-muted);">No customer accounts match your search query.</p>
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

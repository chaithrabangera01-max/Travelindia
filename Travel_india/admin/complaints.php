<?php
include 'header.php';

// Handle Status Update
if (isset($_GET['id']) && isset($_GET['status'])) {
    $id = intval($_GET['id']);
    $status = mysqli_real_escape_string($conn, $_GET['status']);
    $filter_back = isset($_GET['current_status']) ? '&status=' . $_GET['current_status'] : '';
    
    if (mysqli_query($conn, "UPDATE complaints SET status = '$status' WHERE id = $id")) {
        $message = "Task status successfully updated to " . $status . "!";
        $message_type = "success";
    } else {
        $message = "Error updating task status.";
        $message_type = "error";
    }
}

// Fetch Statistics
$pending_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM complaints WHERE status = 'Pending'"))['count'] ?? 0;
$progress_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM complaints WHERE status = 'In Progress'"))['count'] ?? 0;
$resolved_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM complaints WHERE status = 'Resolved'"))['count'] ?? 0;
$total_count = $pending_count + $progress_count + $resolved_count;

// Filter status
$status_filter = isset($_GET['status']) ? $_GET['status'] : 'All';

$query = "SELECT c.*, u.full_name, u.email FROM complaints c JOIN users u ON c.user_id = u.id";
if ($status_filter !== 'All') {
    $query .= " WHERE c.status = '" . mysqli_real_escape_string($conn, $status_filter) . "'";
}
$query .= " ORDER BY c.created_at DESC";
$complaints = mysqli_query($conn, $query);
?>

<!-- Page Header & Filter Badges -->
<div class="page-header" style="flex-wrap: wrap; gap: 1rem; margin-bottom: 2rem;">
    <div>
        <h3 class="page-title">Support Tasks</h3>
        <p class="page-subtitle">Manage user complaints, requests and inquiries</p>
    </div>
    
    <!-- Filter Badges -->
    <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
        <a href="?status=All" class="btn-primary-lg" style="<?php echo $status_filter === 'All' ? 'background-color: var(--brand-orange);' : 'background-color: #f1f5f9; color: #475569; box-shadow: none;'; ?>">
            All (<?php echo $total_count; ?>)
        </a>
        <a href="?status=Pending" class="btn-primary-lg" style="<?php echo $status_filter === 'Pending' ? 'background-color: var(--amber);' : 'background-color: #f1f5f9; color: #475569; box-shadow: none;'; ?>">
            Pending (<?php echo $pending_count; ?>)
        </a>
        <a href="?status=In Progress" class="btn-primary-lg" style="<?php echo $status_filter === 'In Progress' ? 'background-color: var(--indigo);' : 'background-color: #f1f5f9; color: #475569; box-shadow: none;'; ?>">
            In Progress (<?php echo $progress_count; ?>)
        </a>
        <a href="?status=Resolved" class="btn-primary-lg" style="<?php echo $status_filter === 'Resolved' ? 'background-color: var(--emerald);' : 'background-color: #f1f5f9; color: #475569; box-shadow: none;'; ?>">
            Resolved (<?php echo $resolved_count; ?>)
        </a>
    </div>
</div>

<!-- Alert Message -->
<?php if(isset($message)): ?>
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
            <i class="fas fa-headset"></i>
        </div>
        <div class="metric-details">
            <p class="metric-label">Total Tickets</p>
            <h4 class="metric-value"><?php echo $total_count; ?></h4>
        </div>
    </div>
    
    <div class="metric-card bookings-card" style="--brand-color: var(--amber);">
        <div class="metric-card-bg-blur" style="background-color: var(--amber);"></div>
        <div class="metric-icon-box" style="background-color: rgba(245, 158, 11, 0.1); color: var(--amber);">
            <i class="fas fa-hourglass-half"></i>
        </div>
        <div class="metric-details">
            <p class="metric-label">Pending</p>
            <h4 class="metric-value" style="color: var(--amber);"><?php echo $pending_count; ?></h4>
        </div>
    </div>
    
    <div class="metric-card tasks-card">
        <div class="metric-card-bg-blur"></div>
        <div class="metric-icon-box">
            <i class="fas fa-spinner"></i>
        </div>
        <div class="metric-details">
            <p class="metric-label">In Progress</p>
            <h4 class="metric-value"><?php echo $progress_count; ?></h4>
        </div>
    </div>

    <div class="metric-card revenue-card" style="--brand-color: var(--emerald);">
        <div class="metric-card-bg-blur" style="background-color: var(--emerald);"></div>
        <div class="metric-icon-box" style="background-color: rgba(16, 185, 129, 0.1); color: var(--emerald);">
            <i class="fas fa-circle-check"></i>
        </div>
        <div class="metric-details">
            <p class="metric-label">Resolved</p>
            <h4 class="metric-value" style="color: var(--emerald);"><?php echo $resolved_count; ?></h4>
        </div>
    </div>
</div>

<!-- Support Ticket Feed -->
<div style="display: flex; flex-direction: column; gap: 1.5rem;">
    <?php if(mysqli_num_rows($complaints) > 0): ?>
        <?php while($row = mysqli_fetch_assoc($complaints)): ?>
        <div class="panel-card" style="display: flex; flex-direction: row; gap: 1.5rem; align-items: start; padding: 2rem;">
            <div class="customer-avatar" style="width: 48px; height: 48px; border-radius: 12px; font-size: 1.25rem; background-color: <?php 
                if($row['status'] == 'Pending') echo 'rgba(245, 158, 11, 0.08); border-color: rgba(245, 158, 11, 0.15); color: var(--amber);';
                elseif($row['status'] == 'In Progress') echo 'rgba(79, 70, 229, 0.08); border-color: rgba(79, 70, 229, 0.15); color: var(--indigo);';
                else echo 'rgba(16, 185, 129, 0.08); border-color: rgba(16, 185, 129, 0.15); color: var(--emerald);';
            ?> flex-shrink: 0; display: flex; align-items: center; justify-content: center; border: 1px solid;">
                <i class="fas fa-headset"></i>
            </div>
            
            <div style="flex: 1;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 0.5rem; flex-wrap: wrap; gap: 0.5rem;">
                    <div>
                        <h4 style="font-size: 1.1rem; font-weight: 800; color: var(--text-dark); margin: 0 0 0.15rem 0;"><?php echo htmlspecialchars($row['subject']); ?></h4>
                        <p style="font-size: 0.75rem; color: var(--text-muted); margin: 0;">From: <strong style="color: #475569;"><?php echo htmlspecialchars($row['full_name']); ?></strong> (<?php echo htmlspecialchars($row['email']); ?>)</p>
                    </div>
                    <span class="status-pill <?php 
                        if($row['status'] == 'Pending') echo 'status-upcoming" style="background-color: rgba(245, 158, 11, 0.06); color: var(--amber); border-color: rgba(245, 158, 11, 0.1);';
                        elseif($row['status'] == 'In Progress') echo 'status-upcoming';
                        else echo 'status-completed';
                    ?>">
                        <span class="status-indicator-dot" style="<?php 
                            if($row['status'] == 'Pending') echo 'background-color: var(--amber);';
                        ?>"></span>
                        <?php echo $row['status']; ?>
                    </span>
                </div>
                
                <p style="font-size: 0.85rem; color: #475569; line-height: 1.6; background-color: #f8fafc; padding: 1.25rem; border-radius: 12px; border: 1px solid var(--border-color); margin: 0 0 1.25rem 0; white-space: pre-line;">
                    <?php echo htmlspecialchars($row['message']); ?>
                </p>
                
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
                    <span style="font-size: 0.65rem; color: var(--text-muted); font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;">
                        <i class="far fa-clock" style="margin-right: 0.25rem;"></i> Received on <?php echo date('M d, Y \a\t h:i A', strtotime($row['created_at'])); ?>
                    </span>
                    
                    <div style="display: flex; gap: 0.5rem;">
                        <?php if($row['status'] !== 'In Progress' && $row['status'] !== 'Resolved'): ?>
                            <a href="?id=<?php echo $row['id']; ?>&status=In Progress&current_status=<?php echo $status_filter; ?>" class="btn-primary-lg" style="background-color: rgba(79, 70, 229, 0.08); color: var(--indigo); box-shadow: none; padding: 0.6rem 1.25rem; font-size: 0.75rem;">Mark In Progress</a>
                        <?php endif; ?>
                        <?php if($row['status'] !== 'Resolved'): ?>
                            <a href="?id=<?php echo $row['id']; ?>&status=Resolved&current_status=<?php echo $status_filter; ?>" class="btn-primary-lg" style="background-color: var(--emerald); padding: 0.6rem 1.25rem; font-size: 0.75rem; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);">Mark Resolved</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="panel-card" style="padding: 5rem; text-align: center; border-style: dashed; border-color: var(--text-muted); display: flex; flex-direction: column; align-items: center; justify-content: center;">
            <div class="customer-avatar" style="width: 80px; height: 80px; font-size: 2rem; margin-bottom: 1.5rem; background-color: rgba(16, 185, 129, 0.08); border-color: rgba(16, 185, 129, 0.15); color: var(--emerald);">
                <i class="fas fa-check-double"></i>
            </div>
            <h4 style="font-weight: 800; color: var(--text-dark); margin-bottom: 0.5rem;">All caught up!</h4>
            <p style="color: var(--text-muted); font-size: 0.85rem;">There are no <?php echo htmlspecialchars(strtolower($status_filter)); ?> support tasks at the moment.</p>
        </div>
    <?php endif; ?>
</div>

</main>
</div>
</body>
</html>

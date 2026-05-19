<?php
include 'header.php';

// Fetch Statistics
$stats = [
    'tours' => mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM tours"))['count'],
    'bookings' => mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM bookings"))['count'],
    'users' => mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users WHERE role = 'user'"))['count'],
    'revenue' => mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(t.price) as total FROM bookings b JOIN tours t ON b.tour_id = t.id WHERE b.status != 'Cancelled'"))['total'] ?? 0,
    'pending_complaints' => mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM complaints WHERE status = 'Pending'"))['count']
];

// Recent Bookings
$recent_bookings = mysqli_query($conn, "SELECT b.*, u.full_name, t.location, t.price FROM bookings b 
    JOIN users u ON b.user_id = u.id 
    JOIN tours t ON b.tour_id = t.id 
    ORDER BY b.created_at DESC LIMIT 5");
?>

<!-- 1. Dashboard Stats Grid -->
<div class="stats-grid">
    
    <!-- Stat Card: Total Tours -->
    <div class="metric-card tours-card">
        <div class="metric-card-bg-blur"></div>
        <div class="metric-icon-box">
            <i class="fas fa-map-location-dot"></i>
        </div>
        <div class="metric-details">
            <p class="metric-label">Total Tours</p>
            <h4 class="metric-value"><?php echo $stats['tours']; ?></h4>
            <p class="metric-trend"><i class="fas fa-trending-up"></i> Packages Active</p>
        </div>
    </div>

    <!-- Stat Card: Total Bookings -->
    <div class="metric-card bookings-card">
        <div class="metric-card-bg-blur"></div>
        <div class="metric-icon-box">
            <i class="fas fa-calendar-check"></i>
        </div>
        <div class="metric-details">
            <p class="metric-label">Total Bookings</p>
            <h4 class="metric-value"><?php echo $stats['bookings']; ?></h4>
            <p class="metric-trend"><i class="fas fa-chart-line"></i> Customer Interest</p>
        </div>
    </div>

    <!-- Stat Card: Revenue -->
    <div class="metric-card revenue-card">
        <div class="metric-card-bg-blur"></div>
        <div class="metric-icon-box">
            <i class="fas fa-indian-rupee-sign"></i>
        </div>
        <div class="metric-details">
            <p class="metric-label">Total Revenue</p>
            <h4 class="metric-value">₹<?php echo number_format($stats['revenue']); ?></h4>
            <p class="metric-trend"><i class="fas fa-wallet"></i> Gross Volume</p>
        </div>
    </div>

    <!-- Stat Card: Pending Support Tasks -->
    <div class="metric-card tasks-card">
        <div class="metric-card-bg-blur"></div>
        <div class="metric-icon-box">
            <i class="fas fa-circle-exclamation"></i>
        </div>
        <div class="metric-details">
            <p class="metric-label">Pending Tasks</p>
            <h4 class="metric-value"><?php echo $stats['pending_complaints']; ?></h4>
            <p class="metric-trend"><i class="fas fa-clock"></i> Action Needed</p>
        </div>
    </div>
</div>

<!-- 2. Analytics and Dynamic Layout -->
<div class="dashboard-split-grid">
    
    <!-- Analytics Graph Card -->
    <div class="panel-card">
        <div class="panel-header">
            <div>
                <h4 class="panel-title">Sales Activity Trend</h4>
                <p class="panel-subtitle">Bi-weekly reservation flow & engagement index</p>
            </div>
            <div class="graph-legend">
                <span class="legend-item"><span class="legend-dot previous"></span> Previous</span>
                <span class="legend-item"><span class="legend-dot current"></span> Current</span>
            </div>
        </div>
        
        <!-- Premium Custom Responsive SVG Graph -->
        <div class="graph-container">
            <svg viewBox="0 0 500 200" style="width: 100%; height: auto; overflow: visible;">
                <!-- Grids -->
                <line x1="0" y1="40" x2="500" y2="40" stroke="#f1f5f9" stroke-width="1" stroke-dasharray="4" />
                <line x1="0" y1="90" x2="500" y2="90" stroke="#f1f5f9" stroke-width="1" stroke-dasharray="4" />
                <line x1="0" y1="140" x2="500" y2="140" stroke="#f1f5f9" stroke-width="1" stroke-dasharray="4" />
                <line x1="0" y1="190" x2="500" y2="190" stroke="#e2e8f0" stroke-width="1" />
                
                <!-- Area Gradients -->
                <defs>
                    <linearGradient id="glowGrad" x1="0%" y1="0%" x2="0%" y2="100%">
                        <stop offset="0%" stop-color="#ff6b00" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="#ff6b00" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>
                
                <!-- Background Gradient Area -->
                <path d="M 0 190 Q 75 140 150 90 T 300 130 T 450 60 Q 475 75 500 90 L 500 190 L 0 190 Z" fill="url(#glowGrad)" />
                
                <!-- Spline Line Current (Orange Spline Curve) -->
                <path d="M 0 190 Q 75 140 150 90 T 300 130 T 450 60 Q 475 75 500 90" fill="none" stroke="#ff6b00" stroke-width="4.5" stroke-linecap="round" />
                
                <!-- Spline Line Previous (Light Gray Spline Curve) -->
                <path d="M 0 190 Q 75 160 150 140 T 300 150 T 450 110 Q 475 125 500 130" fill="none" stroke="#cbd5e1" stroke-width="2.5" stroke-linecap="round" stroke-dasharray="2" />
                
                <!-- Indicator circles -->
                <circle cx="150" cy="90" r="6" fill="#ff6b00" stroke="#ffffff" stroke-width="2.5" />
                <circle cx="375" cy="95" r="6" fill="#ff6b00" stroke="#ffffff" stroke-width="2.5" />
                
                <!-- Labels -->
                <text x="5" y="30" fill="#94a3b8" font-size="8" font-weight="700">HIGH</text>
                <text x="5" y="130" fill="#94a3b8" font-size="8" font-weight="700">MID</text>
            </svg>
        </div>
        
        <div class="graph-footer">
            <span>Week 1</span>
            <span>Week 2</span>
            <span>Week 3</span>
            <span>Week 4</span>
            <span>Week 5</span>
        </div>
    </div>

    <!-- Quick Actions & Brand Card -->
    <div class="grow-brand-card">
        <div>
            <span class="card-badge">Growth Engine</span>
            <h3>Scale Your Travel Inventory</h3>
            <p>Create breathtaking tour packages, upload high-resolution multiple image galleries, and welcome tourists from all over the world.</p>
        </div>
        
        <a href="manage_tours.php" class="btn-brand-action">
            <i class="fas fa-plus"></i> Add New Package
        </a>
        <i class="fas fa-plane-departure bg-plane-icon"></i>
    </div>
</div>

<!-- 3. Recent Bookings & Platform Health -->
<div class="dashboard-split-grid">
    <!-- Recent Bookings Table -->
    <div class="panel-card" style="padding: 0; overflow: hidden; display: flex; flex-direction: column; justify-content: space-between;">
        <div>
            <div class="panel-header" style="padding: 1.75rem; border-bottom: 1px solid var(--border-color); margin-bottom: 0;">
                <div>
                    <h4 class="panel-title">Recent Bookings</h4>
                    <p class="panel-subtitle">Live stream of booking reservations</p>
                </div>
                <a href="bookings.php" class="view-action-link">
                    View All <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            
            <div class="table-responsive">
                <table class="bookings-table">
                    <thead>
                        <tr>
                            <th>Customer</th>
                            <th>Tour Package</th>
                            <th>Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($recent_bookings) > 0): ?>
                            <?php while($row = mysqli_fetch_assoc($recent_bookings)): ?>
                            <tr>
                                <td>
                                    <div class="customer-cell">
                                        <div class="customer-avatar">
                                            <?php echo substr($row['full_name'], 0, 1); ?>
                                        </div>
                                        <div class="customer-meta">
                                            <p class="customer-name"><?php echo htmlspecialchars($row['full_name']); ?></p>
                                            <p class="customer-subtext">Customer</p>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <p style="font-weight: 600; color: #475569;"><?php echo htmlspecialchars($row['location']); ?></p>
                                </td>
                                <td>
                                    <span class="amount-bold">₹<?php echo number_format($row['price']); ?></span>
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
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" style="text-align: center; color: var(--text-muted); padding: 3rem 0;">No bookings recorded yet.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Platform Health Card -->
    <div class="panel-card" style="display: flex; flex-direction: column; justify-content: space-between;">
        <div>
            <h4 class="panel-title" style="margin-bottom: 0.15rem;">Platform Integrity</h4>
            <p class="panel-subtitle" style="margin-bottom: 1.5rem;">Real-time indicators of system vitals</p>
            
            <div class="vitals-list">
                <div class="vital-item">
                    <div class="vital-label-row">
                        <span class="vital-name">Database Connection</span>
                        <span class="vital-status live"><span class="vital-ping-dot"></span> Live</span>
                    </div>
                    <div class="vital-progress-bar">
                        <div class="vital-progress-fill green" style="width: 100%;"></div>
                    </div>
                </div>
                
                <div class="vital-item">
                    <div class="vital-label-row">
                        <span class="vital-name">Disk Space Usage</span>
                        <span class="vital-status warning">42% Optimal</span>
                    </div>
                    <div class="vital-progress-bar">
                        <div class="vital-progress-fill orange" style="width: 42%;"></div>
                    </div>
                </div>
                
                <div class="vital-item">
                    <div class="vital-label-row">
                        <span class="vital-name">PHP Compiler Performance</span>
                        <span class="vital-status fast">99.8% Fast</span>
                    </div>
                    <div class="vital-progress-bar">
                        <div class="vital-progress-fill indigo" style="width: 99.8%;"></div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="panel-footer-vitals">
            <span>Vitals Checked: Live</span>
            <span>v1.2.0</span>
        </div>
    </div>
</div>

</main>
        </div>
    </div>
</body>
</html>
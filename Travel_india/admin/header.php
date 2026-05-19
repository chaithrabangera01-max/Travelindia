<?php
ob_start();
// Prevent browser caching of admin dashboard pages
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

require_once '../config/db.php';

// Ensure user is logged in and is an admin
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: " . BASE_URL . "auth/login.php");
    exit();
}

$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - TravelIndia</title>
    <!-- FontAwesome and Outfit Fonts -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Premium Local Vanilla CSS (No Tailwind) -->
    <link rel="stylesheet" href="../assets/css/admin.css?v=<?php echo time(); ?>">
</head>
<body>

    <!-- Sidebar -->
    <aside class="admin-sidebar">
        <div class="sidebar-logo">
            <div class="logo-icon-bg">
                <i class="fas fa-umbrella-beach text-white text-xl"></i>
            </div>
            <h1 class="logo-text">Travel<span>India</span></h1>
        </div>

        <nav class="sidebar-nav">
            <a href="dashboard.php" class="sidebar-link <?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
                <i class="fas fa-chart-line"></i>
                <span>Overview</span>
            </a>
            <a href="manage_tours.php" class="sidebar-link <?php echo $current_page == 'manage_tours.php' ? 'active' : ''; ?>">
                <i class="fas fa-map-location-dot"></i>
                <span>Tour Packages</span>
            </a>
            <a href="bookings.php" class="sidebar-link <?php echo $current_page == 'bookings.php' ? 'active' : ''; ?>">
                <i class="fas fa-suitcase-rolling"></i>
                <span>Bookings</span>
            </a>
            <a href="users.php" class="sidebar-link <?php echo $current_page == 'users.php' ? 'active' : ''; ?>">
                <i class="fas fa-users"></i>
                <span>Customers</span>
            </a>
            <a href="complaints.php" class="sidebar-link <?php echo $current_page == 'complaints.php' ? 'active' : ''; ?>">
                <i class="fas fa-headset"></i>
                <span>Support Tasks</span>
            </a>
        </nav>

        <div class="sidebar-footer">
            <a href="<?php echo BASE_URL; ?>auth/logout.php" class="signout-btn">
                <i class="fas fa-right-from-bracket"></i>
                <span>Sign Out</span>
            </a>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="admin-main-wrapper">
        <!-- Top Navbar -->
        <header class="admin-header">
            <div class="header-title">
                <h2>
                    <?php 
                        if($current_page == 'dashboard.php') echo 'Dashboard Overview';
                        elseif($current_page == 'manage_tours.php') echo 'Manage Tour Packages';
                        elseif($current_page == 'bookings.php') echo 'Manage Bookings';
                        elseif($current_page == 'users.php') echo 'Customer Directory';
                        elseif($current_page == 'complaints.php') echo 'Support Requests';
                    ?>
                </h2>
                <p>Manage your platform efficiently</p>
            </div>

            <div class="header-right">
                <a href="<?php echo BASE_URL; ?>" class="view-site-link">
                    <i class="fas fa-eye"></i> View Website
                </a>
                <div class="header-divider"></div>
                <div class="profile-card">
                    <div class="profile-info">
                        <p class="profile-name"><?php echo htmlspecialchars($_SESSION['full_name']); ?></p>
                        <p class="profile-role">Administrator</p>
                    </div>
                    <div class="profile-avatar">
                        <?php echo substr($_SESSION['full_name'], 0, 1); ?>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Wrapper -->
        <main class="admin-content">

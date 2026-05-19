<?php 
// session_start() is now handled globally in config/db.php
require_once __DIR__ . '/../config/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TravelIndia - Explore Incredible India</title>
    
    <!-- Premium Custom CSS (Replaces Frameworks) -->
    
    <!-- Google Fonts: Inter & Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Outfit:wght@400;700;900&display=swap" rel="stylesheet">
    
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Custom CSS Link (v4 - Global Banner Update) -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css?v=<?php echo time(); ?>">
    
    <style>
        /* Custom Orange and Blue branding from the logo */
        :root {
            --brand-orange: #ff6b00;
            --brand-blue: #001d3d;
        }
        .text-brand-orange { color: var(--brand-orange); }
        .bg-brand-orange { background-color: var(--brand-orange); }
        .text-brand-blue { color: var(--brand-blue); }
    </style>
</head>
<body class="bg-gray-50 font-sans">

    <!-- Main Navigation -->
    <header>
        <div class="container flex justify-between items-center">
            
            <!-- Logo Section -->
            <a href="<?php echo BASE_URL; ?>index.php" class="flex items-center gap-2 group">
                <div class="relative w-10 h-10 flex items-center justify-center" style="position: relative; width: 40px; height: 40px; background: #f0f7ff; border-radius: 50%;">
                    <i class="fas fa-umbrella-beach text-2xl text-brand-orange"></i>
                </div>
                <div>
                    <h1 class="text-xl font-bold text-brand-blue" style="font-size: 1.25rem; line-height: 1;">
                        Travel<span class="text-brand-orange">India</span>
                    </h1>
                    <p style="font-size: 9px; color: var(--brand-orange); font-weight: 800; text-transform: uppercase; letter-spacing: -0.5px;">
                        Explore Incredible India
                    </p>
                </div>
            </a>

            <!-- Desktop Menu -->
            <nav class="nav-links">
                <?php 
                    $current_page = basename($_SERVER['PHP_SELF']); 
                    // Special case for root index
                    $is_home = ($current_page == 'index.php' && strpos($_SERVER['PHP_SELF'], 'pages/') === false);
                ?>
                <a href="<?php echo BASE_URL; ?>index.php" class="<?php echo $is_home ? 'active' : ''; ?>">Home</a>
                <a href="<?php echo BASE_URL; ?>pages/tours.php" class="<?php echo ($current_page == 'tours.php') ? 'active' : ''; ?>">Tours</a>
                <a href="<?php echo BASE_URL; ?>pages/about.php" class="<?php echo ($current_page == 'about.php') ? 'active' : ''; ?>">About Us</a>
                <a href="<?php echo BASE_URL; ?>pages/contact.php" class="<?php echo ($current_page == 'contact.php') ? 'active' : ''; ?>">Contact Us</a>
                <a href="<?php echo BASE_URL; ?>pages/bookings.php" class="<?php echo ($current_page == 'bookings.php') ? 'active' : ''; ?>">Our Bookings</a>
            </nav>

            <!-- CTA Button -->
            <div class="flex items-center gap-4">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <div class="user-profile-pill">
                        <div class="user-avatar">
                            <i class="fas fa-user-circle"></i>
                        </div>
                        <div class="user-info">
                            <span class="user-name">Hi, <?php echo htmlspecialchars(explode(' ', $_SESSION['full_name'])[0]); ?></span>
                            <span class="user-role">Member Account</span>
                        </div>
                        <a href="<?php echo BASE_URL; ?>auth/logout.php" class="user-logout-icon" title="Logout">
                            <i class="fas fa-power-off"></i>
                        </a>
                    </div>
                <?php else: ?>
                    <a href="<?php echo BASE_URL; ?>auth/login.php" class="font-bold text-brand-blue" style="font-size: 0.875rem;">Login</a>
                    <a href="<?php echo BASE_URL; ?>pages/tours.php" class="btn btn-primary" style="border-radius: 20px; font-size: 0.8rem; padding: 0.6rem 1.5rem;">
                        Book Now
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <!-- Content starts here... -->

    <script>
        // 1. Scroll Reveal Logic (Intersection Observer)
        const revealCallback = (entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                }
            });
        };

        const observer = new IntersectionObserver(revealCallback, {
            threshold: 0.1
        });

        // Apply reveal to sections automatically
        document.addEventListener('DOMContentLoaded', () => {
            const elements = document.querySelectorAll('section, .grid > div, .card, .reveal, .reveal-left, .reveal-right, .reveal-up, .reveal-scale');
            elements.forEach(el => {
                el.classList.add('reveal');
                observer.observe(el);
            });
        });
    </script>
<?php 
// Include header and DB connection
include 'components/header.php'; 
?>

<!-- 0. Success Alerts -->
<?php if (isset($_GET['login']) && $_GET['login'] == 'success'): ?>
    <div id="loginAlert" style="position: fixed; top: 100px; right: 20px; z-index: 9999; background: #f0fff4; color: #2f855a; padding: 1.2rem 2rem; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); border-left: 5px solid #48bb78; display: flex; align-items: center; gap: 15px; animation: slideIn 0.5s ease-out;">
        <i class="fas fa-check-circle" style="font-size: 1.5rem;"></i>
        <div>
            <p style="font-weight: 800; margin: 0; font-size: 0.9rem;">Login Successful!</p>
            <p style="margin: 0; font-size: 0.75rem; opacity: 0.8;">Welcome back to TravelIndia.</p>
        </div>
    </div>
    <script>
        setTimeout(() => {
            const alert = document.getElementById('loginAlert');
            alert.style.transition = '0.5s opacity';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        }, 4000);
    </script>
    <style>
        @keyframes slideIn { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
        
        /* Cinematic Hero Fallback (Bypasses Cache) */
        .hero { position: relative; height: 90vh; overflow: hidden; display: flex; align-items: center; }
        .hero-bg { 
            position: absolute; top: 0; left: 0; width: 100%; height: 100%; z-index: 1;
            background-size: cover; background-position: center;
            animation: kenBurnsDirect 20s ease-in-out infinite alternate !important;
        }
        @keyframes kenBurnsDirect { 0% { transform: scale(1); } 100% { transform: scale(1.15); } }
        .hero-overlay { 
            position: absolute; top: 0; left: 0; width: 100%; height: 100%; z-index: 2;
            background: linear-gradient(135deg, rgba(0,29,61,0.7) 0%, rgba(0,29,61,0.2) 100%) !important;
        }
        .hero .container { position: relative; z-index: 3; }
    </style>
<?php endif; ?>

<!-- 1. Hero Section (Cinematic Reveal) -->
<section class="hero">
    <div class="hero-bg" style="background-image: url('<?php echo BASE_URL; ?>assets/images/taj_mahal.jpeg');"></div>
    <div class="hero-overlay"></div>
    <div class="container">
        <div class="hero-content">
            <h2 class="reveal-left" style="margin-top: 50px;">EXPLORE<br>INCREDIBLE INDIA</h2>
            <p class="reveal-left delay-1">Discover the beauty, culture and heritage of India with our all over India tour packages.</p>
            <div class="reveal-left delay-2">
                <a href="pages/tours.php" class="btn btn-primary" style="padding: 1rem 2.5rem; border-radius: 4px;">Book Your Journey</a>
            </div>
        </div>
    </div>
</section>

<!-- 2. Our Team Section (Synchronized Entrance) -->
<section class="team-section" style="padding: 100px 0; background: white;">
    <div class="container">
        <div class="grid grid-md-3 items-center gap-8">
            <!-- Left: Text Area -->
            <div style="grid-column: span 1;">
                <div class="reveal-left" style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
                    <span style="font-size: 10px; font-weight: 900; color: var(--brand-orange); text-transform: uppercase;">Our Team</span>
                    <span style="width: 30px; height: 1px; background: var(--brand-orange);"></span>
                </div>
                <h3 class="reveal-left delay-1" style="font-size: 2.2rem; font-weight: 800; line-height: 1.1; margin-bottom: 1.5rem; color: var(--brand-blue);">The People Behind<br>Your Journey</h3>
                <p class="reveal-left delay-2" style="font-size: 0.85rem; color: var(--text-gray); max-width: 350px;">We are a passionate team of travel enthusiasts dedicated to making your journey across India memorable and hassle-free.</p>
            </div>

            <!-- Center: Icons Area -->
            <div class="reveal-up delay-1" style="grid-column: span 1; display: flex; flex-wrap: wrap; gap: 1rem; justify-content: center;">
                <div class="team-icon-item">
                    <div class="team-icon-circle"><i class="fas fa-users"></i></div>
                    <h5>Expert Team</h5>
                    <p>Experienced travel professionals</p>
                </div>
                <div class="team-icon-item">
                    <div class="team-icon-circle"><i class="fas fa-award"></i></div>
                    <h5>Best Services</h5>
                    <p>We ensure best services for you</p>
                </div>
                <div class="team-icon-item">
                    <div class="team-icon-circle"><i class="fas fa-shield-alt"></i></div>
                    <h5>Trusted & Safe</h5>
                    <p>Your safety and trust is our priority</p>
                </div>
                <div class="team-icon-item">
                    <div class="team-icon-circle"><i class="fas fa-headset"></i></div>
                    <h5>24/7 Support</h5>
                    <p>We are always here to help you</p>
                </div>
            </div>

            <!-- Right: Team Photo -->
            <div class="reveal-right" style="grid-column: span 1;">
                <div class="img-hover-zoom" style="border-radius: 12px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                    <img src="<?php echo BASE_URL; ?>assets/images/team_main.jpeg" alt="Team" style="width: 100%; height: auto; display: block;">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 3. Popular Destinations Section (Modern Reveal) -->
<section class="popular-destinations" style="padding: 80px 0 100px; background: #f8f9fa;">
    <div class="container">
        <div class="section-title reveal-up">
            <p style="font-size: 10px; text-align: center; color: var(--brand-orange); font-weight: 800; letter-spacing: 2px;">POPULAR DESTINATIONS</p>
            <h3 class="animated-underline" style="text-align: center; font-size: 2.2rem; margin-top: 10px; margin-bottom: 10px; display: block; width: fit-content; margin: 10px auto;">Explore Top Destinations in India</h3>
            <div style="width: 60px; height: 3px; background: var(--brand-orange); margin: 0 auto 50px; border-radius: 5px;"></div>
        </div>

        <div class="grid grid-md-3 grid-lg-4 gap-8">
            <?php
            $destinations = [
                ['name' => 'Goa', 'img' => 'goa.jpeg'],
                ['name' => 'Kerala', 'img' => 'kerala.jpeg'],
                ['name' => 'Manali', 'img' => 'manali.jpeg'],
                ['name' => 'Kashmir', 'img' => 'kashmir.jpeg'],
                ['name' => 'Jaipur', 'img' => 'jaipur.jpeg'],
                ['name' => 'Mumbai', 'img' => 'mumbai.jpeg'],
                ['name' => 'Delhi', 'img' => 'delhi.jpeg'],
                ['name' => 'Ladakh', 'img' => 'ladakh.jpeg'],
                ['name' => 'Andaman', 'img' => 'andaman.jpeg'],
                ['name' => 'Ooty', 'img' => 'ooty.jpeg'],
                ['name' => 'Darjeeling', 'img' => 'darjeeling.jpeg'],
                ['name' => 'Varanasi', 'img' => 'varanasi.jpeg']
            ];

            foreach ($destinations as $dest) {
                echo '
                <a href="pages/tours.php?search='.urlencode($dest['name']).'" class="dest-card img-hover-zoom reveal-scale" style="box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-radius: 12px; overflow: hidden; background: white; display: block; text-decoration: none; transition: transform 0.3s;">
                    <div style="height: 250px; overflow: hidden;">
                        <img src="'.BASE_URL.'assets/images/'.$dest['img'].'" alt="'.$dest['name'].'" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div class="dest-card-overlay" style="padding: 1.5rem; text-align: center;">
                        <span class="dest-card-name" style="font-weight: 800; color: var(--brand-blue); font-size: 1.1rem;">'.$dest['name'].'</span>
                        <p style="font-size: 0.7rem; color: var(--brand-orange); font-weight: 700; margin-top: 5px; text-transform: uppercase; margin-bottom: 0;">Explore Destination <i class="fas fa-arrow-right ml-1"></i></p>
                    </div>
                </a>';
            }
            ?>
        </div>
    </div>
</section>

<?php include 'components/footer.php'; ?>
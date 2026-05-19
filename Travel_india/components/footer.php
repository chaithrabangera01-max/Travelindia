    <!-- Footer Section -->
    <footer>
        <div class="container footer-grid">
            <!-- Brand Info -->
            <div class="footer-info">
                <a href="<?php echo BASE_URL; ?>index.php" class="flex items-center gap-2" style="margin-bottom: 1.5rem;">
                    <i class="fas fa-umbrella-beach text-2xl text-brand-orange"></i>
                    <h2 class="text-xl font-bold">Travel<span class="text-brand-orange">India</span></h2>
                </a>
                <p class="text-gray-400 text-sm">
                    Discover the hidden gems of India with our expertly curated travel experiences. Your journey to Incredible India starts here.
                </p>
                <div class="flex gap-4 mt-8" style="margin-top: 2rem;">
                    <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h4 class="footer-title">Quick Links</h4>
                <ul class="footer-links">
                    <li><a href="<?php echo BASE_URL; ?>index.php">Home</a></li>
                    <li><a href="<?php echo BASE_URL; ?>pages/tours.php">Tours</a></li>
                    <li><a href="<?php echo BASE_URL; ?>pages/about.php">About Us</a></li>
                    <li><a href="<?php echo BASE_URL; ?>pages/contact.php">Contact Us</a></li>
                </ul>
            </div>

            <!-- Support -->
            <div>
                <h4 class="footer-title">Support</h4>
                <ul class="footer-links">
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Terms & Conditions</a></li>
                    <li><a href="<?php echo BASE_URL; ?>pages/bookings.php">My Bookings</a></li>
                    <li><a href="#">FAQ</a></li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div>
                <h4 class="footer-title">Contact Info</h4>
                <ul class="footer-links">
                    <li class="flex gap-2">
                        <i class="fas fa-map-marker-alt text-brand-orange"></i>
                        <span>123 Adventure Street, New Delhi, India</span>
                    </li>
                    <li class="flex gap-2">
                        <i class="fas fa-phone-alt text-brand-orange"></i>
                        <span>+91 98765 43210</span>
                    </li>
                    <li class="flex gap-2">
                        <i class="fas fa-envelope text-brand-orange"></i>
                        <span>info@travelindia.com</span>
                    </li>
                </ul>
            </div>
        </div>
        
        <div class="container" style="margin-top: 4rem; padding-top: 2rem; border-top: 1px solid rgba(255,255,255,0.1); text-align: center;">
            <p class="text-gray-500">&copy; <?php echo date('Y'); ?> TravelIndia. All rights reserved. | Crafted with <i class="fas fa-heart text-red-500"></i> for Incredible India.</p>
        </div>
    </footer>

    <!-- Scripts -->
    <script>
        // Smooth scroll implementation
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    </script>
</body>
</html>
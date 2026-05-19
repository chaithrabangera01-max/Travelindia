<?php 
// Include header and DB connection
include '../components/header.php'; 
?>

<!-- 1. Page Banner -->
<section class="page-banner">
    <div class="banner-bg" style="background-image: url('<?php echo BASE_URL; ?>assets/images/contact_us.jpeg');"></div>
    <div class="banner-overlay"></div>
    <div class="container">
        <h2 class="reveal-left" style="font-size: 3rem; font-weight: 800; margin-bottom: 0.5rem; text-transform: uppercase;">Contact Us</h2>
        <p class="reveal-left delay-1" style="font-size: 1rem; opacity: 0.9; max-width: 450px;">We're here to help you plan your dream trip. Reach out to our travel experts today.</p>
    </div>
</section>

<!-- 2. Contact Grid Section -->
<section style="padding: 100px 0; background: white;">
    <div class="container">
        <div class="grid grid-md-2 gap-12">
            
            <!-- Left: Contact Info -->
            <div class="reveal-left">
                <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
                    <span style="font-size: 10px; font-weight: 900; color: var(--brand-orange); text-transform: uppercase;">Get In Touch</span>
                    <span style="width: 30px; height: 1px; background: var(--brand-orange);"></span>
                </div>
                <h3 style="font-size: 2.5rem; font-weight: 800; line-height: 1.1; margin-bottom: 1.5rem; color: var(--brand-blue);">We'd Love To Hear <br>From You</h3>
                
                <div style="display: flex; flex-direction: column; gap: 2rem; margin-top: 3rem;">
                    <div style="display: flex; gap: 1.5rem; align-items: flex-start;">
                        <div style="width: 50px; height: 50px; background: #fff5f0; color: var(--brand-orange); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; min-width: 50px;">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div>
                            <h4 style="font-size: 1.1rem; font-weight: 800; color: var(--brand-blue); margin-bottom: 5px;">Our Office</h4>
                            <p style="font-size: 0.9rem; color: var(--text-gray);">123 Travel Lane, Connaught Place, New Delhi, India</p>
                        </div>
                    </div>
                    <div style="display: flex; gap: 1.5rem; align-items: flex-start;">
                        <div style="width: 50px; height: 50px; background: #f0f7ff; color: var(--brand-blue); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; min-width: 50px;">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <div>
                            <h4 style="font-size: 1.1rem; font-weight: 800; color: var(--brand-blue); margin-bottom: 5px;">Phone Number</h4>
                            <p style="font-size: 0.9rem; color: var(--text-gray);">+91 98765 43210 / +91 11 2345 6789</p>
                        </div>
                    </div>
                    <div style="display: flex; gap: 1.5rem; align-items: flex-start;">
                        <div style="width: 50px; height: 50px; background: #f0fff4; color: #38a169; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; min-width: 50px;">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div>
                            <h4 style="font-size: 1.1rem; font-weight: 800; color: var(--brand-blue); margin-bottom: 5px;">Email Support</h4>
                            <p style="font-size: 0.9rem; color: var(--text-gray);">support@travelindia.com / info@travelindia.com</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Contact Form -->
            <div class="reveal-right">
                <div style="background: white; padding: 3rem; border-radius: 20px; box-shadow: 0 20px 60px rgba(0,0,0,0.08); border: 1px solid #f0f0f0;">
                    <form action="../actions/contact_process.php" method="POST" style="display: flex; flex-direction: column; gap: 1.5rem;">
                        <div class="grid grid-md-2 gap-6">
                            <div>
                                <label style="font-size: 0.75rem; font-weight: 800; color: var(--brand-blue); display: block; margin-bottom: 0.5rem;">Full Name</label>
                                <input type="text" name="name" placeholder="John Doe" required style="width: 100%; padding: 0.8rem; border-radius: 8px; border: 1px solid #ddd; outline: none;">
                            </div>
                            <div>
                                <label style="font-size: 0.75rem; font-weight: 800; color: var(--brand-blue); display: block; margin-bottom: 0.5rem;">Email Address</label>
                                <input type="email" name="email" placeholder="john@example.com" required style="width: 100%; padding: 0.8rem; border-radius: 8px; border: 1px solid #ddd; outline: none;">
                            </div>
                        </div>
                        <div>
                            <label style="font-size: 0.75rem; font-weight: 800; color: var(--brand-blue); display: block; margin-bottom: 0.5rem;">Subject</label>
                            <input type="text" name="subject" placeholder="Inquiry about Goa tour" required style="width: 100%; padding: 0.8rem; border-radius: 8px; border: 1px solid #ddd; outline: none;">
                        </div>
                        <div>
                            <label style="font-size: 0.75rem; font-weight: 800; color: var(--brand-blue); display: block; margin-bottom: 0.5rem;">Message</label>
                            <textarea name="message" rows="5" placeholder="Tell us about your travel plans..." required style="width: 100%; padding: 0.8rem; border-radius: 8px; border: 1px solid #ddd; outline: none; resize: none;"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1rem; border-radius: 8px; font-weight: 800;">Send Message</button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- 3. Google Map Section -->
<section class="reveal-up" style="height: 450px; background: #eee;">
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3501.918942200547!2d77.216721!3d28.631451!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390cfd3997e00a91%3A0xf63989e5a5933d07!2sConnaught%20Place%2C%20New%20Delhi%2C%20Delhi%20110001!5e0!3m2!1sen!2sin!4v1600000000000" width="100%" height="100%" frameborder="0" style="border:0;" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>
</section>

<?php include '../components/footer.php'; ?>
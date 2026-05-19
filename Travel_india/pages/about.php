<?php
// Include header and DB connection
include '../components/header.php';
?>

<style>
    .about-page-wrapper {
        font-family: 'Inter', sans-serif !important;
        color: #1e293b !important;
    }

    .page-banner {
        position: relative;
        height: 450px;
        overflow: hidden;
        display: flex;
        align-items: center;
        color: white;
    }

    .banner-bg {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 1;
        background-size: cover;
        background-position: center;
        animation: kenBurnsBanner 15s ease-in-out infinite alternate;
    }

    @keyframes kenBurnsBanner {
        0% {
            transform: scale(1);
        }

        100% {
            transform: scale(1.1);
        }
    }

    .banner-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 2;
        background: rgba(0, 29, 61, 0.3) !important;
    }

    .page-banner .container {
        position: relative;
        z-index: 3;
    }
</style>

<div class="about-page-wrapper">

    <!-- 1. Hero Banner (Exact Image Match) -->
    <section class="page-banner">
        <div class="banner-bg"
            style="background-image: url('https://images.unsplash.com/photo-1598091383021-15ddea10925d?auto=format&fit=crop&w=1920&q=80');">
        </div>
        <div class="banner-overlay" style="background: rgba(0,29,61,0.3);"></div>
        <div class="container" style="position: relative; z-index: 10; padding-top: 50px;">
            <h1 class="reveal-left"
                style="font-size: 5rem; font-weight: 900; color: white; margin-bottom: 5px; letter-spacing: -2px;">About
                Us</h1>
            <div class="reveal-left" style="width: 50px; height: 4px; background: #ff6b00; margin-bottom: 30px;"></div>
            <p class="reveal-left delay-1"
                style="color: white; font-size: 1.1rem; max-width: 450px; line-height: 1.6; opacity: 0.95;">Your trusted
                travel partner for exploring the incredible beauty of India.</p>
        </div>
    </section>

    <!-- 2. Our Story Section - VERTICAL LAYOUT -->
    <section style="padding: 100px 0; background: white;">
        <div class="container">
            <div style="display: flex; flex-direction: column; gap: 3rem; align-items: center;">
                <div class="reveal-left">
                    <span
                        style="font-size: 0.75rem; font-weight: 800; color: #ff6b00; text-transform: uppercase; letter-spacing: 2px;">OUR
                        STORY</span>
                    <h2
                        style="font-size: 2.2rem; font-weight: 900; color: #001d3d; margin: 15px 0 25px; line-height: 1.2;">
                        Making Travel Memorable <br>Across India</h2>
                    <div style="color: #475569; font-size: 0.9rem; line-height: 1.8;">
                        <p style="margin-bottom: 1.2rem;">At Travel India, we believe that travel is not just about
                            visiting places, it's about creating memories that last a lifetime. Our mission is to make
                            your journeys across India comfortable, enjoyable and truly unforgettable.</p>
                        <p>With a passionate team and carefully crafted tour packages, we bring you closer to the rich
                            culture, heritage, and natural beauty of our amazing country.</p>
                    </div>
                </div>
                <div class="reveal-right" style="width: 100%; max-width: 600px;">
                    <div
                        style="border-radius: 20px; overflow: hidden; box-shadow: 0 20px 50px rgba(0,0,0,0.1); height: 250px;">
                        <img src="<?php echo BASE_URL; ?>assets/images/india_gate.jpeg"
                            style="width: 100%; height: 100%; object-fit: cover; display: block;">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. Why Choose Us? - VERTICAL LAYOUT -->
    <section style="padding: 100px 0; background: white; text-align: center;">
        <div class="container">
            <h3 class="reveal-up" style="font-size: 2rem; font-weight: 900; color: #001d3d; margin-bottom: 15px;">Why
                Choose Us?</h3>
            <div class="reveal-up" style="width: 40px; height: 2px; background: #ff6b00; margin: 0 auto 60px;"></div>

            <div style="display: flex; flex-direction: column; gap: 2rem; max-width: 600px; margin: 0 auto;">
                <!-- Card 1 -->
                <div class="reveal-up delay-1"
                    style="padding: 3rem 1.5rem; border-radius: 15px; border: 1px solid #f1f5f9; background: #fff; box-shadow: 0 4px 20px rgba(0,0,0,0.02);">
                    <div
                        style="width: 60px; height: 60px; background: #fff7ed; color: #ea580c; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; font-size: 1.5rem;">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h4 style="font-size: 1rem; font-weight: 800; color: #001d3d; margin-bottom: 12px;">Trusted &
                        Reliable</h4>
                    <p style="font-size: 0.8rem; color: #64748b; line-height: 1.6;">We are a trusted travel company with
                        happy travelers across India.</p>
                </div>
                <!-- Card 2 -->
                <div class="reveal-up delay-2"
                    style="padding: 3rem 1.5rem; border-radius: 15px; border: 1px solid #f1f5f9; background: #fff; box-shadow: 0 4px 20px rgba(0,0,0,0.02);">
                    <div
                        style="width: 60px; height: 60px; background: #fff7ed; color: #ea580c; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; font-size: 1.5rem;">
                        <i class="fas fa-medal"></i>
                    </div>
                    <h4 style="font-size: 1rem; font-weight: 800; color: #001d3d; margin-bottom: 12px;">Best Price
                        Guarantee</h4>
                    <p style="font-size: 0.8rem; color: #64748b; line-height: 1.6;">We offer the best packages at
                        unbeatable prices with no hidden charges.</p>
                </div>
                <!-- Card 3 -->
                <div class="reveal-up delay-3"
                    style="padding: 3rem 1.5rem; border-radius: 15px; border: 1px solid #f1f5f9; background: #fff; box-shadow: 0 4px 20px rgba(0,0,0,0.02);">
                    <div
                        style="width: 60px; height: 60px; background: #fff7ed; color: #ea580c; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; font-size: 1.5rem;">
                        <i class="fas fa-headset"></i>
                    </div>
                    <h4 style="font-size: 1rem; font-weight: 800; color: #001d3d; margin-bottom: 12px;">24/7 Support
                    </h4>
                    <p style="font-size: 0.8rem; color: #64748b; line-height: 1.6;">Our support team is available 24/7
                        to assist you on your journey.</p>
                </div>
                <!-- Card 4 -->
                <div class="reveal-up delay-4"
                    style="padding: 3rem 1.5rem; border-radius: 15px; border: 1px solid #f1f5f9; background: #fff; box-shadow: 0 4px 20px rgba(0,0,0,0.02);">
                    <div
                        style="width: 60px; height: 60px; background: #fff7ed; color: #ea580c; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; font-size: 1.5rem;">
                        <i class="fas fa-location-dot"></i>
                    </div>
                    <h4 style="font-size: 1rem; font-weight: 800; color: #001d3d; margin-bottom: 12px;">Curated
                        Experiences</h4>
                    <p style="font-size: 0.8rem; color: #64748b; line-height: 1.6;">Carefully designed tours for a
                        unique and memorable experience.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. Meet Our Team - VERTICAL LAYOUT -->
    <section style="padding: 80px 0; background: white; text-align: center;">
        <div class="container">
            <h3 class="reveal-up" style="font-size: 2rem; font-weight: 900; color: #001d3d; margin-bottom: 15px;">Meet
                Our Team</h3>
            <div class="reveal-up" style="width: 40px; height: 2px; background: #ff6b00; margin: 0 auto 60px;"></div>

            <div style="display: flex; flex-direction: column; gap: 3rem; max-width: 500px; margin: 0 auto;">
                <!-- Team Member 1 -->
                <div class="reveal-scale delay-1">
                    <div
                        style="background: #f8fafc; border-radius: 15px; overflow: hidden; margin-bottom: 20px; border: 1px solid #f1f5f9; height: 200px;">
                        <img src="<?php echo BASE_URL; ?>assets/images/team_main.jpeg"
                            style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <h5 style="font-size: 1.1rem; font-weight: 800; color: #001d3d; margin-bottom: 5px;">Rohit Sharma
                    </h5>
                    <p style="font-size: 0.8rem; color: #64748b; font-weight: 600;">Founder & CEO</p>
                </div>
                <!-- Team Member 2 -->
                <div class="reveal-scale delay-2">
                    <div
                        style="background: #f8fafc; border-radius: 15px; overflow: hidden; margin-bottom: 20px; border: 1px solid #f1f5f9; height: 200px;">
                        <img src="<?php echo BASE_URL; ?>assets/images/priya.jpeg"
                            style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <h5 style="font-size: 1.1rem; font-weight: 800; color: #001d3d; margin-bottom: 5px;">Priya Verma
                    </h5>
                    <p style="font-size: 0.8rem; color: #64748b; font-weight: 600;">Travel Consultant</p>
                </div>
                <!-- Team Member 3 -->
                <div class="reveal-scale delay-3">
                    <div
                        style="background: #f8fafc; border-radius: 15px; overflow: hidden; margin-bottom: 20px; border: 1px solid #f1f5f9; height: 200px;">
                        <img src="<?php echo BASE_URL; ?>assets/images/reena.jpeg"
                            style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <h5 style="font-size: 1.1rem; font-weight: 800; color: #001d3d; margin-bottom: 5px;">Amit Patel</h5>
                    <p style="font-size: 0.8rem; color: #64748b; font-weight: 600;">Tour Manager</p>
                </div>
                <!-- Team Member 4 -->
                <div class="reveal-scale delay-4">
                    <div
                        style="background: #f8fafc; border-radius: 15px; overflow: hidden; margin-bottom: 20px; border: 1px solid #f1f5f9; height: 200px;">
                        <img src="<?php echo BASE_URL; ?>assets/images/sushmitha.jpeg"
                            style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <h5 style="font-size: 1.1rem; font-weight: 800; color: #001d3d; margin-bottom: 5px;">Neha Singh</h5>
                    <p style="font-size: 0.8rem; color: #64748b; font-weight: 600;">Customer Support</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. CTA Footer -->
    <section class="reveal-up" style="padding: 60px 0 100px;">
        <div class="container">
            <div
                style="background: #001d3d; border-radius: 20px; padding: 4rem; display: flex; align-items: center; justify-content: space-between; color: white;">
                <div style="display: flex; align-items: center; gap: 3rem;">
                    <div
                        style="width: 80px; height: 80px; background: rgba(255,255,255,0.08); border-radius: 15px; display: flex; align-items: center; justify-content: center; font-size: 2.5rem; color: #ff6b00;">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <div>
                        <h3 style="font-size: 2rem; font-weight: 800; margin-bottom: 10px;">Let's Explore Incredible
                            India Together!</h3>
                        <p style="opacity: 0.7; font-size: 1.1rem;">We are here to turn your travel dreams into reality.
                        </p>
                    </div>
                </div>
                <a href="<?php echo BASE_URL; ?>pages/tours.php" class="btn btn-primary"
                    style="padding: 1.2rem 2.5rem; border-radius: 8px; font-weight: 800; background: #ff6b00; border: none; font-size: 1rem;">Book
                    Your Journey</a>
            </div>
        </div>
    </section>

</div>

<?php include '../components/footer.php'; ?>
<?php
// Include header and DB connection
include '../components/header.php';
?>

<!-- 1. Page Banner -->
<section class="page-banner">
    <div class="banner-bg"
        style="background-image: url('https://images.unsplash.com/photo-1524492412937-b28074a5d7da?auto=format&fit=crop&w=1920&q=80');">
    </div>
    <div class="banner-overlay"></div>
    <div class="container">
        <h2 class="reveal-left"
            style="font-size: 3rem; font-weight: 800; margin-bottom: 0.5rem; text-transform: uppercase;">Tour Packages
        </h2>
        <p class="reveal-left delay-1" style="font-size: 1rem; opacity: 0.9; max-width: 450px;">Choose from our wide
            range of carefully curated tour packages and discover the wonders of India.</p>
    </div>
</section>

<!-- 2. Tours Grid Section -->
<section style="padding: 100px 0; background: #f8f9fa;">
    <div class="container">
        <div class="section-title reveal-up">
            <p style="text-align: center;">Our Packages</p>
            <h3 style="text-align: center;">Discover Popular Tours</h3>
            <div style="width: 50px; height: 3px; background: var(--brand-orange); margin: 10px auto 50px;"></div>
        </div>

        <div class="grid grid-md-3 grid-lg-4 gap-8">
            <?php
            // Capture and sanitize search query
            $search = isset($_GET['search']) ? mysqli_real_escape_string($conn, trim($_GET['search'])) : '';
            
            // Fetch filtered active tours from database
            $sql = "SELECT * FROM tours";
            if (!empty($search)) {
                $sql .= " WHERE location LIKE '%$search%'";
            }
            $sql .= " ORDER BY created_at DESC";
            
            $result = mysqli_query($conn, $sql);

            // Display visual filter feedback
            if (!empty($search)) {
                echo '
                <div style="grid-column: span 4; background: linear-gradient(135deg, rgba(255, 107, 0, 0.05) 0%, rgba(30, 41, 59, 0.02) 100%); border-radius: 16px; padding: 1.5rem 2.5rem; border: 1px solid rgba(255, 107, 0, 0.15); display: flex; justify-content: space-between; align-items: center; margin-bottom: 3rem; box-shadow: 0 10px 30px rgba(255, 107, 0, 0.03); width: 100%;">
                    <div style="font-weight: 800; color: var(--brand-blue); font-size: 1.1rem; display: flex; align-items: center; gap: 15px;">
                        <span style="background: var(--brand-orange); color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1rem; box-shadow: 0 4px 10px rgba(255, 107, 0, 0.3);">
                            <i class="fas fa-search"></i>
                        </span>
                        <span>Showing Adventures in <span style="color: var(--brand-orange); border-bottom: 2px solid var(--brand-orange); padding-bottom: 2px; font-weight: 900;">'.htmlspecialchars($search).'</span></span>
                    </div>
                    <a href="tours.php" class="btn btn-primary" style="font-size: 0.75rem; padding: 0.6rem 1.2rem; border-radius: 8px; font-weight: 800; text-decoration: none; display: flex; align-items: center; gap: 8px; box-shadow: 0 4px 12px rgba(255, 107, 0, 0.2); transition: 0.3s; background: var(--brand-orange); color: white; border: none; cursor: pointer;">
                        <i class="fas fa-times"></i> Clear Filter
                    </a>
                </div>';
            }

            if ($result && mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    ?>
                    <!-- Tour Card (Reveal Scale) -->
                    <div class="tour-card img-hover-zoom reveal-scale"
                        style="background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05); transition: 0.3s; border: 1px solid #eee;">
                        <?php 
                            $images_list = explode(',', $row['image_url']);
                            $primary_img = !empty($images_list[0]) ? trim($images_list[0]) : 'default.jpg';
                        ?>
                        <div style="height: 220px; overflow: hidden;">
                            <img src="<?php echo BASE_URL; ?>assets/images/<?php echo $primary_img; ?>"
                                style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                        <div style="padding: 1.5rem;">
                            <div
                                style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                                <span
                                    style="font-size: 0.7rem; color: var(--brand-orange); font-weight: 800; text-transform: uppercase;"><i
                                        class="fas fa-map-marker-alt mr-1"></i> <?php echo htmlspecialchars($row['location']); ?></span>
                                <span style="font-size: 0.7rem; color: var(--text-gray); font-weight: 700;"><i
                                        class="far fa-clock mr-1"></i> <?php echo htmlspecialchars($row['duration']); ?></span>
                            </div>
                            <h4 style="font-size: 1.1rem; font-weight: 800; color: var(--brand-blue); margin-bottom: 1rem;">
                                <?php echo htmlspecialchars($row['location']); ?> Discovery</h4>
                            <div
                                style="display: flex; justify-content: space-between; align-items: center; padding-top: 1rem; border-top: 1px solid #f0f0f0;">
                                <span
                                    style="font-size: 1.2rem; font-weight: 800; color: var(--brand-orange);">₹<?php echo number_format($row['price']); ?></span>
                                <a href="tour_details.php?id=<?php echo $row['id']; ?>" class="btn btn-primary"
                                    style="padding: 0.5rem 1rem; font-size: 0.75rem; border-radius: 4px;">View Details</a>
                            </div>
                        </div>
                    </div>
                <?php
                }
            } else {
                echo "<p style='text-align:center; grid-column: span 4; color: var(--text-gray); font-weight: 700;'>No tours available at the moment.</p>";
            }
            ?>
        </div>
    </div>
</section>

<!-- 3. Upcoming Tours Section (Disabled for Booking) -->
<section style="padding: 100px 0; background: #ffffff; border-top: 1px solid #eee;">
    <div class="container">
        <div class="section-title reveal-up">
            <p style="text-align: center; color: var(--brand-orange); font-weight: 800; text-transform: uppercase; font-size: 0.8rem; letter-spacing: 2px;">Coming Soon</p>
            <h3 style="text-align: center; font-size: 2.2rem; color: var(--brand-blue); font-weight: 800;">Upcoming Adventures</h3>
            <p style="text-align: center; color: var(--text-gray); font-size: 0.9rem; margin-top: 10px; max-width: 600px; margin-left: auto; margin-right: auto; line-height: 1.6;">Get a sneak peek at the incredible journeys we are crafting for you. Bookings for these destinations will open shortly!</p>
            <div style="width: 50px; height: 3px; background: var(--brand-orange); margin: 20px auto 50px; border-radius: 5px;"></div>
        </div>

        <div class="grid grid-md-3 grid-lg-4 gap-8">
            <?php
            $upcoming_packages = [
                [
                    'location' => 'Andaman Islands',
                    'title' => 'Andaman Coral Reef Expedition',
                    'duration' => '5N / 6D',
                    'image' => 'goa.jpeg',
                ],
                [
                    'location' => 'Ooty, Tamil Nadu',
                    'title' => 'Ooty Hills & Tea Estates',
                    'duration' => '3N / 4D',
                    'image' => 'kerala.jpeg',
                ],
                [
                    'location' => 'Darjeeling, West Bengal',
                    'title' => 'Darjeeling Sunrise Tour',
                    'duration' => '4N / 5D',
                    'image' => 'kashmir.jpeg',
                ],
                [
                    'location' => 'Varanasi, Uttar Pradesh',
                    'title' => 'Varanasi Ganges Sojourn',
                    'duration' => '3N / 4D',
                    'image' => 'taj_mahal.jpeg',
                ],
                [
                    'location' => 'Rishikesh, Uttarakhand',
                    'title' => 'Rishikesh Adventure & Yoga',
                    'duration' => '3N / 4D',
                    'image' => 'manali.jpeg',
                ],
                [
                    'location' => 'Munnar, Kerala',
                    'title' => 'Munnar Misty Meadows Escape',
                    'duration' => '4N / 5D',
                    'image' => 'kerala.jpeg',
                ],
                [
                    'location' => 'Jaisalmer, Rajasthan',
                    'title' => 'Jaisalmer Desert Safari',
                    'duration' => '3N / 4D',
                    'image' => 'jaipur.jpeg',
                ],
                [
                    'location' => 'Hampi, Karnataka',
                    'title' => 'Hampi Ruins & Heritage Trail',
                    'duration' => '3N / 4D',
                    'image' => 'india_gate.jpeg',
                ],
                [
                    'location' => 'Coorg, Karnataka',
                    'title' => 'Coorg Coffee & Wilderness',
                    'duration' => '3N / 4D',
                    'image' => 'goa.jpeg',
                ],
                [
                    'location' => 'Sikkim, India',
                    'title' => 'Sikkim Mountain Paradise',
                    'duration' => '5N / 6D',
                    'image' => 'ladakh.jpeg',
                ],
            ];

            foreach ($upcoming_packages as $package) {
                ?>
                <div class="tour-card img-hover-zoom" style="background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.03); border: 1px solid #eee; position: relative;">
                    <div style="height: 220px; overflow: hidden; filter: grayscale(50%);">
                        <img src="<?php echo BASE_URL; ?>assets/images/<?php echo $package['image']; ?>" style="width: 100%; height: 100%; object-fit: cover;">
                        <div style="position: absolute; top: 1rem; left: 1rem; background: var(--brand-orange); color: white; padding: 0.35rem 0.85rem; border-radius: 20px; font-size: 0.65rem; font-weight: 800; text-transform: uppercase; box-shadow: 0 2px 10px rgba(255, 107, 0, 0.3);">Coming Soon</div>
                    </div>
                    <div style="padding: 1.5rem;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                            <span style="font-size: 0.7rem; color: var(--brand-orange); font-weight: 800; text-transform: uppercase;"><i class="fas fa-map-marker-alt" style="margin-right: 4px;"></i> <?php echo htmlspecialchars($package['location']); ?></span>
                            <span style="font-size: 0.7rem; color: var(--text-gray); font-weight: 700;"><i class="far fa-clock" style="margin-right: 4px;"></i> <?php echo htmlspecialchars($package['duration']); ?></span>
                        </div>
                        <h4 style="font-size: 1.1rem; font-weight: 800; color: var(--brand-blue); margin-bottom: 1rem;"><?php echo htmlspecialchars($package['title']); ?></h4>
                        <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 1rem; border-top: 1px solid #f0f0f0;">
                            <span style="font-size: 1.2rem; font-weight: 800; color: var(--text-gray);">TBA</span>
                            <button class="btn" style="padding: 0.5rem 1rem; font-size: 0.75rem; border-radius: 4px; background: var(--brand-orange); color: white; font-weight: 800; border: none; cursor: not-allowed; pointer-events: none; box-shadow: 0 4px 12px rgba(255, 107, 0, 0.3);">Coming Soon</button>
                        </div>
                    </div>
                </div>
                <?php
            }
            ?>
        </div>
    </div>
</section>
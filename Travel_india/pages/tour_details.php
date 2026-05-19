<?php 
// Include the global header (it includes db.php and BASE_URL)
include '../components/header.php'; 

// Get the ID from the URL. If no ID, redirect to tours.php
if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $sql = "SELECT * FROM tours WHERE id = $id";
    $result = mysqli_query($conn, $sql);
    $tour = mysqli_fetch_assoc($result);
} else {
    header("Location: tours.php");
    exit();
}

$images_list = explode(',', $tour['image_url']);
$primary_img = !empty($images_list[0]) ? trim($images_list[0]) : 'default.jpg';
?>

<!-- 1. Destination Hero -->
<section class="tour-detail-hero">
    <img src="<?php echo BASE_URL; ?>assets/images/<?php echo $primary_img; ?>" class="hero-bg-img">
    <div class="hero-gradient"></div>
    
    <div class="hero-content-wrapper">
        <nav class="breadcrumb">
            <a href="<?php echo BASE_URL; ?>index.php">Home</a> <span class="mx-2">></span> 
            <a href="tours.php">Tours</a> <span class="mx-2">></span> 
            <span><?php echo $tour['location']; ?></span>
        </nav>
        <h2 class="hero-title"><?php echo $tour['location']; ?></h2>
        <p class="hero-subtitle">Sun, Sand & Serene Beaches</p>
        <div class="hero-meta">
            <span><i class="fas fa-map-marker-alt text-brand-orange"></i> <?php echo $tour['location']; ?>, India</span>
            <span><i class="far fa-clock text-brand-orange"></i> <?php echo $tour['duration']; ?></span>
            <span><i class="far fa-calendar-alt text-brand-orange"></i> Best Time: Nov - Feb</span>
        </div>
    </div>
</section>

<!-- 2. Main Content & Booking Form -->
<main class="tour-detail-main">
    
    <!-- Left Column: Details -->
    <div class="tour-content-left">
        
        <!-- Premium Interactive Gallery -->
        <div class="gallery-container">
            <div class="main-gallery-view-container">
                <img id="main-gallery-view" src="<?php echo BASE_URL; ?>assets/images/<?php echo $primary_img; ?>">
                <div class="gallery-counter-badge">
                    <span id="gallery-counter">1</span> / <?php echo count($images_list); ?> Photos
                </div>
            </div>
            
            <?php if(count($images_list) > 1): ?>
                <div class="gallery-thumbnails">
                    <?php foreach($images_list as $index => $img): 
                        $img = trim($img);
                    ?>
                        <button onclick="swapGalleryImage('<?php echo BASE_URL; ?>assets/images/<?php echo $img; ?>', <?php echo $index + 1; ?>, this)" 
                                class="gallery-thumb-btn <?php echo $index === 0 ? 'active' : ''; ?>">
                            <img src="<?php echo BASE_URL; ?>assets/images/<?php echo $img; ?>">
                        </button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- About Section -->
        <div>
            <h3 class="section-heading">About <?php echo $tour['location']; ?></h3>
            <p class="text-content"><?php echo $tour['description']; ?></p>
            
            <!-- Quick Info Icons -->
            <div class="quick-icons-grid">
                <div class="quick-icon-item">
                    <div class="icon"><i class="fas fa-umbrella-beach"></i></div>
                    <p>Beautiful Beaches</p>
                </div>
                <div class="quick-icon-item">
                    <div class="icon"><i class="fas fa-swimmer"></i></div>
                    <p>Water Sports</p>
                </div>
                <div class="quick-icon-item">
                    <div class="icon"><i class="fas fa-cocktail"></i></div>
                    <p>Nightlife</p>
                </div>
                <div class="quick-icon-item">
                    <div class="icon"><i class="fas fa-gopuram"></i></div>
                    <p>Heritage</p>
                </div>
            </div>
        </div>

        <!-- Itinerary Section -->
        <div>
            <h3 class="section-heading">Itinerary</h3>
            <div class="itinerary-timeline">
                <div class="itinerary-item">
                    <h4>Day 1: Arrival & Transfer to Hotel</h4>
                    <p>Relax at the beach and enjoy the night at leisure.</p>
                </div>
                <div class="itinerary-item">
                    <h4>Day 2: Local Sightseeing</h4>
                    <p>Explore historical landmarks and cultural centers.</p>
                </div>
                <div class="itinerary-item">
                    <h4>Day 3: Adventure & Shopping</h4>
                    <p>Time for some thrills followed by local market visits.</p>
                </div>
            </div>
        </div>

        <!-- Inclusions/Exclusions -->
        <div class="inc-exc-grid">
            <div class="inc-card">
                <h4>Inclusions</h4>
                <ul>
                    <li><i class="fas fa-check-circle mr-2"></i> 3 Nights Accommodation</li>
                    <li><i class="fas fa-check-circle mr-2"></i> Daily Breakfast</li>
                    <li><i class="fas fa-check-circle mr-2"></i> All Transfers</li>
                </ul>
            </div>
            <div class="exc-card">
                <h4>Exclusions</h4>
                <ul>
                    <li><i class="fas fa-times-circle mr-2"></i> Airfare / Train fare</li>
                    <li><i class="fas fa-times-circle mr-2"></i> Lunch and Dinner</li>
                    <li><i class="fas fa-times-circle mr-2"></i> Personal Expenses</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Right Column: Sticky Booking Form -->
    <aside>
        <div class="booking-sidebar-wrapper">
            <div class="booking-card">
                <div class="booking-price-header">
                    <p class="label">Starting From</p>
                    <h4>₹<?php echo number_format($tour['price']); ?></h4>
                    <p class="sub-label">per person</p>
                </div>

                <form action="<?php echo BASE_URL; ?>actions/book_process.php" method="POST" class="booking-form">
                    <input type="hidden" name="tour_id" value="<?php echo $tour['id']; ?>">
                    
                    <input type="text" name="full_name" placeholder="Full Name" class="form-input" required>
                    <input type="email" name="email" placeholder="Email Address" class="form-input" required>
                    <input type="text" name="phone" placeholder="Phone Number" class="form-input">
                    <input type="date" name="travel_date" class="form-input" required>
                    
                    <select name="travelers" class="form-input">
                        <option value="1">1 Traveler</option>
                        <option value="2" selected>2 Travelers</option>
                        <option value="4">4 Travelers</option>
                    </select>

                    <button type="submit" class="btn-book-now">
                        Book Now
                    </button>
                </form>
                <p class="booking-guarantee"><i class="fas fa-shield-alt"></i> Secure Booking | Best Price Guarantee</p>
            </div>
        </div>
    </aside>
</main>

<script>
    function swapGalleryImage(imgSrc, photoIndex, btnElement) {
        const mainView = document.getElementById('main-gallery-view');
        const counter = document.getElementById('gallery-counter');
        
        // Smooth crossfade transition
        mainView.style.opacity = 0;
        setTimeout(() => {
            mainView.src = imgSrc;
            mainView.style.opacity = 1;
            counter.textContent = photoIndex;
        }, 150);
        
        // Update thumbnail borders
        document.querySelectorAll('.gallery-thumb-btn').forEach(btn => {
            btn.classList.remove('active');
        });
        
        btnElement.classList.add('active');
    }
</script>

<?php include '../components/footer.php'; ?>
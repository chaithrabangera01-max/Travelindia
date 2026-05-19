<?php
include 'header.php';

$message = '';
$message_type = '';

if (isset($_GET['success'])) {
    $message = urldecode($_GET['success']);
    $message_type = "success";
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    // Get image name first to delete file
    $img_query = mysqli_query($conn, "SELECT image_url FROM tours WHERE id = $id");
    $img_data = mysqli_fetch_assoc($img_query);
    
    if ($img_data) {
        $images = explode(',', $img_data['image_url']);
        foreach ($images as $img) {
            $img = trim($img);
            if (!empty($img) && $img != 'default.jpg') {
                $file_path = "../assets/images/" . $img;
                if (file_exists($file_path)) {
                    unlink($file_path);
                }
            }
        }
        
        if (mysqli_query($conn, "DELETE FROM tours WHERE id = $id")) {
            $message = "Tour package and all associated images deleted successfully!";
            $message_type = "success";
        } else {
            $message = "Error deleting tour package.";
            $message_type = "error";
        }
    }
}

// Handle Add / Edit
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_tour'])) {
    $id = isset($_POST['tour_id']) ? intval($_POST['tour_id']) : 0;
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $price = floatval($_POST['price']);
    $duration = mysqli_real_escape_string($conn, $_POST['duration']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    
    $image_url = $_POST['existing_image'] ?? 'default.jpg';

    // Verify image upload constraints (at least 5 images for new tours, or if they decide to upload new ones for editing)
    $has_uploads = isset($_FILES['images']) && !empty($_FILES['images']['name'][0]);
    
    if ($id == 0 && !$has_uploads) {
        $message = "Please upload at least 5 images for a new tour package.";
        $message_type = "error";
    } elseif ($has_uploads && count($_FILES['images']['name']) < 5) {
        $message = "You must upload a minimum of 5 images. Only " . count($_FILES['images']['name']) . " selected.";
        $message_type = "error";
    } else {
        // Upload images
        if ($has_uploads) {
            $uploaded_files = [];
            $target_dir = "../assets/images/";
            $total_uploaded = count($_FILES['images']['name']);
            
            for ($i = 0; $i < $total_uploaded; $i++) {
                if ($_FILES['images']['error'][$i] == 0) {
                    $file_ext = pathinfo($_FILES["images"]["name"][$i], PATHINFO_EXTENSION);
                    $file_name = time() . "_" . preg_replace("/[^a-zA-Z0-9]/", "_", $location) . "_" . ($i + 1) . "." . $file_ext;
                    $target_file = $target_dir . $file_name;
                    
                    if (move_uploaded_file($_FILES["images"]["tmp_name"][$i], $target_file)) {
                        $uploaded_files[] = $file_name;
                    }
                }
            }
            
            if (count($uploaded_files) >= 5) {
                $image_url = implode(',', $uploaded_files);
                
                // If editing, delete old images
                if ($id > 0 && isset($_POST['existing_image']) && $_POST['existing_image'] != 'default.jpg') {
                    $old_images = explode(',', $_POST['existing_image']);
                    foreach ($old_images as $old_img) {
                        $old_img = trim($old_img);
                        if (!empty($old_img) && $old_img != 'default.jpg') {
                            $old_file = $target_dir . $old_img;
                            if (file_exists($old_file)) unlink($old_file);
                        }
                    }
                }
            } else {
                $message = "Failed to upload at least 5 valid images.";
                $message_type = "error";
            }
        }
        
        // Save if no error occurred in image verification
        if (empty($message)) {
            if ($id > 0) {
                // Update
                $sql = "UPDATE tours SET location='$location', description='$description', price=$price, duration='$duration', category='$category', image_url='$image_url' WHERE id=$id";
            } else {
                // Insert
                $sql = "INSERT INTO tours (location, description, price, duration, category, image_url) VALUES ('$location', '$description', $price, '$duration', '$category', '$image_url')";
            }

            if (mysqli_query($conn, $sql)) {
                $success_msg = "Tour package " . ($id > 0 ? "updated" : "added") . " successfully!";
                header("Location: manage_tours.php?success=" . urlencode($success_msg));
                exit();
            } else {
                $message = "Error: " . mysqli_error($conn);
                $message_type = "error";
            }
        }
    }
}

// Fetch all tours
$tours = mysqli_query($conn, "SELECT * FROM tours ORDER BY created_at DESC");

// Fetch tour for editing
$edit_tour = null;
if (isset($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    $edit_query = mysqli_query($conn, "SELECT * FROM tours WHERE id = $edit_id");
    $edit_tour = mysqli_fetch_assoc($edit_query);
}
?>

<!-- Page Header -->
<div class="page-header">
    <div>
        <h3 class="page-title">Tour Inventory</h3>
        <p class="page-subtitle">Manage your available travel packages</p>
    </div>
    <button onclick="document.getElementById('tourForm').scrollIntoView({behavior: 'smooth'})" class="btn-primary-lg">
        <i class="fas fa-plus"></i> Add New Package
    </button>
</div>

<?php if($message): ?>
<div class="alert-box <?php echo $message_type == 'success' ? 'alert-success' : 'alert-danger'; ?>">
    <i class="fas <?php echo $message_type == 'success' ? 'fa-circle-check' : 'fa-circle-xmark'; ?>"></i>
    <span><?php echo $message; ?></span>
</div>
<?php endif; ?>

<div class="dashboard-split-grid">
    <!-- Tours List -->
    <div class="tours-grid-wrapper">
        <?php if(mysqli_num_rows($tours) > 0): ?>
            <div class="tours-grid">
                <?php while($row = mysqli_fetch_assoc($tours)): ?>
                <div class="tour-item-card">
                    <?php 
                        $images_list = explode(',', $row['image_url']);
                        $primary_img = !empty($images_list[0]) ? trim($images_list[0]) : 'default.jpg';
                    ?>
                    <div class="tour-card-media">
                        <img src="<?php echo BASE_URL; ?>assets/images/<?php echo $primary_img; ?>">
                        <div class="tour-badge-cat">
                            <?php echo $row['category']; ?>
                        </div>
                        <div class="tour-actions-overlay">
                            <a href="?edit=<?php echo $row['id']; ?>#tourForm" class="tour-btn-action edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this package?')" class="tour-btn-action delete">
                                <i class="fas fa-trash"></i>
                            </a>
                        </div>
                    </div>
                    <div class="tour-card-body">
                        <div class="tour-card-header">
                            <h4 class="tour-card-title"><?php echo $row['location']; ?></h4>
                            <span class="tour-card-price">₹<?php echo number_format($row['price']); ?></span>
                        </div>
                        <div class="tour-card-meta">
                            <span><i class="fas fa-clock"></i> <?php echo $row['duration']; ?></span>
                            <span><i class="fas fa-images"></i> <?php echo count($images_list); ?> Images</span>
                        </div>
                        <p class="tour-card-desc"><?php echo $row['description']; ?></p>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="panel-card" style="padding: 5rem; text-align: center; border-style: dashed; border-color: var(--text-muted); display: flex; flex-direction: column; align-items: center; justify-content: center;">
                <div class="customer-avatar" style="width: 80px; height: 80px; font-size: 2rem; margin-bottom: 1.5rem; background-color: rgba(255, 107, 0, 0.08); border-color: rgba(255, 107, 0, 0.15);">
                    <i class="fas fa-map-marked-alt"></i>
                </div>
                <h4 style="font-weight: 800; color: var(--text-dark); margin-bottom: 0.5rem;">No Packages Found</h4>
                <p style="color: var(--text-muted); font-size: 0.85rem;">Start by adding your first tour package</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Add/Edit Form -->
    <div id="tourForm" style="position: sticky; top: 110px; height: fit-content;">
        <div class="panel-card">
            <div style="margin-bottom: 1.5rem;">
                <h4 class="panel-title"><?php echo $edit_tour ? 'Edit Package' : 'Create Package'; ?></h4>
                <p class="panel-subtitle">Fill in the details for the tour</p>
            </div>
            
            <form action="manage_tours.php" method="POST" enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 1.25rem;">
                <?php if($edit_tour): ?>
                    <input type="hidden" name="tour_id" value="<?php echo $edit_tour['id']; ?>">
                    <input type="hidden" name="existing_image" value="<?php echo $edit_tour['image_url']; ?>">
                <?php endif; ?>

                <div class="form-group">
                    <label class="form-label">Location / Title</label>
                    <input type="text" name="location" value="<?php echo $edit_tour['location'] ?? ''; ?>" required class="form-input-control" placeholder="e.g. Manali, Himachal Pradesh">
                </div>

                <div class="form-row">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">Price (₹)</label>
                        <input type="number" name="price" value="<?php echo $edit_tour['price'] ?? ''; ?>" required class="form-input-control" placeholder="15000">
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">Duration</label>
                        <input type="text" name="duration" value="<?php echo $edit_tour['duration'] ?? ''; ?>" required class="form-input-control" placeholder="3N / 4D">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Category</label>
                    <select name="category" class="form-input-control">
                        <option value="Honeymoon" <?php echo (isset($edit_tour['category']) && $edit_tour['category'] == 'Honeymoon') ? 'selected' : ''; ?>>Honeymoon</option>
                        <option value="Adventure" <?php echo (isset($edit_tour['category']) && $edit_tour['category'] == 'Adventure') ? 'selected' : ''; ?>>Adventure</option>
                        <option value="Family" <?php echo (isset($edit_tour['category']) && $edit_tour['category'] == 'Family') ? 'selected' : ''; ?>>Family</option>
                        <option value="Religious" <?php echo (isset($edit_tour['category']) && $edit_tour['category'] == 'Religious') ? 'selected' : ''; ?>>Religious</option>
                        <option value="General" <?php echo (isset($edit_tour['category']) && $edit_tour['category'] == 'General' || !isset($edit_tour)) ? 'selected' : ''; ?>>General</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Description</label>
                    <textarea name="description" rows="4" required class="form-input-control" style="font-family: inherit; resize: vertical;" placeholder="Describe the tour highlights..."><?php echo $edit_tour['description'] ?? ''; ?></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Tour Images (Minimum 5)</label>
                    <div class="upload-zone-wrapper">
                        <input type="file" name="images[]" multiple accept="image/*" id="images-input" <?php echo !$edit_tour ? 'required' : ''; ?> class="upload-zone-input">
                        <div class="upload-zone-box">
                            <i class="fas fa-images" style="font-size: 1.5rem;"></i>
                            <span style="font-size: 0.75rem; font-weight: 700;" id="upload-label">Select 5 or More Images</span>
                        </div>
                    </div>
                    <div id="image-previews" class="image-preview-grid"></div>
                    <?php if($edit_tour): ?>
                        <div style="margin-top: 1rem;">
                            <p class="form-label" style="margin-bottom: 0.5rem;">Current Images:</p>
                            <div class="image-preview-grid">
                                <?php 
                                    $curr_imgs = explode(',', $edit_tour['image_url']);
                                    foreach($curr_imgs as $c_img): 
                                        $c_img = trim($c_img);
                                ?>
                                    <img src="<?php echo BASE_URL; ?>assets/images/<?php echo $c_img; ?>" class="preview-thumbnail">
                                <?php endforeach; ?>
                            </div>
                            <p style="font-size: 0.65rem; color: var(--amber); font-weight: 700; margin-top: 0.5rem; display: flex; align-items: center; gap: 0.25rem;">
                                <i class="fas fa-exclamation-triangle"></i> Uploading new images will replace all current images.
                            </p>
                        </div>
                    <?php endif; ?>
                </div>

                <div style="display: flex; gap: 0.75rem; margin-top: 0.5rem;">
                    <button type="submit" name="save_tour" class="btn-primary-lg" style="flex: 1; justify-content: center; padding: 1rem 0;">
                        <?php echo $edit_tour ? 'Update Package' : 'Create Package'; ?>
                    </button>
                    <?php if($edit_tour): ?>
                        <a href="manage_tours.php" class="btn-primary-lg" style="flex: 0 0 auto; background-color: #e2e8f0; color: #475569; box-shadow: none; justify-content: center; padding: 1rem 1.5rem;">Cancel</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const imagesInput = document.getElementById('images-input');
    const uploadLabel = document.getElementById('upload-label');
    const previewsContainer = document.getElementById('image-previews');
    
    imagesInput.addEventListener('change', function() {
        const files = Array.from(this.files);
        previewsContainer.innerHTML = '';
        
        if (files.length > 0) {
            uploadLabel.textContent = `${files.length} image(s) selected`;
            
            if (files.length < 5) {
                uploadLabel.style.color = 'var(--rose)';
                uploadLabel.textContent = `Error: Select at least 5 images (Selected: ${files.length})`;
            } else {
                uploadLabel.style.color = '';
            }
            
            files.forEach(file => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.className = 'preview-thumbnail';
                    previewsContainer.appendChild(img);
                }
                reader.readAsDataURL(file);
            });
        } else {
            uploadLabel.textContent = 'Select 5 or More Images';
        }
    });

    document.querySelector('form').addEventListener('submit', function(e) {
        const isEdit = <?php echo $edit_tour ? 'true' : 'false'; ?>;
        const fileCount = imagesInput.files.length;
        
        if (!isEdit && fileCount < 5) {
            e.preventDefault();
            alert('Please select a minimum of 5 images for the new tour package.');
        } else if (isEdit && fileCount > 0 && fileCount < 5) {
            e.preventDefault();
            alert('If you decide to replace the package images, you must upload at least 5 new images.');
        }
    });
</script>

</main>
</div>
</body>
</html>

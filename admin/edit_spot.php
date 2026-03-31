<?php
// admin/edit_spot.php
require_once '../includes/db.php';
require_once 'includes/header.php';

$success = '';
$error = '';

if(!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: manage_spots.php");
    exit;
}
$spot_id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit_spot'])) {
    $name = trim($_POST['name']);
    $category_id = $_POST['category_id'] === "" ? null : $_POST['category_id'];
    $description = trim($_POST['description']);
    $address = trim($_POST['address']);
    $opening_time = $_POST['opening_time'] ?: null;
    $closing_time = $_POST['closing_time'] ?: null;
    $contact_info = trim($_POST['contact_info']);
    $entrance_fee = $_POST['entrance_fee'] ?: 0.00;
    $status = $_POST['status'];
    
    // Check old image
    $stmt = $pdo->prepare("SELECT image FROM tourist_spots WHERE id = ?");
    $stmt->execute([$spot_id]);
    $oldSpot = $stmt->fetch();
    $image_name = $oldSpot['image'];

    // Handle Optional Image Upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $upload_dir = '../uploads/';
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
        
        $file_info = pathinfo($_FILES['image']['name']);
        $ext = strtolower($file_info['extension']);
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        
        if (in_array($ext, $allowed)) {
            $new_image_name = uniqid() . '.' . $ext;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $new_image_name)) {
                // Delete old image if exists
                if(!empty($image_name) && file_exists($upload_dir . $image_name)) {
                    unlink($upload_dir . $image_name);
                }
                $image_name = $new_image_name;
            } else {
                $error = "Failed to upload image.";
            }
        } else {
            $error = "Invalid image format uploaded.";
        }
    }

    if (empty($error)) {
        try {
            $stmt = $pdo->prepare("UPDATE tourist_spots SET name = ?, category_id = ?, description = ?, address = ?, opening_time = ?, closing_time = ?, contact_info = ?, entrance_fee = ?, image = ?, status = ? WHERE id = ?");
            if ($stmt->execute([$name, $category_id, $description, $address, $opening_time, $closing_time, $contact_info, $entrance_fee, $image_name, $status, $spot_id])) {
                $success = "Destination updated successfully.";
                addAdminNotification($pdo, 'spot', 'Destination Updated', "You updated the details of '" . htmlspecialchars($name) . "'.", 'manage_spots.php');
            }
        } catch (PDOException $e) {
            $error = "Database Error: " . $e->getMessage();
        }
    }
}

// Fetch current spot
$stmt = $pdo->prepare("SELECT * FROM tourist_spots WHERE id = ?");
$stmt->execute([$spot_id]);
$spot = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$spot) {
    header("Location: manage_spots.php");
    exit;
}

// Fetch categories for dropdown
$categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fw-bold text-dark mb-1">Edit Destination Details</h4>
            <p class="text-muted">Currently editing: <strong class="text-primary"><?= htmlspecialchars($spot['name']) ?></strong></p>
        </div>
        <a href="manage_spots.php" class="btn btn-light shadow-sm border text-muted"><i class="fas fa-arrow-left me-2"></i>Back to List</a>
    </div>
</div>

<?php if($success): ?><div class="alert alert-success d-flex align-items-center"><i class="fas fa-check-circle me-2"></i><?= $success ?></div><?php endif; ?>
<?php if($error): ?><div class="alert alert-danger d-flex align-items-center"><i class="fas fa-exclamation-circle me-2"></i><?= $error ?></div><?php endif; ?>

<form method="POST" enctype="multipart/form-data">
    <div class="row">
        <!-- Main Information -->
        <div class="col-lg-8 mb-4">
            <div class="card card-admin p-4 h-100">
                <h5 class="fw-bold mb-4">Destination Information</h5>
                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label text-muted small fw-semibold">Destination Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control bg-light" value="<?= htmlspecialchars($spot['name']) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted small fw-semibold">Category</label>
                        <select name="category_id" class="form-select bg-light">
                            <option value="">-- Select Category --</option>
                            <?php foreach($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>" <?= $spot['category_id'] == $cat['id'] ? 'selected' : '' ?>><?= htmlspecialchars($cat['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label text-muted small fw-semibold">Full Address <span class="text-danger">*</span></label>
                        <input type="text" name="address" class="form-control bg-light" value="<?= htmlspecialchars($spot['address']) ?>" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label text-muted small fw-semibold">Detailed Description <span class="text-danger">*</span></label>
                        <textarea name="description" class="form-control bg-light" rows="5" required><?= htmlspecialchars($spot['description']) ?></textarea>
                    </div>
                    
                    <h6 class="fw-bold mt-5 mb-2 border-top pt-4">Operational Details</h6>
                    
                    <div class="col-md-6">
                        <label class="form-label text-muted small fw-semibold">Opening Time</label>
                        <input type="time" name="opening_time" class="form-control bg-light" value="<?= htmlspecialchars($spot['opening_time'] ?? '') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted small fw-semibold">Closing Time</label>
                        <input type="time" name="closing_time" class="form-control bg-light" value="<?= htmlspecialchars($spot['closing_time'] ?? '') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted small fw-semibold">Contact Information</label>
                        <input type="text" name="contact_info" class="form-control bg-light" value="<?= htmlspecialchars($spot['contact_info'] ?? '') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted small fw-semibold">Entrance Fee (PHP)</label>
                        <input type="number" step="0.01" name="entrance_fee" class="form-control bg-light" value="<?= htmlspecialchars($spot['entrance_fee']) ?>">
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar Options -->
        <div class="col-lg-4 mb-4">
            <div class="card card-admin p-4 mb-4">
                <h6 class="fw-bold mb-3">Publish Settings</h6>
                <label class="form-label text-muted small fw-semibold">Visibility Status</label>
                <select name="status" class="form-select bg-light mb-4">
                    <option value="Active" <?= $spot['status'] === 'Active' ? 'selected' : '' ?>>Active / Public</option>
                    <option value="Inactive" <?= $spot['status'] === 'Inactive' ? 'selected' : '' ?>>Inactive / Hidden</option>
                </select>
                <button type="submit" name="edit_spot" class="btn btn-primary w-100 py-3 fw-bold shadow"><i class="fas fa-save me-2"></i> Update Settings</button>
            </div>

            <div class="card card-admin p-4">
                <h6 class="fw-bold mb-3">Featured Image</h6>
                <?php 
                    $current_img = '../uploads/'.$spot['image'];
                    $has_img = !empty($spot['image']) && file_exists($current_img);
                ?>
                <div class="image-upload-wrapper text-center">
                    <div class="border border-2 border-dashed border-secondary rounded-4 bg-light p-4 mb-3 position-relative" style="min-height: <?= $has_img ? '100px' : '200px' ?>; display: flex; align-items: center; justify-content: center; flex-direction: column;">
                        <i class="fas fa-camera fs-2 text-primary opacity-50 mb-2"></i>
                        <span class="text-muted small fw-medium">Change Image</span>
                        <input type="file" name="image" id="imageInput" class="position-absolute w-100 h-100 opacity-0" style="cursor: pointer;" accept="image/*">
                    </div>
                    <!-- Image Preview -->
                    <img id="imagePreview" src="<?= $has_img ? $current_img : '#' ?>" alt="Preview" class="img-fluid rounded-4 shadow-sm <?= $has_img ? '' : 'd-none' ?> mt-1 border" style="max-height: 200px; object-fit: cover;">
                </div>
            </div>
        </div>
    </div>
</form>

<script>
document.getElementById('imageInput').addEventListener('change', function(e) {
    if (e.target.files && e.target.files[0]) {
        let reader = new FileReader();
        reader.onload = function(e) {
            let preview = document.getElementById('imagePreview');
            preview.src = e.target.result;
            preview.classList.remove('d-none');
        }
        reader.readAsDataURL(e.target.files[0]);
    }
});
</script>

<?php require_once 'includes/footer.php'; ?>

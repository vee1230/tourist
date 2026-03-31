<?php
// details.php
require_once 'includes/db.php';
require_once 'includes/functions.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: directory.php");
    exit;
}

$id = (int)$_GET['id'];

// Fetch spot details
$stmt = $pdo->prepare("SELECT ts.*, c.name as category_name FROM tourist_spots ts LEFT JOIN categories c ON ts.category_id = c.id WHERE ts.id = ? AND ts.status = 'Active'");
$stmt->execute([$id]);
$spot = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$spot) {
    header("Location: directory.php");
    exit;
}

// Fetch images
$imgStmt = $pdo->prepare("SELECT * FROM spot_images WHERE spot_id = ?");
$imgStmt->execute([$id]);
$gallery = $imgStmt->fetchAll(PDO::FETCH_ASSOC);

// Favorite Toggle Logic
$isFavorite = false;
if (isset($_SESSION['user_id'])) {
    $uid = $_SESSION['user_id'];
    if (isset($_POST['toggle_favorite'])) {
        $checkFv = $pdo->prepare("SELECT id FROM favorites WHERE user_id = ? AND spot_id = ?");
        $checkFv->execute([$uid, $id]);
        if ($checkFv->fetch()) {
            $pdo->prepare("DELETE FROM favorites WHERE user_id = ? AND spot_id = ?")->execute([$uid, $id]);
        } else {
            $pdo->prepare("INSERT INTO favorites (user_id, spot_id) VALUES (?, ?)")->execute([$uid, $id]);
        }
        header("Location: details.php?id=$id");
        exit;
    }
    
    $fvStmt = $pdo->prepare("SELECT id FROM favorites WHERE user_id = ? AND spot_id = ?");
    $fvStmt->execute([$uid, $id]);
    if ($fvStmt->fetch()) {
        $isFavorite = true;
    }
}

// Process New Review
$successMsg = '';
$errorMsg = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_review'])) {
    $reviewText = sanitizeInput($_POST['review_text']);
    $rating = (int)$_POST['rating'];
    
    $userId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
    $guestName = null;
    $guestContact = null;

    if (!$userId) {
        $guestName = sanitizeInput($_POST['guest_name']);
        $guestContact = sanitizeInput($_POST['guest_contact']);
    }
    
    $isValid = true;
    if($rating < 1 || $rating > 5 || empty($reviewText)) $isValid = false;
    if(!$userId && (empty($guestName) || empty($guestContact))) $isValid = false;

    if($isValid) {
        $revStmt = $pdo->prepare("INSERT INTO reviews (spot_id, user_id, guest_name, guest_email_or_contact, review_text, rating, status) VALUES (?, ?, ?, ?, ?, ?, 'Pending')");
        $revStmt->execute([$id, $userId, $guestName, $guestContact, $reviewText, $rating]);
        $successMsg = "Your review has been submitted and is pending admin approval.";
        addAdminNotification($pdo, 'review', 'New Review Notification', ($userId ? 'A registered user' : 'A guest') . ' submitted a new review for ' . htmlspecialchars($spot['name']) . ' waiting for approval.', 'manage_reviews.php');
    } else {
        $errorMsg = "Please fill in all required fields and select a rating.";
    }
}

// Fetch Reviews
$revStmt = $pdo->prepare("SELECT r.*, u.fullname as registered_name FROM reviews r LEFT JOIN users u ON r.user_id = u.id WHERE r.spot_id = ? AND r.status = 'Approved' ORDER BY r.created_at DESC");
$revStmt->execute([$id]);
$reviews = $revStmt->fetchAll(PDO::FETCH_ASSOC);

$ratingData = getAverageRating($pdo, $id);

$mainImg = 'uploads/'.$spot['image'];
if(empty($spot['image']) || !file_exists($mainImg)) {
    $mainImg = 'https://images.unsplash.com/photo-1549488344-c6a655717da2?auto=format&fit=crop&w=1200&q=80';
}

require_once 'includes/header.php';
?>

<div class="container py-4 fade-in-up">
    <!-- Main Banner Image -->
    <div class="detail-header">
        <img src="<?= $mainImg ?>" alt="<?= htmlspecialchars($spot['name']) ?>">
        <div class="detail-overlay d-flex justify-content-between align-items-end">
            <div>
                <span class="badge bg-primary mb-2 px-3 py-2 rounded-pill"><?= htmlspecialchars($spot['category_name']) ?></span>
                <h1 class="display-4 fw-bold mb-1 font-brand text-white"><?= htmlspecialchars($spot['name']) ?></h1>
                <p class="mb-0 fs-5"><i class="fas fa-map-marker-alt me-2 text-primary"></i><?= htmlspecialchars($spot['address']) ?></p>
            </div>
            
            <?php if(isset($_SESSION['user_logged_in'])): ?>
            <form method="POST" class="m-0">
                <button type="submit" name="toggle_favorite" class="btn <?= $isFavorite ? 'btn-danger' : 'btn-outline-light' ?> px-4 py-2 rounded-pill shadow-sm fw-semibold">
                    <i class="fas fa-heart me-2"></i> <?= $isFavorite ? 'Saved to Favorites' : 'Save to Favorites' ?>
                </button>
            </form>
            <?php else: ?>
                <a href="login.php" class="btn btn-outline-light px-4 py-2 rounded-pill shadow-sm fw-semibold">
                    <i class="fas fa-heart me-2"></i> Login to Save
                </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Content Area -->
    <div class="row g-5">
        <div class="col-lg-8">
            <!-- About Section -->
            <div class="glass-card p-4 mb-4">
                <h3 class="fw-bold mb-3 brand-font">About this <span class="text-gradient">Destination</span></h3>
                <p class="text-muted" style="line-height: 1.8; white-space: pre-line;">
                    <?= htmlspecialchars($spot['description']) ?>
                </p>
                
                <div class="row g-3 mt-3">
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center p-3 rounded bg-light border">
                            <i class="fas fa-clock fs-3 text-primary me-3"></i>
                            <div>
                                <h6 class="mb-0 fw-bold">Operating Hours</h6>
                                <span class="text-muted small">
                                    <?= date("h:i A", strtotime($spot['opening_time'])) ?> - <?= date("h:i A", strtotime($spot['closing_time'])) ?>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center p-3 rounded bg-light border">
                            <i class="fas fa-ticket-alt fs-3 text-primary me-3"></i>
                            <div>
                                <h6 class="mb-0 fw-bold">Entrance Fee</h6>
                                <span class="text-muted small">
                                    <?= $spot['entrance_fee'] > 0 ? '₱' . number_format($spot['entrance_fee'], 2) : 'Free Entry' ?>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center p-3 rounded bg-light border">
                            <i class="fas fa-phone-alt fs-3 text-primary me-3"></i>
                            <div>
                                <h6 class="mb-0 fw-bold">Contact</h6>
                                <span class="text-muted small">
                                    <?= !empty($spot['contact_number']) ? htmlspecialchars($spot['contact_number']) : 'Not available' ?>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex justify-content-center align-items-center p-3 rounded bg-light border h-100">
                            <?= checkOpenStatus($spot['opening_time'], $spot['closing_time']) ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Future Map Integration Placeholder -->
            <div class="glass-card p-4 mb-4">
                <h4 class="fw-bold mb-3 brand-font">Location Map</h4>
                <div class="map-placeholder">
                    <div class="map-icon-container">
                        <i class="fas fa-map-marked-alt text-primary fs-1"></i>
                    </div>
                    <h3 class="fw-bold text-dark">Interactive Map Coming Soon</h3>
                    <p class="text-muted mx-auto" style="max-width: 400px;">
                        Google Maps API integration is currently under development. Soon you'll be able to get real-time directions to <?= htmlspecialchars($spot['name']) ?>!
                    </p>
                    <span class="badge bg-primary-subtle border border-primary text-primary px-3 py-2 rounded-pill mt-2">
                        <i class="fas fa-code-branch me-1"></i> Feature Pending
                    </span>
                </div>
            </div>
            
            <!-- Gallery Section (if implemented but we rely on spot_images) -->
            <?php if(count($gallery) > 0): ?>
            <div class="glass-card p-4 mb-4">
                <h4 class="fw-bold mb-3 brand-font">Gallery</h4>
                <div class="row g-2">
                    <?php foreach($gallery as $img): ?>
                        <div class="col-md-4 col-6">
                            <img src="uploads/<?= htmlspecialchars($img['image_path']) ?>" class="img-fluid rounded shadow-sm" style="height: 150px; width: 100%; object-fit: cover; cursor: pointer;">
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
        
        <!-- Sidebar: Reviews -->
        <div class="col-lg-4">
            <div class="glass-card p-4 sticky-top" style="top: 100px;">
                <h4 class="fw-bold mb-1 brand-font">Ratings & Reviews</h4>
                <div class="d-flex align-items-center mb-4 pb-3 border-bottom">
                    <div class="display-4 fw-bold text-dark me-3"><?= $ratingData['avg'] ?: '0.0' ?></div>
                    <div>
                        <div class="star-rating fs-5 mb-1">
                            <?php 
                            $avg = round($ratingData['avg']);
                            for($i=1; $i<=5; $i++){
                                echo $i <= $avg ? '<i class="fas fa-star border-dark"></i>' : '<i class="far fa-star"></i>';
                            }
                            ?>
                        </div>
                        <span class="text-muted small">Based on <?= $ratingData['count'] ?> reviews</span>
                    </div>
                </div>

                <?php if($successMsg): ?>
                    <div class="alert alert-success py-2 small"><?= $successMsg ?></div>
                <?php endif; ?>
                <?php if($errorMsg): ?>
                    <div class="alert alert-danger py-2 small"><?= $errorMsg ?></div>
                <?php endif; ?>

                <!-- Review Form -->
                <div class="mb-4 bg-light p-3 rounded border">
                    <h6 class="fw-bold mb-3">Leave a Review</h6>
                    <form method="POST">
                        <?php if(!isset($_SESSION['user_logged_in'])): ?>
                            <div class="mb-2">
                                <input type="text" name="guest_name" class="form-control form-control-sm shadow-none" placeholder="Your Full Name (Guest)" required>
                            </div>
                            <div class="mb-2">
                                <input type="text" name="guest_contact" class="form-control form-control-sm shadow-none" placeholder="Email or Contact Number" required>
                            </div>
                        <?php else: ?>
                            <div class="mb-2 text-muted small">
                                Posting publicly as <strong><?= htmlspecialchars($_SESSION['user_name']) ?></strong>
                            </div>
                        <?php endif; ?>
                        
                        <div class="mb-2">
                            <div class="mb-2 star-rating" style="cursor: pointer;" id="starContainer">
                                <?php for($i=1; $i<=5; $i++): ?>
                                    <i class="far fa-star rating-star-select text-warning" data-value="<?= $i ?>" style="font-size: 1.2rem; transition: all 0.2s;"></i>
                                <?php endfor; ?>
                            </div>
                            <input type="hidden" name="rating" id="rating-input" value="0">
                        </div>
                        <div class="mb-2">
                            <textarea name="review_text" class="form-control form-control-sm shadow-none" rows="3" placeholder="Write your experience..." required></textarea>
                        </div>
                        <button type="submit" name="submit_review" onclick="return validateReview()" class="btn btn-primary btn-sm w-100 fw-semibold">Submit Review</button>
                    </form>
                </div>

                <!-- Review List -->
                <div style="max-height: 400px; overflow-y: auto;" class="pe-2">
                    <?php if(count($reviews) > 0): ?>
                        <?php foreach($reviews as $rev): 
                            $displayName = $rev['user_id'] ? $rev['registered_name'] : $rev['guest_name'];
                        ?>
                            <div class="review-card">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="fw-bold small"><?= htmlspecialchars($displayName) ?>
                                        <?php if($rev['user_id']): ?>
                                            <i class="fas fa-check-circle text-primary ms-1" title="Verified User" style="font-size:0.75rem;"></i>
                                        <?php else: ?>
                                            <span class="text-muted ms-1 fw-normal" style="font-size:0.75rem;">(Guest)</span>
                                        <?php endif; ?>
                                    </span>
                                    <span class="text-muted" style="font-size: 0.7rem;"><?= date('M d, Y', strtotime($rev['created_at'])) ?></span>
                                </div>
                                <div class="star-rating small mb-2">
                                    <?php for($i=1; $i<=5; $i++): ?>
                                        <?= $i <= $rev['rating'] ? '<i class="fas fa-star"></i>' : '<i class="far fa-star"></i>' ?>
                                    <?php endfor; ?>
                                </div>
                                <p class="mb-0 text-muted small" style="line-height: 1.5;"><?= htmlspecialchars($rev['review_text']) ?></p>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted text-center small py-3">No reviews yet. Be the first to review!</p>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const stars = document.querySelectorAll('.rating-star-select');
        const ratingInput = document.getElementById('rating-input');

        stars.forEach(star => {
            // Click to lock in rating
            star.addEventListener('click', function() {
                const value = this.getAttribute('data-value');
                ratingInput.value = value;
                fillStars(value);
            });
            
            // Hover effect
            star.addEventListener('mouseover', function() {
                const value = this.getAttribute('data-value');
                fillStars(value);
            });
        });
        
        // Remove hover effect when mouse leaves container
        const starContainer = document.getElementById('starContainer');
        if(starContainer) {
            starContainer.addEventListener('mouseleave', function() {
                fillStars(ratingInput.value); // Revert to currently selected value
            });
        }
        
        function fillStars(rating) {
            stars.forEach(s => {
                if (s.getAttribute('data-value') <= rating) {
                    s.classList.remove('far');
                    s.classList.add('fas');
                    s.style.transform = 'scale(1.1)';
                } else {
                    s.classList.remove('fas');
                    s.classList.add('far');
                    s.style.transform = 'scale(1)';
                }
            });
        }
    });
    
    function validateReview() {
        const rating = document.getElementById('rating-input').value;
        if (rating === '0') {
            alert('Please select a star rating by clicking on the stars before submitting.');
            return false;
        }
        return true;
    }
</script>

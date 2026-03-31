<?php
// profile.php
if (session_status() == PHP_SESSION_NONE) { session_start(); }

// Must be logged in
if (!isset($_SESSION['user_logged_in'])) {
    header("Location: login.php");
    exit;
}

// Prevent browser caching so the back button cannot access protected profile pages after logout
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

require_once 'includes/db.php';
require_once 'includes/header.php';

$user_id = $_SESSION['user_id'];
$success_msg = '';
$error_msg = '';

// Handle Actions
// Remove Favorite
if(isset($_GET['remove_fav']) && is_numeric($_GET['remove_fav'])) {
    $fid = $_GET['remove_fav'];
    $pdo->prepare("DELETE FROM favorites WHERE id = ? AND user_id = ?")->execute([$fid, $user_id]);
    $success_msg = "Removed from favorites successfully.";
}

// Delete Review
if(isset($_GET['delete_rev']) && is_numeric($_GET['delete_rev'])) {
    $rid = $_GET['delete_rev'];
    $pdo->prepare("DELETE FROM reviews WHERE id = ? AND user_id = ?")->execute([$rid, $user_id]);
    $success_msg = "Review deleted successfully.";
}

// Update Profile
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $fullname = trim(htmlspecialchars(strip_tags($_POST['fullname'])));
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $contact_number = trim(htmlspecialchars(strip_tags($_POST['contact_number'] ?? '')));
    
    if(empty($fullname) || empty($email)) {
        $error_msg = "Full name and email are required.";
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_msg = "Please provide a valid email address.";
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE users SET fullname = ?, email = ?, contact_number = ? WHERE id = ?");
            $stmt->execute([$fullname, $email, $contact_number, $user_id]);
            $_SESSION['user_name'] = $fullname; 
            $success_msg = "Profile information updated successfully.";
            // Refresh local variable so the UI updates
            $user['fullname'] = $fullname;
            $user['email'] = $email;
            $user['contact_number'] = $contact_number;
        } catch(PDOException $e) {
            $error_msg = "Email address might already be in use by another account.";
        }
    }
}

// Update Password
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    if(empty($current_password) || empty($new_password) || empty($confirm_password)) {
        $error_msg = "All password fields are required.";
    } elseif($new_password !== $confirm_password) {
        $error_msg = "New passwords do not match.";
    } elseif(strlen($new_password) < 6) {
        $error_msg = "New password must be at least 6 characters long.";
    } else {
        $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $user_pass = $stmt->fetchColumn();
        
        if(password_verify($current_password, $user_pass)) {
            $hashed = password_hash($new_password, PASSWORD_DEFAULT);
            $pdo->prepare("UPDATE users SET password = ? WHERE id = ?")->execute([$hashed, $user_id]);
            $success_msg = "Password changed securely.";
        } else {
            $error_msg = "Current password is incorrect.";
        }
    }
}

// Fetch User details
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Fetch User Reviews
$revStmt = $pdo->prepare("SELECT r.*, ts.name as spot_name FROM reviews r JOIN tourist_spots ts ON r.spot_id = ts.id WHERE r.user_id = ? ORDER BY r.created_at DESC");
$revStmt->execute([$user_id]);
$reviews = $revStmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch User Favorites
// Verify favorites table columns
$favStmt = $pdo->prepare("SELECT f.id as fav_id, ts.* FROM favorites f JOIN tourist_spots ts ON f.spot_id = ts.id WHERE f.user_id = ? ORDER BY f.created_at DESC");
$favStmt->execute([$user_id]);
$favorites = $favStmt->fetchAll(PDO::FETCH_ASSOC);

$total_reviews = count($reviews);
$approved_reviews = 0;
$pending_reviews = 0;
foreach($reviews as $r) {
    if($r['status'] == 'Approved') $approved_reviews++;
    if($r['status'] == 'Pending') $pending_reviews++;
}
$total_favorites = count($favorites);

$tab = isset($_GET['tab']) ? $_GET['tab'] : 'overview';
?>

<style>
    /* User Dashboard Styling */
    .dashboard-sidebar .list-group-item {
        border: none;
        padding: 12px 20px;
        margin-bottom: 8px;
        border-radius: 8px !important;
        font-weight: 500;
        color: #6c757d;
        background-color: transparent;
        transition: all 0.2s ease-in-out;
    }
    .dashboard-sidebar .list-group-item:hover {
        background-color: #f8f9fa;
        color: #198754; /* teal/green accent */
        transform: translateX(3px);
    }
    .dashboard-sidebar .list-group-item.active {
        background-color: #e8f5e9;
        color: #198754;
        border-right: 4px solid #198754;
    }
    .stat-card {
        border-radius: 16px;
        border: none;
        box-shadow: 0 4px 15px rgba(0,0,0,0.03);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.08);
    }
    .icon-box {
        width: 55px;
        height: 55px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 15px;
    }
    .bg-teal-light { background-color: #e8f5e9; color: #198754; }
    .bg-blue-light { background-color: #e3f2fd; color: #0d6efd; }
    .bg-orange-light { background-color: #fff3cd; color: #ffc107; }
    .bg-red-light { background-color: #f8d7da; color: #dc3545; }
    
    .card-dashboard {
        border: none;
        border-radius: 16px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.03);
    }
    .nav-tabs .nav-link {
        color: #495057;
        font-weight: 500;
        border: none;
    }
    .nav-tabs .nav-link.active {
        color: #198754;
        border-bottom: 3px solid #198754;
        background: transparent;
    }
    
    .table-hover tbody tr:hover {
        background-color: #fafafa;
    }

    /* Green brand theme inputs */
    .form-control:focus {
        border-color: #198754;
        box-shadow: 0 0 0 0.25rem rgba(25, 135, 84, 0.25);
    }
</style>

<div class="container py-5 mt-4 fade-in-up">

    <!-- Success & Error Alerts -->
    <?php if($success_msg): ?>
        <div class="alert alert-success border-0 shadow-sm rounded-3 py-3 mb-4 d-flex align-items-center"><i class="fas fa-check-circle fs-5 me-3"></i><?= $success_msg ?></div>
    <?php endif; ?>
    <?php if($error_msg): ?>
        <div class="alert alert-danger border-0 shadow-sm rounded-3 py-3 mb-4 d-flex align-items-center"><i class="fas fa-exclamation-circle fs-5 me-3"></i><?= $error_msg ?></div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- Sidebar Navigation -->
        <div class="col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body text-center pt-4 pb-3">
                    <div class="rounded-circle bg-light d-flex align-items-center justify-content-center mx-auto mb-3 text-success shadow-sm" style="width: 80px; height: 80px; font-size: 32px;">
                        <i class="fas fa-user-circle"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-1"><?= htmlspecialchars($user['fullname']) ?></h5>
                    <p class="text-muted small mb-0"><?= htmlspecialchars($user['email']) ?></p>
                </div>
                <div class="list-group list-group-flush dashboard-sidebar p-3 border-top">
                    <a href="profile.php?tab=overview" class="list-group-item list-group-item-action <?= $tab=='overview' ? 'active' : '' ?>">
                        <i class="fas fa-home ms-1 me-3 text-center" style="width: 20px;"></i> Dashboard
                    </a>
                    <a href="profile.php?tab=profile" class="list-group-item list-group-item-action <?= $tab=='profile' ? 'active' : '' ?>">
                        <i class="fas fa-user-edit ms-1 me-3 text-center" style="width: 20px;"></i> My Profile
                    </a>
                    <a href="profile.php?tab=reviews" class="list-group-item list-group-item-action <?= $tab=='reviews' ? 'active' : '' ?>">
                        <i class="fas fa-star ms-1 me-3 text-center" style="width: 20px;"></i> My Reviews
                    </a>
                    <a href="profile.php?tab=favorites" class="list-group-item list-group-item-action <?= $tab=='favorites' ? 'active' : '' ?>">
                        <i class="fas fa-heart ms-1 me-3 text-center" style="width: 20px;"></i> Favorites
                    </a>
                    <a href="profile.php?tab=settings" class="list-group-item list-group-item-action <?= $tab=='settings' ? 'active' : '' ?>">
                        <i class="fas fa-cog ms-1 me-3 text-center" style="width: 20px;"></i> Settings
                    </a>
                    <a href="logout.php" class="list-group-item list-group-item-action text-danger mt-2" onclick="return confirm('Are you sure you want to log out?');">
                        <i class="fas fa-sign-out-alt ms-1 me-3 text-center" style="width: 20px;"></i> Log Out
                    </a>
                </div>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="col-lg-9">
            
            <?php if($tab == 'overview'): ?>
                <!-- 1. Dashboard Overview -->
                <div class="mb-4 d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="fw-bold text-dark mb-1">Welcome back, <?= htmlspecialchars(explode(' ', trim($user['fullname']))[0]) ?>!</h3>
                        <p class="text-muted mb-0">Here's a quick overview of your activity on TouristDir Nagcarlan.</p>
                    </div>
                </div>

                <div class="row g-4 mb-5">
                    <div class="col-md-6 col-lg-3">
                        <div class="card stat-card card-body text-center py-4">
                            <div class="icon-box bg-blue-light mx-auto"><i class="fas fa-comments"></i></div>
                            <h2 class="fw-bold mb-0"><?= $total_reviews ?></h2>
                            <p class="text-muted small fw-semibold mb-0">Total Reviews</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="card stat-card card-body text-center py-4">
                            <div class="icon-box bg-teal-light mx-auto"><i class="fas fa-check-circle"></i></div>
                            <h2 class="fw-bold text-success mb-0"><?= $approved_reviews ?></h2>
                            <p class="text-muted small fw-semibold mb-0">Approved Reviews</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="card stat-card card-body text-center py-4">
                            <div class="icon-box bg-orange-light mx-auto"><i class="fas fa-clock"></i></div>
                            <h2 class="fw-bold text-warning mb-0"><?= $pending_reviews ?></h2>
                            <p class="text-muted small fw-semibold mb-0">Pending Reviews</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="card stat-card card-body text-center py-4">
                            <div class="icon-box bg-red-light mx-auto"><i class="fas fa-heart"></i></div>
                            <h2 class="fw-bold text-danger mb-0"><?= $total_favorites ?></h2>
                            <p class="text-muted small fw-semibold mb-0">Saved Spots</p>
                        </div>
                    </div>
                </div>

            <?php elseif($tab == 'profile'): ?>
                <!-- 2. My Profile -->
                <div class="card card-dashboard p-4 p-md-5">
                    <h4 class="fw-bold text-dark mb-4">My Profile</h4>
                    <form method="POST" action="profile.php?tab=profile">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-semibold">Full Name</label>
                                <input type="text" name="fullname" class="form-control bg-light rounded-3 py-2" value="<?= htmlspecialchars($user['fullname'] ?? '') ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-semibold">Email Address</label>
                                <input type="email" name="email" class="form-control bg-light rounded-3 py-2" value="<?= htmlspecialchars($user['email'] ?? '') ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-semibold">Contact Number</label>
                                <input type="text" name="contact_number" class="form-control bg-light rounded-3 py-2" value="<?= htmlspecialchars($user['contact_number'] ?? '') ?>" placeholder="e.g. 09123456789">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-semibold">Account Status</label>
                                <input type="text" class="form-control text-success fw-bold bg-white border-0 ps-0 py-2" value="Active Tourist Account" readonly disabled>
                            </div>
                            <div class="col-md-6 mt-0">
                                <label class="form-label text-muted small fw-semibold">Member Since</label>
                                <input type="text" class="form-control bg-white border-0 ps-0 text-dark pt-0" value="<?= date('M d, Y', strtotime($user['created_at'])) ?>" readonly disabled>
                            </div>
                        </div>
                        <div class="mt-4 pt-4 border-top text-end">
                            <button type="submit" name="update_profile" class="btn btn-success rounded-3 px-4 py-2 fw-semibold"><i class="fas fa-save me-2"></i>Save Changes</button>
                        </div>
                    </form>
                </div>

            <?php elseif($tab == 'reviews'): ?>
                <!-- 3. My Reviews -->
                <div class="card card-dashboard p-4 p-md-5">
                    <h4 class="fw-bold text-dark mb-4">My Submitted Reviews</h4>
                    <?php if(count($reviews) > 0): ?>
                        <div class="table-responsive rounded-3 border-0">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="text-secondary fw-semibold py-3 px-3 rounded-start">Tourist Spot</th>
                                        <th class="text-secondary fw-semibold py-3 px-3 w-50">Review</th>
                                        <th class="text-secondary fw-semibold py-3 px-3">Rating</th>
                                        <th class="text-secondary fw-semibold py-3 px-3 text-center">Status</th>
                                        <th class="text-secondary fw-semibold py-3 px-3 text-center rounded-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($reviews as $rev): ?>
                                    <tr class="border-bottom">
                                        <td class="px-3 py-3">
                                            <a href="details.php?id=<?= $rev['spot_id'] ?>" class="text-decoration-none text-dark fw-bold">
                                                <?= htmlspecialchars($rev['spot_name']) ?>
                                            </a>
                                            <div class="text-muted" style="font-size: 0.8rem;"><i class="fas fa-calendar-alt me-1"></i><?= date('M d, Y', strtotime($rev['created_at'])) ?></div>
                                        </td>
                                        <td class="px-3 text-muted small">
                                            <?= htmlspecialchars(substr($rev['review_text'], 0, 80)) . (strlen($rev['review_text'])>80? '...' : '') ?>
                                        </td>
                                        <td class="px-3 text-warning small text-nowrap">
                                            <?php for($i=1; $i<=5; $i++) echo $i <= $rev['rating'] ? '<i class="fas fa-star"></i>' : '<i class="far fa-star"></i>'; ?>
                                        </td>
                                        <td class="px-3 text-center">
                                            <?php if($rev['status']=='Approved'): ?>
                                                <span class="badge bg-success-subtle text-success border border-success rounded-pill px-2 py-1"><i class="fas fa-check me-1"></i>Approved</span>
                                            <?php elseif($rev['status']=='Pending'): ?>
                                                <span class="badge bg-warning-subtle text-warning border border-warning rounded-pill px-2 py-1"><i class="fas fa-clock me-1"></i>Pending</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary-subtle text-secondary border border-secondary rounded-pill px-2 py-1"><i class="fas fa-eye-slash me-1"></i>Hidden</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-3 text-center">
                                            <a href="profile.php?tab=reviews&delete_rev=<?= $rev['id'] ?>" class="btn btn-sm btn-outline-danger rounded-circle" style="width: 32px; height: 32px; padding: 5px;" onclick="return confirm('Delete this review permanently?');" title="Delete Review">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <div class="icon-box bg-light text-muted mx-auto mb-3" style="width: 80px; height: 80px; font-size: 30px;"><i class="fas fa-comment-dots"></i></div>
                            <h5 class="fw-bold">No reviews yet</h5>
                            <p class="text-muted mb-4">You haven't reviewed any tourist spots. Once you submit a review, it will appear here for you to manage.</p>
                            <a href="directory.php" class="btn btn-success px-4 rounded-pill fw-semibold shadow-sm">Explore Spots</a>
                        </div>
                    <?php endif; ?>
                </div>

            <?php elseif($tab == 'favorites'): ?>
                <!-- 4. Favorite Tourist Spots -->
                <div class="card card-dashboard p-4 p-md-5">
                    <h4 class="fw-bold text-dark mb-4">Favorite Spots</h4>
                    <?php if(count($favorites) > 0): ?>
                        <div class="row g-4">
                            <?php foreach($favorites as $fav): ?>
                                <?php 
                                    $imgUrl = 'uploads/'.$fav['image'];
                                    if(empty($fav['image']) || !file_exists($imgUrl)) {
                                        $imgUrl = 'https://images.unsplash.com/photo-1549488344-c6a655717da2?auto=format&fit=crop&w=500&q=60';
                                    }
                                ?>
                                <div class="col-md-6 col-xl-4">
                                    <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden position-relative group-hover stat-card">
                                        <a href="profile.php?tab=favorites&remove_fav=<?= $fav['fav_id'] ?>" class="btn btn-sm position-absolute shadow-sm border-0" style="background: rgba(255,255,255,0.9); top: 15px; right: 15px; z-index: 10; border-radius: 50%; width: 35px; height: 35px; display: flex; align-items: center; justify-content: center; color: #dc3545;" title="Remove from Favorites" onclick="return confirm('Remove from favorites?');">
                                            <i class="fas fa-heart"></i>
                                        </a>
                                        <div class="card-img-top w-100 position-relative" style="height: 180px; background-image: url('<?= $imgUrl ?>'); background-size: cover; background-position: center;">
                                        </div>
                                        <div class="card-body p-4 d-flex flex-column">
                                            <h6 class="fw-bold text-dark mb-2 text-truncate"><?= htmlspecialchars($fav['name']) ?></h6>
                                            <p class="text-muted small mb-3 text-truncate"><i class="fas fa-map-marker-alt text-success me-1"></i> <?= htmlspecialchars($fav['address']) ?></p>
                                            <div class="mt-auto pt-2">
                                                <a href="details.php?id=<?= $fav['id'] ?>" class="btn btn-outline-success w-100 rounded-3 fw-semibold py-2">View Details</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <div class="icon-box bg-light text-muted mx-auto mb-3" style="width: 80px; height: 80px; font-size: 30px;"><i class="far fa-heart"></i></div>
                            <h5 class="fw-bold">No favorite spots saved</h5>
                            <p class="text-muted mb-4">Explore the directory and click the heart icon to save beautiful destinations.</p>
                            <a href="directory.php" class="btn btn-success px-4 rounded-pill fw-semibold shadow-sm">Explore Spots</a>
                        </div>
                    <?php endif; ?>
                </div>

            <?php elseif($tab == 'settings'): ?>
                <!-- 5. Account Settings -->
                <div class="card card-dashboard p-4 p-md-5">
                    <h4 class="fw-bold text-dark mb-4">Account Settings</h4>
                    <p class="text-muted small mb-4 pb-2 border-bottom">Update your account password to ensure your account remains secure.</p>
                    
                    <form method="POST" action="profile.php?tab=settings" class="col-md-9 col-lg-7">
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-semibold">Current Password</label>
                            <input type="password" name="current_password" class="form-control bg-light rounded-3 py-2" placeholder="Enter current password" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-semibold">New Password</label>
                            <input type="password" name="new_password" class="form-control bg-light rounded-3 py-2" placeholder="Enter new password" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label text-muted small fw-semibold">Confirm New Password</label>
                            <input type="password" name="confirm_password" class="form-control bg-light rounded-3 py-2" placeholder="Confirm new password" required>
                        </div>
                        <button type="submit" name="update_password" class="btn btn-success rounded-3 px-4 py-2 fw-semibold"><i class="fas fa-lock me-2"></i>Change Password</button>
                    </form>
                </div>
            <?php endif; ?>

        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

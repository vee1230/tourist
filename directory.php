<?php
// directory.php
require_once 'includes/db.php';
require_once 'includes/functions.php';

if(session_status() == PHP_SESSION_NONE) session_start();

// Handle Save to Favorites
if(isset($_GET['save_fav'])) {
    if(isset($_SESSION['user_id'])) {
        $spot_to_save = (int)$_GET['save_fav'];
        $user_id = $_SESSION['user_id'];
        
        // Check if already favorite
        $stmt = $pdo->prepare("SELECT id FROM favorites WHERE user_id = ? AND spot_id = ?");
        $stmt->execute([$user_id, $spot_to_save]);
        if(!$stmt->fetch()) {
            $pdo->prepare("INSERT INTO favorites (user_id, spot_id) VALUES (?, ?)")->execute([$user_id, $spot_to_save]);
        }
        
        // Remove save parameter from URL gently
        $url = parse_url($_SERVER["REQUEST_URI"]);
        parse_str($url['query'] ?? '', $query_params);
        unset($query_params['save_fav']);
        $new_query = http_build_query($query_params);
        $redirect = $url['path'] . ($new_query ? '?' . $new_query : '');
        header("Location: $redirect");
        exit;
    } else {
        header("Location: login.php");
        exit;
    }
}

// Variables & Filters
$search = isset($_GET['search']) ? sanitizeInput($_GET['search']) : '';
$category = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'newest';
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$limit = 9; // Display 9 spots per page

// Fetch Categories
$catStmt = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
$categories = $catStmt->fetchAll(PDO::FETCH_ASSOC);
$catNameMap = array_column($categories, 'name', 'id');

// Fetch Popular/Featured Destinations (Top 3)
$featuredStmt = $pdo->query("SELECT ts.*, c.name as category_name, 
                     (SELECT AVG(rating) FROM reviews r WHERE r.spot_id = ts.id AND r.status='Approved') as avg_rating,
                     (SELECT COUNT(id) FROM reviews r WHERE r.spot_id = ts.id AND r.status='Approved') as review_count
                     FROM tourist_spots ts 
                     LEFT JOIN categories c ON ts.category_id = c.id 
                     WHERE ts.status = 'Active' 
                     ORDER BY avg_rating DESC, review_count DESC 
                     LIMIT 3");
$featured_spots = $featuredStmt->fetchAll(PDO::FETCH_ASSOC);

// Base Filter Logic for Directory
$whereClauses = ["ts.status = 'Active'"];
$params = [];

if (!empty($search)) {
    $whereClauses[] = "(ts.name LIKE ? OR ts.address LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if ($category > 0) {
    $whereClauses[] = "ts.category_id = ?";
    $params[] = $category;
}

$whereSql = implode(' AND ', $whereClauses);

// Count Total Results for Pagination
$countQuery = "SELECT COUNT(*) FROM tourist_spots ts WHERE " . $whereSql;
$countStmt = $pdo->prepare($countQuery);
$countStmt->execute($params);
$total_results = $countStmt->fetchColumn();
$total_pages = ceil($total_results / $limit);
$offset = ($page - 1) * $limit;

// Sorting Logic mapping
$orderBy = "ts.created_at DESC";
if($sort == 'name_asc') {
    $orderBy = "ts.name ASC";
} elseif($sort == 'rating_desc') {
    $orderBy = "avg_rating DESC, review_count DESC";
} elseif($sort == 'reviews_desc') {
    $orderBy = "review_count DESC, avg_rating DESC";
} elseif($sort == 'newest') {
    $orderBy = "ts.created_at DESC";
} elseif($sort == 'fee_asc') {
    $orderBy = "ts.entrance_fee ASC";
}

// Main Directory Query
$query = "SELECT ts.*, c.name as category_name,
          (SELECT AVG(rating) FROM reviews r WHERE r.spot_id = ts.id AND r.status='Approved') as avg_rating,
          (SELECT COUNT(id) FROM reviews r WHERE r.spot_id = ts.id AND r.status='Approved') as review_count
          FROM tourist_spots ts 
          LEFT JOIN categories c ON ts.category_id = c.id 
          WHERE {$whereSql} 
          ORDER BY {$orderBy} 
          LIMIT {$limit} OFFSET {$offset}";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$spots = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get current user favorites for solid heart icon if logged in
$user_favorites = [];
if(isset($_SESSION['user_id'])) {
    $favStmt = $pdo->prepare("SELECT spot_id FROM favorites WHERE user_id = ?");
    $favStmt->execute([$_SESSION['user_id']]);
    $user_favorites = $favStmt->fetchAll(PDO::FETCH_COLUMN);
}

require_once 'includes/header.php';
?>

<style>
/* Directory Enhancements */
.dir-header-bg {
    background: linear-gradient(rgba(240, 247, 245, 1) 0%, rgba(255,255,255,1) 100%);
    padding-top: 60px;
    padding-bottom: 30px;
}
.filter-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.04);
    border: 1px solid rgba(0,0,0,0.05);
    padding: 25px;
    margin-top: -30px;
    position: relative;
    z-index: 10;
}
.filter-pill {
    display: inline-block;
    padding: 8px 18px;
    border-radius: 30px;
    background: #f8fafc;
    color: #64748b;
    text-decoration: none;
    font-size: 0.85rem;
    font-weight: 600;
    margin-right: 8px;
    margin-bottom: 8px;
    transition: all 0.2s;
    border: 1px solid #e2e8f0;
}
.filter-pill:hover, .filter-pill.active {
    background: var(--primary-color);
    color: white;
    border-color: var(--primary-color);
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(11, 155, 115, 0.2);
}

/* Spot Cards */
.dir-card {
    border: 1px solid rgba(0,0,0,0.06);
    border-radius: 14px;
    background: white;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    height: 100%;
    display: flex;
    flex-direction: column;
}
.dir-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.08);
}
.dir-card-img-wrap {
    position: relative;
    height: 200px;
    overflow: hidden;
    border-top-left-radius: 14px;
    border-top-right-radius: 14px;
}
.dir-card-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}
.dir-card:hover .dir-card-img {
    transform: scale(1.05);
}
.dir-badge {
    position: absolute;
    top: 15px;
    left: 15px;
    background: rgba(255, 255, 255, 0.95);
    color: var(--primary-color);
    padding: 6px 14px;
    border-radius: 30px;
    font-size: 0.75rem;
    font-weight: 700;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    letter-spacing: 0.5px;
}
.dir-card-body {
    padding: 22px;
    flex-grow: 1;
    display: flex;
    flex-direction: column;
}
.dir-title {
    font-size: 1.15rem;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 6px;
}
.dir-rating {
    font-size: 0.85rem;
    font-weight: 600;
    color: #f59e0b;
    margin-bottom: 12px;
    display: flex;
    align-items: center;
}
.dir-review-count {
    color: #94a3b8;
    font-weight: 500;
    margin-left: 6px;
}
.dir-info-line {
    font-size: 0.85rem;
    color: #64748b;
    margin-bottom: 6px;
    display: flex;
    align-items: flex-start;
}
.dir-info-line i {
    width: 18px;
    margin-top: 3px;
    color: var(--primary-color);
    opacity: 0.8;
}
.dir-desc {
    font-size: 0.88rem;
    color: #475569;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    margin-top: 10px;
    margin-bottom: 20px;
    line-height: 1.6;
}
.dir-footer {
    margin-top: auto;
    display: flex;
    gap: 10px;
}
.btn-view {
    background-color: #f0fdf4;
    color: var(--primary-color);
    font-weight: 600;
    flex-grow: 1;
    border-radius: 8px;
    transition: all 0.2s;
    border: 1px solid #dcfce7;
}
.btn-view:hover {
    background-color: var(--primary-color);
    color: white;
}
.btn-fav {
    background-color: white;
    color: #ef4444;
    border: 1px solid #fee2e2;
    width: 45px;
    border-radius: 8px;
    transition: all 0.2s;
    display: flex;
    align-items: center;
    justify-content: center;
}
.btn-fav:hover {
    background-color: #fef2f2;
    transform: scale(1.05);
}

/* Summary Bar */
.results-summary {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 2px solid #f1f5f9;
    padding-bottom: 15px;
    margin-bottom: 30px;
}
</style>

<!-- Header Area -->
<div class="dir-header-bg">
    <div class="container text-center fade-in-up">
        <h1 class="fw-bold brand-font display-4 text-dark mb-3">Explore <span class="text-gradient">Nagcarlan</span></h1>
        <p class="lead text-muted mx-auto mb-4" style="max-width: 650px;">Browse our comprehensive directory of natural attractions, historical landmarks, eco-resorts, and hidden gems.</p>
    </div>
</div>

<div class="container mb-5 fade-in-up">
    <!-- Search / Filter / Sort Component -->
    <div class="filter-card mb-5">
        <form method="GET" action="directory.php" class="row g-3">
            <div class="col-lg-4 col-md-6">
                <label class="form-label small fw-bold text-muted text-uppercase" style="letter-spacing: 1px;">Search Spots</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-muted"><i class="fas fa-search"></i></span>
                    <input type="text" name="search" class="form-control bg-light border-start-0 ps-0 shadow-none py-2" placeholder="Search by name, barangay..." value="<?= htmlspecialchars($search) ?>">
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <label class="form-label small fw-bold text-muted text-uppercase" style="letter-spacing: 1px;">Category Filter</label>
                <select name="category" class="form-select bg-light shadow-none py-2 form-control">
                    <option value="0">All Categories</option>
                    <?php foreach($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= $category == $cat['id'] ? 'selected' : '' ?>><?= htmlspecialchars($cat['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-lg-3 col-md-8">
                <label class="form-label small fw-bold text-muted text-uppercase" style="letter-spacing: 1px;">Sort Results By</label>
                <select name="sort" class="form-select bg-light shadow-none py-2 form-control">
                    <option value="newest" <?= $sort == 'newest' ? 'selected' : '' ?>>Newest Added</option>
                    <option value="name_asc" <?= $sort == 'name_asc' ? 'selected' : '' ?>>Name (A-Z)</option>
                    <option value="rating_desc" <?= $sort == 'rating_desc' ? 'selected' : '' ?>>Highest Rating</option>
                    <option value="reviews_desc" <?= $sort == 'reviews_desc' ? 'selected' : '' ?>>Most Reviewed</option>
                    <option value="fee_asc" <?= $sort == 'fee_asc' ? 'selected' : '' ?>>Lowest Entrance Fee</option>
                </select>
            </div>
            <div class="col-lg-2 col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100 py-2 fw-bold shadow-sm"><i class="fas fa-sliders-h me-2"></i> Apply Filters</button>
            </div>
        </form>
        
        <!-- Quick category pills -->
        <div class="mt-4 pt-4 border-top">
            <span class="text-muted small fw-bold me-2 text-uppercase" style="letter-spacing: 1px; font-size: 0.7rem;">Quick Links:</span>
            <a href="directory.php" class="filter-pill <?= $category == 0 ? 'active' : '' ?>">All Destinations</a>
            <?php foreach($categories as $cat): ?>
                <a href="directory.php?category=<?= $cat['id'] ?>&sort=<?= $sort ?>" class="filter-pill <?= $category == $cat['id'] ? 'active' : '' ?>">
                    <?= htmlspecialchars($cat['name']) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Featured / Popular Highlights (Only show on page 1 and no search) -->
    <?php if($page == 1 && empty($search) && $category == 0 && count($featured_spots) >= 3): ?>
    <div class="mb-5 fade-in-up delay-1">
        <h4 class="fw-bold text-dark mb-4 brand-font"><i class="fas fa-fire text-danger me-2"></i> Popular Destinations</h4>
        <div class="row g-4">
            <?php foreach($featured_spots as $fspot): ?>
                <?php 
                    $imgUrl = 'uploads/'.$fspot['image'];
                    if(empty($fspot['image']) || !file_exists($imgUrl)) $imgUrl = 'https://images.unsplash.com/photo-1549488344-c6a655717da2?auto=format&fit=crop&w=500&q=60';
                ?>
                <div class="col-md-4">
                    <div class="dir-card border-0 shadow-sm" style="border-radius: 16px;">
                        <a href="details.php?id=<?= $fspot['id'] ?>" class="text-decoration-none">
                            <div class="dir-card-img-wrap" style="height: 180px;">
                                <img src="<?= $imgUrl ?>" class="dir-card-img" alt="<?= htmlspecialchars($fspot['name']) ?>">
                                <span class="dir-badge bg-warning text-dark border"><i class="fas fa-star text-white shadow-sm rounded-circle bg-dark p-1 me-1" style="font-size:0.5rem;"></i> FEATURED</span>
                            </div>
                            <div class="p-3 bg-light" style="border-bottom-left-radius:16px; border-bottom-right-radius:16px;">
                                <h6 class="fw-bold text-dark mb-1 text-truncate"><?= htmlspecialchars($fspot['name']) ?></h6>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="small text-muted"><i class="fas fa-map-marker-alt text-primary me-1"></i> <?= htmlspecialchars(explode(',', $fspot['address'])[0]) ?></span>
                                    <span class="small fw-bold text-warning"><i class="fas fa-star"></i> <?= number_format($fspot['avg_rating'],1) ?></span>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Summary Bar -->
    <div class="results-summary fade-in-up delay-1">
        <div>
            <h5 class="fw-bold text-dark mb-1 brand-font">Directory Listings</h5>
            <p class="text-muted small mb-0">
                <?php if($category > 0): ?>
                    Showing results for: <strong class="text-primary"><?= htmlspecialchars($catNameMap[$category] ?? 'Category') ?></strong>
                <?php elseif(!empty($search)): ?>
                    Search results for: <strong class="text-primary">"<?= htmlspecialchars($search) ?>"</strong>
                <?php else: ?>
                    Showing all destinations in Nagcarlan
                <?php endif; ?>
            </p>
        </div>
        <div>
            <span class="badge bg-light text-dark border px-3 py-2 fs-6 shadow-sm"><?= $total_results ?> <?= $total_results == 1 ? 'Spot' : 'Spots' ?> Found</span>
        </div>
    </div>

    <!-- Main Listings -->
    <div class="row g-4 mb-5">
        <?php if(count($spots) > 0): ?>
            <?php foreach($spots as $index => $spot): ?>
                <?php 
                    $delay = "delay-" . (($index % 3) + 1);
                    $imgUrl = 'uploads/'.$spot['image'];
                    if(empty($spot['image']) || !file_exists($imgUrl)) {
                        $imgUrl = 'https://images.unsplash.com/photo-1549488344-c6a655717da2?auto=format&fit=crop&w=500&q=60';
                    }
                    $rating = $spot['avg_rating'] ? number_format($spot['avg_rating'], 1) : null;
                    $review_count = $spot['review_count'] ? (int)$spot['review_count'] : 0;
                    $is_fav = in_array($spot['id'], $user_favorites);
                    
                    // Maintain current url filters for pagination and fav saving
                    $current_query = $_GET;
                ?>
                <div class="col-md-4 col-sm-6 fade-in-up <?= $delay ?>">
                    <div class="dir-card">
                        <div class="dir-card-img-wrap">
                            <span class="dir-badge"><i class="fas fa-hashtag me-1 opacity-50"></i><?= htmlspecialchars($spot['category_name'] ?? 'Uncategorized') ?></span>
                            <img src="<?= $imgUrl ?>" class="dir-card-img" alt="<?= htmlspecialchars($spot['name']) ?>">
                        </div>
                        <div class="dir-card-body">
                            <h3 class="dir-title text-truncate" title="<?= htmlspecialchars($spot['name']) ?>"><?= htmlspecialchars($spot['name']) ?></h3>
                            
                            <!-- Rating -->
                            <div class="dir-rating">
                                <?php if($rating): ?>
                                    <i class="fas fa-star me-1"></i> <?= $rating ?> <span class="dir-review-count">(<?= $review_count ?> <?= $review_count == 1 ? 'review' : 'reviews' ?>)</span>
                                <?php else: ?>
                                    <i class="far fa-star text-muted me-1"></i> <span class="text-muted fw-normal">No reviews yet</span>
                                <?php endif; ?>
                            </div>
                            
                            <!-- Detailed Info Lines -->
                            <div class="dir-info-line text-truncate" title="<?= htmlspecialchars($spot['address']) ?>">
                                <i class="fas fa-map-marker-alt"></i> <span><?= htmlspecialchars($spot['address']) ?></span>
                            </div>
                            <div class="dir-info-line">
                                <i class="fas fa-ticket-alt"></i> 
                                <span><?= $spot['entrance_fee'] > 0 ? 'Entrance: ₱' . number_format($spot['entrance_fee'], 2) : '<span class="text-success fw-bold">Free Entry</span>' ?></span>
                            </div>
                            <div class="dir-info-line">
                                <i class="far fa-clock"></i> 
                                <span>
                                    <?php if(empty($spot['opening_time']) || empty($spot['closing_time'])): ?>
                                        Always Open
                                    <?php else: ?>
                                        <?= date("h:i A", strtotime($spot['opening_time'])) ?> - <?= date("h:i A", strtotime($spot['closing_time'])) ?>
                                    <?php endif; ?>
                                </span>
                            </div>
                            
                            <!-- Description Preview -->
                            <div class="dir-desc">
                                <?= htmlspecialchars(strip_tags($spot['description'])) ?>
                            </div>
                            
                            <!-- Card Actions -->
                            <div class="dir-footer">
                                <a href="details.php?id=<?= $spot['id'] ?>" class="btn btn-view py-2">Explore Spot <i class="fas fa-arrow-right ms-1" style="font-size: 0.8rem;"></i></a>
                                
                                <?php 
                                    $current_query['save_fav'] = $spot['id'];
                                    $fav_url = 'directory.php?' . http_build_query($current_query);
                                ?>
                                <a href="<?= $fav_url ?>" class="btn btn-fav shadow-sm" title="Save to Favorites">
                                    <i class="<?= $is_fav ? 'fas fa-heart' : 'far fa-heart' ?> fs-5"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <!-- Empty State -->
            <div class="col-12 py-5 text-center fade-in-up">
                <div class="bg-light rounded-4 p-5 mx-auto border" style="max-width: 600px;">
                    <div class="bg-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-4 shadow-sm" style="width: 100px; height: 100px;">
                        <i class="fas fa-map-marked-alt text-muted opacity-50" style="font-size: 3rem;"></i>
                    </div>
                    <h3 class="fw-bold text-dark mb-3 brand-font">No Destinations Found</h3>
                    <p class="text-muted mb-4 px-md-4" style="line-height: 1.8;">We couldn't find any tourist spots matching your current filters or search query. Try using different keywords or removing some filters.</p>
                    <a href="directory.php" class="btn btn-primary px-4 py-2 rounded-pill fw-medium shadow-sm"><i class="fas fa-sync-alt me-2"></i>Clear All Filters</a>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Pagination -->
    <?php if($total_pages > 1): ?>
        <nav aria-label="Directory pagination" class="mt-4 fade-in-up delay-2">
            <ul class="pagination justify-content-center border-0">
                <?php 
                    $page_query = $_GET;
                ?>
                <!-- Prev Button -->
                <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                    <?php $page_query['page'] = $page - 1; ?>
                    <a class="page-link border-0 shadow-sm rounded-pill px-3 me-2 text-dark" href="directory.php?<?= http_build_query($page_query) ?>">Previous</a>
                </li>
                
                <!-- Page Numbers -->
                <?php for($i = 1; $i <= $total_pages; $i++): ?>
                    <li class="page-item <?= ($page == $i) ? 'active' : '' ?>">
                        <?php $page_query['page'] = $i; ?>
                        <a class="page-link border-0 shadow-sm rounded-circle mx-1 <?= ($page == $i) ? 'bg-primary text-white' : 'text-dark' ?>" href="directory.php?<?= http_build_query($page_query) ?>" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;"><?= $i ?></a>
                    </li>
                <?php endfor; ?>
                
                <!-- Next Button -->
                <li class="page-item <?= ($page >= $total_pages) ? 'disabled' : '' ?>">
                    <?php $page_query['page'] = $page + 1; ?>
                    <a class="page-link border-0 shadow-sm rounded-pill px-4 ms-2 text-dark" href="directory.php?<?= http_build_query($page_query) ?>">Next <i class="fas fa-arrow-right ms-1" style="font-size:0.7rem;"></i></a>
                </li>
            </ul>
        </nav>
    <?php endif; ?>

</div>

<?php require_once 'includes/footer.php'; ?>

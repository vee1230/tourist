<?php
// admin/includes/header.php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Redirect if not logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

// Prevent browser caching so the back button cannot access protected admin pages after logout
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

require_once '../includes/functions.php'; // Required for timeAgo if available here

// Handle Notification Actions
if(isset($_GET['mark_read'])) {
    $id = (int)$_GET['mark_read'];
    $pdo->prepare("UPDATE admin_notifications SET is_read = 1 WHERE id = ?")->execute([$id]);
    $url = preg_replace('/(&|\?)mark_read=\d+/', '', $_SERVER['REQUEST_URI']);
    header("Location: $url");
    exit;
}
if(isset($_GET['mark_all_read'])) {
    $pdo->query("UPDATE admin_notifications SET is_read = 1");
    $url = preg_replace('/(&|\?)mark_all_read=1/', '', $_SERVER['REQUEST_URI']);
    header("Location: $url");
    exit;
}

// Fetch Unread Notification Count
$unreadCount = $pdo->query("SELECT COUNT(*) FROM admin_notifications WHERE is_read = 0")->fetchColumn();
// Fetch latest 5 notifications
$recentNotifications = $pdo->query("SELECT * FROM admin_notifications ORDER BY created_at DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | TouristDir Nagcarlan</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Playfair+Display:wght@600&display=swap" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #0b9b73;
            --primary-light: #2bc498;
            --secondary-color: #2b3a4a;
            --bg-color: #f8fafc;
            --sidebar-width: 260px;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--bg-color);
            color: #333;
            overflow-x: hidden;
        }

        .brand-font {
            font-family: 'Playfair Display', serif;
        }

        /* Layout */
        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            padding: 30px;
            margin-left: var(--sidebar-width);
            transition: all 0.3s ease;
        }

        @media (max-width: 991px) {
            .main-content {
                margin-left: 0;
                padding: 15px;
            }
        }

        /* Cards and Components */
        .card-admin {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
            background: white;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.06);
        }

        .icon-box {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        /* Specific Button Overrides */
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        .btn-primary:hover {
            background-color: #0a8461;
            border-color: #0a8461;
        }
        .btn-outline-primary {
            color: var(--primary-color);
            border-color: var(--primary-color);
        }
        .btn-outline-primary:hover {
            background-color: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }

        /* Subtles */
        .bg-teal-subtle { background-color: #e8f5e9; color: var(--primary-color); }
        .bg-blue-subtle { background-color: #e3f2fd; color: #0d6efd; }
        .bg-orange-subtle { background-color: #fff3cd; color: #ffc107; }

        /* Tables */
        .table-hover tbody tr:hover { background-color: #fafafa; }
        .table > :not(caption) > * > * { padding: 1rem 0.75rem; }
    </style>
</head>
<body>
    <div class="admin-wrapper">
        <!-- Sidebar Inclusion -->
        <?php require_once 'sidebar.php'; ?>
        
        <!-- Main Content Area -->
        <div class="main-content">
            <!-- Topbar (Mobile Toggle + Admin Info) -->
            <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                <button class="btn btn-light d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#adminSidebar">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="d-none d-lg-block">
                    <h5 class="fw-bold text-dark mb-0">Control Center</h5>
                </div>
                <div class="d-flex align-items-center">
                    
                    <!-- Notification Bell -->
                    <div class="dropdown me-4">
                        <a href="#" class="text-dark position-relative text-decoration-none" data-bs-toggle="dropdown" style="padding: 10px;">
                            <i class="fas fa-bell fs-5 text-secondary"></i>
                            <?php if($unreadCount > 0): ?>
                            <span class="position-absolute top-25 start-100 translate-middle badge rounded-pill bg-danger shadow-sm border border-2 border-white" style="font-size: 0.6rem; padding: 0.35em 0.5em; top: 5px;">
                                <?= $unreadCount > 99 ? '99+' : $unreadCount ?>
                            </span>
                            <?php endif; ?>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end shadow-lg border-0 mt-3 p-0" style="width: 320px; border-radius: 14px; overflow: hidden; right: -10px;">
                            <div class="d-flex justify-content-between align-items-center bg-light px-4 py-3 border-bottom">
                                <h6 class="mb-0 fw-bold text-dark">Notifications</h6>
                                <?php if($unreadCount > 0): ?>
                                    <span class="badge bg-primary rounded-pill"><?= $unreadCount ?> new</span>
                                <?php endif; ?>
                            </div>
                            <div class="notification-list" style="max-height: 380px; overflow-y: auto;">
                                <?php if(empty($recentNotifications)): ?>
                                    <div class="p-5 text-center text-muted">
                                        <i class="far fa-check-circle fs-1 text-success opacity-50 mb-3"></i>
                                        <p class="mb-0 fw-medium">You're all caught up!</p>
                                    </div>
                                <?php else: ?>
                                    <?php foreach($recentNotifications as $notif): ?>
                                        <?php 
                                            // Determine icon/color based on type
                                            $icon = 'fa-bell text-primary';
                                            $bg = 'bg-primary-subtle';
                                            if($notif['type'] == 'review') { $icon = 'fa-star text-warning'; $bg = 'bg-warning-subtle'; }
                                            if($notif['type'] == 'user') { $icon = 'fa-user text-info'; $bg = 'bg-info-subtle'; }
                                            if($notif['type'] == 'spot') { $icon = 'fa-map-marker-alt text-success'; $bg = 'bg-success-subtle'; }
                                            if($notif['type'] == 'category') { $icon = 'fa-list text-purple'; $bg = 'bg-purple-subtle'; }
                                            
                                            $item_url = $notif['related_link'] ?? '#';
                                            if(!$notif['is_read'] && $item_url != '#') {
                                                // append mark_read to url
                                                $sep = strpos($item_url, '?') !== false ? '&' : '?';
                                                $item_url .= $sep . 'mark_read=' . $notif['id'];
                                            } elseif(!$notif['is_read'] && $item_url == '#') {
                                                $item_url = '?mark_read=' . $notif['id'];
                                            }
                                        ?>
                                        <a href="<?= $item_url ?>" class="dropdown-item d-flex px-4 py-3 border-bottom <?= $notif['is_read'] ? 'bg-white opacity-75' : 'bg-light' ?>" style="white-space: normal; transition: background 0.2s;">
                                            <div class="rounded-circle d-flex px-0 align-items-center justify-content-center <?= $bg ?> me-3 flex-shrink-0" style="width: 40px; height: 40px;">
                                                <i class="fas <?= $icon ?>"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-1 fw-bold text-dark" style="font-size: 0.85rem; line-height: 1.2;">
                                                    <?= htmlspecialchars($notif['title']) ?>
                                                    <?php if(!$notif['is_read']): ?><span class="badge bg-danger rounded-circle ms-1 d-inline-block" style="width: 6px; height: 6px; padding:0;"><span class="visually-hidden">unread</span></span><?php endif; ?>
                                                </h6>
                                                <p class="text-muted mb-1" style="font-size: 0.75rem; line-height: 1.4;"><?= htmlspecialchars($notif['message']) ?></p>
                                                <span class="text-muted fw-medium" style="font-size: 0.65rem; letter-spacing: 0.5px;"><i class="far fa-clock me-1"></i><?= timeAgo($notif['created_at']) ?></span>
                                            </div>
                                        </a>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                            <div class="d-flex bg-white p-2 border-top text-center text-uppercase" style="font-size: 0.75rem;">
                                <?php $currUrl = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH); ?>
                                <a href="notifications.php" class="btn btn-sm text-primary fw-bold flex-fill py-2">View History</a>
                                <?php if($unreadCount > 0): ?>
                                    <div class="vr mx-1 opacity-25"></div>
                                    <a href="<?= $currUrl ?>?mark_all_read=1" class="btn btn-sm text-secondary fw-bold flex-fill py-2"><i class="fas fa-check-double me-1"></i> Mark Read</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Profile Dropdown -->
                    <div class="dropdown border-start ps-3">
                        <a href="#" class="text-decoration-none text-dark fw-medium dropdown-toggle d-flex align-items-center" data-bs-toggle="dropdown">
                            <?php 
                            // Fetch avatar once per page load to ensure consistency
                            $stmtAv = $pdo->prepare("SELECT profile_picture FROM admins WHERE id = ?");
                            $stmtAv->execute([$_SESSION['admin_id']]);
                            $adminAv = $stmtAv->fetchColumn();
                            if($adminAv && file_exists('../uploads/'.$adminAv)): ?>
                                <img src="../uploads/<?= htmlspecialchars($adminAv) ?>" alt="Admin" class="rounded-circle me-2 border shadow-sm" style="width: 35px; height: 35px; object-fit: cover;">
                            <?php else: ?>
                                <div class="bg-teal-subtle rounded-circle d-flex align-items-center justify-content-center me-2 shadow-sm border border-light" style="width: 35px; height: 35px;">
                                    <i class="fas fa-user-shield text-success"></i>
                                </div>
                            <?php endif; ?>
                            <span class="d-none d-sm-inline"><?= htmlspecialchars($_SESSION['admin_name'] ?? 'Admin') ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-3" style="border-radius: 12px;">
                            <li><a class="dropdown-item py-2" href="profile.php"><i class="fas fa-cog me-3 text-muted"></i> Account Settings</a></li>
                            <li><hr class="dropdown-divider my-1"></li>
                            <li><a class="dropdown-item py-2 text-danger fw-medium" href="logout.php" onclick="return confirm('Are you sure you want to log out?');"><i class="fas fa-sign-out-alt me-3"></i> Log Out</a></li>
                        </ul>
                    </div>
                </div>
            </div>

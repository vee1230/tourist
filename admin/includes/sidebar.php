<?php
// admin/includes/sidebar.php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<style>
    /* Sidebar Styles */
    .admin-sidebar {
        width: var(--sidebar-width);
        background-color: white;
        min-height: 100vh;
        position: fixed;
        left: 0;
        top: 0;
        bottom: 0;
        z-index: 1040;
        border-right: 1px solid rgba(0,0,0,0.05);
        display: flex;
        flex-direction: column;
        transition: transform 0.3s ease;
    }

    @media (max-width: 991px) {
        .admin-sidebar {
            transform: translateX(-100%);
        }
        .admin-sidebar.collapse.show {
            transform: translateX(0);
        }
    }

    .sidebar-brand {
        padding: 25px 20px;
        text-decoration: none;
        display: flex;
        align-items: center;
        border-bottom: 1px solid rgba(0,0,0,0.05);
    }

    .sidebar-brand h4 { margin-left: 10px; margin-bottom: 0; }

    .sidebar-nav {
        flex: 1;
        padding: 20px 0;
        overflow-y: auto;
    }

    .sidebar-link {
        display: flex;
        align-items: center;
        padding: 12px 25px;
        color: #64748b;
        text-decoration: none;
        font-weight: 500;
        font-size: 0.95rem;
        transition: all 0.2s;
        border-left: 4px solid transparent;
    }

    .sidebar-link i {
        width: 25px;
        font-size: 1.1rem;
        margin-right: 10px;
        text-align: center;
    }

    .sidebar-link:hover {
        background-color: #f8fafc;
        color: var(--primary-color);
    }

    .sidebar-link.active {
        background-color: #e8f5e9;
        color: var(--primary-color);
        border-left-color: var(--primary-color);
        font-weight: 600;
    }
</style>

<nav class="admin-sidebar collapse d-lg-flex" id="adminSidebar">
    <a href="../index.php" class="sidebar-brand text-dark" target="_blank" title="View Website">
        <i class="fa-solid fa-location-dot text-success fs-3"></i>
        <h4 class="fw-bold brand-font">TouristDir</h4>
    </a>
    
    <div class="sidebar-nav">
        <p class="text-uppercase text-muted fw-bold px-4 mb-2" style="font-size: 0.7rem; letter-spacing: 1px;">Main Menu</p>
        
        <a href="index.php" class="sidebar-link <?= $current_page == 'index.php' ? 'active' : '' ?>">
            <i class="fas fa-chart-pie"></i> Dashboard
        </a>
        
        <a href="manage_spots.php" class="sidebar-link <?= in_array($current_page, ['manage_spots.php', 'add_spot.php', 'edit_spot.php']) ? 'active' : '' ?>">
            <i class="fas fa-map-marked-alt"></i> Tourist Spots
        </a>
        
        <a href="manage_categories.php" class="sidebar-link <?= $current_page == 'manage_categories.php' ? 'active' : '' ?>">
            <i class="fas fa-list-alt"></i> Categories
        </a>
        
        <a href="manage_reviews.php" class="sidebar-link <?= $current_page == 'manage_reviews.php' ? 'active' : '' ?>">
            <i class="fas fa-comments"></i> Reviews
        </a>
        
        <a href="manage_users.php" class="sidebar-link <?= $current_page == 'manage_users.php' ? 'active' : '' ?>">
            <i class="fas fa-users"></i> Registered Users
        </a>
        
        <p class="text-uppercase text-muted fw-bold px-4 mt-4 mb-2" style="font-size: 0.7rem; letter-spacing: 1px;">Systems</p>
        
        <a href="profile.php" class="sidebar-link <?= $current_page == 'profile.php' ? 'active' : '' ?>">
            <i class="fas fa-user-shield"></i> My Profile
        </a>
        
        <a href="settings.php" class="sidebar-link <?= $current_page == 'settings.php' ? 'active' : '' ?>">
            <i class="fas fa-tools"></i> System Settings
        </a>
        
        <a href="logout.php" class="sidebar-link text-danger mt-3" onclick="return confirm('Are you sure you want to log out?');">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </div>
</nav>

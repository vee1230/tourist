<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TouristDir Nagcarlan | Web-Based Tourist Spot Directory</title>
    <meta name="description" content="Discover and explore the beautiful tourist destinations in Nagcarlan, Laguna.">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;1,600&display=swap" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css?v=<?= time() ?>">
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg fixed-top glass-navbar">
        <div class="container">
            <a class="navbar-brand fw-bold text-gradient" href="index.php">
                <i class="fa-solid fa-location-dot me-2"></i>TouristDir <span class="fw-light">Nagcarlan</span>
            </a>
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="fas fa-bars fs-3 text-dark"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto fw-medium align-items-lg-center">
                    <li class="nav-item">
                        <a class="nav-link px-3 <?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3 <?= basename($_SERVER['PHP_SELF']) == 'directory.php' ? 'active' : ''; ?>" href="directory.php">Directory</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3 <?= basename($_SERVER['PHP_SELF']) == 'map.php' ? 'active' : ''; ?>" href="map.php">Map Locator</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3 <?= basename($_SERVER['PHP_SELF']) == 'about.php' ? 'active' : ''; ?>" href="about.php">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3 <?= basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'active' : ''; ?>" href="contact.php">Contact</a>
                    </li>
                    
                    <!-- User Auth Links -->
                    <li class="nav-item ms-lg-3 mt-3 mt-lg-0 d-flex gap-2">
                        <?php if(isset($_SESSION['user_logged_in'])): ?>
                            <div class="dropdown">
                                <a href="#" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold d-flex align-items-center dropdown-toggle" id="profileDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="padding-top: 0.4rem; padding-bottom: 0.4rem;">
                                    <i class="fas fa-user-circle me-1 fs-6"></i> 
                                    <span class="mx-1"><?= htmlspecialchars(explode(' ', trim($_SESSION['user_name']))[0] ?? 'Profile') ?></span>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end profile-dropdown border-0 mt-2" aria-labelledby="profileDropdown">
                                    <li><h6 class="dropdown-header text-dark fw-bold px-3 pt-2">Welcome!</h6></li>
                                    <li><a class="dropdown-item px-3 py-2 fw-medium text-secondary" href="profile.php?tab=overview"><i class="fas fa-home me-2" style="width: 16px; text-align: center;"></i> Dashboard</a></li>
                                    <li><a class="dropdown-item px-3 py-2 fw-medium text-secondary" href="profile.php?tab=profile"><i class="fas fa-user-edit me-2" style="width: 16px; text-align: center;"></i> My Profile</a></li>
                                    <li><a class="dropdown-item px-3 py-2 fw-medium text-secondary" href="profile.php?tab=reviews"><i class="fas fa-star me-2" style="width: 16px; text-align: center;"></i> My Reviews</a></li>
                                    <li><a class="dropdown-item px-3 py-2 fw-medium text-secondary" href="profile.php?tab=favorites"><i class="fas fa-heart me-2" style="width: 16px; text-align: center;"></i> Favorites</a></li>
                                    <li><hr class="dropdown-divider opacity-10 my-1 mx-2"></li>
                                    <li><a class="dropdown-item px-3 py-2 fw-medium text-secondary" href="profile.php?tab=settings"><i class="fas fa-cog me-2" style="width: 16px; text-align: center;"></i> Settings</a></li>
                                    <li><a class="dropdown-item px-3 py-2 fw-medium text-danger logout-item" href="logout.php" onclick="return confirm('Are you sure you want to log out?');"><i class="fas fa-sign-out-alt me-2 text-danger" style="width: 16px; text-align: center;"></i> Logout</a></li>
                                </ul>
                            </div>
                        <?php else: ?>
                            <a href="login.php" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold">Log In</a>
                            <a href="register.php" class="btn btn-primary btn-sm rounded-pill px-3 fw-semibold">Register</a>
                        <?php endif; ?>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <?php if (basename($_SERVER['PHP_SELF']) !== 'index.php'): ?>
    <div class="pt-5 mt-4"></div> <!-- Spacer for fixed navbar -->
    <?php endif; ?>

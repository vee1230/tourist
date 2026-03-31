<?php
// maintenance.php
require_once 'includes/db.php';

// Fetch configs to check if maintenance is actually active
try {
    $stmt = $pdo->query("SELECT setting_key, setting_value FROM system_settings");
    $configs = [];
    while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
        $configs[$row['setting_key']] = $row['setting_value'];
    }
    
    // Auto redirect back if maintenance is off or if User is already admin
    if (session_status() == PHP_SESSION_NONE) { session_start(); }
    if(($configs['maintenance_mode'] ?? '0') !== '1' || isset($_SESSION['admin_logged_in'])) {
        header("Location: index.php");
        exit;
    }
} catch(PDOException $e) {}

$title = $configs['maintenance_title'] ?? 'System Under Maintenance';
$message = $configs['maintenance_message'] ?? 'TouristDir Nagcarlan is currently undergoing scheduled maintenance. Please check back again later.';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?> | TouristDir Nagcarlan</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #0b9b73;
            --primary-light: #e8f5e9;
            --secondary-color: #2b3a4a;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: #f8fafc;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-image: radial-gradient(circle at top right, rgba(11, 155, 115, 0.05), transparent 40%),
                              radial-gradient(circle at bottom left, rgba(11, 155, 115, 0.05), transparent 40%);
            margin: 0;
            padding: 20px;
        }

        .maintenance-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.04), 0 5px 10px rgba(0,0,0,0.02);
            padding: 50px 40px;
            max-width: 600px;
            width: 100%;
            text-align: center;
            position: relative;
            overflow: hidden;
            border-top: 5px solid var(--primary-color);
        }

        .icon-container {
            width: 90px;
            height: 90px;
            background-color: var(--primary-light);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px;
            color: var(--primary-color);
            position: relative;
        }

        .icon-container i {
            font-size: 2.5rem;
            animation: pulse-spin 4s ease-in-out infinite alternate;
        }

        @keyframes pulse-spin {
            0% { transform: scale(1) rotate(0deg); }
            50% { transform: scale(1.1) rotate(15deg); }
            100% { transform: scale(1) rotate(0deg); }
        }

        .brand-font {
            font-family: 'Playfair Display', serif;
            color: var(--secondary-color);
        }

        .btn-admin {
            background-color: transparent;
            color: #94a3b8;
            border: 1px solid #e2e8f0;
            border-radius: 50px;
            padding: 8px 25px;
            font-size: 0.85rem;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
        }

        .btn-admin:hover {
            background-color: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
            box-shadow: 0 5px 15px rgba(11, 155, 115, 0.2);
        }
    </style>
</head>
<body>

    <div class="maintenance-card">
        <!-- Decoration -->
        <div class="position-absolute" style="top: -20px; right: -20px; opacity: 0.03;">
            <i class="fas fa-tools" style="font-size: 15rem;"></i>
        </div>

        <div class="position-relative z-1">
            <div class="icon-container">
                <i class="fas fa-cogs"></i>
            </div>
            
            <span class="badge bg-primary-subtle text-primary fw-bold px-3 py-2 rounded-pill mb-3 border border-primary-subtle"><i class="fas fa-hammer me-1 opacity-75"></i> Temporary Pause</span>
            
            <h1 class="brand-font fw-bold mb-3"><?= htmlspecialchars($title) ?></h1>
            
            <p class="text-muted mb-4" style="line-height: 1.8; font-size: 1.05rem;">
                <?= nl2br(htmlspecialchars($message)) ?>
            </p>
            
            <div class="mb-5">
                <div class="d-inline-flex bg-light rounded-pill px-4 py-3 border">
                    <i class="fas fa-clock text-warning me-2 mt-1"></i>
                    <span class="text-secondary fw-medium small">Hang tight, we'll be back online soon!</span>
                </div>
            </div>
            
            <div class="border-top pt-4">
                <a href="admin/login.php" class="btn-admin">
                    <i class="fas fa-user-shield me-2"></i> Admin Access
                </a>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

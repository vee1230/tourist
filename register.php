<?php
// register.php
require_once 'includes/db.php';
require_once 'includes/functions.php';

// Redirect if already logged in
if (session_status() == PHP_SESSION_NONE) { session_start(); }
if (isset($_SESSION['user_logged_in'])) {
    header("Location: profile.php");
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['register'])) {
    $fullname = sanitizeInput($_POST['fullname']);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($fullname) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please provide a valid email address.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters long.";
    } else {
        try {
            // Check if email already exists
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $error = "Email address is already registered.";
            } else {
                // Insert user
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $insert = $pdo->prepare("INSERT INTO users (fullname, email, password) VALUES (?, ?, ?)");
                if ($insert->execute([$fullname, $email, $hashed_password])) {
                    $success = "Account created successfully! You can now log in.";
                    addAdminNotification($pdo, 'user', 'New User Registration', htmlspecialchars($fullname) . ' has registered a new account.', 'manage_users.php');
                } else {
                    $error = "An error occurred during registration. Please try again.";
                }
            }
        } catch (PDOException $e) {
            // Prevent fatal errors from showing to user
            error_log("Registration Error: " . $e->getMessage());
            $error = "A system error occurred. Please try again later.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account | TouristDir Nagcarlan</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- Custom Auth CSS -->
    <link rel="stylesheet" href="assets/css/auth.css">
</head>
<body class="auth-page">

    <div class="auth-wrapper">
        <!-- Left Panel: Branding -->
        <div class="auth-branding d-none d-lg-flex">
            <div class="auth-branding-content">
                <div class="auth-logo-card">
                    <i class="fa-solid fa-location-dot"></i>
                    <span class="auth-logo-text">TouristDir Nagcarlan</span>
                </div>
                
                <h1>Join <span>TouristDir</span> Nagcarlan</h1>
                
                <p>Create your account today to save your favorite destinations, submit structured reviews, and enjoy a more personalized travel and discovery experience across Nagcarlan.</p>
                
                <div class="auth-stats">
                    <div class="auth-stat-item">
                        <h3>50+</h3>
                        <p>Spots</p>
                    </div>
                    <div class="auth-stat-item">
                        <h3>200+</h3>
                        <p>Reviews</p>
                    </div>
                    <div class="auth-stat-item">
                        <h3>1K+</h3>
                        <p>Users</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Panel: Form -->
        <div class="auth-form-panel">
            <div class="auth-nav">
                <a href="index.php"><i class="fas fa-arrow-left me-2"></i>Back to Home</a>
            </div>
            
            <div class="auth-form-container">
                <!-- Mobile Branding (Logo) -->
                <div class="d-flex d-lg-none align-items-center mb-4 pb-2 border-bottom">
                    <div class="bg-primary text-white rounded p-2 me-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                        <i class="fa-solid fa-location-dot"></i>
                    </div>
                    <span class="fw-bold fs-5 text-dark">TouristDir Nagcarlan</span>
                </div>

                <h2>Create your account</h2>
                <p class="subtitle">Join the local tourism community today.</p>
                
                <?php if($error): ?>
                    <div class="alert alert-danger py-2 small rounded-3 fw-medium d-flex align-items-center">
                        <i class="fas fa-exclamation-circle me-2"></i><?= $error ?>
                    </div>
                <?php endif; ?>
                
                <?php if($success): ?>
                    <div class="alert alert-success py-3 px-4 rounded-4 fw-medium text-center shadow-sm">
                        <i class="fas fa-check-circle fs-1 text-success mb-2 d-block"></i>
                        <?= $success ?>
                        <div class="mt-4">
                            <a href="login.php" class="btn btn-success rounded-pill px-4 w-100">Proceed to Login <i class="fas fa-arrow-right ms-2"></i></a>
                        </div>
                    </div>
                <?php else: ?>

                <form method="POST">
                    <div class="auth-input-group">
                        <label>Full Name</label>
                        <div class="auth-input-wrapper">
                            <input type="text" name="fullname" class="auth-input" placeholder="Juan Dela Cruz" required value="<?= isset($_POST['fullname']) ? htmlspecialchars($_POST['fullname']) : '' ?>">
                            <i class="fas fa-user auth-input-icon"></i>
                        </div>
                    </div>

                    <div class="auth-input-group">
                        <label>Email Address</label>
                        <div class="auth-input-wrapper">
                            <input type="email" name="email" class="auth-input" placeholder="name@example.com" required value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">
                            <i class="fas fa-envelope auth-input-icon"></i>
                        </div>
                    </div>
                    
                    <div class="auth-input-group">
                        <label>Password</label>
                        <div class="auth-input-wrapper">
                            <input type="password" name="password" id="passwordInput" class="auth-input" placeholder="Create a strong password" required>
                            <i class="fas fa-lock auth-input-icon"></i>
                            <button type="button" class="password-toggle" onclick="togglePassword('passwordInput', 'passwordInputIcon')">
                                <i class="fas fa-eye-slash" id="passwordInputIcon"></i>
                            </button>
                        </div>
                    </div>

                    <div class="auth-input-group">
                        <label>Confirm Password</label>
                        <div class="auth-input-wrapper">
                            <input type="password" name="confirm_password" id="confirmPasswordInput" class="auth-input" placeholder="Repeat your password" required>
                            <i class="fas fa-lock auth-input-icon"></i>
                            <button type="button" class="password-toggle" onclick="togglePassword('confirmPasswordInput', 'confirmPasswordIcon')">
                                <i class="fas fa-eye-slash" id="confirmPasswordIcon"></i>
                            </button>
                        </div>
                    </div>

                    <div class="auth-options mb-4 mt-3">
                        <label class="auth-checkbox">
                            <input type="checkbox" name="terms" required>
                            <span>I agree to the Terms of Service and Privacy Policy</span>
                        </label>
                    </div>
                    
                    <button type="submit" name="register" class="btn-auth">
                        Create Account <i class="fas fa-user-plus"></i>
                    </button>
                    
                    <div class="auth-footer mt-4">
                        Already have an account? <a href="login.php">Log In here</a>
                    </div>
                </form>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            }
        }
    </script>
</body>
</html>

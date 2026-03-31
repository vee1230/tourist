<?php
// login.php
require_once 'includes/db.php';
require_once 'includes/functions.php';

// Redirect if already logged in
if (session_status() == PHP_SESSION_NONE) { session_start(); }
if (isset($_SESSION['user_logged_in'])) {
    header("Location: index.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "Email and password are required.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_logged_in'] = true;
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['fullname'];
            header("Location: index.php");
            exit;
        } else {
            $error = "Invalid email or password.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log In | TouristDir Nagcarlan</title>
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
                
                <h1>Welcome Back to <span>TouristDir</span></h1>
                
                <p>Sign in to discover trusted tourist destinations in Nagcarlan, save your favorite spots, manage your reviews, and experience a better travel discovery journey.</p>
                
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

                <h2>Log in to your account</h2>
                <p class="subtitle">Enter your credentials to access TouristDir</p>
                
                <?php if($error): ?>
                    <div class="alert alert-danger py-2 small rounded-3 fw-medium d-flex align-items-center">
                        <i class="fas fa-exclamation-circle me-2"></i><?= $error ?>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="auth-input-group">
                        <label>Email Address</label>
                        <div class="auth-input-wrapper">
                            <input type="email" name="email" class="auth-input" placeholder="Enter your email" required value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">
                            <i class="fas fa-envelope auth-input-icon"></i>
                        </div>
                    </div>
                    
                    <div class="auth-input-group">
                        <label>Password</label>
                        <div class="auth-input-wrapper">
                            <input type="password" name="password" id="passwordInput" class="auth-input" placeholder="Enter your password" required>
                            <i class="fas fa-lock auth-input-icon"></i>
                            <button type="button" class="password-toggle" onclick="togglePassword('passwordInput')">
                                <i class="fas fa-eye-slash" id="passwordInputIcon"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="auth-options">
                        <label class="auth-checkbox">
                            <input type="checkbox" name="remember">
                            <span>Remember me</span>
                        </label>
                        <a href="javascript:void(0)" class="forgot-password">Forgot password?</a>
                    </div>
                    
                    <button type="submit" name="login" class="btn-auth">
                        Log In <i class="fas fa-arrow-right"></i>
                    </button>
                    
                    <div class="auth-divider">
                        <span>OR</span>
                    </div>
                    
                    <button type="button" class="btn-social">
                        <svg class="me-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" width="20px" height="20px"><path fill="#FFC107" d="M43.611 20.083H42V20H24v8h11.303c-1.649 4.657-6.08 8-11.303 8-6.627 0-12-5.373-12-12s5.373-12 12-12c3.059 0 5.842 1.154 7.961 3.039l5.657-5.657C34.046 6.053 29.268 4 24 4 12.955 4 4 12.955 4 24s8.955 20 20 20 20-8.955 20-20c0-1.341-.138-2.65-.389-3.917z"/><path fill="#FF3D00" d="m6.306 14.691 6.571 4.819C14.655 15.108 18.961 12 24 12c3.059 0 5.842 1.154 7.961 3.039l5.657-5.657C34.046 6.053 29.268 4 24 4 16.318 4 9.656 8.337 6.306 14.691z"/><path fill="#4CAF50" d="M24 44c5.166 0 9.86-1.977 13.409-5.192l-6.19-5.238A11.91 11.91 0 0 1 24 36c-5.202 0-9.619-3.317-11.283-7.946l-6.522 5.025C9.505 39.556 16.227 44 24 44z"/><path fill="#1976D2" d="M43.611 20.083H42V20H24v8h11.303a12.04 12.04 0 0 1-4.087 5.571l.003-.002 6.19 5.238C36.971 39.205 44 34 44 24c0-1.341-.138-2.65-.389-3.917z"/></svg> Continue with Google
                    </button>
                    
                    <div class="auth-footer">
                        Don't have an account? <a href="register.php">Create Account</a>
                        <div class="mt-3">
                            <a href="admin/login.php" class="text-secondary small"><i class="fas fa-lock me-1"></i> Admin Sign In</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(inputId + 'Icon');
            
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

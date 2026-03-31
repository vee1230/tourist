<?php
// logout.php
session_start();

// Unset all session variables to secure the logout completely
$_SESSION = array();

// Delete the session cookie to destroy the session fully
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destroy session data in server
session_destroy();

// Redirect safely to Home page
header("Location: index.php");
exit;
?>

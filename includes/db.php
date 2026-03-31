<?php
// includes/db.php
$host = 'localhost';
$dbname = 'tourist_nagcarlan';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Global Maintenance Mode Check
    if (session_status() == PHP_SESSION_NONE) { session_start(); }
    $current_page = basename($_SERVER['PHP_SELF']);
    $in_admin_dir = strpos(str_replace('\\', '/', $_SERVER['SCRIPT_FILENAME']), '/admin/') !== false;
    
    // Intercept if public page
    if (!$in_admin_dir && $current_page !== 'maintenance.php' && $current_page !== 'login.php' && strpos($_SERVER['REQUEST_URI'], '/admin/') === false) {
        $stmt_m = $pdo->query("SELECT setting_value FROM system_settings WHERE setting_key = 'maintenance_mode'");
        $mode = $stmt_m ? $stmt_m->fetchColumn() : '0';
        
        if ($mode === '1' && !isset($_SESSION['admin_logged_in'])) {
            header("Location: maintenance.php");
            exit;
        }
    }
} catch(PDOException $e) {
    // If DB doesn't exist yet, we could trigger an error, or for setup purposes ignore.
    // die("Database connection failed: " . $e->getMessage());
}
?>

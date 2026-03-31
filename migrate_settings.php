<?php
require 'includes/db.php';
try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS system_settings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        setting_key VARCHAR(100) NOT NULL UNIQUE,
        setting_value TEXT NULL,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )");

    $pdo->exec("INSERT IGNORE INTO system_settings (setting_key, setting_value) VALUES ('maintenance_mode', '0')");
    $pdo->exec("INSERT IGNORE INTO system_settings (setting_key, setting_value) VALUES ('maintenance_title', 'System Under Maintenance')");
    $pdo->exec("INSERT IGNORE INTO system_settings (setting_key, setting_value) VALUES ('maintenance_message', 'TouristDir Nagcarlan is currently undergoing scheduled maintenance and system improvements to provide a better and more reliable experience. Public access is temporarily unavailable. Please check back again later.')");
    
    echo "Settings DB Ready.\n";
} catch (PDOException $e) { echo $e->getMessage(); }
?>

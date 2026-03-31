<?php
require 'includes/db.php';

try {
    $pdo->exec("ALTER TABLE admins ADD COLUMN profile_picture VARCHAR(255) NULL AFTER email");
    echo "Added profile_picture to admins table.\n";
} catch (PDOException $e) { 
    echo "Error: " . $e->getMessage() . "\n";
}
?>

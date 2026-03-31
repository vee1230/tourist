<?php
require 'includes/db.php';

try {
    // Check if admins table exists
    $pdo->exec("DROP TABLE IF EXISTS admins");
    
    // Recreate it with new fields
    $sql = "CREATE TABLE admins (
        id INT AUTO_INCREMENT PRIMARY KEY,
        full_name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    $pdo->exec($sql);
    
    // Insert default admin: email='admin', pass='admin123'
    $hashed = password_hash('admin123', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO admins (full_name, email, password) VALUES (?, ?, ?)");
    $stmt->execute(['System Administrator', 'admin', $hashed]);
    
    echo "Admins table recreated and default admin inserted.\n";
} catch (PDOException $e) { 
    echo "Error: " . $e->getMessage() . "\n";
}
?>

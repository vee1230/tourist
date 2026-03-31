<?php
require 'includes/db.php';
try {
    // Exact matching based on typical TouristDir Nagcarlan spots
    $pdo->query("UPDATE tourist_spots SET image = 'cemetery.png' WHERE name LIKE '%Cemetery%'");
    $pdo->query("UPDATE tourist_spots SET image = 'falls.png' WHERE name LIKE '%Falls%'");
    $pdo->query("UPDATE tourist_spots SET image = 'church.png' WHERE name LIKE '%Church%'");
    echo "Images updated successfully.\n";
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>

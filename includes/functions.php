<?php
// includes/functions.php
function getStatusBadge($status) {
    if ($status == 'Active' || $status == 'Approved') {
        return '<span class="badge bg-success">'.$status.'</span>';
    } elseif ($status == 'Inactive' || $status == 'Hidden') {
        return '<span class="badge bg-danger">'.$status.'</span>';
    } else {
        return '<span class="badge bg-warning">'.$status.'</span>';
    }
}

function checkOpenStatus($opening_time, $closing_time) {
    date_default_timezone_set('Asia/Manila');
    $current_time = date('H:i:s');
    
    if($current_time >= $opening_time && $current_time <= $closing_time) {
        return '<span class="text-success badge bg-success-subtle border border-success"><i class="fas fa-door-open"></i> Open Now</span>';
    } else {
        return '<span class="text-danger badge bg-danger-subtle border border-danger"><i class="fas fa-door-closed"></i> Closed</span>';
    }
}

function sanitizeInput($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

function getAverageRating($pdo, $spot_id) {
    $stmt = $pdo->prepare("SELECT AVG(rating) as avg_rating, COUNT(id) as total_reviews FROM reviews WHERE spot_id = ? AND status = 'Approved'");
    $stmt->execute([$spot_id]);
    $res = $stmt->fetch(PDO::FETCH_ASSOC);
    return [
        'avg' => round($res['avg_rating'], 1),
        'count' => $res['total_reviews']
    ];
}

function addAdminNotification($pdo, $type, $title, $message, $related_link = null) {
    try {
        $stmt = $pdo->prepare("INSERT INTO admin_notifications (type, title, message, related_link) VALUES (?, ?, ?, ?)");
        $stmt->execute([$type, $title, $message, $related_link]);
        return true;
    } catch (PDOException $e) {
        return false;
    }
}

function timeAgo($timestamp) {
    $time_ago = strtotime($timestamp);
    $current_time = time();
    $time_difference = $current_time - $time_ago;
    $seconds = $time_difference;
    $minutes = round($seconds / 60);
    $hours = round($seconds / 3600);
    $days = round($seconds / 86400);
    $weeks = round($seconds / 604800);
    $months = round($seconds / 2629440);
    $years = round($seconds / 31553280);
    
    if($seconds <= 60) return "Just Now";
    else if($minutes <= 60) return "$minutes mins ago";
    else if($hours <= 24) return "$hours hrs ago";
    else if($days <= 7) return "$days days ago";
    else if($weeks <= 4.3) return "$weeks weeks ago";
    else if($months <= 12) return "$months months ago";
    else return "$years years ago";
}
?>

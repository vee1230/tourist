<?php
// admin/notifications.php
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once 'includes/header.php';

// Check delete action
if(isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $pdo->prepare("DELETE FROM admin_notifications WHERE id = ?")->execute([$_GET['delete']]);
    $url = preg_replace('/(&|\?)delete=\d+/', '', $_SERVER['REQUEST_URI']);
    header("Location: $url");
    exit;
}
if(isset($_GET['clear_all'])) {
    $pdo->query("DELETE FROM admin_notifications");
    header("Location: notifications.php");
    exit;
}

// Fetch all notifications
$notifications = $pdo->query("SELECT * FROM admin_notifications ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="row align-items-center mb-4">
    <div class="col-md-6 mb-3 mb-md-0">
        <h4 class="fw-bold text-dark mb-1">System Notifications</h4>
        <p class="text-muted mb-0">View all recent actions and alerts from the directory.</p>
    </div>
    <div class="col-md-6 text-md-end">
        <?php if(count($notifications) > 0): ?>
            <a href="?mark_all_read=1" class="btn btn-outline-primary fw-medium rounded-pill shadow-sm me-2"><i class="fas fa-check-double me-2"></i>Mark All Read</a>
            <a href="?clear_all=1" class="btn btn-danger fw-medium rounded-pill shadow-sm" onclick="return confirm('Are you sure you want to delete all notification history?');"><i class="fas fa-trash me-2"></i>Clear History</a>
        <?php endif; ?>
    </div>
</div>

<div class="card card-admin border-0 p-0 overflow-hidden shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <tbody class="border-top-0">
                <?php foreach($notifications as $notif): ?>
                    <?php 
                        $icon = 'fa-bell text-primary';
                        $bg = 'bg-primary-subtle';
                        if($notif['type'] == 'review') { $icon = 'fa-star text-warning'; $bg = 'bg-warning-subtle'; }
                        if($notif['type'] == 'user') { $icon = 'fa-user text-info'; $bg = 'bg-info-subtle'; }
                        if($notif['type'] == 'spot') { $icon = 'fa-map-marker-alt text-success'; $bg = 'bg-success-subtle'; }
                        if($notif['type'] == 'category') { $icon = 'fa-list text-purple'; $bg = 'bg-purple-subtle'; }
                        
                        $item_url = $notif['related_link'] ?? '#';
                        if(!$notif['is_read'] && $item_url != '#') {
                            $sep = strpos($item_url, '?') !== false ? '&' : '?';
                            $item_url .= $sep . 'mark_read=' . $notif['id'];
                        } elseif(!$notif['is_read'] && $item_url == '#') {
                            $item_url = '?mark_read=' . $notif['id'];
                        }
                    ?>
                    <tr class="<?= !$notif['is_read'] ? 'bg-light' : '' ?>">
                        <td class="px-4 py-3" style="width: 60px;">
                            <div class="rounded-circle d-flex align-items-center justify-content-center <?= $bg ?>" style="width: 45px; height: 45px;">
                                <i class="fas <?= $icon ?> fs-5"></i>
                            </div>
                        </td>
                        <td class="py-3">
                            <h6 class="fw-bold mb-1 text-dark">
                                <?= htmlspecialchars($notif['title']) ?>
                                <?php if(!$notif['is_read']): ?><span class="badge bg-danger rounded-pill ms-2" style="font-size: 0.65rem;">New</span><?php endif; ?>
                            </h6>
                            <p class="text-muted small mb-1"><?= htmlspecialchars($notif['message']) ?></p>
                            <span class="text-muted" style="font-size: 0.75rem;"><i class="far fa-clock me-1"></i><?= timeAgo($notif['created_at']) ?> - <?= date('M d, Y h:i A', strtotime($notif['created_at'])) ?></span>
                        </td>
                        <td class="px-4 py-3 text-end" style="width: 150px;">
                            <?php if($notif['related_link']): ?>
                                <a href="<?= $item_url ?>" class="btn btn-sm btn-outline-primary shadow-sm me-1" title="View Details"><i class="fas fa-arrow-right"></i></a>
                            <?php endif; ?>
                            <a href="?delete=<?= $notif['id'] ?>" class="btn btn-sm btn-light border text-danger" title="Delete Log"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if(count($notifications) == 0): ?>
                    <tr><td colspan="3" class="text-center py-5 text-muted"><i class="far fa-bell-slash fs-1 mb-3 opacity-25"></i><br>No notifications found in history.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

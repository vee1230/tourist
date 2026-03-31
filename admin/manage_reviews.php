<?php
// admin/manage_reviews.php
require_once '../includes/db.php';
require_once 'includes/header.php';

$success = '';

// Update Status
if(isset($_GET['action']) && isset($_GET['id']) && in_array($_GET['action'], ['approve', 'reject', 'delete'])) {
    $id = $_GET['id'];
    $action = $_GET['action'];
    
    if($action === 'delete') {
        $stmt = $pdo->prepare("DELETE FROM reviews WHERE id = ?");
        if($stmt->execute([$id])) {
            $success = "Review deleted permanently.";
            addAdminNotification($pdo, 'review', 'Review Deleted', 'A user review was permanently deleted by admin.', 'manage_reviews.php');
        }
    } else {
        $status = ($action === 'approve') ? 'Approved' : 'Rejected';
        $stmt = $pdo->prepare("UPDATE reviews SET status = ? WHERE id = ?");
        if($stmt->execute([$status, $id])) {
            $success = "Review has been {$status}.";
            addAdminNotification($pdo, 'review', "Review $status", "A user review status was updated to $status.", 'manage_reviews.php');
        }
    }
}

// Fetch Reviews
$reviews = $pdo->query("SELECT r.*, ts.name as spot_name, u.fullname as registered_user, u.email as user_email FROM reviews r LEFT JOIN tourist_spots ts ON r.spot_id = ts.id LEFT JOIN users u ON r.user_id = u.id ORDER BY r.created_at DESC")->fetchAll(PDO::FETCH_ASSOC);

?>

<div class="row mb-4">
    <div class="col-12">
        <h4 class="fw-bold text-dark mb-1">Moderate Reviews</h4>
        <p class="text-muted">Approve, reject, or manage community feedback.</p>
    </div>
</div>

<?php if($success): ?><div class="alert alert-success d-flex align-items-center"><i class="fas fa-check-circle me-2"></i><?= $success ?></div><?php endif; ?>

<div class="card card-admin border-0 p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="px-4 py-3 text-muted small">Review Details</th>
                    <th class="py-3 text-muted small">Spot Target</th>
                    <th class="py-3 text-muted small text-center">Reviewer / Type</th>
                    <th class="py-3 text-muted small text-center">Status</th>
                    <th class="px-4 py-3 text-end text-muted small" style="min-width: 150px;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($reviews as $rev): ?>
                <tr>
                    <td class="px-4 py-3" style="max-width: 300px;">
                        <div class="mb-1 text-warning small">
                            <?php for($i=1; $i<=5; $i++): ?>
                                <i class="fa<?= $i <= $rev['rating'] ? 's' : 'r' ?> fa-star"></i>
                            <?php endfor; ?>
                        </div>
                        <div class="small text-dark fw-medium mt-1 text-break">"<?= htmlspecialchars($rev['review_text']) ?>"</div>
                        <div class="small text-muted mt-2" style="font-size: 0.7rem;"><i class="fas fa-calendar-alt text-primary opacity-50 me-1"></i><?= date('M d, Y h:i A', strtotime($rev['created_at'])) ?></div>
                    </td>
                    <td class="py-3 fw-bold text-dark small">
                        <?= htmlspecialchars($rev['spot_name'] ?? 'Unknown Spot') ?>
                    </td>
                    <td class="py-3 text-center">
                        <?php if($rev['user_id']): ?>
                            <span class="badge bg-success-subtle text-success border border-success px-2 py-1 rounded-pill mb-1 d-inline-block">Registered User</span><br>
                            <span class="small fw-bold d-block"><?= htmlspecialchars($rev['registered_user']) ?></span>
                            <span class="small text-muted" style="font-size: 0.7rem;"><?= htmlspecialchars($rev['user_email']) ?></span>
                        <?php else: ?>
                            <span class="badge bg-secondary-subtle text-secondary border border-secondary px-2 py-1 rounded-pill mb-1 d-inline-block">Guest User</span><br>
                            <span class="small fw-bold d-block"><?= htmlspecialchars($rev['guest_name'] ?? $rev['user_name'] ?? 'Unknown Guest') ?></span>
                            <span class="small text-muted" style="font-size: 0.7rem;"><?= htmlspecialchars($rev['guest_email_or_contact'] ?? 'Guest') ?></span>
                        <?php endif; ?>
                    </td>
                    <td class="py-3 text-center">
                        <?php 
                        $status_class = match($rev['status']) {
                            'Approved' => 'bg-success text-white',
                            'Rejected' => 'bg-danger text-white',
                            default => 'bg-warning text-dark'
                        };
                        ?>
                        <span class="badge <?= $status_class ?> rounded-pill px-3 py-2 fw-medium shadow-sm"><?= $rev['status'] ?></span>
                    </td>
                    <td class="px-4 py-3 text-end">
                        <div class="d-flex justify-content-end gap-2">
                            <?php if($rev['status'] !== 'Approved'): ?>
                                <a href="manage_reviews.php?action=approve&id=<?= $rev['id'] ?>" class="btn btn-sm btn-outline-success border" title="Approve"><i class="fas fa-check"></i></a>
                            <?php endif; ?>
                            <?php if($rev['status'] !== 'Rejected'): ?>
                                <a href="manage_reviews.php?action=reject&id=<?= $rev['id'] ?>" class="btn btn-sm btn-outline-warning border text-dark" title="Reject"><i class="fas fa-times"></i></a>
                            <?php endif; ?>
                            <a href="manage_reviews.php?action=delete&id=<?= $rev['id'] ?>" class="btn btn-sm btn-outline-danger border" onclick="return confirm('Delete this review permanently?');" title="Delete"><i class="fas fa-trash"></i></a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if(count($reviews) == 0): ?>
                    <tr><td colspan="5" class="text-center py-5 text-muted"><i class="fas fa-comments fs-2 mb-3 opacity-25"></i><br>No reviews in the system.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

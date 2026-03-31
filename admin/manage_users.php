<?php
// admin/manage_users.php
require_once '../includes/db.php';
require_once 'includes/header.php';

$success = '';

if(isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    if($stmt->execute([$id])) {
        $success = "User account has been permanently deleted.";
        addAdminNotification($pdo, 'user', 'User Account Log on Delete', "A registered user account was completely removed from the system.", 'manage_users.php');
    }
}

// Fetch Users
$users = $pdo->query("SELECT u.*, (SELECT COUNT(id) FROM reviews WHERE user_id = u.id) as review_count FROM users u ORDER BY u.created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="row mb-4">
    <div class="col-12">
        <h4 class="fw-bold text-dark mb-1">Registered Tourist Accounts</h4>
        <p class="text-muted">View or manage user accounts accessing the platform.</p>
    </div>
</div>

<?php if($success): ?><div class="alert alert-success d-flex align-items-center"><i class="fas fa-check-circle me-2"></i><?= $success ?></div><?php endif; ?>

<div class="card card-admin border-0 p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="px-4 py-3 text-muted small">Registered User</th>
                    <th class="py-3 text-muted small">Contact Info</th>
                    <th class="py-3 text-muted small text-center">Reviews</th>
                    <th class="py-3 text-muted small">Date Joined</th>
                    <th class="px-4 py-3 text-end text-muted small">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($users as $user): ?>
                <tr>
                    <td class="px-4 py-3">
                        <div class="d-flex align-items-center">
                            <div class="bg-success-subtle text-success rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                <i class="fas fa-user"></i>
                            </div>
                            <div>
                                <div class="fw-bold text-dark"><?= htmlspecialchars($user['fullname']) ?></div>
                                <div class="small text-muted">ID: #<?= $user['id'] ?></div>
                            </div>
                        </div>
                    </td>
                    <td class="py-3">
                        <div class="small fw-medium"><i class="fas fa-envelope text-primary me-1 opacity-75"></i> <?= htmlspecialchars($user['email']) ?></div>
                        <?php if(!empty($user['contact_number'])): ?>
                        <div class="small text-muted mt-1"><i class="fas fa-phone-alt text-primary me-1 opacity-75"></i> <?= htmlspecialchars($user['contact_number']) ?></div>
                        <?php else: ?>
                        <div class="small text-muted mt-1 opacity-50"><i>No contact provided</i></div>
                        <?php endif; ?>
                    </td>
                    <td class="py-3 text-center">
                        <span class="badge bg-secondary-subtle text-secondary rounded-pill"><?= $user['review_count'] ?></span>
                    </td>
                    <td class="py-3 text-muted small fw-medium">
                        <?= date('M d, Y', strtotime($user['created_at'])) ?>
                    </td>
                    <td class="px-4 py-3 text-end">
                        <a href="manage_users.php?delete=<?= $user['id'] ?>" class="btn btn-sm btn-light border text-danger" onclick="return confirm('WARNING: Are you sure you want to delete this user? All their reviews and favorites will be permanently removed.');">
                            <i class="fas fa-trash me-1"></i> Delete
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if(count($users) == 0): ?>
                    <tr><td colspan="5" class="text-center py-5 text-muted"><i class="fas fa-users fs-1 mb-3 opacity-25"></i><br>No registered tourist accounts found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

<?php
// admin/manage_spots.php
require_once '../includes/db.php';
require_once 'includes/header.php';

$success = '';

// Delete Spot
if(isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = $_GET['delete'];
    
    // Attempt to delete image from disk if possible
    $stmt = $pdo->prepare("SELECT image FROM tourist_spots WHERE id = ?");
    $stmt->execute([$id]);
    $spot = $stmt->fetch();
    if($spot && !empty($spot['image'])) {
        $imgPath = '../uploads/' . $spot['image'];
        if(file_exists($imgPath)) unlink($imgPath);
    }
    
    // DB cascades favorites and reviews if established in schema
    $stmt = $pdo->prepare("DELETE FROM tourist_spots WHERE id = ?");
    if($stmt->execute([$id])) {
        $success = "Tourist spot has been deleted securely.";
        addAdminNotification($pdo, 'spot', 'Destination Deleted', "A destination record was permanently deleted.", 'manage_spots.php');
    }
}

// Fetch spots
$query = "SELECT ts.*, c.name as cat_name FROM tourist_spots ts LEFT JOIN categories c ON ts.category_id = c.id ORDER BY ts.created_at DESC";
$spots = $pdo->query($query)->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="row align-items-center mb-4">
    <div class="col-md-6 mb-3 mb-md-0">
        <h4 class="fw-bold text-dark mb-1">Tourist Destination Database</h4>
        <p class="text-muted mb-0">View, add, modify, or remove locations from the directory.</p>
    </div>
    <div class="col-md-6 text-md-end">
        <a href="add_spot.php" class="btn btn-primary fw-medium rounded-pill px-4 shadow-sm"><i class="fas fa-plus me-2"></i>Add Destination</a>
    </div>
</div>

<?php if($success): ?><div class="alert alert-success d-flex align-items-center"><i class="fas fa-check-circle me-2"></i><?= $success ?></div><?php endif; ?>

<div class="card card-admin border-0 p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="px-4 py-3 text-muted small">Featured Cover</th>
                    <th class="py-3 text-muted small">Destination Name & Category</th>
                    <th class="py-3 text-muted small">Status</th>
                    <th class="py-3 text-muted small">Created Date</th>
                    <th class="px-4 py-3 text-end text-muted small">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($spots as $spot): ?>
                <?php 
                    $imgUrl = '../uploads/'.$spot['image'];
                    if(empty($spot['image']) || !file_exists($imgUrl)) {
                        $imgUrl = 'https://images.unsplash.com/photo-1549488344-c6a655717da2?auto=format&fit=crop&w=100&q=60';
                    }
                ?>
                <tr>
                    <td class="px-4 py-3">
                        <img src="<?= $imgUrl ?>" class="rounded-3 shadow-sm" style="width: 80px; height: 60px; object-fit: cover;" alt="<?= htmlspecialchars($spot['name']) ?>">
                    </td>
                    <td class="py-3">
                        <h6 class="fw-bold text-dark mb-1"><?= htmlspecialchars($spot['name']) ?></h6>
                        <span class="badge bg-light text-secondary border px-2 py-1"><i class="fas fa-tag me-1 text-primary"></i> <?= htmlspecialchars($spot['cat_name'] ?? 'Uncategorized') ?></span>
                    </td>
                    <td class="py-3">
                        <?php if($spot['status'] == 'Active'): ?>
                            <span class="badge bg-success-subtle text-success border border-success px-3 py-1 rounded-pill">Active</span>
                        <?php else: ?>
                            <span class="badge bg-danger-subtle text-danger border border-danger px-3 py-1 rounded-pill">Inactive</span>
                        <?php endif; ?>
                    </td>
                    <td class="py-3 small text-muted fw-medium">
                        <?= date('M d, Y', strtotime($spot['created_at'])) ?>
                    </td>
                    <td class="px-4 py-3 text-end">
                        <a href="edit_spot.php?id=<?= $spot['id'] ?>" class="btn btn-sm btn-light border text-primary me-2"><i class="fas fa-edit me-1"></i>Edit</a>
                        <a href="manage_spots.php?delete=<?= $spot['id'] ?>" class="btn btn-sm btn-light border text-danger" onclick="return confirm('WARNING: Deleting this spot will also remove all reviews and favorites associated with it. Continue?');"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if(count($spots) == 0): ?>
                    <tr><td colspan="5" class="text-center py-5 text-muted"><i class="fas fa-map fs-2 mb-3 opacity-25"></i><br>No tourist spots added yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

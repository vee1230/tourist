<?php
// admin/manage_categories.php
require_once '../includes/db.php';
require_once 'includes/header.php';

$success = '';
$error = '';

// Add Category
if(isset($_POST['add_category'])) {
    $name = trim($_POST['name']);
    if(empty($name)) {
        $error = "Category name is required.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO categories (name) VALUES (?)");
        if($stmt->execute([$name])) {
            $success = "Category added successfully.";
            addAdminNotification($pdo, 'category', 'New Category Created', "A new category '$name' was added.", 'manage_categories.php');
        }
    }
}

// Edit Category
if(isset($_POST['edit_category'])) {
    $id = $_POST['category_id'];
    $name = trim($_POST['name']);
    if(!empty($name)) {
        $stmt = $pdo->prepare("UPDATE categories SET name = ? WHERE id = ?");
        if($stmt->execute([$name, $id])) {
            $success = "Category updated successfully.";
            addAdminNotification($pdo, 'category', 'Category Updated', "Category has been renamed to '$name'.", 'manage_categories.php');
        }
    }
}

// Delete Category
if(isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
    if($stmt->execute([$id])) {
        $success = "Category deleted.";
        addAdminNotification($pdo, 'category', 'Category Deleted', "A category record was permanently deleted.", 'manage_categories.php');
    }
}

// Fetch all
$categories = $pdo->query("SELECT c.*, (SELECT COUNT(id) FROM tourist_spots WHERE category_id = c.id) as spot_count FROM categories c ORDER BY c.name ASC")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="row mb-4">
    <div class="col-12">
        <h4 class="fw-bold text-dark mb-1">Manage Categories</h4>
        <p class="text-muted">Organize tourist spots into distinct categories.</p>
    </div>
</div>

<?php if($success): ?><div class="alert alert-success d-flex align-items-center"><i class="fas fa-check-circle me-2"></i><?= $success ?></div><?php endif; ?>
<?php if($error): ?><div class="alert alert-danger d-flex align-items-center"><i class="fas fa-exclamation-circle me-2"></i><?= $error ?></div><?php endif; ?>

<div class="row">
    <!-- Add Form -->
    <div class="col-lg-4 mb-4">
        <div class="card card-admin p-4 h-100">
            <h5 class="fw-bold mb-4">Add New Category</h5>
            <form method="POST">
                <div class="mb-4">
                    <label class="form-label text-muted small fw-semibold">Category Name</label>
                    <input type="text" name="name" class="form-control bg-light px-3 py-2" placeholder="e.g. Natural Attractions" required>
                </div>
                <button type="submit" name="add_category" class="btn btn-primary w-100 fw-medium">Save Category</button>
            </form>
        </div>
    </div>

    <!-- Category List -->
    <div class="col-lg-8">
        <div class="card card-admin p-0 h-100 overflow-hidden">
            <div class="card-header bg-white border-subtle py-3 px-4">
                <h6 class="fw-bold mb-0">Existing Categories</h6>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-4 text-muted small">Category Name</th>
                            <th class="text-muted small text-center">Spots Attached</th>
                            <th class="text-muted small text-center">Created Data</th>
                            <th class="px-4 text-end text-muted small">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($categories as $cat): ?>
                        <tr>
                            <td class="px-4 fw-medium"><?= htmlspecialchars($cat['name']) ?></td>
                            <td class="text-center"><span class="badge bg-primary-subtle text-primary rounded-pill px-2"><?= $cat['spot_count'] ?></span></td>
                            <td class="text-muted text-center small"><?= date('M d, Y', strtotime($cat['created_at'])) ?></td>
                            <td class="px-4 text-end">
                                <!-- Edit Modal Trigger -->
                                <button type="button" class="btn btn-sm btn-light border text-primary me-2" data-bs-toggle="modal" data-bs-target="#editModal<?= $cat['id'] ?>"><i class="fas fa-edit"></i></button>
                                <a href="manage_categories.php?delete=<?= $cat['id'] ?>" class="btn btn-sm btn-light border text-danger" onclick="return confirm('Are you sure? Spots under this category will become Uncategorized.');"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>

                        <!-- Edit Modal -->
                        <div class="modal fade" id="editModal<?= $cat['id'] ?>" tabindex="-1" aria-hidden="true">
                          <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content border-0 rounded-4 shadow">
                              <div class="modal-header border-0 pb-0">
                                <h5 class="modal-title fw-bold">Edit Category</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                              </div>
                              <form method="POST">
                                  <div class="modal-body pt-3 pb-4">
                                    <input type="hidden" name="category_id" value="<?= $cat['id'] ?>">
                                    <label class="form-label text-muted small fw-semibold">Category Name</label>
                                    <input type="text" name="name" class="form-control bg-light" value="<?= htmlspecialchars($cat['name']) ?>" required>
                                  </div>
                                  <div class="modal-footer border-0 pt-0">
                                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" name="edit_category" class="btn btn-primary rounded-pill px-4">Update Category</button>
                                  </div>
                              </form>
                            </div>
                          </div>
                        </div>

                        <?php endforeach; ?>
                        <?php if(count($categories) == 0): ?>
                            <tr><td colspan="4" class="text-center py-4 text-muted">No categories found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

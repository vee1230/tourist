<?php
// admin/profile.php
require_once '../includes/db.php';
require_once 'includes/header.php';

$admin_id = $_SESSION['admin_id'];
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    
    if (empty($full_name) || empty($email)) {
        $error = "Name and email are required.";
    } else {
        $avatarSql = "";
        $params = [$full_name, $email];

        if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == 0) {
            $upload_dir = '../uploads/';
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
            
            $file_info = pathinfo($_FILES['profile_picture']['name']);
            $ext = strtolower($file_info['extension']);
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                $avatar_name = uniqid('admin_') . '.' . $ext;
                if (move_uploaded_file($_FILES['profile_picture']['tmp_name'], $upload_dir . $avatar_name)) {
                    $avatarSql = ", profile_picture = ?";
                    $params[] = $avatar_name;
                }
            }
        }
        
        $params[] = $admin_id;

        try {
            $stmt = $pdo->prepare("UPDATE admins SET full_name = ?, email = ? {$avatarSql} WHERE id = ?");
            $stmt->execute($params);
            $_SESSION['admin_name'] = $full_name;
            $success = "Profile updated successfully.";
        } catch(PDOException $e) {
            $error = "Error updating profile. Email might be in use.";
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['change_password'])) {
    $current = $_POST['current_password'];
    $new = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];
    
    $stmt = $pdo->prepare("SELECT password FROM admins WHERE id = ?");
    $stmt->execute([$admin_id]);
    $hash = $stmt->fetchColumn();
    
    if (!password_verify($current, $hash)) {
        $error = "Current password is incorrect.";
    } elseif ($new !== $confirm) {
        $error = "New passwords do not match.";
    } elseif (strlen($new) < 6) {
        $error = "New password must be at least 6 characters.";
    } else {
        $new_hash = password_hash($new, PASSWORD_DEFAULT);
        $pdo->prepare("UPDATE admins SET password = ? WHERE id = ?")->execute([$new_hash, $admin_id]);
        $success = "Password changed successfully.";
    }
}

$stmt = $pdo->prepare("SELECT * FROM admins WHERE id = ?");
$stmt->execute([$admin_id]);
$admin = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<div class="row">
    <div class="col-12 mb-4">
        <h4 class="fw-bold text-dark mb-1">Admin Settings</h4>
        <p class="text-muted">Manage your administrator account.</p>
    </div>
    
    <div class="col-lg-12">
        <?php if($success): ?>
            <div class="alert alert-success d-flex align-items-center"><i class="fas fa-check-circle me-2"></i><?= $success ?></div>
        <?php endif; ?>
        <?php if($error): ?>
            <div class="alert alert-danger d-flex align-items-center"><i class="fas fa-exclamation-circle me-2"></i><?= $error ?></div>
        <?php endif; ?>
    </div>

    <!-- Update Profile -->
    <div class="col-md-6 mb-4">
        <div class="card card-admin p-4 h-100">
            <h5 class="fw-bold mb-4">Profile Information</h5>
            <form method="POST" enctype="multipart/form-data">
                <div class="d-flex align-items-center mb-4">
                    <?php 
                        $avatar_url = !empty($admin['profile_picture']) && file_exists('../uploads/'.$admin['profile_picture']) ? '../uploads/'.$admin['profile_picture'] : ''; 
                    ?>
                    <?php if($avatar_url): ?>
                        <img id="avatarPreview" src="<?= $avatar_url ?>" class="rounded-circle me-3 border shadow-sm" style="width: 70px; height: 70px; object-fit: cover;">
                    <?php else: ?>
                        <div id="avatarPlaceholder" class="bg-teal-subtle text-success rounded-circle d-flex align-items-center justify-content-center me-3 shadow-sm border" style="width: 70px; height: 70px; font-size: 24px;">
                            <i class="fas fa-user-shield"></i>
                        </div>
                        <img id="avatarPreview" src="#" class="rounded-circle me-3 border shadow-sm d-none" style="width: 70px; height: 70px; object-fit: cover;">
                    <?php endif; ?>
                    <div>
                        <label class="btn btn-sm btn-outline-primary rounded-pill px-3 mb-1" style="cursor: pointer;">
                            <i class="fas fa-camera me-1"></i> Change Picture
                            <input type="file" name="profile_picture" id="avatarInput" class="d-none" accept="image/*">
                        </label>
                        <div class="small text-muted" style="font-size: 0.7rem;">JPG, PNG or WEBP (Max 2MB)</div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label text-muted small fw-semibold">Full Name</label>
                    <input type="text" name="full_name" class="form-control bg-light" value="<?= htmlspecialchars($admin['full_name']) ?>" required>
                </div>
                <div class="mb-4">
                    <label class="form-label text-muted small fw-semibold">Email Address / Username</label>
                    <input type="text" name="email" class="form-control bg-light" value="<?= htmlspecialchars($admin['email']) ?>" required>
                </div>
                <button type="submit" name="update_profile" class="btn btn-primary px-4 fw-medium">Save Changes</button>
            </form>
        </div>
    </div>

    <!-- Change Password -->
    <div class="col-md-6 mb-4">
        <div class="card card-admin p-4 h-100">
            <h5 class="fw-bold mb-4">Change Password</h5>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label text-muted small fw-semibold">Current Password</label>
                    <input type="password" name="current_password" class="form-control bg-light" required>
                </div>
                <div class="mb-3">
                    <label class="form-label text-muted small fw-semibold">New Password</label>
                    <input type="password" name="new_password" class="form-control bg-light" required>
                </div>
                <div class="mb-4">
                    <label class="form-label text-muted small fw-semibold">Confirm Password</label>
                    <input type="password" name="confirm_password" class="form-control bg-light" required>
                </div>
                <button type="submit" name="change_password" class="btn btn-warning text-dark px-4 fw-medium px-4">Update Password</button>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('avatarInput').addEventListener('change', function(e) {
    if (e.target.files && e.target.files[0]) {
        let reader = new FileReader();
        reader.onload = function(e) {
            let preview = document.getElementById('avatarPreview');
            let placeholder = document.getElementById('avatarPlaceholder');
            preview.src = e.target.result;
            preview.classList.remove('d-none');
            if(placeholder) placeholder.classList.add('d-none');
        }
        reader.readAsDataURL(e.target.files[0]);
    }
});
</script>

<?php require_once 'includes/footer.php'; ?>

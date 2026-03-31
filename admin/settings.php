<?php
// admin/settings.php
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once 'includes/header.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_settings'])) {
    $maintenance_mode = isset($_POST['maintenance_mode']) ? '1' : '0';
    $title = trim($_POST['maintenance_title']);
    $message = trim($_POST['maintenance_message']);

    try {
        $stmt1 = $pdo->prepare("UPDATE system_settings SET setting_value = ? WHERE setting_key = 'maintenance_mode'");
        $stmt1->execute([$maintenance_mode]);
        
        $stmt2 = $pdo->prepare("UPDATE system_settings SET setting_value = ? WHERE setting_key = 'maintenance_title'");
        $stmt2->execute([$title]);
        
        $stmt3 = $pdo->prepare("UPDATE system_settings SET setting_value = ? WHERE setting_key = 'maintenance_message'");
        $stmt3->execute([$message]);
        
        $success = "System settings updated successfully.";
        
        $statusMsg = $maintenance_mode === '1' ? 'Maintenance mode is now Enabled. Public is blocked.' : 'Maintenance mode is Disabled. System is online.';
        addAdminNotification($pdo, 'system', 'System Settings Updated', $statusMsg, 'settings.php');
        
    } catch(PDOException $e) {
        $error = "Error updating settings: " . $e->getMessage();
    }
}

// Fetch configs
$configs = [];
try {
    $stmt = $pdo->query("SELECT setting_key, setting_value FROM system_settings");
    while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
        $configs[$row['setting_key']] = $row['setting_value'];
    }
} catch(PDOException $e) {}

$is_maintenance = ($configs['maintenance_mode'] ?? '0') === '1';
?>

<div class="row align-items-center mb-4">
    <div class="col-12">
        <h4 class="fw-bold text-dark mb-1">System Settings</h4>
        <p class="text-muted mb-0">Manage global configurations, maintenance mode, and application behavior.</p>
    </div>
</div>

<?php if($success): ?><div class="alert alert-success d-flex align-items-center"><i class="fas fa-check-circle me-2"></i><?= $success ?></div><?php endif; ?>
<?php if($error): ?><div class="alert alert-danger d-flex align-items-center"><i class="fas fa-exclamation-circle me-2"></i><?= $error ?></div><?php endif; ?>

<div class="row">
    <!-- Maintenance Mode Settings -->
    <div class="col-lg-8 mb-4">
        <div class="card card-admin p-4 h-100 border-<?= $is_maintenance ? 'warning' : 'light' ?>" style="<?= $is_maintenance ? 'border-width: 2px;' : '' ?>">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                <h5 class="fw-bold mb-0"><i class="fas fa-tools text-primary me-2"></i> Maintenance Mode Control</h5>
                <?php if($is_maintenance): ?>
                    <span class="badge bg-warning rounded-pill px-3 py-2 shadow-sm text-dark"><i class="fas fa-exclamation-triangle me-1"></i> Mode Active</span>
                <?php else: ?>
                    <span class="badge bg-success rounded-pill px-3 py-2 shadow-sm"><i class="fas fa-satellite-dish me-1"></i> System Online</span>
                <?php endif; ?>
            </div>
            
            <form method="POST" id="settingsForm">
                <div class="form-check form-switch mb-4 p-4 rounded-3 <?= $is_maintenance ? 'bg-warning-subtle text-dark' : 'bg-light' ?> border" style="transform: scale(1.02); transform-origin: left;">
                    <input class="form-check-input ms-0 me-3" type="checkbox" role="switch" id="maintenanceSwitch" name="maintenance_mode" style="width: 50px; height: 25px;" <?= $is_maintenance ? 'checked' : '' ?>>
                    <label class="form-check-label fw-bold mt-1" for="maintenanceSwitch" style="font-size: 1.1rem;">Enable Maintenance Mode</label>
                    <p class="text-muted small mt-2 mb-0 ms-5" style="line-height: 1.4;">
                        When enabled, all public users and registered tourists will be redirected to the maintenance page. <strong>Only logged-in administrators</strong> will be able to access the site and test functionality without issues.
                    </p>
                </div>

                <div class="mb-3">
                    <label class="form-label text-muted small fw-semibold">Custom Maintenance Title</label>
                    <input type="text" name="maintenance_title" class="form-control bg-light px-3 py-2" value="<?= htmlspecialchars($configs['maintenance_title'] ?? 'System Under Maintenance') ?>" required>
                </div>
                
                <div class="mb-4">
                    <label class="form-label text-muted small fw-semibold">Explanation Message (Visible to Public)</label>
                    <textarea name="maintenance_message" class="form-control bg-light p-3" rows="4" required><?= htmlspecialchars($configs['maintenance_message'] ?? '') ?></textarea>
                </div>

                <button type="button" onclick="confirmUpdate()" class="btn btn-primary fw-medium px-5 rounded-pill shadow-sm"><i class="fas fa-save me-2"></i>Apply System Updates</button>
                <input type="hidden" name="save_settings" value="1">
                <a href="../maintenance.php" target="_blank" class="btn btn-outline-secondary fw-medium rounded-pill px-4 ms-2"><i class="fas fa-external-link-alt me-2"></i>Preview Page</a>
            </form>
        </div>
    </div>

    <!-- Quick Info -->
    <div class="col-lg-4 mb-4">
        <div class="card card-admin p-4 border bg-primary bg-gradient text-white h-100 position-relative overflow-hidden">
            <i class="fas fa-cogs position-absolute" style="font-size: 10rem; opacity: 0.1; right: -20px; bottom: -20px;"></i>
            <h6 class="fw-bold mb-3 z-1 position-relative">Admin Bypass Feature</h6>
            <p class="small opacity-75 z-1 position-relative" style="line-height: 1.6;">
                Don't worry, testing the website won't be disrupted for you.<br><br>
                Because you are securely logged into the admin panel, your session automatically bypasses the maintenance block screen allowing you to view and test changes directly on the public directory while everyone else sees the maintenance screen.
            </p>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

<script>
function confirmUpdate() {
    const isMaintenanceOriginally = <?= $is_maintenance ? 'true' : 'false' ?>;
    const isMaintenanceTarget = document.getElementById('maintenanceSwitch').checked;
    
    if (isMaintenanceOriginally && !isMaintenanceTarget) {
        if (!confirm('Are you sure you want to disable Maintenance Mode? The website will become public for everyone again.')) {
            return;
        }
    }
    document.getElementById('settingsForm').submit();
}
</script>

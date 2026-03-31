<?php
// map.php
require_once 'includes/db.php';
require_once 'includes/header.php';
?>

<div class="container py-5 fade-in-up">
    <div class="text-center mb-5">
        <h1 class="fw-bold brand-font display-5 mb-3">Nagcarlan <span class="text-gradient">Map Locator</span></h1>
        <p class="text-muted">Find all tourist spots easily with our interactive map.</p>
    </div>

    <!-- Huge Map Placeholder -->
    <div class="glass-card p-4 shadow-md bg-white">
        <div class="map-placeholder" style="padding: 15vh 20px;">
            <div class="map-icon-container" style="width: 100px; height: 100px;">
                <i class="fas fa-map-marked-alt text-primary fs-1"></i>
            </div>
            <h2 class="fw-bold text-dark display-6 mb-3">Google Maps API Soon</h2>
            <p class="text-muted mx-auto fs-5 mb-4" style="max-width: 600px;">
                The interactive map feature is currently under development. Soon, you will be able to explore all destinations, get real-time directions, and discover nearby attractions visually.
            </p>
            <div class="d-flex justify-content-center gap-3">
                <span class="badge bg-primary-subtle border border-primary text-primary px-4 py-3 rounded-pill fs-6 shadow-sm">
                    <i class="fas fa-cog fa-spin me-2"></i> Integration Ongoing
                </span>
                <a href="directory.php" class="btn btn-primary px-4 shadow-sm">Browse Directory Instead</a>
            </div>
        </div>
    </div>

    <!-- Quick info cards about location -->
    <div class="row g-4 mt-5 pt-3 border-top">
        <div class="col-md-4">
            <div class="d-flex align-items-center">
                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                    <i class="fas fa-car"></i>
                </div>
                <div class="ms-3">
                    <h6 class="fw-bold mb-1">Getting Here</h6>
                    <p class="text-muted small mb-0">Accessible via public transport from San Pablo or Sta. Cruz.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="d-flex align-items-center">
                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                    <i class="fas fa-map"></i>
                </div>
                <div class="ms-3">
                    <h6 class="fw-bold mb-1">Town Layout</h6>
                    <p class="text-muted small mb-0">Compact poblacion with remote natural attractions.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="d-flex align-items-center">
                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                    <i class="fas fa-compass"></i>
                </div>
                <div class="ms-3">
                    <h6 class="fw-bold mb-1">Future Updates</h6>
                    <p class="text-muted small mb-0">Map will include custom pins and category filters.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

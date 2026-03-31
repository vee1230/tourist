<?php
// admin/index.php
require_once '../includes/db.php';
require_once 'includes/header.php';

// Stats Queries
$stats = [
    'spots' => $pdo->query("SELECT COUNT(*) FROM tourist_spots")->fetchColumn(),
    'categories' => $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn(),
    'users' => $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn(),
    'total_reviews' => $pdo->query("SELECT COUNT(*) FROM reviews")->fetchColumn(),
    'pending_reviews' => $pdo->query("SELECT COUNT(*) FROM reviews WHERE status = 'Pending'")->fetchColumn(),
    'approved_reviews' => $pdo->query("SELECT COUNT(*) FROM reviews WHERE status = 'Approved'")->fetchColumn(),
    'guest_reviews' => $pdo->query("SELECT COUNT(*) FROM reviews WHERE user_id IS NULL")->fetchColumn()
];

// Recent Spots
$recent_spots = $pdo->query("SELECT ts.name, ts.status, c.name as cat_name FROM tourist_spots ts LEFT JOIN categories c ON ts.category_id = c.id ORDER BY ts.created_at DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);

// Monthly Registration Data (Last 12 Months)
$months = [];
$counts = [];
for ($i = 11; $i >= 0; $i--) {
    $months[] = date('Y-m', strtotime("-$i months"));
}
$counts_by_month = array_fill_keys($months, 0);

$stmtReg = $pdo->query("
    SELECT DATE_FORMAT(created_at, '%Y-%m') as month_year, COUNT(id) as total 
    FROM users 
    WHERE created_at >= DATE_SUB(Now(), INTERVAL 12 MONTH)
    GROUP BY month_year 
    ORDER BY month_year ASC
");
$registration_data = $stmtReg->fetchAll(PDO::FETCH_ASSOC);
foreach($registration_data as $row) {
    if(isset($counts_by_month[$row['month_year']])) {
        $counts_by_month[$row['month_year']] = (int)$row['total'];
    }
}

$chart_labels = [];
$chart_data = [];
foreach($counts_by_month as $m => $val) {
    $chart_labels[] = date('M Y', strtotime($m . '-01'));
    $chart_data[] = $val;
}

$current_month = date('Y-m');
$last_month = date('Y-m', strtotime('-1 month'));
$this_month_reg = $counts_by_month[$current_month] ?? 0;
$last_month_reg = $counts_by_month[$last_month] ?? 0;

?>

<div class="container-fluid px-0">
    <div class="row mb-4">
        <div class="col-12">
            <h4 class="fw-bold text-dark mb-1">Dashboard Overview</h4>
            <p class="text-muted mb-0">System Summary and Quick Actions</p>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row g-3 mb-5">
        <div class="col-auto"><a href="add_spot.php" class="btn btn-primary fw-medium rounded-pill px-4 shadow-sm"><i class="fas fa-plus me-2"></i>Add Tourist Spot</a></div>
        <div class="col-auto"><a href="manage_reviews.php" class="btn btn-outline-primary fw-medium bg-white rounded-pill px-4 shadow-sm"><i class="fas fa-comments me-2"></i>Moderate Reviews</a></div>
        <div class="col-auto"><a href="manage_categories.php" class="btn btn-outline-primary fw-medium bg-white rounded-pill px-4 shadow-sm"><i class="fas fa-list me-2"></i>Categories</a></div>
    </div>

    <!-- Stats Row 1 -->
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card card-admin p-4 h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted small fw-bold mb-1 text-uppercase">Total Spots</p>
                        <h2 class="fw-bold mb-0 text-dark"><?= $stats['spots'] ?></h2>
                    </div>
                    <div class="icon-box bg-blue-subtle"><i class="fas fa-map-marked-alt"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card card-admin p-4 h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted small fw-bold mb-1 text-uppercase">Total Categories</p>
                        <h2 class="fw-bold mb-0 text-dark"><?= $stats['categories'] ?></h2>
                    </div>
                    <div class="icon-box bg-purple-subtle" style="background-color: #f3e8fd; color:#6f42c1;"><i class="fas fa-list-alt"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card card-admin p-4 h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted small fw-bold mb-1 text-uppercase">Registered Users</p>
                        <h2 class="fw-bold mb-0 text-dark"><?= $stats['users'] ?></h2>
                    </div>
                    <div class="icon-box bg-teal-subtle"><i class="fas fa-users"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card card-admin p-4 h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted small fw-bold mb-1 text-uppercase">Total Reviews</p>
                        <h2 class="fw-bold mb-0 text-dark"><?= $stats['total_reviews'] ?></h2>
                    </div>
                    <div class="icon-box bg-orange-subtle"><i class="fas fa-star"></i></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Row 2 (Reviews Focus) -->
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card card-admin p-4 border-start border-warning border-4">
                <div class="d-flex align-items-center">
                    <i class="fas fa-clock fs-2 text-warning me-3 opacity-50"></i>
                    <div>
                        <h4 class="fw-bold mb-0"><?= $stats['pending_reviews'] ?></h4>
                        <span class="text-muted small">Pending Reviews</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-admin p-4 border-start border-success border-4">
                <div class="d-flex align-items-center">
                    <i class="fas fa-check-circle fs-2 text-success me-3 opacity-50"></i>
                    <div>
                        <h4 class="fw-bold mb-0"><?= $stats['approved_reviews'] ?></h4>
                        <span class="text-muted small">Approved Reviews</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-admin p-4 border-start border-secondary border-4">
                <div class="d-flex align-items-center">
                    <i class="fas fa-user-tag fs-2 text-secondary me-3 opacity-50"></i>
                    <div>
                        <h4 class="fw-bold mb-0"><?= $stats['guest_reviews'] ?></h4>
                        <span class="text-muted small">Guest Reviews</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Registration Analytics Row -->
    <div class="row g-4 mb-5">
        <div class="col-lg-8">
            <div class="card card-admin p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold text-dark mb-0">Monthly User Registrations</h5>
                    <div class="small text-muted"><i class="fas fa-chart-line text-primary me-1"></i> User Growth</div>
                </div>
                <!-- Chart Canvas -->
                <div style="height: 300px; width: 100%;">
                    <canvas id="registrationChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card card-admin p-4 h-100 bg-white">
                <h6 class="fw-bold text-muted text-uppercase small mb-4">Registration Summary</h6>
                
                <div class="d-flex align-items-center mb-4 p-3 bg-teal-subtle rounded-3 shadow-sm border border-light">
                    <div class="bg-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                        <i class="fas fa-users fs-4 text-primary"></i>
                    </div>
                    <div>
                        <p class="text-muted small fw-bold mb-1">Total Users</p>
                        <h3 class="fw-bold mb-0 text-dark"><?= $stats['users'] ?></h3>
                    </div>
                </div>
                
                <div class="d-flex align-items-center mb-4 p-3 bg-light rounded-3 shadow-sm border border-white">
                    <div class="bg-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                        <i class="fas fa-calendar-day fs-4 text-success"></i>
                    </div>
                    <div>
                        <p class="text-muted small fw-bold mb-1">This Month</p>
                        <h3 class="fw-bold mb-0 text-success">+<?= $this_month_reg ?></h3>
                    </div>
                </div>

                <div class="d-flex align-items-center p-3 bg-light rounded-3 shadow-sm border border-white">
                    <div class="bg-white rounded-circle d-flex align-items-center justify-content-center me-3 opacity-75" style="width: 50px; height: 50px;">
                        <i class="fas fa-calendar-check fs-4 text-secondary"></i>
                    </div>
                    <div>
                        <p class="text-muted small fw-bold mb-1">Last Month</p>
                        <h4 class="fw-bold mb-0 text-secondary">+<?= $last_month_reg ?></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="row">
        <div class="col-lg-8">
            <div class="card card-admin p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold text-dark mb-0">Recently Added Spots</h5>
                    <a href="manage_spots.php" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light text-muted small">
                            <tr>
                                <th>Tourist Spot</th>
                                <th>Category</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($recent_spots as $rs): ?>
                            <tr>
                                <td class="fw-medium text-dark"><?= htmlspecialchars($rs['name']) ?></td>
                                <td class="text-muted"><?= htmlspecialchars($rs['cat_name'] ?? 'Uncategorized') ?></td>
                                <td>
                                    <?php if($rs['status'] == 'Active'): ?>
                                        <span class="badge bg-success-subtle text-success border border-success px-2 py-1 rounded-pill">Active</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger-subtle text-danger border border-danger px-2 py-1 rounded-pill">Inactive</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(count($recent_spots) == 0): ?>
                                <tr><td colspan="3" class="text-center py-4 text-muted">No tourist spots added yet.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-4 mt-4 mt-lg-0">
            <div class="card card-admin p-4 h-100 bg-primary text-white position-relative overflow-hidden">
                <div class="position-absolute" style="top:-30px; right:-30px; opacity:0.1;"><i class="fas fa-cogs" style="font-size: 15rem;"></i></div>
                <div class="position-relative z-1">
                    <h5 class="fw-bold mb-3">System Quick Guide</h5>
                    <p class="small mb-4 text-white opacity-75" style="line-height: 1.6;">
                        Welcome to your control center. Be sure to moderate pending reviews regularly to keep the directory clean and helpful.
                    </p>
                    <a href="manage_reviews.php" class="btn btn-light text-primary fw-bold w-100 mb-2">Check Pending Reviews</a>
                </div>
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('registrationChart').getContext('2d');
    
    // Gradient for line chart
    let gradient = ctx.createLinearGradient(0, 0, 0, 300);
    gradient.addColorStop(0, 'rgba(11, 155, 115, 0.4)'); // --primary-color with opacity
    gradient.addColorStop(1, 'rgba(11, 155, 115, 0.0)');
    
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?= json_encode($chart_labels) ?>,
            datasets: [{
                label: 'Registered Users',
                data: <?= json_encode($chart_data) ?>,
                borderColor: '#0b9b73',
                backgroundColor: gradient,
                borderWidth: 3,
                pointBackgroundColor: '#ffffff',
                pointBorderColor: '#0b9b73',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: 'rgba(43, 58, 74, 0.9)', // --secondary-color
                    titleFont: { family: "'Outfit', sans-serif", size: 13 },
                    bodyFont: { family: "'Outfit', sans-serif", size: 14, weight: 'bold' },
                    padding: 12,
                    displayColors: false,
                    callbacks: {
                        label: function(context) {
                            return context.raw + ' Users Joined';
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1,
                        font: { family: "'Outfit', sans-serif", size: 12 },
                        color: '#94a3b8'
                    },
                    grid: {
                        color: 'rgba(0,0,0,0.04)',
                        drawBorder: false
                    }
                },
                x: {
                    ticks: {
                        font: { family: "'Outfit', sans-serif", size: 12 },
                        color: '#64748b'
                    },
                    grid: {
                        display: false,
                        drawBorder: false
                    }
                }
            },
            interaction: {
                intersect: false,
                mode: 'index',
            },
        }
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>

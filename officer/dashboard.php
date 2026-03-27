<?php
// officer/dashboard.php
require_once '../includes/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'officer') {
    header('Location: login.php'); exit;
}
$pageTitle = 'Officer Dashboard';
$basePath  = '../';

$countPending  = $pdo->query("SELECT COUNT(*) FROM training_providers WHERE status='PENDING'")->fetchColumn();
$countApproved = $pdo->query("SELECT COUNT(*) FROM training_providers WHERE status='APPROVED'")->fetchColumn();
$countRejected = $pdo->query("SELECT COUNT(*) FROM training_providers WHERE status='REJECTED'")->fetchColumn();
$countCourses  = $pdo->query("SELECT COUNT(*) FROM courses")->fetchColumn();
$countLearners = $pdo->query("SELECT COUNT(*) FROM learners")->fetchColumn();
$countEnrolments = $pdo->query("SELECT COUNT(*) FROM enrolments")->fetchColumn();

$recentProviders = $pdo->query("SELECT * FROM training_providers ORDER BY createdAt DESC LIMIT 5")->fetchAll();

require_once '../includes/header.php';
?>
<div class="dashboard-wrapper">
    <nav class="sidebar">
        <div class="sidebar-title">Officer Panel</div>
        <ul class="nav flex-column">
            <li class="nav-item"><a class="nav-link active" href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="review_providers.php"><i class="bi bi-clipboard-check"></i> Review Providers</a></li>
            <li class="nav-item"><a class="nav-link" href="analytics.php"><i class="bi bi-bar-chart-line"></i> Analytics</a></li>
        </ul>
        <div class="sidebar-title mt-4">Account</div>
        <ul class="nav flex-column">
            <li class="nav-item"><a class="nav-link" href="../logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
        </ul>
    </nav>

    <div class="main-content">
        <h4 class="fw-bold mb-1" style="color:#1f4e79">Ministry Officer Dashboard</h4>
        <p class="text-muted mb-4">Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?></p>

        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-lg-3">
                <div class="stat-card">
                    <div class="stat-icon stat-icon-pending"><i class="bi bi-hourglass-split"></i></div>
                    <div>
                        <div class="stat-number" id="countPending"><?php echo $countPending; ?></div>
                        <div class="stat-label">Pending Approvals</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="stat-card">
                    <div class="stat-icon stat-icon-approved"><i class="bi bi-building-check"></i></div>
                    <div>
                        <div class="stat-number" id="countApproved"><?php echo $countApproved; ?></div>
                        <div class="stat-label">Approved Providers</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="stat-card">
                    <div class="stat-icon stat-icon-total"><i class="bi bi-journal-bookmark"></i></div>
                    <div>
                        <div class="stat-number"><?php echo $countCourses; ?></div>
                        <div class="stat-label">Total Courses</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="stat-card">
                    <div class="stat-icon stat-icon-approved" style="background:#ede9fe;color:#5b21b6"><i class="bi bi-people-fill"></i></div>
                    <div>
                        <div class="stat-number"><?php echo $countLearners; ?></div>
                        <div class="stat-label">Registered Learners</div>
                    </div>
                </div>
            </div>
        </div>

        <?php if ($countPending > 0): ?>
        <div class="alert alert-warning d-flex align-items-center gap-3 mb-4">
            <i class="bi bi-exclamation-triangle-fill fs-4"></i>
            <div>
                <strong><?php echo $countPending; ?> provider registration(s) awaiting review.</strong>
                <a href="review_providers.php" class="ms-2 btn btn-sm btn-warning">Review Now</a>
            </div>
        </div>
        <?php endif; ?>

        <div class="dash-card">
            <div class="dash-card-header">
                <span><i class="bi bi-clock-history me-2"></i>Recent Provider Registrations</span>
                <a href="review_providers.php" class="btn btn-sm btn-light">View All</a>
            </div>
            <div class="p-0">
                <div class="table-responsive">
                    <table class="review-table w-100">
                        <thead>
                            <tr><th>Organisation</th><th>Email</th><th>Registered</th><th>Status</th><th>Action</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentProviders as $p): ?>
                            <tr>
                                <td class="fw-semibold"><?php echo htmlspecialchars($p['orgName']); ?></td>
                                <td><?php echo htmlspecialchars($p['email']); ?></td>
                                <td><?php echo date('d M Y', strtotime($p['createdAt'])); ?></td>
                                <td><span class="badge-<?php echo strtolower($p['status']); ?>"><?php echo $p['status']; ?></span></td>
                                <td>
                                    <a href="review_providers.php?filter=<?php echo strtolower($p['status']); ?>" class="btn btn-sm btn-outline-primary">Review</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>

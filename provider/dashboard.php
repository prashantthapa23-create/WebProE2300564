<?php
// provider/dashboard.php
require_once '../includes/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'provider') {
    header('Location: login.php'); exit;
}
$pageTitle    = 'Provider Dashboard';
$basePath     = '../';
$providerID   = $_SESSION['user_id'];

$totalCourses  = $pdo->prepare("SELECT COUNT(*) FROM courses WHERE providerID=?");
$totalCourses->execute([$providerID]);
$totalCourses  = $totalCourses->fetchColumn();

$totalEnrolled = $pdo->prepare("SELECT COUNT(*) FROM enrolments e JOIN courses c ON e.courseID=c.courseID WHERE c.providerID=?");
$totalEnrolled->execute([$providerID]);
$totalEnrolled = $totalEnrolled->fetchColumn();

$totalRevenue  = $pdo->prepare("SELECT COALESCE(SUM(c.price),0) FROM enrolments e JOIN courses c ON e.courseID=c.courseID WHERE c.providerID=? AND e.paymentStatus='PAID'");
$totalRevenue->execute([$providerID]);
$totalRevenue  = $totalRevenue->fetchColumn();

$avgRating = $pdo->prepare("SELECT COALESCE(AVG(r.rating),0) FROM course_reviews r JOIN courses c ON r.courseID=c.courseID WHERE c.providerID=?");
$avgRating->execute([$providerID]);
$avgRating = number_format($avgRating->fetchColumn(), 1);

$recentEnrolments = $pdo->prepare("
    SELECT e.*, l.fullName AS learnerName, c.title AS courseTitle
    FROM enrolments e
    JOIN learners l ON e.learnerID = l.learnerID
    JOIN courses c ON e.courseID = c.courseID
    WHERE c.providerID = ?
    ORDER BY e.enrolDate DESC LIMIT 5
");
$recentEnrolments->execute([$providerID]);
$recentEnrolments = $recentEnrolments->fetchAll();

require_once '../includes/header.php';
?>

<div class="dashboard-wrapper">
    <!-- Sidebar -->
    <nav class="sidebar">
        <div class="sidebar-title">Main Menu</div>
        <ul class="nav flex-column">
            <li class="nav-item"><a class="nav-link active" href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="manage_courses.php"><i class="bi bi-journal-text"></i> Manage Courses</a></li>
            <li class="nav-item"><a class="nav-link" href="reports.php"><i class="bi bi-file-earmark-bar-graph"></i> Reports</a></li>
        </ul>
        <div class="sidebar-title mt-4">Account</div>
        <ul class="nav flex-column">
            <li class="nav-item"><a class="nav-link" href="../logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
        </ul>
    </nav>

    <!-- Main Content -->
    <div class="main-content">
        <h4 class="fw-bold mb-1" style="color:#1f4e79">Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?></h4>
        <p class="text-muted mb-4">Here's your provider overview</p>

        <!-- Stat Cards -->
        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-lg-3">
                <div class="stat-card">
                    <div class="stat-icon stat-icon-total"><i class="bi bi-journal-text"></i></div>
                    <div>
                        <div class="stat-number"><?php echo $totalCourses; ?></div>
                        <div class="stat-label">Total Courses</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="stat-card">
                    <div class="stat-icon stat-icon-approved"><i class="bi bi-people"></i></div>
                    <div>
                        <div class="stat-number"><?php echo $totalEnrolled; ?></div>
                        <div class="stat-label">Total Enrolments</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="stat-card">
                    <div class="stat-icon stat-icon-pending"><i class="bi bi-cash-stack"></i></div>
                    <div>
                        <div class="stat-number">RM <?php echo number_format($totalRevenue, 0); ?></div>
                        <div class="stat-label">Total Revenue</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="stat-card">
                    <div class="stat-icon stat-icon-approved" style="background:#fef3c7;color:#b45309"><i class="bi bi-star-fill"></i></div>
                    <div>
                        <div class="stat-number"><?php echo $avgRating; ?></div>
                        <div class="stat-label">Avg Rating</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Enrolments -->
        <div class="dash-card">
            <div class="dash-card-header">
                <span><i class="bi bi-clock-history me-2"></i>Recent Enrolments</span>
                <a href="reports.php" class="btn btn-sm btn-light">View All</a>
            </div>
            <div class="dash-card-body p-0">
                <?php if (empty($recentEnrolments)): ?>
                    <p class="text-muted p-4 mb-0">No enrolments yet. <a href="manage_courses.php">Add your first course</a>.</p>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="review-table w-100">
                        <thead>
                            <tr>
                                <th>Learner</th>
                                <th>Course</th>
                                <th>Date</th>
                                <th>Receipt</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentEnrolments as $enrol): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($enrol['learnerName']); ?></td>
                                <td><?php echo htmlspecialchars($enrol['courseTitle']); ?></td>
                                <td><?php echo date('d M Y', strtotime($enrol['enrolDate'])); ?></td>
                                <td><span class="badge bg-success"><?php echo htmlspecialchars($enrol['receiptNo']); ?></span></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="mt-3">
            <a href="manage_courses.php" class="btn btn-primary me-2">
                <i class="bi bi-plus-circle me-2"></i>Add New Course
            </a>
            <a href="reports.php" class="btn btn-outline-primary">
                <i class="bi bi-file-earmark-bar-graph me-2"></i>View Reports
            </a>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>

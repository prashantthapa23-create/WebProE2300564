<?php
// officer/analytics.php - UC6: System-wide Analytics
require_once '../includes/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'officer') {
    header('Location: login.php'); exit;
}
$pageTitle = 'System Analytics';
$basePath  = '../';

$year = intval($_GET['year'] ?? date('Y'));

// Enrolments per month
$monthly = $pdo->prepare("
    SELECT MONTH(enrolDate) as m, COUNT(*) as cnt
    FROM enrolments WHERE YEAR(enrolDate)=?
    GROUP BY MONTH(enrolDate) ORDER BY m
");
$monthly->execute([$year]);
$monthlyData = $monthly->fetchAll();
$months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
$monthlyCounts = array_fill(0, 12, 0);
foreach ($monthlyData as $row) $monthlyCounts[$row['m'] - 1] = (int)$row['cnt'];

// Top 5 courses by enrolment
$topCourses = $pdo->query("
    SELECT c.title, tp.orgName, COUNT(e.enrolmentID) as enrolCount
    FROM courses c
    JOIN enrolments e ON c.courseID = e.courseID
    JOIN training_providers tp ON c.providerID = tp.providerID
    GROUP BY c.courseID ORDER BY enrolCount DESC LIMIT 5
")->fetchAll();

// Provider status breakdown
$providerStats = $pdo->query("
    SELECT status, COUNT(*) as cnt FROM training_providers GROUP BY status
")->fetchAll();
$pStats = ['PENDING'=>0,'APPROVED'=>0,'REJECTED'=>0];
foreach ($providerStats as $row) $pStats[$row['status']] = (int)$row['cnt'];

// Reviews by rating
$ratingStats = $pdo->query("
    SELECT rating, COUNT(*) as cnt FROM course_reviews GROUP BY rating ORDER BY rating
")->fetchAll();
$ratingCounts = array_fill(1, 5, 0);
foreach ($ratingStats as $row) $ratingCounts[$row['rating']] = (int)$row['cnt'];

// Summary totals
$totals = [
    'providers' => $pdo->query("SELECT COUNT(*) FROM training_providers")->fetchColumn(),
    'courses'   => $pdo->query("SELECT COUNT(*) FROM courses")->fetchColumn(),
    'learners'  => $pdo->query("SELECT COUNT(*) FROM learners")->fetchColumn(),
    'enrolments'=> $pdo->query("SELECT COUNT(*) FROM enrolments")->fetchColumn(),
    'revenue'   => $pdo->query("SELECT COALESCE(SUM(c.price),0) FROM enrolments e JOIN courses c ON e.courseID=c.courseID WHERE e.paymentStatus='PAID'")->fetchColumn(),
];

require_once '../includes/header.php';
?>
<div class="dashboard-wrapper">
    <nav class="sidebar">
        <div class="sidebar-title">Officer Panel</div>
        <ul class="nav flex-column">
            <li class="nav-item"><a class="nav-link" href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="review_providers.php"><i class="bi bi-clipboard-check"></i> Review Providers</a></li>
            <li class="nav-item"><a class="nav-link active" href="analytics.php"><i class="bi bi-bar-chart-line"></i> Analytics</a></li>
        </ul>
        <div class="sidebar-title mt-4">Account</div>
        <ul class="nav flex-column">
            <li class="nav-item"><a class="nav-link" href="../logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
        </ul>
    </nav>

    <div class="main-content">
        <h4 class="fw-bold mb-4" style="color:#1f4e79"><i class="bi bi-bar-chart-line me-2"></i>System Analytics</h4>

        <!-- Summary Stats -->
        <div class="row g-3 mb-4">
            <?php foreach ([
                ['Providers', $totals['providers'], 'building', 'stat-icon-total'],
                ['Courses',   $totals['courses'],   'journal-bookmark', 'stat-icon-approved'],
                ['Learners',  $totals['learners'],  'people-fill', 'stat-icon-pending'],
                ['Enrolments',$totals['enrolments'],'mortarboard', 'stat-icon-rejected'],
            ] as [$label, $val, $icon, $cls]): ?>
            <div class="col-sm-6 col-lg-3">
                <div class="stat-card">
                    <div class="stat-icon <?php echo $cls; ?>"><i class="bi bi-<?php echo $icon; ?>"></i></div>
                    <div>
                        <div class="stat-number"><?php echo $val; ?></div>
                        <div class="stat-label"><?php echo $label; ?></div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="row g-4 mb-4">
            <!-- Monthly Enrolments Chart -->
            <div class="col-lg-8">
                <div class="chart-container">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="mb-0"><i class="bi bi-graph-up me-2"></i>Monthly Enrolments</h6>
                        <form method="GET">
                            <select name="year" class="form-select form-select-sm" onchange="this.form.submit()">
                                <?php for ($y = date('Y'); $y >= date('Y')-3; $y--): ?>
                                    <option value="<?php echo $y; ?>" <?php echo $y==$year?'selected':''; ?>><?php echo $y; ?></option>
                                <?php endfor; ?>
                            </select>
                        </form>
                    </div>
                    <canvas id="enrolChart" height="120"></canvas>
                </div>
            </div>

            <!-- Provider Status Pie -->
            <div class="col-lg-4">
                <div class="chart-container">
                    <h6><i class="bi bi-pie-chart me-2"></i>Provider Status</h6>
                    <canvas id="providerChart" height="200"></canvas>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Top Courses -->
            <div class="col-lg-7">
                <div class="dash-card">
                    <div class="dash-card-header"><span><i class="bi bi-trophy me-2"></i>Top 5 Courses by Enrolment</span></div>
                    <div class="p-0">
                        <table class="review-table w-100">
                            <thead><tr><th>Course</th><th>Provider</th><th>Enrolments</th></tr></thead>
                            <tbody>
                                <?php if (empty($topCourses)): ?>
                                <tr><td colspan="3" class="text-muted p-3">No enrolment data yet.</td></tr>
                                <?php else: foreach ($topCourses as $c): ?>
                                <tr>
                                    <td class="fw-semibold"><?php echo htmlspecialchars($c['title']); ?></td>
                                    <td><?php echo htmlspecialchars($c['orgName']); ?></td>
                                    <td><span class="badge bg-primary rounded-pill"><?php echo $c['enrolCount']; ?></span></td>
                                </tr>
                                <?php endforeach; endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Rating Distribution -->
            <div class="col-lg-5">
                <div class="chart-container">
                    <h6><i class="bi bi-star me-2"></i>Course Rating Distribution</h6>
                    <canvas id="ratingChart" height="220"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Monthly enrolments bar chart
new Chart(document.getElementById('enrolChart'), {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($months); ?>,
        datasets: [{
            label: 'Enrolments',
            data: <?php echo json_encode($monthlyCounts); ?>,
            backgroundColor: 'rgba(46,117,182,0.75)',
            borderColor: '#1f4e79',
            borderWidth: 1,
            borderRadius: 5
        }]
    },
    options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
});

// Provider status doughnut
new Chart(document.getElementById('providerChart'), {
    type: 'doughnut',
    data: {
        labels: ['Pending', 'Approved', 'Rejected'],
        datasets: [{
            data: [<?php echo $pStats['PENDING']; ?>, <?php echo $pStats['APPROVED']; ?>, <?php echo $pStats['REJECTED']; ?>],
            backgroundColor: ['#ffc107','#28a745','#dc3545'],
            borderWidth: 2
        }]
    },
    options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
});

// Rating bar chart
new Chart(document.getElementById('ratingChart'), {
    type: 'bar',
    data: {
        labels: ['1 Star','2 Stars','3 Stars','4 Stars','5 Stars'],
        datasets: [{
            label: 'Reviews',
            data: [<?php echo implode(',', array_values($ratingCounts)); ?>],
            backgroundColor: ['#dc3545','#fd7e14','#ffc107','#20c997','#28a745'],
            borderRadius: 5
        }]
    },
    options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
});
</script>

<?php require_once '../includes/footer.php'; ?>

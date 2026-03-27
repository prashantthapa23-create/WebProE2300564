<?php
// provider/reports.php - UC6: Enrolment Reports
require_once '../includes/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'provider') {
    header('Location: login.php'); exit;
}
$pageTitle  = 'Enrolment Reports';
$basePath   = '../';
$providerID = $_SESSION['user_id'];

$filterYear  = intval($_GET['year']  ?? date('Y'));
$filterMonth = intval($_GET['month'] ?? 0);

// Monthly enrolment data for chart
$monthlyData = $pdo->prepare("
    SELECT MONTH(e.enrolDate) as m, COUNT(*) as cnt, SUM(c.price) as revenue
    FROM enrolments e
    JOIN courses c ON e.courseID = c.courseID
    WHERE c.providerID = ? AND YEAR(e.enrolDate) = ?
    GROUP BY MONTH(e.enrolDate)
    ORDER BY m
");
$monthlyData->execute([$providerID, $filterYear]);
$monthlyData = $monthlyData->fetchAll();

// Build arrays for chart
$months    = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
$chartCounts   = array_fill(0, 12, 0);
$chartRevenue  = array_fill(0, 12, 0);
foreach ($monthlyData as $row) {
    $chartCounts[$row['m'] - 1]  = (int)$row['cnt'];
    $chartRevenue[$row['m'] - 1] = (float)$row['revenue'];
}

// Detailed enrolments
$query = "SELECT e.*, l.fullName AS learnerName, c.title AS courseTitle, c.price
          FROM enrolments e
          JOIN courses c ON e.courseID = c.courseID
          JOIN learners l ON e.learnerID = l.learnerID
          WHERE c.providerID = ? AND YEAR(e.enrolDate) = ?";
$params = [$providerID, $filterYear];
if ($filterMonth > 0) {
    $query   .= " AND MONTH(e.enrolDate) = ?";
    $params[] = $filterMonth;
}
$query .= " ORDER BY e.enrolDate DESC";

$enrolments = $pdo->prepare($query);
$enrolments->execute($params);
$enrolments = $enrolments->fetchAll();

$totalRevenue = array_sum(array_column($enrolments, 'price'));

require_once '../includes/header.php';
?>

<div class="dashboard-wrapper">
    <nav class="sidebar">
        <div class="sidebar-title">Main Menu</div>
        <ul class="nav flex-column">
            <li class="nav-item"><a class="nav-link" href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="manage_courses.php"><i class="bi bi-journal-text"></i> Manage Courses</a></li>
            <li class="nav-item"><a class="nav-link active" href="reports.php"><i class="bi bi-file-earmark-bar-graph"></i> Reports</a></li>
        </ul>
        <div class="sidebar-title mt-4">Account</div>
        <ul class="nav flex-column">
            <li class="nav-item"><a class="nav-link" href="../logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
        </ul>
    </nav>

    <div class="main-content">
        <h4 class="fw-bold mb-4" style="color:#1f4e79"><i class="bi bi-bar-chart me-2"></i>Enrolment Reports</h4>

        <!-- Filter -->
        <form method="GET" class="search-filter-bar d-flex gap-3 align-items-end flex-wrap mb-4">
            <div>
                <label class="form-label mb-1 small fw-semibold">Year</label>
                <select name="year" class="form-select form-select-sm">
                    <?php for ($y = date('Y'); $y >= date('Y') - 4; $y--): ?>
                        <option value="<?php echo $y; ?>" <?php echo $y == $filterYear ? 'selected' : ''; ?>><?php echo $y; ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div>
                <label class="form-label mb-1 small fw-semibold">Month</label>
                <select name="month" class="form-select form-select-sm">
                    <option value="0">All Months</option>
                    <?php foreach ($months as $i => $m): ?>
                        <option value="<?php echo $i+1; ?>" <?php echo ($i+1) == $filterMonth ? 'selected' : ''; ?>><?php echo $m; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <button type="submit" class="btn btn-sm btn-primary">
                    <i class="bi bi-funnel me-1"></i>Filter
                </button>
            </div>
        </form>

        <!-- Chart -->
        <div class="chart-container mb-4">
            <h6><i class="bi bi-bar-chart me-2"></i>Monthly Enrolments – <?php echo $filterYear; ?></h6>
            <canvas id="enrolChart" height="100"></canvas>
        </div>

        <!-- Summary Stats -->
        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-lg-4">
                <div class="stat-card">
                    <div class="stat-icon stat-icon-approved"><i class="bi bi-people-fill"></i></div>
                    <div>
                        <div class="stat-number"><?php echo count($enrolments); ?></div>
                        <div class="stat-label">Total Enrolments</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-4">
                <div class="stat-card">
                    <div class="stat-icon stat-icon-pending"><i class="bi bi-cash-coin"></i></div>
                    <div>
                        <div class="stat-number">RM <?php echo number_format($totalRevenue, 2); ?></div>
                        <div class="stat-label">Total Revenue</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Enrolments Table -->
        <div class="dash-card">
            <div class="dash-card-header">
                <span><i class="bi bi-table me-2"></i>Enrolment Details</span>
            </div>
            <div class="p-0">
                <?php if (empty($enrolments)): ?>
                    <p class="text-muted p-4 mb-0">No enrolments found for the selected period.</p>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="review-table w-100">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Learner</th>
                                <th>Course</th>
                                <th>Date</th>
                                <th>Amount (RM)</th>
                                <th>Receipt No.</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($enrolments as $i => $e): ?>
                            <tr>
                                <td><?php echo $i + 1; ?></td>
                                <td><?php echo htmlspecialchars($e['learnerName']); ?></td>
                                <td><?php echo htmlspecialchars($e['courseTitle']); ?></td>
                                <td><?php echo date('d M Y', strtotime($e['enrolDate'])); ?></td>
                                <td>RM <?php echo number_format($e['price'], 2); ?></td>
                                <td><span class="badge bg-secondary"><?php echo htmlspecialchars($e['receiptNo']); ?></span></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('enrolChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($months); ?>,
        datasets: [{
            label: 'Enrolments',
            data: <?php echo json_encode($chartCounts); ?>,
            backgroundColor: 'rgba(46,117,182,0.7)',
            borderColor: '#1f4e79',
            borderWidth: 1,
            borderRadius: 4
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
    }
});
</script>

<?php require_once '../includes/footer.php'; ?>

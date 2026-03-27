<?php
// officer/review_providers.php - UC2: Review Training Provider Registrations
// Author: Sayam Man Shrestha (E2400010)
require_once '../includes/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'officer') {
    header('Location: login.php'); exit;
}
$pageTitle = 'Review Providers';
$basePath  = '../';
$message   = '';

// Handle approve / reject action
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $providerID = intval($_POST['providerID'] ?? 0);
    $action     = $_POST['action'] ?? '';

    if (in_array($action, ['APPROVED', 'REJECTED']) && $providerID > 0) {
        $stmt = $pdo->prepare("UPDATE training_providers SET status=? WHERE providerID=?");
        $stmt->execute([$action, $providerID]);

        $type = $action === 'APPROVED' ? 'success' : 'warning';
        $icon = $action === 'APPROVED' ? 'check-circle' : 'x-circle';
        $message = "<div class='alert alert-{$type}'><i class='bi bi-{$icon} me-2'></i>Provider has been <strong>{$action}</strong>.</div>";
    }
}

// Fetch all providers with document count
$providers = $pdo->query("
    SELECT tp.*, COUNT(pd.docID) as docCount
    FROM training_providers tp
    LEFT JOIN provider_documents pd ON tp.providerID = pd.providerID
    GROUP BY tp.providerID
    ORDER BY FIELD(tp.status,'PENDING','APPROVED','REJECTED'), tp.createdAt DESC
")->fetchAll();

$defaultFilter = $_GET['filter'] ?? 'all';
require_once '../includes/header.php';
?>

<div class="dashboard-wrapper">
    <nav class="sidebar">
        <div class="sidebar-title">Officer Panel</div>
        <ul class="nav flex-column">
            <li class="nav-item"><a class="nav-link" href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
            <li class="nav-item"><a class="nav-link active" href="review_providers.php"><i class="bi bi-clipboard-check"></i> Review Providers</a></li>
            <li class="nav-item"><a class="nav-link" href="analytics.php"><i class="bi bi-bar-chart-line"></i> Analytics</a></li>
        </ul>
        <div class="sidebar-title mt-4">Account</div>
        <ul class="nav flex-column">
            <li class="nav-item"><a class="nav-link" href="../logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
        </ul>
    </nav>

    <div class="main-content">
        <h4 class="fw-bold mb-4" style="color:#1f4e79"><i class="bi bi-clipboard-check me-2"></i>Review Provider Registrations</h4>

        <?php echo $message; ?>

        <!-- Filter Buttons -->
        <div class="d-flex gap-2 flex-wrap mb-3">
            <button class="filter-btn" data-filter="all" onclick="filterProviders('all')">All (<?php echo count($providers); ?>)</button>
            <button class="filter-btn" data-filter="PENDING" onclick="filterProviders('PENDING')">
                Pending (<?php echo count(array_filter($providers, fn($p) => $p['status']==='PENDING')); ?>)
            </button>
            <button class="filter-btn" data-filter="APPROVED" onclick="filterProviders('APPROVED')">
                Approved (<?php echo count(array_filter($providers, fn($p) => $p['status']==='APPROVED')); ?>)
            </button>
            <button class="filter-btn" data-filter="REJECTED" onclick="filterProviders('REJECTED')">
                Rejected (<?php echo count(array_filter($providers, fn($p) => $p['status']==='REJECTED')); ?>)
            </button>
            <input type="text" id="searchInput" class="form-control form-control-sm ms-auto" style="max-width:220px" placeholder="&#x1F50D; Search providers...">
        </div>

        <div class="dash-card">
            <div class="p-0">
                <div class="table-responsive">
                    <table class="review-table w-100" id="providerTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Organisation</th>
                                <th>Email</th>
                                <th>Contact</th>
                                <th>Docs</th>
                                <th>Registered</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($providers as $i => $p): ?>
                            <tr data-status="<?php echo $p['status']; ?>">
                                <td><?php echo $i + 1; ?></td>
                                <td class="fw-semibold"><?php echo htmlspecialchars($p['orgName']); ?></td>
                                <td><?php echo htmlspecialchars($p['email']); ?></td>
                                <td><?php echo htmlspecialchars($p['contactNumber']); ?></td>
                                <td>
                                    <span class="badge bg-secondary rounded-pill"><?php echo $p['docCount']; ?></span>
                                </td>
                                <td><?php echo date('d M Y', strtotime($p['createdAt'])); ?></td>
                                <td><span class="badge-<?php echo strtolower($p['status']); ?>"><?php echo $p['status']; ?></span></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary"
                                        onclick="openReviewModal(
                                            <?php echo $p['providerID']; ?>,
                                            <?php echo json_encode($p['orgName']); ?>,
                                            <?php echo json_encode($p['email']); ?>,
                                            <?php echo json_encode($p['contactNumber']); ?>,
                                            <?php echo json_encode($p['orgProfile']); ?>,
                                            <?php echo json_encode($p['status']); ?>
                                        )">
                                        <i class="bi bi-eye me-1"></i>View
                                    </button>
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

<!-- Review Modal -->
<div class="modal fade" id="reviewModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-building me-2"></i>Provider Application Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small text-muted">ORGANISATION NAME</label>
                        <p class="fw-bold mb-0" id="modalProviderName"></p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small text-muted">EMAIL</label>
                        <p class="mb-0" id="modalProviderEmail"></p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small text-muted">CONTACT NUMBER</label>
                        <p class="mb-0" id="modalProviderContact"></p>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold small text-muted">ORGANISATION PROFILE</label>
                    <div class="p-3 bg-light rounded" id="modalProviderProfile" style="min-height:80px;font-size:0.92rem;"></div>
                </div>
            </div>
            <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <div class="d-flex gap-2">
                    <form id="reviewForm" method="POST">
                        <input type="hidden" name="providerID" id="modalProviderID">
                        <input type="hidden" name="action" id="actionField">
                        <button type="button" id="rejectBtn" class="btn-reject me-2"
                                onclick="confirmAction('REJECTED')">
                            <i class="bi bi-x-circle me-1"></i>Reject
                        </button>
                        <button type="button" id="approveBtn" class="btn-approve"
                                onclick="confirmAction('APPROVED')">
                            <i class="bi bi-check-circle me-1"></i>Approve
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Set initial filter from URL param
document.addEventListener('DOMContentLoaded', function() {
    const filter = '<?php echo htmlspecialchars($defaultFilter); ?>';
    filterProviders(filter === 'all' ? 'all' : filter.toUpperCase());
});
</script>

<?php require_once '../includes/footer.php'; ?>

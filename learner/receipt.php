<?php
// learner/receipt.php - UC4: Generate Official Enrolment Receipt
require_once '../includes/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'learner') {
    header('Location: login.php'); exit;
}

$pageTitle = 'Enrolment Receipt';
$basePath  = '../';
$learnerID = $_SESSION['user_id'];

// Support two modes:
// 1) Fresh after payment: data in $_SESSION['receipt']
// 2) Re-view by receipt number: ?receipt=EMS-XXXXXXXX from my_courses.php
$r = null;

if (isset($_SESSION['receipt'])) {
    $r = $_SESSION['receipt'];
    unset($_SESSION['receipt']); // consume after first load
} elseif (isset($_GET['receipt'])) {
    $receiptNo = trim($_GET['receipt']);
    $stmt = $pdo->prepare("
        SELECT e.receiptNo, e.enrolDate, e.paymentStatus,
               c.title AS courseTitle, c.price,
               tp.orgName,
               l.fullName AS learnerName, l.email AS learnerEmail, l.phone AS learnerPhone
        FROM enrolments e
        JOIN courses c  ON e.courseID  = c.courseID
        JOIN training_providers tp ON c.providerID = tp.providerID
        JOIN learners l ON e.learnerID = l.learnerID
        WHERE e.receiptNo = ? AND e.learnerID = ?
    ");
    $stmt->execute([$receiptNo, $learnerID]);
    $row = $stmt->fetch();
    if ($row) {
        $r = [
            'receiptNo'   => $row['receiptNo'],
            'courseTitle' => $row['courseTitle'],
            'orgName'     => $row['orgName'],
            'learnerName' => $row['learnerName'],
            'learnerEmail'=> $row['learnerEmail'],
            'learnerPhone'=> $row['learnerPhone'],
            'price'       => $row['price'],
            'payDate'     => date('d M Y H:i', strtotime($row['enrolDate'])),
            'cardLast4'   => '****',
        ];
    }
}

if (!$r) {
    header('Location: my_courses.php'); exit;
}

require_once '../includes/header.php';
?>

<div class="container py-5">
    <div class="receipt-container">
        <div class="receipt-header">
            <div style="font-size:2.5rem;margin-bottom:10px;"><i class="bi bi-check-circle-fill"></i></div>
            <h3>Enrolment Confirmed!</h3>
            <p class="mb-2 opacity-90">Your payment has been processed and your enrolment is confirmed.</p>
            <span class="receipt-number"><i class="bi bi-receipt me-2"></i>Receipt No: <?php echo htmlspecialchars($r['receiptNo']); ?></span>
        </div>

        <div class="receipt-body">
            <h6 class="fw-bold text-muted small text-uppercase mb-3 mt-1">Enrolment Details</h6>
            <div class="receipt-row">
                <span class="receipt-label">Course Title</span>
                <span class="receipt-value"><?php echo htmlspecialchars($r['courseTitle']); ?></span>
            </div>
            <div class="receipt-row">
                <span class="receipt-label">Training Provider</span>
                <span class="receipt-value"><?php echo htmlspecialchars($r['orgName']); ?></span>
            </div>

            <h6 class="fw-bold text-muted small text-uppercase mt-4 mb-3">Learner Information</h6>
            <div class="receipt-row">
                <span class="receipt-label">Full Name</span>
                <span class="receipt-value"><?php echo htmlspecialchars($r['learnerName']); ?></span>
            </div>
            <div class="receipt-row">
                <span class="receipt-label">Email</span>
                <span class="receipt-value"><?php echo htmlspecialchars($r['learnerEmail']); ?></span>
            </div>
            <div class="receipt-row">
                <span class="receipt-label">Phone</span>
                <span class="receipt-value"><?php echo htmlspecialchars($r['learnerPhone']); ?></span>
            </div>

            <h6 class="fw-bold text-muted small text-uppercase mt-4 mb-3">Payment Information</h6>
            <div class="receipt-row">
                <span class="receipt-label">Payment Date</span>
                <span class="receipt-value"><?php echo htmlspecialchars($r['payDate']); ?></span>
            </div>
            <div class="receipt-row">
                <span class="receipt-label">Card Used</span>
                <span class="receipt-value">**** **** **** <?php echo htmlspecialchars($r['cardLast4']); ?></span>
            </div>
            <div class="receipt-row">
                <span class="receipt-label">Payment Status</span>
                <span class="receipt-value"><span class="badge-approved">PAID</span></span>
            </div>
            <div class="receipt-total">
                <span>Total Amount Paid</span>
                <span>RM <?php echo number_format($r['price'], 2); ?></span>
            </div>
        </div>

        <div class="receipt-footer">
            <p class="mb-2"><i class="bi bi-info-circle me-1"></i>This is an official enrolment receipt from the EduSkill Marketplace System.</p>
            <p class="mb-0">Ministry of Human Resources Malaysia &nbsp;|&nbsp; EduSkill Marketplace &nbsp;|&nbsp; <?php echo date('Y'); ?></p>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="text-center mt-4 no-print d-flex gap-3 justify-content-center flex-wrap">
        <button onclick="printReceipt()" class="btn btn-primary">
            <i class="bi bi-printer me-2"></i>Print Receipt
        </button>
        <a href="my_courses.php" class="btn btn-outline-primary">
            <i class="bi bi-collection me-2"></i>My Courses
        </a>
        <a href="browse_courses.php" class="btn btn-outline-secondary">
            <i class="bi bi-search me-2"></i>Browse More Courses
        </a>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>

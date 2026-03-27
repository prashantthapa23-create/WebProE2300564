<?php
// learner/payment.php - UC4: Make Payment
require_once '../includes/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'learner') {
    header('Location: login.php'); exit;
}
if (!isset($_SESSION['pending_enrol'])) {
    header('Location: browse_courses.php'); exit;
}

$pageTitle = 'Payment';
$basePath  = '../';
$enrol     = $_SESSION['pending_enrol'];
$errors    = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cardName   = trim($_POST['cardName']   ?? '');
    $cardNumber = preg_replace('/\s/', '', $_POST['cardNumber'] ?? '');
    $cardExpiry = trim($_POST['cardExpiry'] ?? '');
    $cardCVV    = trim($_POST['cardCVV']    ?? '');

    // Server-side card validation
    if (strlen($cardName) < 3)
        $errors[] = 'Please enter the name on the card.';
    if (!preg_match('/^[0-9]{16}$/', $cardNumber))
        $errors[] = 'Card number must be exactly 16 digits.';
    if (!preg_match('/^(0[1-9]|1[0-2])\/[0-9]{2}$/', $cardExpiry))
        $errors[] = 'Expiry must be in MM/YY format.';
    else {
        [$expM, $expY] = explode('/', $cardExpiry);
        $expDate = mktime(0, 0, 0, (int)$expM + 1, 0, (int)('20' . $expY));
        if ($expDate < time()) $errors[] = 'This card has expired.';
    }
    if (!preg_match('/^[0-9]{3}$/', $cardCVV))
        $errors[] = 'CVV must be exactly 3 digits.';

    if (empty($errors)) {
        // Generate unique receipt number
        $receiptNo = 'EMS-' . strtoupper(substr(md5(uniqid()), 0, 8));

        // Insert enrolment record
        $stmt = $pdo->prepare("INSERT INTO enrolments (learnerID, courseID, paymentStatus, receiptNo) VALUES (?,?,?,?)");
        $stmt->execute([
            $enrol['learnerID'],
            $enrol['courseID'],
            'PAID',
            $receiptNo
        ]);
        $enrolmentID = $pdo->lastInsertId();

        // Store receipt info for the receipt page
        $_SESSION['receipt'] = array_merge($enrol, [
            'receiptNo'   => $receiptNo,
            'enrolmentID' => $enrolmentID,
            'payDate'     => date('d M Y H:i'),
            'cardLast4'   => substr($cardNumber, -4),
        ]);
        unset($_SESSION['pending_enrol']);

        header('Location: receipt.php'); exit;
    }
}

require_once '../includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <h2><i class="bi bi-credit-card me-2"></i>Secure Payment</h2>
        <p>Complete your enrolment for <?php echo htmlspecialchars($enrol['courseTitle']); ?></p>
    </div>
</div>

<div class="container pb-5">
    <div class="row g-4 justify-content-center">
        <div class="col-lg-6">
            <div class="payment-container">
                <h3><i class="bi bi-credit-card me-2"></i>Payment Details</h3>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0"><?php foreach ($errors as $e): ?><li><?php echo htmlspecialchars($e); ?></li><?php endforeach; ?></ul>
                    </div>
                <?php endif; ?>

                <!-- Order Summary -->
                <div class="payment-box mb-4">
                    <div class="payment-row">
                        <span class="receipt-label">Course</span>
                        <span class="receipt-value fw-bold" style="max-width:60%;text-align:right"><?php echo htmlspecialchars($enrol['courseTitle']); ?></span>
                    </div>
                    <div class="payment-row">
                        <span class="receipt-label">Provider</span>
                        <span class="receipt-value"><?php echo htmlspecialchars($enrol['orgName']); ?></span>
                    </div>
                    <div class="payment-row">
                        <span class="receipt-label">Learner</span>
                        <span class="receipt-value"><?php echo htmlspecialchars($enrol['learnerName']); ?></span>
                    </div>
                    <div class="total-row">
                        <span>Total Amount</span>
                        <span class="text-success">RM <?php echo number_format($enrol['price'], 2); ?></span>
                    </div>
                </div>

                <form id="paymentForm" method="POST" novalidate>
                    <div class="mb-3">
                        <label class="form-label">Cardholder Name *</label>
                        <input type="text" id="cardName" name="cardName" class="form-control"
                               placeholder="As printed on your card"
                               value="<?php echo htmlspecialchars($_POST['cardName'] ?? $enrol['learnerName']); ?>" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Card Number *</label>
                        <div class="card-input-group">
                            <input type="text" id="cardNumber" name="cardNumber" class="form-control"
                                   placeholder="1234 5678 9012 3456" maxlength="19" required>
                            <i class="bi bi-credit-card-2-front card-icon"></i>
                        </div>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="row g-3 mb-4">
                        <div class="col-7">
                            <label class="form-label">Expiry Date *</label>
                            <input type="text" id="cardExpiry" name="cardExpiry" class="form-control"
                                   placeholder="MM/YY" maxlength="5" required>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-5">
                            <label class="form-label">CVV *</label>
                            <input type="text" id="cardCVV" name="cardCVV" class="form-control"
                                   placeholder="123" maxlength="3" required>
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                    <div class="alert-custom mb-3 small">
                        <i class="bi bi-shield-lock me-2"></i>This is a <strong>mock payment</strong> for academic purposes. Do not enter real card details.
                        Use test: <strong>4242 4242 4242 4242 | 12/26 | 123</strong>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 btn-lg">
                        <i class="bi bi-lock-fill me-2"></i>Pay RM <?php echo number_format($enrol['price'], 2); ?>
                    </button>
                    <a href="browse_courses.php" class="btn btn-outline-secondary w-100 mt-2">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>

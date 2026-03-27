<?php
// learner/enrol.php - UC4: Enrol in Course
require_once '../includes/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

$pageTitle = 'Enrol in Course';
$basePath  = '../';

// Must be logged in as learner
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'learner') {
    $currentURL = urlencode('enrol.php?course=' . intval($_GET['course'] ?? 0));
    header('Location: login.php?redirect=' . $currentURL); exit;
}

$courseID  = intval($_GET['course'] ?? 0);
$learnerID = $_SESSION['user_id'];

if (!$courseID) { header('Location: browse_courses.php'); exit; }

// Fetch course details
$stmt = $pdo->prepare("
    SELECT c.*, tp.orgName FROM courses c
    JOIN training_providers tp ON c.providerID = tp.providerID
    WHERE c.courseID = ? AND tp.status = 'APPROVED'
");
$stmt->execute([$courseID]);
$course = $stmt->fetch();
if (!$course) { header('Location: browse_courses.php'); exit; }

// Check if already enrolled
$already = $pdo->prepare("SELECT enrolmentID FROM enrolments WHERE learnerID=? AND courseID=?");
$already->execute([$learnerID, $courseID]);
$alreadyEnrolled = $already->fetch();

// Fetch learner details to pre-fill form
$learner = $pdo->prepare("SELECT * FROM learners WHERE learnerID=?");
$learner->execute([$learnerID]);
$learner = $learner->fetch();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $learnerName  = trim($_POST['learnerName']  ?? '');
    $learnerEmail = trim($_POST['learnerEmail'] ?? '');
    $learnerPhone = trim($_POST['learnerPhone'] ?? '');

    // Server-side validation
    if (strlen($learnerName) < 3)
        $errors[] = 'Full name must be at least 3 characters.';
    if (!filter_var($learnerEmail, FILTER_VALIDATE_EMAIL))
        $errors[] = 'Please enter a valid email address.';
    if (!preg_match('/^[0-9]{10,12}$/', $learnerPhone))
        $errors[] = 'Phone must be 10-12 digits.';

    if (empty($errors)) {
        // Pass data to payment page via session
        $_SESSION['pending_enrol'] = [
            'courseID'    => $courseID,
            'learnerID'   => $learnerID,
            'learnerName' => $learnerName,
            'learnerEmail'=> $learnerEmail,
            'learnerPhone'=> $learnerPhone,
            'courseTitle' => $course['title'],
            'price'       => $course['price'],
            'orgName'     => $course['orgName'],
        ];
        header('Location: payment.php'); exit;
    }
}

require_once '../includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <h2><i class="bi bi-mortarboard me-2"></i>Course Enrolment</h2>
        <p>Complete your enrolment details below</p>
    </div>
</div>

<div class="container pb-5">
    <?php if ($alreadyEnrolled): ?>
        <div class="enrol-container text-center">
            <i class="bi bi-check-circle-fill text-success" style="font-size:3rem"></i>
            <h4 class="mt-3 fw-bold" style="color:#1f4e79">Already Enrolled!</h4>
            <p class="text-muted">You have already enrolled in <strong><?php echo htmlspecialchars($course['title']); ?></strong>.</p>
            <a href="my_courses.php" class="btn btn-primary me-2">My Courses</a>
            <a href="browse_courses.php" class="btn btn-outline-secondary">Browse More</a>
        </div>
    <?php else: ?>
    <div class="row g-4 justify-content-center">
        <div class="col-lg-7">
            <div class="enrol-container">
                <h3><i class="bi bi-person-badge me-2"></i>Your Details</h3>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0"><?php foreach ($errors as $e): ?><li><?php echo htmlspecialchars($e); ?></li><?php endforeach; ?></ul>
                    </div>
                <?php endif; ?>

                <!-- Course Summary -->
                <div class="course-summary-box mb-4">
                    <div class="course-summary-title"><?php echo htmlspecialchars($course['title']); ?></div>
                    <div class="text-muted small mt-1">
                        <i class="bi bi-building me-1"></i><?php echo htmlspecialchars($course['orgName']); ?>
                        &nbsp;|&nbsp;
                        <i class="bi bi-clock me-1"></i><?php echo htmlspecialchars($course['duration']); ?>
                    </div>
                    <div class="mt-2 fw-bold text-success fs-5">RM <?php echo number_format($course['price'], 2); ?></div>
                </div>

                <form id="enrolForm" method="POST" novalidate>
                    <div class="mb-3">
                        <label class="form-label" for="learnerName">Full Name *</label>
                        <input type="text" id="learnerName" name="learnerName" class="form-control"
                               value="<?php echo htmlspecialchars($_POST['learnerName'] ?? $learner['fullName']); ?>" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="learnerEmail">Email Address *</label>
                        <input type="email" id="learnerEmail" name="learnerEmail" class="form-control"
                               value="<?php echo htmlspecialchars($_POST['learnerEmail'] ?? $learner['email']); ?>" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label" for="learnerPhone">Phone Number *</label>
                        <input type="tel" id="learnerPhone" name="learnerPhone" class="form-control"
                               value="<?php echo htmlspecialchars($_POST['learnerPhone'] ?? $learner['phone']); ?>" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-arrow-right-circle me-2"></i>Proceed to Payment
                    </button>
                    <a href="browse_courses.php" class="btn btn-outline-secondary w-100 mt-2">
                        <i class="bi bi-arrow-left me-2"></i>Back to Courses
                    </a>
                </form>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>

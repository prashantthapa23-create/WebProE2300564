<?php
// learner/review.php - UC5: Rate and Review a Course
require_once '../includes/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'learner') {
    header('Location: login.php'); exit;
}

$pageTitle = 'Review Course';
$basePath  = '../';
$learnerID = $_SESSION['user_id'];
$courseID  = intval($_GET['course'] ?? 0);

if (!$courseID) { header('Location: my_courses.php'); exit; }

// Verify learner is enrolled in this course
$enrolled = $pdo->prepare("SELECT e.enrolmentID FROM enrolments e WHERE e.learnerID=? AND e.courseID=?");
$enrolled->execute([$learnerID, $courseID]);
if (!$enrolled->fetch()) { header('Location: my_courses.php'); exit; }

// Check already reviewed
$existing = $pdo->prepare("SELECT * FROM course_reviews WHERE learnerID=? AND courseID=?");
$existing->execute([$learnerID, $courseID]);
$existingReview = $existing->fetch();

// Fetch course
$stmt = $pdo->prepare("SELECT c.*, tp.orgName FROM courses c JOIN training_providers tp ON c.providerID=tp.providerID WHERE c.courseID=?");
$stmt->execute([$courseID]);
$course = $stmt->fetch();

// Fetch all reviews for this course
$allReviews = $pdo->prepare("
    SELECT r.*, l.fullName FROM course_reviews r
    JOIN learners l ON r.learnerID = l.learnerID
    WHERE r.courseID = ? ORDER BY r.reviewDate DESC
");
$allReviews->execute([$courseID]);
$allReviews = $allReviews->fetchAll();

$avgRating = count($allReviews) > 0 ? array_sum(array_column($allReviews, 'rating')) / count($allReviews) : 0;

$errors  = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$existingReview) {
    $rating   = intval($_POST['rating']   ?? 0);
    $feedback = trim($_POST['feedbackText'] ?? '');

    if ($rating < 1 || $rating > 5)
        $errors[] = 'Please select a star rating from 1 to 5.';
    if (strlen($feedback) < 10)
        $errors[] = 'Your feedback must be at least 10 characters.';

    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO course_reviews (learnerID, courseID, rating, feedback) VALUES (?,?,?,?)");
        $stmt->execute([$learnerID, $courseID, $rating, $feedback]);
        $success = 'Your review has been submitted successfully! Thank you for your feedback.';

        // Reload the page cleanly so the review shows in the list
        header('Location: review.php?course=' . $courseID . '&submitted=1'); exit;
    }
}

$submitted = isset($_GET['submitted']);

require_once '../includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <h2><i class="bi bi-star me-2"></i>Course Review</h2>
        <p><?php echo htmlspecialchars($course['title']); ?></p>
    </div>
</div>

<div class="container pb-5">
    <div class="row g-4">
        <!-- Review Form -->
        <div class="col-lg-5">
            <?php if ($submitted): ?>
                <div class="auth-card text-center">
                    <i class="bi bi-star-fill text-warning" style="font-size:3rem"></i>
                    <h5 class="mt-3 fw-bold" style="color:#1f4e79">Review Submitted!</h5>
                    <p class="text-muted">Thank you for your feedback. Your review helps other learners.</p>
                    <a href="my_courses.php" class="btn btn-primary">My Courses</a>
                </div>
            <?php elseif ($existingReview): ?>
                <div class="auth-card">
                    <h5 class="fw-bold mb-3" style="color:#1f4e79"><i class="bi bi-check-circle me-2 text-success"></i>Your Review</h5>
                    <div class="mb-2">
                        <span class="text-warning fs-4">
                            <?php for ($s = 1; $s <= 5; $s++) echo ($s <= $existingReview['rating']) ? '★' : '☆'; ?>
                        </span>
                        <span class="text-muted ms-2">(<?php echo $existingReview['rating']; ?>/5)</span>
                    </div>
                    <p class="mb-0"><?php echo nl2br(htmlspecialchars($existingReview['feedback'])); ?></p>
                    <p class="text-muted small mt-2"><?php echo date('d M Y', strtotime($existingReview['reviewDate'])); ?></p>
                    <a href="my_courses.php" class="btn btn-outline-primary mt-2">Back to My Courses</a>
                </div>
            <?php else: ?>
                <div class="auth-card">
                    <h5 class="fw-bold mb-3" style="color:#1f4e79"><i class="bi bi-pencil-square me-2"></i>Write a Review</h5>

                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0"><?php foreach ($errors as $e): ?><li><?php echo htmlspecialchars($e); ?></li><?php endforeach; ?></ul>
                        </div>
                    <?php endif; ?>

                    <div class="course-summary-box mb-3">
                        <div class="course-summary-title"><?php echo htmlspecialchars($course['title']); ?></div>
                        <div class="text-muted small"><i class="bi bi-building me-1"></i><?php echo htmlspecialchars($course['orgName']); ?></div>
                    </div>

                    <form id="reviewForm" method="POST" novalidate>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Your Rating *</label>
                            <div id="starRatingWrap">
                                <div class="star-rating">
                                    <?php for ($s = 5; $s >= 1; $s--): ?>
                                    <input type="radio" id="star<?php echo $s; ?>" name="rating" value="<?php echo $s; ?>">
                                    <label for="star<?php echo $s; ?>" title="<?php echo $s; ?> star<?php echo $s > 1 ? 's' : ''; ?>">★</label>
                                    <?php endfor; ?>
                                </div>
                                <div id="ratingLabel" class="mt-1 text-muted small">Click a star to rate</div>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold" for="feedbackText">Written Feedback *</label>
                            <textarea id="feedbackText" name="feedbackText" class="form-control" rows="5"
                                      placeholder="Share your experience — what did you learn? What could be improved? Min 10 characters."
                                      required><?php echo htmlspecialchars($_POST['feedbackText'] ?? ''); ?></textarea>
                            <div class="invalid-feedback"></div>
                            <div class="form-text">Minimum 10 characters</div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-send me-2"></i>Submit Review
                        </button>
                        <a href="my_courses.php" class="btn btn-outline-secondary w-100 mt-2">Cancel</a>
                    </form>
                </div>
            <?php endif; ?>
        </div>

        <!-- All Reviews -->
        <div class="col-lg-7">
            <h5 class="fw-bold mb-1" style="color:#1f4e79">
                <i class="bi bi-chat-left-text me-2"></i>All Reviews
            </h5>
            <?php if (count($allReviews) > 0): ?>
                <p class="text-muted small mb-3">
                    Average: <span class="text-warning fw-bold">
                        <?php for ($s = 1; $s <= 5; $s++) echo ($s <= round($avgRating)) ? '★' : '☆'; ?>
                    </span>
                    <strong><?php echo number_format($avgRating, 1); ?></strong>/5
                    (<?php echo count($allReviews); ?> review<?php echo count($allReviews) !== 1 ? 's' : ''; ?>)
                </p>
                <?php foreach ($allReviews as $rev): ?>
                <div class="review-card">
                    <div class="d-flex justify-content-between align-items-start">
                        <span class="reviewer-name"><?php echo htmlspecialchars($rev['fullName']); ?></span>
                        <span class="review-date"><?php echo date('d M Y', strtotime($rev['reviewDate'])); ?></span>
                    </div>
                    <div class="review-stars my-1">
                        <?php for ($s = 1; $s <= 5; $s++) echo ($s <= $rev['rating']) ? '★' : '☆'; ?>
                        <span class="text-muted small ms-1">(<?php echo $rev['rating']; ?>/5)</span>
                    </div>
                    <p class="mb-0 text-muted small"><?php echo nl2br(htmlspecialchars($rev['feedback'])); ?></p>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="text-center py-4 text-muted">
                    <i class="bi bi-star fs-2"></i>
                    <p class="mt-2">No reviews yet. Be the first to review this course!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>

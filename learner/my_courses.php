<?php
// learner/my_courses.php
require_once '../includes/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'learner') {
    header('Location: login.php'); exit;
}
$pageTitle = 'My Courses';
$basePath  = '../';
$learnerID = $_SESSION['user_id'];

$myCourses = $pdo->prepare("
    SELECT e.*, c.title, c.category, c.duration, c.price, tp.orgName,
           (SELECT reviewID FROM course_reviews WHERE learnerID=? AND courseID=c.courseID LIMIT 1) as reviewed
    FROM enrolments e
    JOIN courses c ON e.courseID = c.courseID
    JOIN training_providers tp ON c.providerID = tp.providerID
    WHERE e.learnerID = ?
    ORDER BY e.enrolDate DESC
");
$myCourses->execute([$learnerID, $learnerID]);
$myCourses = $myCourses->fetchAll();

require_once '../includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <h2><i class="bi bi-collection me-2"></i>My Courses</h2>
        <p>All courses you have enrolled in</p>
    </div>
</div>

<div class="container pb-5">
    <?php if (empty($myCourses)): ?>
        <div class="text-center py-5">
            <i class="bi bi-journal-x fs-1 text-muted"></i>
            <h5 class="mt-3 text-muted">No courses yet</h5>
            <p class="text-muted">You have not enrolled in any courses yet.</p>
            <a href="browse_courses.php" class="btn btn-primary">Browse Courses</a>
        </div>
    <?php else: ?>
    <div class="dash-card">
        <div class="dash-card-header">
            <span><i class="bi bi-mortarboard me-2"></i>Enrolled Courses (<?php echo count($myCourses); ?>)</span>
            <a href="browse_courses.php" class="btn btn-sm btn-light">Find More Courses</a>
        </div>
        <div class="p-0">
            <div class="table-responsive">
                <table class="my-courses-table w-100">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Course</th>
                            <th>Provider</th>
                            <th>Category</th>
                            <th>Enrolled On</th>
                            <th>Amount</th>
                            <th>Receipt</th>
                            <th>Review</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($myCourses as $i => $c): ?>
                        <tr>
                            <td><?php echo $i + 1; ?></td>
                            <td class="fw-semibold"><?php echo htmlspecialchars($c['title']); ?></td>
                            <td><?php echo htmlspecialchars($c['orgName']); ?></td>
                            <td><span class="badge-category"><?php echo htmlspecialchars($c['category']); ?></span></td>
                            <td><?php echo date('d M Y', strtotime($c['enrolDate'])); ?></td>
                            <td>RM <?php echo number_format($c['price'], 2); ?></td>
                            <td>
                                <a href="receipt.php?receipt=<?php echo urlencode($c['receiptNo']); ?>"
                                   class="badge bg-secondary small text-decoration-none" title="View Receipt">
                                    <i class="bi bi-receipt me-1"></i><?php echo htmlspecialchars($c['receiptNo']); ?>
                                </a>
                            </td>
                            <td>
                                <?php if ($c['reviewed']): ?>
                                    <span class="badge bg-success"><i class="bi bi-check me-1"></i>Reviewed</span>
                                <?php else: ?>
                                    <a href="review.php?course=<?php echo $c['courseID']; ?>"
                                       class="btn btn-sm btn-outline-warning">
                                        <i class="bi bi-star me-1"></i>Review
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>

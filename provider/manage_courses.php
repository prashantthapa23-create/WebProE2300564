<?php
// provider/manage_courses.php - UC3: Manage Courses
require_once '../includes/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'provider') {
    header('Location: login.php'); exit;
}
$pageTitle  = 'Manage Courses';
$basePath   = '../';
$providerID = $_SESSION['user_id'];
$message    = '';
$editCourse = null;

// Handle Add / Edit / Delete actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add' || $action === 'edit') {
        $title       = trim($_POST['title']       ?? '');
        $description = trim($_POST['description'] ?? '');
        $category    = trim($_POST['category']    ?? '');
        $price       = floatval($_POST['price']   ?? 0);
        $duration    = trim($_POST['duration']    ?? '');

        if (strlen($title) < 3) {
            $message = '<div class="alert alert-danger">Course title must be at least 3 characters.</div>';
        } else {
            if ($action === 'add') {
                $stmt = $pdo->prepare("INSERT INTO courses (providerID,title,description,category,price,duration) VALUES (?,?,?,?,?,?)");
                $stmt->execute([$providerID, $title, $description, $category, $price, $duration]);
                $message = '<div class="alert alert-success"><i class="bi bi-check-circle me-2"></i>Course added successfully!</div>';
            } elseif ($action === 'edit') {
                $courseID = intval($_POST['courseID']);
                $stmt = $pdo->prepare("UPDATE courses SET title=?,description=?,category=?,price=?,duration=? WHERE courseID=? AND providerID=?");
                $stmt->execute([$title, $description, $category, $price, $duration, $courseID, $providerID]);
                $message = '<div class="alert alert-success"><i class="bi bi-check-circle me-2"></i>Course updated successfully!</div>';
            }
        }
    }

    if ($action === 'delete') {
        $courseID = intval($_POST['courseID']);
        // Block delete if learners are enrolled
        $chk = $pdo->prepare("SELECT COUNT(*) FROM enrolments WHERE courseID=?");
        $chk->execute([$courseID]);
        if ($chk->fetchColumn() > 0) {
            $message = '<div class="alert alert-danger"><i class="bi bi-exclamation-triangle me-2"></i>Cannot delete this course — learners are already enrolled in it.</div>';
        } else {
            $stmt = $pdo->prepare("DELETE FROM courses WHERE courseID=? AND providerID=?");
            $stmt->execute([$courseID, $providerID]);
            $message = '<div class="alert alert-warning"><i class="bi bi-trash me-2"></i>Course deleted successfully.</div>';
        }
    }
}

// Load course for editing
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM courses WHERE courseID=? AND providerID=?");
    $stmt->execute([intval($_GET['edit']), $providerID]);
    $editCourse = $stmt->fetch();
}

// Fetch all courses
$courses = $pdo->prepare("SELECT c.*, (SELECT COUNT(*) FROM enrolments WHERE courseID=c.courseID) as enrolCount FROM courses c WHERE c.providerID=? ORDER BY c.createdAt DESC");
$courses->execute([$providerID]);
$courses = $courses->fetchAll();

require_once '../includes/header.php';
?>

<div class="dashboard-wrapper">
    <nav class="sidebar">
        <div class="sidebar-title">Main Menu</div>
        <ul class="nav flex-column">
            <li class="nav-item"><a class="nav-link" href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
            <li class="nav-item"><a class="nav-link active" href="manage_courses.php"><i class="bi bi-journal-text"></i> Manage Courses</a></li>
            <li class="nav-item"><a class="nav-link" href="reports.php"><i class="bi bi-file-earmark-bar-graph"></i> Reports</a></li>
        </ul>
        <div class="sidebar-title mt-4">Account</div>
        <ul class="nav flex-column">
            <li class="nav-item"><a class="nav-link" href="../logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
        </ul>
    </nav>

    <div class="main-content">
        <?php echo $message; ?>

        <!-- Add/Edit Form -->
        <div class="course-manage-card mb-4">
            <div class="course-manage-header">
                <span><i class="bi bi-<?php echo $editCourse ? 'pencil' : 'plus-circle'; ?> me-2"></i>
                    <?php echo $editCourse ? 'Edit Course' : 'Add New Course'; ?>
                </span>
                <?php if ($editCourse): ?>
                    <a href="manage_courses.php" class="btn btn-sm btn-light">Cancel Edit</a>
                <?php endif; ?>
            </div>
            <div class="p-4">
                <form method="POST">
                    <input type="hidden" name="action" value="<?php echo $editCourse ? 'edit' : 'add'; ?>">
                    <?php if ($editCourse): ?>
                        <input type="hidden" name="courseID" value="<?php echo $editCourse['courseID']; ?>">
                    <?php endif; ?>
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label">Course Title *</label>
                            <input type="text" name="title" class="form-control"
                                   value="<?php echo htmlspecialchars($editCourse['title'] ?? ''); ?>"
                                   placeholder="e.g. Full Stack Web Development Bootcamp" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Category</label>
                            <select name="category" class="form-select">
                                <?php foreach (['Web Development','Data Science','Cybersecurity','Cloud Computing','Mobile Development','UI/UX Design','Project Management','Digital Marketing','Other'] as $cat): ?>
                                    <option value="<?php echo $cat; ?>" <?php echo (($editCourse['category'] ?? '') === $cat) ? 'selected' : ''; ?>>
                                        <?php echo $cat; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="3"
                                      placeholder="Describe what learners will gain from this course..."><?php echo htmlspecialchars($editCourse['description'] ?? ''); ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Price (RM) *</label>
                            <div class="input-group">
                                <span class="input-group-text">RM</span>
                                <input type="number" name="price" class="form-control" step="0.01" min="0"
                                       value="<?php echo $editCourse['price'] ?? ''; ?>"
                                       placeholder="399.00" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Duration</label>
                            <input type="text" name="duration" class="form-control"
                                   value="<?php echo htmlspecialchars($editCourse['duration'] ?? ''); ?>"
                                   placeholder="e.g. 6 Weeks">
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-<?php echo $editCourse ? 'save' : 'plus-circle'; ?> me-2"></i>
                                <?php echo $editCourse ? 'Update Course' : 'Add Course'; ?>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Courses List -->
        <div class="course-manage-card">
            <div class="course-manage-header">
                <span><i class="bi bi-list-ul me-2"></i>My Courses (<?php echo count($courses); ?>)</span>
            </div>
            <div class="p-0">
                <?php if (empty($courses)): ?>
                    <p class="text-muted p-4 mb-0">No courses yet. Add your first course above.</p>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="review-table w-100">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Course Title</th>
                                <th>Category</th>
                                <th>Price (RM)</th>
                                <th>Duration</th>
                                <th>Enrolments</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($courses as $i => $course): ?>
                            <tr>
                                <td><?php echo $i + 1; ?></td>
                                <td class="fw-semibold"><?php echo htmlspecialchars($course['title']); ?></td>
                                <td><span class="badge-category"><?php echo htmlspecialchars($course['category']); ?></span></td>
                                <td>RM <?php echo number_format($course['price'], 2); ?></td>
                                <td><?php echo htmlspecialchars($course['duration']); ?></td>
                                <td><span class="badge bg-primary rounded-pill"><?php echo $course['enrolCount']; ?></span></td>
                                <td>
                                    <a href="?edit=<?php echo $course['courseID']; ?>" class="btn btn-sm btn-outline-primary me-1">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" class="d-inline"
                                          onsubmit="return confirm('Delete this course? This cannot be undone.')">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="courseID" value="<?php echo $course['courseID']; ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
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

<?php require_once '../includes/footer.php'; ?>

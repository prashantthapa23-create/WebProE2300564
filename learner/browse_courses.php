<?php
// learner/browse_courses.php - UC4: Browse & Enrol in Courses
require_once '../includes/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();
$pageTitle = 'Browse Courses';
$basePath  = '../';

$categoryFilter = trim($_GET['category'] ?? '');
$searchQ        = trim($_GET['q'] ?? '');

$sql    = "SELECT c.*, tp.orgName,
           (SELECT COALESCE(AVG(rating),0) FROM course_reviews WHERE courseID=c.courseID) as avgRating,
           (SELECT COUNT(*) FROM course_reviews WHERE courseID=c.courseID) as reviewCount
           FROM courses c
           JOIN training_providers tp ON c.providerID = tp.providerID
           WHERE tp.status = 'APPROVED'";
$params = [];

if ($categoryFilter) { $sql .= " AND c.category = ?"; $params[] = $categoryFilter; }
if ($searchQ)        { $sql .= " AND (c.title LIKE ? OR c.description LIKE ?)"; $params[] = "%$searchQ%"; $params[] = "%$searchQ%"; }
$sql .= " ORDER BY c.createdAt DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$courses = $stmt->fetchAll();

$categories = $pdo->query("SELECT DISTINCT category FROM courses WHERE category != '' ORDER BY category")->fetchAll(PDO::FETCH_COLUMN);

require_once '../includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <h2><i class="bi bi-search me-2"></i>Browse Courses</h2>
        <p>Discover short courses and certification programmes from certified providers</p>
    </div>
</div>

<div class="container pb-5">
    <!-- Search & Filter -->
    <div class="search-filter-bar">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-6">
                <label class="form-label fw-semibold small">Search Courses</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" id="courseSearch" name="q" class="form-control"
                           placeholder="Search by course title or keyword..."
                           value="<?php echo htmlspecialchars($searchQ); ?>">
                </div>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small">Category</label>
                <select name="category" class="form-select">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo htmlspecialchars($cat); ?>"
                            <?php echo $cat === $categoryFilter ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-funnel me-1"></i>Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Results Count -->
    <p class="text-muted mb-3 small">
        Showing <strong><?php echo count($courses); ?></strong> course(s)
        <?php if ($searchQ): ?> for "<strong><?php echo htmlspecialchars($searchQ); ?></strong>"<?php endif; ?>
        <?php if ($categoryFilter): ?> in <strong><?php echo htmlspecialchars($categoryFilter); ?></strong><?php endif; ?>
    </p>

    <!-- Course Grid -->
    <?php if (empty($courses)): ?>
        <div class="text-center py-5">
            <i class="bi bi-journal-x fs-1 text-muted"></i>
            <h5 class="mt-3 text-muted">No courses found</h5>
            <p class="text-muted">Try a different search term or category.</p>
            <a href="browse_courses.php" class="btn btn-outline-primary">Clear Filters</a>
        </div>
    <?php else: ?>
    <div class="row g-4">
        <?php foreach ($courses as $course): ?>
        <div class="col-md-6 col-lg-4 course-card-wrapper">
            <div class="course-card">
                <div class="course-img-placeholder">
                    <?php
                    $icons = ['Web Development'=>'bi-code-slash','Data Science'=>'bi-graph-up','Cybersecurity'=>'bi-shield-lock','Cloud Computing'=>'bi-cloud','Mobile Development'=>'bi-phone','UI/UX Design'=>'bi-palette','Project Management'=>'bi-kanban','Digital Marketing'=>'bi-megaphone'];
                    $icon = $icons[$course['category']] ?? 'bi-journal-code';
                    ?>
                    <i class="bi <?php echo $icon; ?>"></i>
                </div>
                <div class="card-body d-flex flex-column">
                    <span class="badge-category mb-2 d-inline-block"><?php echo htmlspecialchars($course['category']); ?></span>
                    <h5 class="card-title"><?php echo htmlspecialchars($course['title']); ?></h5>
                    <p class="text-muted small mb-2">
                        <i class="bi bi-building me-1"></i><?php echo htmlspecialchars($course['orgName']); ?>
                    </p>
                    <p class="text-muted small mb-2">
                        <i class="bi bi-clock me-1"></i><?php echo htmlspecialchars($course['duration']); ?>
                    </p>
                    <?php if ($course['reviewCount'] > 0): ?>
                    <p class="small mb-2">
                        <span class="text-warning">
                            <?php for ($s = 1; $s <= 5; $s++) echo ($s <= round($course['avgRating'])) ? '★' : '☆'; ?>
                        </span>
                        <span class="text-muted">(<?php echo $course['reviewCount']; ?> review<?php echo $course['reviewCount'] > 1 ? 's' : ''; ?>)</span>
                    </p>
                    <?php endif; ?>
                    <p class="text-muted small mb-3" style="flex:1">
                        <?php echo htmlspecialchars(substr($course['description'], 0, 90)); ?>...
                    </p>
                    <div class="d-flex justify-content-between align-items-center mt-auto">
                        <span class="course-price">RM <?php echo number_format($course['price'], 2); ?></span>
                        <a href="enrol.php?course=<?php echo $course['courseID']; ?>" class="btn btn-sm btn-primary">
                            <i class="bi bi-mortarboard me-1"></i>Enrol Now
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>

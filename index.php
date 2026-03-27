<?php
// index.php - EduSkill Marketplace System Homepage
require_once 'includes/db.php';
$pageTitle = 'Home';
$basePath  = '';

// Fetch some stats for the homepage
$totalCourses   = $pdo->query("SELECT COUNT(*) FROM courses")->fetchColumn();
$totalProviders = $pdo->query("SELECT COUNT(*) FROM training_providers WHERE status='APPROVED'")->fetchColumn();
$totalLearners  = $pdo->query("SELECT COUNT(*) FROM learners")->fetchColumn();

// Fetch latest 3 courses
$courses = $pdo->query("
    SELECT c.*, tp.orgName 
    FROM courses c 
    JOIN training_providers tp ON c.providerID = tp.providerID 
    WHERE tp.status = 'APPROVED'
    ORDER BY c.createdAt DESC LIMIT 3
")->fetchAll();

require_once 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h1><i class="bi bi-mortarboard me-3"></i>EduSkill Marketplace</h1>
                <p class="lead">Connecting learners with certified training providers across Malaysia. Upskill, reskill, and grow your career.</p>
                <div class="d-flex gap-3 justify-content-center flex-wrap">
                    <a href="learner/browse_courses.php" class="btn-hero-primary">
                        <i class="bi bi-search me-2"></i>Browse Courses
                    </a>
                    <a href="provider/register.php" class="btn-hero-outline">
                        <i class="bi bi-building-add me-2"></i>Register as Provider
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Bar -->
<div class="bg-white py-3 shadow-sm">
    <div class="container">
        <div class="row text-center g-2">
            <div class="col-4">
                <div class="fw-bold text-primary fs-4"><?php echo $totalCourses; ?>+</div>
                <div class="text-muted small">Courses Available</div>
            </div>
            <div class="col-4">
                <div class="fw-bold text-success fs-4"><?php echo $totalProviders; ?>+</div>
                <div class="text-muted small">Certified Providers</div>
            </div>
            <div class="col-4">
                <div class="fw-bold text-warning fs-4"><?php echo $totalLearners; ?>+</div>
                <div class="text-muted small">Active Learners</div>
            </div>
        </div>
    </div>
</div>

<!-- Features Section -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center fw-bold mb-2" style="color:#1f4e79">How It Works</h2>
        <p class="text-center text-muted mb-5">A simple 3-step process to start learning</p>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="bi bi-search"></i></div>
                    <h5 class="fw-bold" style="color:#1f4e79">1. Browse Courses</h5>
                    <p class="text-muted small">Explore hundreds of short courses, workshops and certification programmes across various industries.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="bi bi-credit-card"></i></div>
                    <h5 class="fw-bold" style="color:#1f4e79">2. Enrol & Pay</h5>
                    <p class="text-muted small">Create your learner account, select your course, and complete payment securely. Receive an official receipt instantly.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="bi bi-star"></i></div>
                    <h5 class="fw-bold" style="color:#1f4e79">3. Learn & Review</h5>
                    <p class="text-muted small">Complete your course and share your experience with a star rating and written review to help future learners.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Courses -->
<?php if (!empty($courses)): ?>
<section class="py-5 bg-light">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1" style="color:#1f4e79">Featured Courses</h2>
                <p class="text-muted mb-0">Newly added courses from certified providers</p>
            </div>
            <a href="learner/browse_courses.php" class="btn btn-outline-primary">View All <i class="bi bi-arrow-right ms-1"></i></a>
        </div>
        <div class="row g-4">
            <?php foreach ($courses as $course): ?>
            <div class="col-md-4">
                <div class="course-card">
                    <div class="course-img-placeholder">
                        <i class="bi bi-journal-code"></i>
                    </div>
                    <div class="card-body">
                        <span class="badge-category mb-2 d-inline-block"><?php echo htmlspecialchars($course['category']); ?></span>
                        <h5 class="card-title"><?php echo htmlspecialchars($course['title']); ?></h5>
                        <p class="text-muted small mb-2">
                            <i class="bi bi-building me-1"></i><?php echo htmlspecialchars($course['orgName']); ?>
                        </p>
                        <p class="text-muted small mb-3">
                            <i class="bi bi-clock me-1"></i><?php echo htmlspecialchars($course['duration']); ?>
                        </p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="course-price">RM <?php echo number_format($course['price'], 2); ?></span>
                            <a href="learner/browse_courses.php" class="btn btn-sm btn-primary">Enrol Now</a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- CTA for Providers -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-md-8">
                <h3 class="fw-bold" style="color:#1f4e79">Are you a Training Provider?</h3>
                <p class="text-muted">Register your organisation on the EduSkill Marketplace, list your courses, and reach thousands of learners across Malaysia. All registrations are reviewed and approved by the Ministry of Human Resources.</p>
            </div>
            <div class="col-md-4 text-md-end">
                <a href="provider/register.php" class="btn btn-primary btn-lg">
                    <i class="bi bi-building-add me-2"></i>Register Now
                </a>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>

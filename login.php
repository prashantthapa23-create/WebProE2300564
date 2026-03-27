<?php
// login.php - Root-level redirect to role-based login pages
if (session_status() === PHP_SESSION_NONE) session_start();

// If already logged in, redirect to appropriate dashboard
if (isset($_SESSION['user_type'])) {
    switch ($_SESSION['user_type']) {
        case 'officer':  header('Location: officer/dashboard.php');  exit;
        case 'provider': header('Location: provider/dashboard.php'); exit;
        case 'learner':  header('Location: learner/browse_courses.php'); exit;
    }
}

$pageTitle = 'Login';
$basePath  = '';
require_once 'includes/db.php';
require_once 'includes/header.php';
?>
<div class="container py-5">
    <div class="auth-card" style="max-width:480px">
        <h3 class="auth-title"><i class="bi bi-box-arrow-in-right me-2"></i>Sign In</h3>
        <p class="auth-subtitle">Choose your account type to continue</p>
        <hr class="auth-divider">
        <div class="d-grid gap-3">
            <a href="officer/login.php" class="btn btn-outline-primary text-start d-flex align-items-center gap-3 p-3">
                <i class="bi bi-shield-check fs-4"></i>
                <div>
                    <div class="fw-bold">Ministry Officer</div>
                    <div class="small text-muted">Ministry of Human Resources</div>
                </div>
            </a>
            <a href="provider/login.php" class="btn btn-outline-primary text-start d-flex align-items-center gap-3 p-3">
                <i class="bi bi-building fs-4"></i>
                <div>
                    <div class="fw-bold">Training Provider</div>
                    <div class="small text-muted">Manage your courses and reports</div>
                </div>
            </a>
            <a href="learner/login.php" class="btn btn-outline-primary text-start d-flex align-items-center gap-3 p-3">
                <i class="bi bi-person fs-4"></i>
                <div>
                    <div class="fw-bold">Learner</div>
                    <div class="small text-muted">Browse and enrol in courses</div>
                </div>
            </a>
        </div>
        <p class="text-center text-muted mt-4 small">
            New here? <a href="provider/register.php">Register as a Provider</a> or <a href="learner/register.php">Learner</a>
        </p>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>

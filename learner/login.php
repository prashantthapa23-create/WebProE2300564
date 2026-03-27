<?php
// learner/login.php
// Author: Sukriya Khatri
require_once '../includes/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();
$pageTitle = 'Learner Login';
$basePath  = '../';
$error     = '';

if (isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'learner') {
    header('Location: browse_courses.php'); exit;
}

// Pre-fill email from remember-me cookie
$rememberedEmail = $_COOKIE['learner_email'] ?? '';
$redirect = $_GET['redirect'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email      = trim($_POST['email']    ?? '');
    $password   = $_POST['password'] ?? '';
    $rememberMe = isset($_POST['rememberMe']);
    $stmt       = $pdo->prepare("SELECT * FROM learners WHERE email=?");
    $stmt->execute([$email]);
    $learner    = $stmt->fetch();

    if ($learner && password_verify($password, $learner['password'])) {
        $_SESSION['user_type'] = 'learner';
        $_SESSION['user_id']   = $learner['learnerID'];
        $_SESSION['user_name'] = $learner['fullName'];

        // Set or clear remember-me cookie (30 days)
        if ($rememberMe) {
            setcookie('learner_email', $email, time() + (30 * 24 * 60 * 60), '/', '', false, true);
        } else {
            setcookie('learner_email', '', time() - 3600, '/');
        }

        $redir = $_POST['redirect'] ?? '';
        header('Location: ' . ($redir ? urldecode($redir) : 'browse_courses.php'));
        exit;
    } else {
        $error = 'Invalid email or password. Please try again.';
    }
}

require_once '../includes/header.php';
?>
<div class="container py-5">
    <div class="auth-card">
        <h3 class="auth-title"><i class="bi bi-person me-2"></i>Learner Login</h3>
        <p class="auth-subtitle">Access your courses and enrolments</p>
        <hr class="auth-divider">

        <?php if ($error): ?>
            <div class="alert alert-danger"><i class="bi bi-exclamation-triangle me-2"></i><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if ($redirect): ?>
            <div class="alert-custom mb-3 small">
                <i class="bi bi-info-circle me-2"></i>Please log in to enrol in this course.
            </div>
        <?php endif; ?>

        <form id="loginForm" method="POST" novalidate>
            <input type="hidden" name="redirect" value="<?php echo htmlspecialchars($redirect); ?>">
            <div class="mb-3">
                <label class="form-label" for="email">Email Address</label>
                <input type="email" id="email" name="email" class="form-control"
                       placeholder="yourname@email.com"
                       value="<?php echo htmlspecialchars($_POST['email'] ?? $rememberedEmail); ?>" required>
                <div class="invalid-feedback"></div>
            </div>
            <div class="mb-3">
                <label class="form-label" for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control"
                       placeholder="Enter your password" required>
                <div class="invalid-feedback"></div>
            </div>
            <div class="mb-4 form-check">
                <input type="checkbox" class="form-check-input" id="rememberMe" name="rememberMe"
                       <?php echo $rememberedEmail ? 'checked' : ''; ?>>
                <label class="form-check-label small" for="rememberMe">Remember my email for 30 days</label>
            </div>
            <button type="submit" class="btn btn-primary w-100">
                <i class="bi bi-box-arrow-in-right me-2"></i>Login
            </button>
        </form>

        <p class="text-center text-muted mt-3 small">
            New here? <a href="register.php">Create a free account</a>
        </p>
        <div class="alert-custom mt-3 small">
            <i class="bi bi-info-circle me-2"></i>
            <strong>Test account:</strong> ahmad@learner.com &nbsp;|&nbsp; password: <code>password</code>
        </div>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>

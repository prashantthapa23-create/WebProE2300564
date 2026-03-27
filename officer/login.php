<?php
// officer/login.php
// Author: Sayam Man Shrestha (E2400010)
require_once '../includes/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();
$pageTitle = 'Officer Login';
$basePath  = '../';
$error     = '';

if (isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'officer') {
    header('Location: dashboard.php'); exit;
}

// Pre-fill email from remember-me cookie
$rememberedEmail = $_COOKIE['officer_email'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email      = trim($_POST['email']    ?? '');
    $password   = $_POST['password'] ?? '';
    $rememberMe = isset($_POST['rememberMe']);
    $stmt       = $pdo->prepare("SELECT * FROM ministry_officers WHERE email=?");
    $stmt->execute([$email]);
    $officer    = $stmt->fetch();

    if ($officer && password_verify($password, $officer['password'])) {
        $_SESSION['user_type'] = 'officer';
        $_SESSION['user_id']   = $officer['officerID'];
        $_SESSION['user_name'] = $officer['fullName'];

        // Set or clear remember-me cookie (30 days)
        if ($rememberMe) {
            setcookie('officer_email', $email, time() + (30 * 24 * 60 * 60), '/', '', false, true);
        } else {
            setcookie('officer_email', '', time() - 3600, '/');
        }

        header('Location: dashboard.php'); exit;
    } else {
        $error = 'Invalid email or password.';
    }
}

require_once '../includes/header.php';
?>
<div class="container py-5">
    <div class="auth-card">
        <h3 class="auth-title"><i class="bi bi-shield-check me-2"></i>Ministry Officer Login</h3>
        <p class="auth-subtitle">Ministry of Human Resources – EMS Administration</p>
        <hr class="auth-divider">

        <?php if ($error): ?>
            <div class="alert alert-danger"><i class="bi bi-exclamation-triangle me-2"></i><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form id="loginForm" method="POST" novalidate>
            <div class="mb-3">
                <label class="form-label" for="email">Email Address</label>
                <input type="email" id="email" name="email" class="form-control"
                       placeholder="officer@ems.gov.my"
                       value="<?php echo htmlspecialchars($_POST['email'] ?? $rememberedEmail); ?>" required>
                <div class="invalid-feedback"></div>
            </div>
            <div class="mb-3">
                <label class="form-label" for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control"
                       placeholder="Enter password" required>
                <div class="invalid-feedback"></div>
            </div>
            <div class="mb-4 form-check">
                <input type="checkbox" class="form-check-input" id="rememberMe" name="rememberMe"
                       <?php echo $rememberedEmail ? 'checked' : ''; ?>>
                <label class="form-check-label small" for="rememberMe">Remember my email for 30 days</label>
            </div>
            <button type="submit" class="btn btn-primary w-100">
                <i class="bi bi-shield-lock me-2"></i>Login
            </button>
        </form>

        <div class="alert-custom mt-3 small">
            <i class="bi bi-info-circle me-2"></i>
            <strong>Test account:</strong> officer@ems.gov.my &nbsp;|&nbsp; password: <code>password</code>
        </div>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>

<?php
// provider/login.php
// Author: Prashant Thapa (e2300564)
require_once '../includes/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();
$pageTitle = 'Provider Login';
$basePath  = '../';
$error     = '';

if (isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'provider') {
    header('Location: dashboard.php'); exit;
}

// Pre-fill email from remember-me cookie
$rememberedEmail = $_COOKIE['provider_email'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email      = trim($_POST['email']    ?? '');
    $password   = $_POST['password'] ?? '';
    $rememberMe = isset($_POST['rememberMe']);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || empty($password)) {
        $error = 'Please enter a valid email and password.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM training_providers WHERE email = ?");
        $stmt->execute([$email]);
        $provider = $stmt->fetch();

        if ($provider && password_verify($password, $provider['password'])) {
            if ($provider['status'] === 'PENDING') {
                $error = 'Your registration is still pending Ministry approval. Please wait for approval before logging in.';
            } elseif ($provider['status'] === 'REJECTED') {
                $error = 'Your registration has been rejected. Please contact the Ministry of Human Resources for assistance.';
            } else {
                $_SESSION['user_type'] = 'provider';
                $_SESSION['user_id']   = $provider['providerID'];
                $_SESSION['user_name'] = $provider['orgName'];

                // Set or clear remember-me cookie (30 days)
                if ($rememberMe) {
                    setcookie('provider_email', $email, time() + (30 * 24 * 60 * 60), '/', '', false, true);
                } else {
                    setcookie('provider_email', '', time() - 3600, '/');
                }

                header('Location: dashboard.php'); exit;
            }
        } else {
            $error = 'Invalid email or password. Please try again.';
        }
    }
}

require_once '../includes/header.php';
?>
<div class="container py-5">
    <div class="auth-card">
        <h3 class="auth-title"><i class="bi bi-building me-2"></i>Provider Login</h3>
        <p class="auth-subtitle">Access your training provider dashboard</p>
        <hr class="auth-divider">

        <?php if ($error): ?>
            <div class="alert alert-danger"><i class="bi bi-exclamation-triangle me-2"></i><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form id="loginForm" method="POST" novalidate>
            <div class="mb-3">
                <label class="form-label" for="email">Email Address</label>
                <input type="email" id="email" name="email" class="form-control"
                       placeholder="admin@yourcompany.com"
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
            Not yet registered? <a href="register.php">Register your organisation</a>
        </p>
        <div class="alert-custom mt-3 small">
            <i class="bi bi-info-circle me-2"></i>
            <strong>Test account:</strong> provider@techskills.com &nbsp;|&nbsp; password: <code>password</code>
        </div>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>

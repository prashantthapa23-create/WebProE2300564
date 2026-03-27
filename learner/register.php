<?php
// learner/register.php
require_once '../includes/db.php';
$pageTitle = 'Learner Registration';
$basePath  = '../';
$errors    = [];
$success   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['fullName'] ?? '');
    $email    = trim($_POST['email']    ?? '');
    $phone    = trim($_POST['phone']    ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirmPassword'] ?? '';

    if (strlen($fullName) < 3)  $errors[] = 'Full name must be at least 3 characters.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';
    if (!preg_match('/^[0-9]{10,12}$/', $phone))    $errors[] = 'Phone must be 10-12 digits.';
    if (!preg_match('/^(?=.*[A-Za-z])(?=.*\d).{8,}$/', $password)) $errors[] = 'Password must be 8+ characters with letters and numbers.';
    if ($password !== $confirm) $errors[] = 'Passwords do not match.';

    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT learnerID FROM learners WHERE email=?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) $errors[] = 'An account with this email already exists.';
    }

    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO learners (fullName, email, phone, password) VALUES (?,?,?,?)");
        $stmt->execute([$fullName, $email, $phone, $hash]);
        $success = true;
    }
}

require_once '../includes/header.php';
?>
<div class="page-header">
    <div class="container">
        <h2><i class="bi bi-person-plus me-2"></i>Learner Registration</h2>
        <p>Create your free account to browse and enrol in courses</p>
    </div>
</div>
<div class="container pb-5">
    <div class="auth-card">
        <?php if ($success): ?>
            <div class="alert alert-success">
                <i class="bi bi-check-circle-fill me-2"></i>
                <strong>Account created!</strong> You can now log in and start browsing courses.
            </div>
            <a href="login.php" class="btn btn-primary w-100"><i class="bi bi-box-arrow-in-right me-2"></i>Login Now</a>
        <?php else: ?>
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <strong>Please fix the following:</strong>
                    <ul class="mb-0 mt-2"><?php foreach ($errors as $e): ?><li><?php echo htmlspecialchars($e); ?></li><?php endforeach; ?></ul>
                </div>
            <?php endif; ?>

            <h3 class="auth-title"><i class="bi bi-person me-2"></i>Create Your Account</h3>
            <p class="auth-subtitle">Free registration — start learning today</p>
            <hr class="auth-divider">

            <form id="learnerRegForm" method="POST" novalidate>
                <div class="mb-3">
                    <label class="form-label" for="fullName">Full Name *</label>
                    <input type="text" id="fullName" name="fullName" class="form-control"
                           placeholder="Ahmad Rizal bin Abdullah"
                           value="<?php echo htmlspecialchars($_POST['fullName'] ?? ''); ?>" required>
                    <div class="invalid-feedback"></div>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="email">Email Address *</label>
                    <input type="email" id="email" name="email" class="form-control"
                           placeholder="yourname@email.com"
                           value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                    <div class="invalid-feedback"></div>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="phone">Phone Number *</label>
                    <input type="tel" id="phone" name="phone" class="form-control"
                           placeholder="0112345678"
                           value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>" required>
                    <div class="invalid-feedback"></div>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="password">Password *</label>
                    <input type="password" id="password" name="password" class="form-control"
                           placeholder="Min 8 characters with letters and numbers" required>
                    <div class="invalid-feedback"></div>
                </div>
                <div class="mb-4">
                    <label class="form-label" for="confirmPassword">Confirm Password *</label>
                    <input type="password" id="confirmPassword" name="confirmPassword" class="form-control"
                           placeholder="Re-enter your password" required>
                    <div class="invalid-feedback"></div>
                </div>
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-person-plus me-2"></i>Create Account
                </button>
                <p class="text-center text-muted mt-3 small">
                    Already have an account? <a href="login.php">Login here</a>
                </p>
            </form>
        <?php endif; ?>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>

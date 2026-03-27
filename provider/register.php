<?php
// provider/register.php - UC1: Register Training Provider Account
// Author: Prashant Thapa (e2300564)
require_once '../includes/db.php';
$pageTitle = 'Provider Registration';
$basePath  = '../';
$errors    = [];
$success   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $orgName  = trim($_POST['orgName']  ?? '');
    $email    = trim($_POST['email']    ?? '');
    $contact  = trim($_POST['contact']  ?? '');
    $profile  = trim($_POST['orgProfile'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirmPassword'] ?? '';

    // Server-side validation
    if (strlen($orgName) < 3)
        $errors[] = 'Organisation name must be at least 3 characters.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL))
        $errors[] = 'Please enter a valid email address.';
    if (!preg_match('/^[0-9]{10,12}$/', $contact))
        $errors[] = 'Contact number must be 10-12 digits.';
    if (strlen($profile) < 20)
        $errors[] = 'Organisation profile must be at least 20 characters.';
    if (!preg_match('/^(?=.*[A-Za-z])(?=.*\d).{8,}$/', $password))
        $errors[] = 'Password must be at least 8 characters with letters and numbers.';
    if ($password !== $confirm)
        $errors[] = 'Passwords do not match.';

    // Check for duplicate email
    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT providerID FROM training_providers WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) $errors[] = 'An account with this email already exists.';
    }

    // Process if no errors
    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO training_providers (orgName, email, contactNumber, orgProfile, password) VALUES (?,?,?,?,?)");
        $stmt->execute([$orgName, $email, $contact, $profile, $hash]);
        $newProviderID = $pdo->lastInsertId();

        // Handle file uploads
        if (!empty($_FILES['docUpload']['name'][0])) {
            $uploadDir = '../assets/uploads/documents/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

            foreach ($_FILES['docUpload']['tmp_name'] as $key => $tmpName) {
                if ($_FILES['docUpload']['error'][$key] === UPLOAD_ERR_OK) {
                    $fileName = basename($_FILES['docUpload']['name'][$key]);
                    $safeFile = $newProviderID . '_' . time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $fileName);
                    $destPath = $uploadDir . $safeFile;
                    move_uploaded_file($tmpName, $destPath);

                    $stmt2 = $pdo->prepare("INSERT INTO provider_documents (providerID, fileName, filePath) VALUES (?,?,?)");
                    $stmt2->execute([$newProviderID, $fileName, 'assets/uploads/documents/' . $safeFile]);
                }
            }
        }

        $success = 'Registration submitted successfully! Your account is pending approval by a Ministry Officer. You will be notified once reviewed.';
    }
}

require_once '../includes/header.php';
?>

<div class="page-header no-print">
    <div class="container">
        <h2><i class="bi bi-building-add me-2"></i>Training Provider Registration</h2>
        <p>Register your organisation to list and sell courses on the EduSkill Marketplace</p>
    </div>
</div>

<div class="container pb-5">
    <div class="auth-card" style="max-width:640px">
        <?php if ($success): ?>
            <div class="alert alert-success d-flex align-items-start gap-3">
                <i class="bi bi-check-circle-fill fs-4 mt-1"></i>
                <div>
                    <strong>Registration Submitted!</strong><br>
                    <?php echo htmlspecialchars($success); ?>
                </div>
            </div>
            <div class="text-center mt-3">
                <a href="../index.php" class="btn btn-outline-primary">
                    <i class="bi bi-house me-2"></i>Back to Home
                </a>
            </div>
        <?php else: ?>
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle me-2"></i><strong>Please fix the following:</strong>
                    <ul class="mb-0 mt-2">
                        <?php foreach ($errors as $err): ?>
                            <li><?php echo htmlspecialchars($err); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <h3 class="auth-title"><i class="bi bi-building me-2"></i>Organisation Details</h3>
            <p class="auth-subtitle">All fields are required. Registration is subject to Ministry approval.</p>
            <hr class="auth-divider">

            <form id="registrationForm" method="POST" enctype="multipart/form-data" novalidate>
                <div class="mb-3">
                    <label class="form-label" for="orgName">Organisation Name *</label>
                    <input type="text" id="orgName" name="orgName" class="form-control"
                           placeholder="e.g. TechSkills Academy Sdn Bhd"
                           value="<?php echo htmlspecialchars($_POST['orgName'] ?? ''); ?>" required>
                    <div class="invalid-feedback"></div>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="email">Business Email Address *</label>
                    <input type="email" id="email" name="email" class="form-control"
                           placeholder="admin@yourcompany.com"
                           value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                    <div class="invalid-feedback"></div>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="contact">Contact Number *</label>
                    <input type="tel" id="contact" name="contact" class="form-control"
                           placeholder="0123456789"
                           value="<?php echo htmlspecialchars($_POST['contact'] ?? ''); ?>" required>
                    <div class="invalid-feedback"></div>
                    <div class="form-text">10-12 digits, numbers only</div>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="orgProfile">Organisation Profile *</label>
                    <textarea id="orgProfile" name="orgProfile" class="form-control" rows="4"
                              placeholder="Describe your organisation, its specialisations and training offerings..." required><?php echo htmlspecialchars($_POST['orgProfile'] ?? ''); ?></textarea>
                    <div class="invalid-feedback"></div>
                    <div class="form-text">Minimum 20 characters</div>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="password">Password *</label>
                    <input type="password" id="password" name="password" class="form-control"
                           placeholder="Min 8 characters, with letters and numbers" required>
                    <div class="invalid-feedback"></div>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="confirmPassword">Confirm Password *</label>
                    <input type="password" id="confirmPassword" name="confirmPassword" class="form-control"
                           placeholder="Re-enter your password" required>
                    <div class="invalid-feedback"></div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Supporting Documents</label>
                    <div class="upload-box" onclick="document.getElementById('docUpload').click()">
                        <i class="bi bi-cloud-upload"></i>
                        Click to upload company registration, accreditation certificates, etc.
                        <br><small class="text-muted mt-1 d-block">PDF, JPG, PNG accepted. Multiple files allowed.</small>
                    </div>
                    <input type="file" id="docUpload" name="docUpload[]" class="d-none" multiple accept=".pdf,.jpg,.jpeg,.png">
                    <ul id="filePreview" class="list-group mt-2 small"></ul>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-send me-2"></i>Submit Registration
                </button>

                <p class="text-center text-muted mt-3 small">
                    Already have an account? <a href="login.php">Login here</a>
                </p>
            </form>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>

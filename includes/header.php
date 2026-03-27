<?php
// includes/header.php
if (session_status() === PHP_SESSION_NONE) session_start();

$currentPage = basename($_SERVER['PHP_SELF']);

// Reliably calculate basePath regardless of server config
// Count how many directory levels deep we are from the project root (WebProE2300564/)
$scriptPath = str_replace('\\', '/', $_SERVER['SCRIPT_FILENAME']);
$docRoot    = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']);
$relative   = ltrim(str_replace($docRoot, '', $scriptPath), '/');
// e.g. "WebProE2300564/provider/login.php" → depth 2 → basePath = "../../"
// e.g. "WebProE2300564/index.php"          → depth 1 → basePath = "../"
$parts = explode('/', $relative);
$depth = count($parts) - 1; // subtract 1 for the filename itself
// We want basePath relative back to WebProE2300564/ root
// index.php is at depth 1 inside the server, but depth 0 from project root
// provider/login.php is depth 2 from server, depth 1 from project root
$basePath = str_repeat('../', max(0, $depth - 1));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? htmlspecialchars($pageTitle) . ' | EMS' : 'EduSkill Marketplace System'; ?></title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Individual CSS files as required by assessment -->
    <link rel="stylesheet" href="<?php echo $basePath; ?>assets/css/Prashant.css">
    <link rel="stylesheet" href="<?php echo $basePath; ?>assets/css/Sayam.css">
    <link rel="stylesheet" href="<?php echo $basePath; ?>assets/css/Sukriya.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark ems-navbar">
    <div class="container-fluid">
        <a class="navbar-brand" href="<?php echo $basePath; ?>index.php">
            <i class="bi bi-mortarboard-fill me-2"></i>EduSkill Marketplace
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link <?php echo $currentPage === 'index.php' ? 'active' : ''; ?>" href="<?php echo $basePath; ?>index.php">
                        <i class="bi bi-house me-1"></i>Home
                    </a>
                </li>

                <?php if (!isset($_SESSION['user_type'])): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        <i class="bi bi-person-plus me-1"></i>Register
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?php echo $basePath; ?>provider/register.php">
                            <i class="bi bi-building me-2"></i>Training Provider
                        </a></li>
                        <li><a class="dropdown-item" href="<?php echo $basePath; ?>learner/register.php">
                            <i class="bi bi-person me-2"></i>Learner
                        </a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        <i class="bi bi-box-arrow-in-right me-1"></i>Login
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?php echo $basePath; ?>officer/login.php">
                            <i class="bi bi-shield-check me-2"></i>Ministry Officer
                        </a></li>
                        <li><a class="dropdown-item" href="<?php echo $basePath; ?>provider/login.php">
                            <i class="bi bi-building me-2"></i>Training Provider
                        </a></li>
                        <li><a class="dropdown-item" href="<?php echo $basePath; ?>learner/login.php">
                            <i class="bi bi-person me-2"></i>Learner
                        </a></li>
                    </ul>
                </li>

                <?php elseif ($_SESSION['user_type'] === 'officer'): ?>
                <li class="nav-item"><a class="nav-link" href="<?php echo $basePath; ?>officer/dashboard.php"><i class="bi bi-speedometer2 me-1"></i>Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo $basePath; ?>officer/review_providers.php"><i class="bi bi-clipboard-check me-1"></i>Review Providers</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo $basePath; ?>officer/analytics.php"><i class="bi bi-bar-chart me-1"></i>Analytics</a></li>
                <li class="nav-item"><a class="nav-link text-warning" href="<?php echo $basePath; ?>logout.php"><i class="bi bi-box-arrow-right me-1"></i>Logout</a></li>

                <?php elseif ($_SESSION['user_type'] === 'provider'): ?>
                <li class="nav-item"><a class="nav-link" href="<?php echo $basePath; ?>provider/dashboard.php"><i class="bi bi-speedometer2 me-1"></i>Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo $basePath; ?>provider/manage_courses.php"><i class="bi bi-journal-text me-1"></i>My Courses</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo $basePath; ?>provider/reports.php"><i class="bi bi-file-earmark-bar-graph me-1"></i>Reports</a></li>
                <li class="nav-item"><a class="nav-link text-warning" href="<?php echo $basePath; ?>logout.php"><i class="bi bi-box-arrow-right me-1"></i>Logout</a></li>

                <?php elseif ($_SESSION['user_type'] === 'learner'): ?>
                <li class="nav-item"><a class="nav-link" href="<?php echo $basePath; ?>learner/browse_courses.php"><i class="bi bi-search me-1"></i>Browse Courses</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo $basePath; ?>learner/my_courses.php"><i class="bi bi-collection me-1"></i>My Courses</a></li>
                <li class="nav-item"><a class="nav-link text-warning" href="<?php echo $basePath; ?>logout.php"><i class="bi bi-box-arrow-right me-1"></i>Logout</a></li>
                <?php endif; ?>

                <?php if (isset($_SESSION['user_type'])): ?>
                <li class="nav-item">
                    <span class="nav-link text-light">
                        <i class="bi bi-person-circle me-1"></i>
                        <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                    </span>
                </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

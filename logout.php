<?php
// logout.php - Destroy session and clear remember-me cookies
session_start();
session_destroy();

// Clear all remember-me cookies
setcookie('provider_email', '', time() - 3600, '/');
setcookie('learner_email',  '', time() - 3600, '/');
setcookie('officer_email',  '', time() - 3600, '/');

header('Location: index.php');
exit;

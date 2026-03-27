<?php
// includes/db.php
// BIT210 - EduSkill Marketplace System
// Database connection using PDO

define('DB_HOST', 'localhost');
define('DB_NAME', 'ems_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (PDOException $e) {
    die('<div style="font-family:Arial;padding:40px;color:#721c24;background:#f8d7da;border:1px solid #f5c6cb;border-radius:8px;margin:40px auto;max-width:600px;">
        <h3>Database Connection Error</h3>
        <p>Could not connect to the database. Please ensure:</p>
        <ul>
            <li>XAMPP MySQL service is running</li>
            <li>The database <strong>ems_db</strong> has been created</li>
            <li>You have imported <strong>database/ems_db.sql</strong></li>
        </ul>
        <p><small>Error: ' . htmlspecialchars($e->getMessage()) . '</small></p>
    </div>');
}

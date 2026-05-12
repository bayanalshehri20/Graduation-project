<?php
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'heart_health_pro_db';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $conn = new mysqli($host, $user, $password, $database);
    $conn->set_charset('utf8mb4');
} catch (Exception $e) {
    die('<h2>Database connection failed</h2><p>Please import database/schema.sql and check config/db.php.</p><pre>' . htmlspecialchars($e->getMessage()) . '</pre>');
}
?>

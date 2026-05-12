<?php
require_once '../../includes/auth.php';
require_once '../../config/db.php';
require_once '../../includes/functions.php';

if (!is_admin()) {
    redirect('../../dashboard.php');
}

$user_id = intval($_GET['id'] ?? 0);

if ($user_id <= 0) {
    redirect('users.php');
}

if ($user_id == $_SESSION['user']['id']) {
    redirect('users.php');
}

$stmt = $conn->prepare("DELETE FROM users WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();

redirect('users.php');
?>
<?php
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

if (!is_admin()) {
    redirect('../../dashboard.php');
}

$user_id = intval($_GET['id'] ?? 0);
redirect('user_profile.php?id=' . $user_id . '#predictions');

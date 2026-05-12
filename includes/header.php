<?php if (session_status() === PHP_SESSION_NONE) session_start(); require_once __DIR__.'/functions.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Heart Health Pro</title>
<link rel="stylesheet" href="/Heart_Health_Pro/assets/css/style.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<nav class="navbar">
  <a class="brand" href="<?= app_url('index.php') ?>"><span class="brand-mark">H</span> Heart Health Pro</a>
  <div class="nav-links">
    <?php if(isset($_SESSION['user'])): ?>
      <a class="<?= is_active_path('dashboard.php') ? 'active' : '' ?>" href="<?= app_url('dashboard.php') ?>">Dashboard</a>
      <a class="<?= is_active_path('modules/health/add_data.php') ? 'active' : '' ?>" href="<?= app_url('modules/health/add_data.php') ?>">Add Data</a>
      <a class="<?= is_active_path('modules/health/view_data.php') ? 'active' : '' ?>" href="<?= app_url('modules/health/view_data.php') ?>">Health Data</a>
      <a class="<?= is_active_path('modules/prediction/results.php') ? 'active' : '' ?>" href="<?= app_url('modules/prediction/results.php') ?>">Predictions</a>
      <a class="<?= is_active_path('modules/alerts/notify.php') ? 'active' : '' ?>" href="<?= app_url('modules/alerts/notify.php') ?>">Alerts</a>
      <?php if(is_admin()): ?><a class="<?= strpos($_SERVER['SCRIPT_NAME'] ?? '', '/modules/admin/') !== false ? 'active' : '' ?>" href="<?= app_url('modules/admin/dashboard.php') ?>">Admin</a><?php endif; ?>
      <a class="btn-outline" href="<?= app_url('logout.php') ?>">Logout</a>
    <?php else: ?>
      <a class="<?= is_active_path('login.php') ? 'active' : '' ?>" href="<?= app_url('login.php') ?>">Login</a>
      <a class="btn-primary small" href="<?= app_url('register.php') ?>">Register</a>
    <?php endif; ?>
  </div>
</nav>
<main class="container">

<?php
require_once '../../includes/auth.php';
require_once '../../config/db.php';
require_once '../../includes/functions.php';

if (!is_admin()) {
    redirect('../../dashboard.php');
}

$total_users = $conn->query("SELECT COUNT(*) AS total FROM users")->fetch_assoc()['total'];
$total_health = $conn->query("SELECT COUNT(*) AS total FROM health_data")->fetch_assoc()['total'];
$total_predictions = $conn->query("SELECT COUNT(*) AS total FROM predictions")->fetch_assoc()['total'];
$total_alerts = $conn->query("SELECT COUNT(*) AS total FROM alerts WHERE status = 'unread'")->fetch_assoc()['total'];
$high_risk = $conn->query("SELECT COUNT(*) AS total FROM predictions WHERE risk_level = 'High'")->fetch_assoc()['total'];

$recent_users = $conn->query("
    SELECT user_id, name, email, role, created_at
    FROM users
    ORDER BY created_at DESC
    LIMIT 5
");

include '../../includes/header.php';
?>

<div class="admin-wrapper">
    <div class="page-title">
        <div>
            <h1 class="admin-title">Admin Dashboard</h1>
            <p class="admin-subtitle">Manage users, monitor records, review predictions, and track alerts.</p>
        </div>
        <div class="page-actions">
            <a class="btn-outline" href="../../dashboard.php">User Dashboard</a>
            <a class="btn-primary" href="reports.php">Reports</a>
        </div>
    </div>

    <div class="admin-cards">
        <div class="admin-card">
            <h3>Total Users</h3>
            <p><?= e($total_users) ?></p>
        </div>
        <div class="admin-card">
            <h3>Health Records</h3>
            <p><?= e($total_health) ?></p>
        </div>
        <div class="admin-card">
            <h3>AI Predictions</h3>
            <p><?= e($total_predictions) ?></p>
        </div>
        <div class="admin-card">
            <h3>Unread Alerts</h3>
            <p><?= e($total_alerts) ?></p>
        </div>
        <div class="admin-card">
            <h3>High Risk Results</h3>
            <p><?= e($high_risk) ?></p>
        </div>
    </div>

    <div class="grid-2 section-grid">
        <div class="admin-actions">
            <h3>Admin Controls</h3>
            <div class="admin-btn-group">
                <a class="admin-btn" href="users.php">Manage Users</a>
                <a class="admin-btn secondary" href="reports.php">View Reports</a>
                <a class="admin-btn secondary" href="../../dashboard.php">User Dashboard</a>
                <a class="admin-btn danger" href="../../logout.php">Logout</a>
            </div>
        </div>

        <div class="card">
            <h2>Recent Users</h2>
            <div class="compact-list">
                <?php while ($user = $recent_users->fetch_assoc()): ?>
                    <a href="user_profile.php?id=<?= e($user['user_id']) ?>">
                        <span>
                            <strong><?= e($user['name']) ?></strong>
                            <small><?= e($user['email']) ?></small>
                        </span>
                        <span class="role-pill"><?= e($user['role']) ?></span>
                    </a>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>

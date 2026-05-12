<?php
require '../../includes/auth.php';
require '../../config/db.php';
require '../../includes/functions.php';

if (!is_admin()) {
    redirect('../../dashboard.php');
}

$res = $conn->query("
    SELECT
        u.user_id,
        u.name,
        u.email,
        COUNT(DISTINCT h.data_id) AS records,
        COUNT(DISTINCT a.alert_id) AS alerts,
        lp.risk_level AS last_risk,
        lp.probability AS score,
        lp.prediction_date
    FROM users u
    LEFT JOIN health_data h ON u.user_id = h.user_id
    LEFT JOIN alerts a ON u.user_id = a.user_id AND a.status = 'unread'
    LEFT JOIN predictions lp ON lp.prediction_id = (
        SELECT p.prediction_id
        FROM predictions p
        WHERE p.user_id = u.user_id
        ORDER BY p.prediction_date DESC, p.prediction_id DESC
        LIMIT 1
    )
    GROUP BY u.user_id, lp.risk_level, lp.probability, lp.prediction_date
    ORDER BY records DESC, u.created_at DESC
");

include '../../includes/header.php';
?>

<div class="admin-wrapper">
    <div class="page-title">
        <div>
            <h1>System Reports</h1>
            <p class="page-subtitle">A compact operational view of engagement, latest risk, and unread alerts.</p>
        </div>
        <a class="btn-outline" href="dashboard.php">Admin Dashboard</a>
    </div>

    <div class="table-shell">
        <table>
            <thead>
                <tr>
                    <th>User</th>
                    <th>Email</th>
                    <th>Health Records</th>
                    <th>Latest Risk</th>
                    <th>Score</th>
                    <th>Unread Alerts</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($r = $res->fetch_assoc()): ?>
                    <tr>
                        <td><strong><?= e($r['name']) ?></strong></td>
                        <td><?= e($r['email']) ?></td>
                        <td><?= e($r['records']) ?></td>
                        <td><?= $r['last_risk'] ? risk_badge($r['last_risk']) : '--' ?></td>
                        <td><?= $r['score'] !== null ? e($r['score']) . '%' : '--' ?></td>
                        <td><?= e($r['alerts']) ?></td>
                        <td><a class="btn small" href="user_profile.php?id=<?= e($r['user_id']) ?>">Open</a></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>

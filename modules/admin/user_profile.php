<?php
require_once '../../includes/auth.php';
require_once '../../config/db.php';
require_once '../../includes/functions.php';

if (!is_admin()) {
    redirect('../../dashboard.php');
}

$user_id = intval($_GET['id'] ?? 0);

$stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user) {
    redirect('users.php');
}

$stmt = $conn->prepare("SELECT COUNT(*) AS total FROM health_data WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$health_count = $stmt->get_result()->fetch_assoc()['total'] ?? 0;

$stmt = $conn->prepare("SELECT COUNT(*) AS total FROM alerts WHERE user_id = ? AND status = 'unread'");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$unread_alerts = $stmt->get_result()->fetch_assoc()['total'] ?? 0;

$stmt = $conn->prepare("
    SELECT *
    FROM health_data
    WHERE user_id = ?
    ORDER BY recorded_at DESC
    LIMIT 1
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$latest_health = $stmt->get_result()->fetch_assoc();

$stmt = $conn->prepare("
    SELECT *
    FROM predictions
    WHERE user_id = ?
    ORDER BY prediction_date DESC, prediction_id DESC
    LIMIT 1
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$latest_prediction = $stmt->get_result()->fetch_assoc();

$stmt = $conn->prepare("
    SELECT *
    FROM health_data
    WHERE user_id = ?
    ORDER BY recorded_at DESC
    LIMIT 10
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$health_records = $stmt->get_result();

$stmt = $conn->prepare("
    SELECT *
    FROM predictions
    WHERE user_id = ?
    ORDER BY prediction_date DESC, prediction_id DESC
    LIMIT 10
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$predictions = $stmt->get_result();

$stmt = $conn->prepare("
    SELECT *
    FROM alerts
    WHERE user_id = ?
    ORDER BY created_at DESC
    LIMIT 10
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$alerts = $stmt->get_result();

include '../../includes/header.php';
?>

<div class="admin-wrapper">
    <div class="page-title">
        <div>
            <h1><?= e($user['name']) ?></h1>
            <p class="page-subtitle"><?= e($user['email']) ?> · <?= e($user['age']) ?> years · <?= e($user['gender']) ?></p>
        </div>
        <div class="page-actions">
            <a class="btn-outline" href="users.php">Back to Users</a>
            <a class="btn-primary" href="edit_user.php?id=<?= e($user_id) ?>">Edit User</a>
        </div>
    </div>

    <div class="grid profile-summary">
        <div class="stat">
            <h3>Health Records</h3>
            <p><?= e($health_count) ?></p>
        </div>
        <div class="stat">
            <h3>Latest Risk</h3>
            <p><?= $latest_prediction ? risk_badge($latest_prediction['risk_level']) : '--' ?></p>
        </div>
        <div class="stat">
            <h3>Unread Alerts</h3>
            <p><?= e($unread_alerts) ?></p>
        </div>
    </div>

    <?php if ($latest_health): ?>
        <div class="card section-card">
            <div class="section-title">
                <h2>Latest Health Snapshot</h2>
                <span><?= e($latest_health['recorded_at']) ?></span>
            </div>
            <div class="health-kpis">
                <?php [$hr_label, $hr_class] = metric_state('heart_rate', $latest_health['heart_rate']); ?>
                <?php [$ox_label, $ox_class] = metric_state('oxygen_level', $latest_health['oxygen_level']); ?>
                <?php [$bp_label, $bp_class] = metric_state('systolic_bp', $latest_health['systolic_bp']); ?>
                <div>
                    <small>Heart Rate</small>
                    <strong><?= e($latest_health['heart_rate']) ?> bpm</strong>
                    <span class="badge <?= e($hr_class) ?>"><?= e($hr_label) ?></span>
                </div>
                <div>
                    <small>Oxygen</small>
                    <strong><?= e($latest_health['oxygen_level']) ?>%</strong>
                    <span class="badge <?= e($ox_class) ?>"><?= e($ox_label) ?></span>
                </div>
                <div>
                    <small>Systolic BP</small>
                    <strong><?= e($latest_health['systolic_bp']) ?></strong>
                    <span class="badge <?= e($bp_class) ?>"><?= e($bp_label) ?></span>
                </div>
                <div>
                    <small>Activity</small>
                    <strong><?= e($latest_health['activity_minutes']) ?> min</strong>
                    <span><?= e($latest_health['steps']) ?> steps</span>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <div class="card section-card" id="health">
        <div class="section-title">
            <h2>Recent Health Records</h2>
        </div>
        <div class="table-shell">
            <table>
                <thead>
                    <tr>
                        <th>Recorded At</th>
                        <th>Heart Rate</th>
                        <th>Oxygen</th>
                        <th>BP</th>
                        <th>Activity</th>
                        <th>Steps</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $health_records->fetch_assoc()): ?>
                        <tr>
                            <td><?= e($row['recorded_at']) ?></td>
                            <td><?= e($row['heart_rate']) ?> bpm</td>
                            <td><?= e($row['oxygen_level']) ?>%</td>
                            <td><?= e($row['systolic_bp']) ?></td>
                            <td><?= e($row['activity']) ?> · <?= e($row['activity_minutes']) ?> min</td>
                            <td><?= e($row['steps']) ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="grid-2 section-grid">
        <div class="card section-card" id="predictions">
            <div class="section-title">
                <h2>Recent Predictions</h2>
            </div>
            <div class="table-shell">
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Risk</th>
                            <th>Score</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $predictions->fetch_assoc()): ?>
                            <tr>
                                <td><?= e($row['prediction_date']) ?></td>
                                <td><?= risk_badge($row['risk_level']) ?></td>
                                <td><?= e($row['probability']) ?>%</td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card section-card" id="alerts">
            <div class="section-title">
                <h2>Recent Alerts</h2>
            </div>
            <div class="table-shell">
                <table>
                    <thead>
                        <tr>
                            <th>Created At</th>
                            <th>Status</th>
                            <th>Message</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $alerts->fetch_assoc()): ?>
                            <tr>
                                <td><?= e($row['created_at']) ?></td>
                                <td><?= status_badge($row['status']) ?></td>
                                <td><?= e($row['message']) ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>

<?php
require 'includes/auth.php';
require 'config/db.php';
include 'includes/header.php';

$uid = $_SESSION['user']['id'];

$stmt = $conn->prepare("SELECT * FROM health_data WHERE user_id = ? ORDER BY recorded_at DESC LIMIT 1");
$stmt->bind_param("i", $uid);
$stmt->execute();
$latest = $stmt->get_result()->fetch_assoc();

$stmt = $conn->prepare("SELECT * FROM predictions WHERE user_id = ? ORDER BY prediction_date DESC, prediction_id DESC LIMIT 1");
$stmt->bind_param("i", $uid);
$stmt->execute();
$pred = $stmt->get_result()->fetch_assoc();

$stmt = $conn->prepare("SELECT COUNT(*) c FROM alerts WHERE user_id = ? AND status = 'unread'");
$stmt->bind_param("i", $uid);
$stmt->execute();
$alerts = $stmt->get_result()->fetch_assoc()['c'];

$stmt = $conn->prepare("SELECT COUNT(*) c FROM health_data WHERE user_id = ?");
$stmt->bind_param("i", $uid);
$stmt->execute();
$count = $stmt->get_result()->fetch_assoc()['c'];

$stmt = $conn->prepare("SELECT DATE_FORMAT(recorded_at, '%m-%d') d, heart_rate FROM health_data WHERE user_id = ? ORDER BY recorded_at DESC LIMIT 10");
$stmt->bind_param("i", $uid);
$stmt->execute();
$data = $stmt->get_result();
$labels = [];
$vals = [];
while ($r = $data->fetch_assoc()) {
    array_unshift($labels, $r['d']);
    array_unshift($vals, (int)$r['heart_rate']);
}
?>

<div class="page-title">
    <div>
        <h1>Welcome, <?= e($_SESSION['user']['name']) ?></h1>
        <p class="page-subtitle">Your latest health indicators, risk score, and care recommendations in one place.</p>
    </div>
    <div class="page-actions">
        <a class="btn-outline" href="modules/health/add_data.php">Add Health Data</a>
        <a class="btn-primary" href="modules/prediction/analyze.php">Run AI Prediction</a>
    </div>
</div>

<div class="grid">
    <div class="stat">
        <h3>Latest Heart Rate</h3>
        <p><?= $latest ? e($latest['heart_rate']) . ' bpm' : '--' ?></p>
    </div>
    <div class="stat">
        <h3>Latest Risk</h3>
        <p><?= $pred ? risk_badge($pred['risk_level']) : '--' ?></p>
    </div>
    <div class="stat">
        <h3>Unread Alerts</h3>
        <p><?= e($alerts) ?></p>
    </div>
</div>

<?php if ($latest): ?>
    <div class="card section-card">
        <div class="section-title">
            <h2>Current Snapshot</h2>
            <span><?= e($latest['recorded_at']) ?></span>
        </div>
        <div class="health-kpis">
            <?php [$hr_label, $hr_class] = metric_state('heart_rate', $latest['heart_rate']); ?>
            <?php [$ox_label, $ox_class] = metric_state('oxygen_level', $latest['oxygen_level']); ?>
            <?php [$bp_label, $bp_class] = metric_state('systolic_bp', $latest['systolic_bp']); ?>
            <div>
                <small>Heart Rate</small>
                <strong><?= e($latest['heart_rate']) ?> bpm</strong>
                <span class="badge <?= e($hr_class) ?>"><?= e($hr_label) ?></span>
            </div>
            <div>
                <small>Oxygen Level</small>
                <strong><?= e($latest['oxygen_level']) ?>%</strong>
                <span class="badge <?= e($ox_class) ?>"><?= e($ox_label) ?></span>
            </div>
            <div>
                <small>Systolic BP</small>
                <strong><?= e($latest['systolic_bp']) ?></strong>
                <span class="badge <?= e($bp_class) ?>"><?= e($bp_label) ?></span>
            </div>
            <div>
                <small>Daily Movement</small>
                <strong><?= e($latest['activity_minutes']) ?> min</strong>
                <span><?= e($latest['steps']) ?> steps</span>
            </div>
        </div>
    </div>
<?php endif; ?>

<div class="grid-2 section-grid">
    <div class="card">
        <h2>Heart Rate Trend</h2>
        <?php if ($labels): ?>
            <canvas id="hrChart"></canvas>
        <?php else: ?>
            <p class="empty-state">No health records yet. Add your first reading to start tracking trends.</p>
        <?php endif; ?>
    </div>

    <div class="card">
        <h2>System Summary</h2>
        <div class="summary-list">
            <div><span>Total health records</span><strong><?= e($count) ?></strong></div>
            <div><span>Latest risk score</span><strong><?= $pred ? e($pred['probability']) . '%' : '--' ?></strong></div>
            <div><span>Latest activity</span><strong><?= $latest ? e($latest['activity']) : '--' ?></strong></div>
        </div>

        <?php if ($pred): ?>
            <div class="risk-meter"><span style="width:<?= e($pred['probability']) ?>%"></span></div>
            <p class="recommendation"><?= e($pred['recommendation']) ?></p>
        <?php else: ?>
            <p class="empty-state">No prediction yet. Add health data, then run an AI prediction.</p>
        <?php endif; ?>
    </div>
</div>

<script src="assets/js/charts.js"></script>
<?php if ($labels): ?>
    <script>lineChart('hrChart', <?= json_encode($labels) ?>, <?= json_encode($vals) ?>, 'Heart Rate');</script>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>

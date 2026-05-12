<?php
require '../../includes/auth.php';
require '../../config/db.php';
include '../../includes/header.php';

$uid = $_SESSION['user']['id'];
$stmt = $conn->prepare("SELECT * FROM predictions WHERE user_id = ? ORDER BY prediction_date DESC, prediction_id DESC");
$stmt->bind_param("i", $uid);
$stmt->execute();
$res = $stmt->get_result();
?>

<div class="page-title">
    <div>
        <h1>AI Prediction Results</h1>
        <p class="page-subtitle">Review risk classifications generated from your latest health readings.</p>
    </div>
    <a class="btn-primary" href="analyze.php">Run New Prediction</a>
</div>

<div class="table-shell">
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Risk Level</th>
                <th>Risk Score</th>
                <th>Recommendation</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($r = $res->fetch_assoc()): ?>
                <tr>
                    <td><?= e($r['prediction_date']) ?></td>
                    <td><?= risk_badge($r['risk_level']) ?></td>
                    <td><?= e($r['probability']) ?>%</td>
                    <td><?= e($r['recommendation']) ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include '../../includes/footer.php'; ?>

<?php
require '../../includes/auth.php';
require '../../config/db.php';
include '../../includes/header.php';

$uid = $_SESSION['user']['id'];
$stmt = $conn->prepare("SELECT * FROM health_data WHERE user_id = ? ORDER BY recorded_at DESC");
$stmt->bind_param("i", $uid);
$stmt->execute();
$res = $stmt->get_result();
?>

<div class="page-title">
    <div>
        <h1>Health Data History</h1>
        <p class="page-subtitle">Track readings from manual entry and bracelet sync over time.</p>
    </div>
    <a class="btn-primary" href="add_data.php">Add New</a>
</div>

<div class="table-shell">
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Heart Rate</th>
                <th>Oxygen</th>
                <th>BP</th>
                <th>Activity Minutes</th>
                <th>Steps</th>
                <th>Activity</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($r = $res->fetch_assoc()): ?>
                <tr>
                    <td><?= e($r['recorded_at']) ?></td>
                    <td><?= e($r['heart_rate']) ?> bpm</td>
                    <td><?= e($r['oxygen_level']) ?>%</td>
                    <td><?= e($r['systolic_bp']) ?></td>
                    <td><?= e($r['activity_minutes']) ?></td>
                    <td><?= e($r['steps']) ?></td>
                    <td><?= e($r['activity']) ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include '../../includes/footer.php'; ?>

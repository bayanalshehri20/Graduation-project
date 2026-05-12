<?php
require '../../includes/auth.php';
require '../../config/db.php';
include '../../includes/header.php';

$uid = $_SESSION['user']['id'];

if (isset($_GET['read'])) {
    $stmt = $conn->prepare("UPDATE alerts SET status = 'read' WHERE user_id = ?");
    $stmt->bind_param("i", $uid);
    $stmt->execute();
}

$stmt = $conn->prepare("SELECT * FROM alerts WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $uid);
$stmt->execute();
$res = $stmt->get_result();
?>

<div class="page-title">
    <div>
        <h1>Alerts</h1>
        <p class="page-subtitle">Important notices generated when health risk increases.</p>
    </div>
    <a class="btn-outline" href="?read=1">Mark all as read</a>
</div>

<div class="table-shell">
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Message</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($r = $res->fetch_assoc()): ?>
                <tr>
                    <td><?= e($r['created_at']) ?></td>
                    <td><?= e($r['message']) ?></td>
                    <td><?= status_badge($r['status']) ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include '../../includes/footer.php'; ?>

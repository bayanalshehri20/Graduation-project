<?php
require '../../includes/auth.php';
require '../../config/db.php';
require '../../includes/functions.php';

$msg = '';
$error = '';

if (is_post()) {
    $uid = $_SESSION['user']['id'];
    $hr = (int)$_POST['heart_rate'];
    $ox = (int)$_POST['oxygen_level'];
    $bp = (int)$_POST['systolic_bp'];
    $act = (int)$_POST['activity_minutes'];
    $steps = (int)$_POST['steps'];
    $activity = trim($_POST['activity'] ?? 'Resting');

    if ($hr < 30 || $hr > 220 || $ox < 50 || $ox > 100 || $bp < 70 || $bp > 240 || $act < 0 || $steps < 0) {
        $error = 'Please enter realistic health values before saving.';
    } else {
        $stmt = $conn->prepare('
            INSERT INTO health_data
            (user_id, heart_rate, oxygen_level, systolic_bp, activity_minutes, steps, activity, recorded_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
        ');
        $stmt->bind_param('iiiiiis', $uid, $hr, $ox, $bp, $act, $steps, $activity);
        $stmt->execute();
        $msg = 'Health data saved successfully.';
    }
}

include '../../includes/header.php';
?>

<form class="form form-wide" method="post">
    <h2>Add Health Data</h2>
    <p class="page-subtitle">Enter the latest reading manually, or use it as a fallback when bracelet sync is unavailable.</p>

    <?php if ($msg): ?>
        <div class="alert alert-success"><?= e($msg) ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>

    <div class="form-grid">
        <div>
            <label>Heart Rate (bpm)</label>
            <input type="number" name="heart_rate" value="86" min="30" max="220" required>
        </div>
        <div>
            <label>Oxygen Level (%)</label>
            <input type="number" name="oxygen_level" value="97" min="50" max="100" required>
        </div>
        <div>
            <label>Systolic Blood Pressure</label>
            <input type="number" name="systolic_bp" value="125" min="70" max="240" required>
        </div>
        <div>
            <label>Activity Minutes</label>
            <input type="number" name="activity_minutes" value="35" min="0" required>
        </div>
        <div>
            <label>Steps</label>
            <input type="number" name="steps" value="4200" min="0" required>
        </div>
        <div>
            <label>Activity Type</label>
            <select name="activity">
                <option>Resting</option>
                <option>Walking</option>
                <option>Running</option>
                <option>Sleeping</option>
                <option>Bracelet Sync</option>
            </select>
        </div>
    </div>

    <div class="page-actions">
        <button type="submit">Save Data</button>
        <a class="btn-outline" href="view_data.php">View History</a>
    </div>
</form>

<?php include '../../includes/footer.php'; ?>

<?php
require_once '../../includes/auth.php';
require_once '../../config/db.php';
require_once '../../includes/functions.php';
require_once '../../ai_model/predict.php';

/*
|--------------------------------------------------------------------------
| Analyze Latest Health Data
|--------------------------------------------------------------------------
| This file gets the latest health record for the logged-in user,
| sends it to the AI model, stores the prediction result,
| and creates an alert if the risk level is Medium or High.
*/

$user_id = $_SESSION['user']['id'];
$age = $_SESSION['user']['age'] ?? 30;

/*
|--------------------------------------------------------------------------
| 1. Get Latest Health Data
|--------------------------------------------------------------------------
*/
$stmt = $conn->prepare("
    SELECT *
    FROM health_data
    WHERE user_id = ?
    ORDER BY recorded_at DESC
    LIMIT 1
");

$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();
$health_record = $result->fetch_assoc();

/*
|--------------------------------------------------------------------------
| 2. If No Health Data Exists
|--------------------------------------------------------------------------
*/
if (!$health_record) {
    header('Location: ../../modules/health/add_data.php');
    exit;
}

/*
|--------------------------------------------------------------------------
| 3. Send Data to AI Model
|--------------------------------------------------------------------------
| ai_predict_risk() is defined in:
| ai_model/predict.php
*/
$prediction = ai_predict_risk(
    $health_record['heart_rate'],
    $health_record['oxygen_level'],
    $health_record['systolic_bp'],
    $health_record['activity_minutes'],
    $age
);

$risk_level = $prediction['risk_level'];
$score = $prediction['score'];
$recommendation = $prediction['recommendation'];

$today = date('Y-m-d');

/*
|--------------------------------------------------------------------------
| 4. Save Prediction Result
|--------------------------------------------------------------------------
*/
$stmt = $conn->prepare("
    INSERT INTO predictions
    (user_id, risk_level, probability, recommendation, prediction_date)
    VALUES (?, ?, ?, ?, ?)
");

$stmt->bind_param(
    "isdss",
    $user_id,
    $risk_level,
    $score,
    $recommendation,
    $today
);

$stmt->execute();

/*
|--------------------------------------------------------------------------
| 5. Create Alert If Risk Is Medium or High
|--------------------------------------------------------------------------
*/
if ($risk_level !== 'Low') {
    $message = "AI Alert: Your current heart risk level is $risk_level with score $score%. $recommendation";
    $status = 'unread';

    $alert_stmt = $conn->prepare("
        INSERT INTO alerts
        (user_id, message, status)
        VALUES (?, ?, ?)
    ");

    $alert_stmt->bind_param(
        "iss",
        $user_id,
        $message,
        $status
    );

    $alert_stmt->execute();
}

/*
|--------------------------------------------------------------------------
| 6. Redirect to Results Page
|--------------------------------------------------------------------------
*/
header('Location: results.php');
exit;
?>
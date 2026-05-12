<?php
require_once __DIR__ . '/../../includes/functions.php';
function predict_from_record($record, $age){
 return calculate_risk((int)$record['heart_rate'], (int)$record['oxygen_level'], (int)$record['systolic_bp'], (int)$record['activity_minutes'], (int)$age);
}
?>

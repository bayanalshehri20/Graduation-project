<?php
header('Content-Type: application/json'); require __DIR__.'/../config/db.php';
$input=json_decode(file_get_contents('php://input'),true);
if(!$input){ echo json_encode(['status'=>'error','message'=>'Invalid JSON']); exit; }
$user_id=(int)($input['user_id']??0); $hr=(int)($input['heart_rate']??0); $ox=(int)($input['oxygen_level']??0); $bp=(int)($input['systolic_bp']??0); $act=(int)($input['activity_minutes']??0); $steps=(int)($input['steps']??0); $activity=$input['activity']??'Bracelet Sync';
if(!$user_id || !$hr || !$ox){ echo json_encode(['status'=>'error','message'=>'Missing required fields']); exit; }
$stmt=$conn->prepare('INSERT INTO health_data(user_id,heart_rate,oxygen_level,systolic_bp,activity_minutes,steps,activity,recorded_at) VALUES(?,?,?,?,?,?,?,NOW())'); $stmt->bind_param('iiiiiis',$user_id,$hr,$ox,$bp,$act,$steps,$activity); $stmt->execute();
echo json_encode(['status'=>'success','message'=>'Bracelet data saved']);
?>

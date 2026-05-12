<?php

function ai_predict_risk($heart_rate, $oxygen_level, $systolic_bp, $activity_minutes, $age)
{
    $python = "python";
    $script = __DIR__ . "/model.py";

    $command = escapeshellcmd(
        "$python \"$script\" " .
        intval($heart_rate) . " " .
        intval($oxygen_level) . " " .
        intval($systolic_bp) . " " .
        intval($activity_minutes) . " " .
        intval($age)
    );

    $output = shell_exec($command);

    $result = json_decode($output, true);

    if (!$result || isset($result['error'])) {
        return [
            "risk_level" => "Unknown",
            "score" => 0,
            "recommendation" => "AI prediction could not be completed."
        ];
    }

    return $result;
}

?>
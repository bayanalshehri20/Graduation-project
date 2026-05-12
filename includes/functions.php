<?php

if (!function_exists('e')) {
    function e($value) {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('redirect')) {
    function redirect($path) {
        header('Location: ' . $path);
        exit;
    }
}

if (!function_exists('app_url')) {
    function app_url($path = '') {
        return '/Heart_Health_Pro/' . ltrim($path, '/');
    }
}

if (!function_exists('is_active_path')) {
    function is_active_path($path) {
        $current = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
        $needle = '/' . ltrim($path, '/');
        return substr($current, -strlen($needle)) === $needle;
    }
}

if (!function_exists('is_post')) {
    function is_post() {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }
}

if (!function_exists('current_user')) {
    function current_user() {
        return $_SESSION['user'] ?? null;
    }
}

if (!function_exists('is_admin')) {
    function is_admin() {
        return isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin';
    }
}

if (!function_exists('risk_badge')) {
    function risk_badge($risk) {
        $class = strtolower($risk);
        return '<span class="badge badge-' . e($class) . '">' . e($risk) . '</span>';
    }
}

if (!function_exists('status_badge')) {
    function status_badge($status) {
        $class = strtolower((string)$status) === 'unread' ? 'badge-high' : 'badge-low';
        return '<span class="badge ' . $class . '">' . e(ucfirst((string)$status)) . '</span>';
    }
}

if (!function_exists('metric_state')) {
    function metric_state($type, $value) {
        $value = (int)$value;

        if ($type === 'heart_rate') {
            if ($value < 50 || $value >= 120) return ['High', 'badge-high'];
            if ($value >= 100) return ['Watch', 'badge-medium'];
            return ['Normal', 'badge-low'];
        }

        if ($type === 'oxygen_level') {
            if ($value < 92) return ['High', 'badge-high'];
            if ($value < 95) return ['Watch', 'badge-medium'];
            return ['Normal', 'badge-low'];
        }

        if ($type === 'systolic_bp') {
            if ($value >= 140) return ['High', 'badge-high'];
            if ($value >= 130) return ['Watch', 'badge-medium'];
            return ['Normal', 'badge-low'];
        }

        return ['Normal', 'badge-low'];
    }
}

if (!function_exists('calculate_risk')) {
    function calculate_risk($heart_rate, $oxygen_level, $systolic_bp, $activity_minutes, $age) {
        $score = 0;

        if ($heart_rate >= 120 || $heart_rate < 50) {
            $score += 35;
        } elseif ($heart_rate >= 100) {
            $score += 20;
        } elseif ($heart_rate >= 90) {
            $score += 10;
        }

        if ($oxygen_level < 92) {
            $score += 30;
        } elseif ($oxygen_level < 95) {
            $score += 18;
        }

        if ($systolic_bp >= 160) {
            $score += 30;
        } elseif ($systolic_bp >= 140) {
            $score += 20;
        } elseif ($systolic_bp >= 130) {
            $score += 10;
        }

        if ($activity_minutes < 15) {
            $score += 15;
        } elseif ($activity_minutes < 30) {
            $score += 8;
        }

        if ($age >= 60) {
            $score += 15;
        } elseif ($age >= 45) {
            $score += 8;
        }

        $score = min(100, $score);

        if ($score >= 70) {
            return [
                'High',
                $score,
                'Immediate medical consultation is recommended.'
            ];
        }

        if ($score >= 40) {
            return [
                'Medium',
                $score,
                'Improve activity, monitor regularly, and consult a doctor if symptoms appear.'
            ];
        }

        return [
            'Low',
            $score,
            'Current indicators are within an acceptable range. Continue healthy habits.'
        ];
    }
}

?>

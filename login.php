<?php
session_start();

require_once 'config/db.php';
require_once 'includes/functions.php';

$error = '';

if (is_post()) {
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && (password_verify($pass, $user['password']) || $pass === $user['password'])) {

        $_SESSION['user'] = [
            'id'    => $user['user_id'],
            'name'  => $user['name'],
            'email' => $user['email'],
            'role'  => $user['role'],
            'age'   => $user['age']
        ];

        if ($user['role'] === 'admin') {
            redirect('modules/admin/dashboard.php');
        }

        redirect('dashboard.php');

    } else {
        $error = 'Invalid email or password.';
    }
}

include 'includes/header.php';
?>

<form class="form" method="post">
    <h2>Login</h2>

    <?php if (!empty($error)): ?>
        <div class="alert alert-error">
            <?= e($error) ?>
        </div>
    <?php endif; ?>

    <label>Email</label>
    <input type="email" name="email" value="admin@heart.com" required>

    <label>Password</label>
    <input type="password" name="password" value="admin123" required>

    <button type="submit">Login</button>

    <div class="alert alert-info">
        <strong>Demo Accounts:</strong><br>
        Admin: admin@heart.com / admin123<br>
        User: user@heart.com / user123
    </div>
</form>

<?php include 'includes/footer.php'; ?>

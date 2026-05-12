<?php
require_once '../../includes/auth.php';
require_once '../../config/db.php';
require_once '../../includes/functions.php';

if (!is_admin()) {
    redirect('../../dashboard.php');
}

$user_id = intval($_GET['id'] ?? 0);

$stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user) {
    redirect('users.php');
}

$error = '';
$success = '';

if (is_post()) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $age = intval($_POST['age'] ?? 30);
    $gender = trim($_POST['gender'] ?? 'Other');
    $role = $_POST['role'] ?? 'user';
    $password = $_POST['password'] ?? '';

    if ($name === '' || $email === '') {
        $error = 'Name and email are required.';
    } else {
        if ($password !== '') {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("
                UPDATE users 
                SET name = ?, email = ?, age = ?, gender = ?, role = ?, password = ?
                WHERE user_id = ?
            ");
            $stmt->bind_param("ssisssi", $name, $email, $age, $gender, $role, $hashed_password, $user_id);
        } else {
            $stmt = $conn->prepare("
                UPDATE users 
                SET name = ?, email = ?, age = ?, gender = ?, role = ?
                WHERE user_id = ?
            ");
            $stmt->bind_param("ssissi", $name, $email, $age, $gender, $role, $user_id);
        }

        if ($stmt->execute()) {
            $success = 'User updated successfully.';

            $stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $user = $stmt->get_result()->fetch_assoc();
        } else {
            $error = 'Update failed. Email may already exist.';
        }
    }
}

include '../../includes/header.php';
?>

<div class="container">
    <form class="form" method="post">
        <h2>Edit User</h2>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= e($error) ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success"><?= e($success) ?></div>
        <?php endif; ?>

        <label>Name</label>
        <input type="text" name="name" value="<?= e($user['name']) ?>" required>

        <label>Email</label>
        <input type="email" name="email" value="<?= e($user['email']) ?>" required>

        <label>Age</label>
        <input type="number" name="age" value="<?= e($user['age']) ?>" required>

        <label>Gender</label>
        <select name="gender">
            <option value="Male" <?= $user['gender'] === 'Male' ? 'selected' : '' ?>>Male</option>
            <option value="Female" <?= $user['gender'] === 'Female' ? 'selected' : '' ?>>Female</option>
            <option value="Other" <?= $user['gender'] === 'Other' ? 'selected' : '' ?>>Other</option>
        </select>

        <label>Role</label>
        <select name="role">
            <option value="user" <?= $user['role'] === 'user' ? 'selected' : '' ?>>User</option>
            <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
        </select>

        <label>New Password</label>
        <input type="password" name="password" placeholder="Leave empty to keep old password">

        <button type="submit">Update User</button>

        <a class="btn" href="users.php">Back</a>
    </form>
</div>

<?php include '../../includes/footer.php'; ?>
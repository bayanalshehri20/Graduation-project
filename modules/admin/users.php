<?php
require_once '../../includes/auth.php';
require_once '../../config/db.php';
require_once '../../includes/functions.php';

if (!is_admin()) {
    redirect('../../dashboard.php');
}

$users = $conn->query("SELECT * FROM users ORDER BY created_at DESC");

include '../../includes/header.php';
?>

<div class="admin-wrapper">
    <div class="page-title">
        <div>
            <h1>Manage Users</h1>
            <p class="page-subtitle">Review accounts, health records, predictions, alerts, and user access.</p>
        </div>
        <a class="btn-outline" href="dashboard.php">Admin Dashboard</a>
    </div>

    <div class="table-shell">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Age</th>
                    <th>Gender</th>
                    <th>Role</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($user = $users->fetch_assoc()): ?>
                    <tr>
                        <td><?= e($user['user_id']) ?></td>
                        <td><strong><?= e($user['name']) ?></strong></td>
                        <td><?= e($user['email']) ?></td>
                        <td><?= e($user['age']) ?></td>
                        <td><?= e($user['gender']) ?></td>
                        <td><span class="role-pill"><?= e($user['role']) ?></span></td>
                        <td><?= e($user['created_at']) ?></td>
                        <td>
                            <div class="table-actions">
                                <a class="btn small" href="user_profile.php?id=<?= e($user['user_id']) ?>">Profile</a>
                                <a class="btn small" href="edit_user.php?id=<?= e($user['user_id']) ?>">Edit</a>

                                <?php if ($user['user_id'] != $_SESSION['user']['id']): ?>
                                    <a class="btn btn-danger small"
                                       onclick="return confirm('Are you sure you want to delete this user?')"
                                       href="delete_user.php?id=<?= e($user['user_id']) ?>">
                                       Delete
                                    </a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>

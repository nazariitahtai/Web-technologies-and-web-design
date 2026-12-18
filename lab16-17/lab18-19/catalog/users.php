<?php
require_once __DIR__ . '/includes/auth.php';
requireAdmin();

$users = db()->query('SELECT id, name, email, role, created_at FROM users ORDER BY id');

$pageTitle = 'Користувачі';
require __DIR__ . '/includes/header.php';
?>
<h2>Користувачі системи</h2>
<table class="data">
    <tr><th>ID</th><th>Логін</th><th>E-mail</th><th>Роль</th><th>Створено</th></tr>
    <?php while ($u = $users->fetch_assoc()): ?>
        <tr>
            <td><?= e($u['id']) ?></td>
            <td><?= e($u['name']) ?></td>
            <td><?= e($u['email']) ?></td>
            <td><?= $u['role'] === 'admin' ? 'адміністратор' : 'користувач' ?></td>
            <td><?= e($u['created_at']) ?></td>
        </tr>
    <?php endwhile; ?>
</table>
<?php require __DIR__ . '/includes/footer.php'; ?>

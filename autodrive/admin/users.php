<?php

require_once __DIR__ . '/../includes/auth.php';
require_admin();

$me = current_user();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $id = (int)($_POST['id'] ?? 0);

    if ($id === (int)$me['id']) {
        flash('Неможливо змінити або видалити власний обліковий запис.', 'error');
    } elseif (($_POST['action'] ?? '') === 'role') {
        $role = ($_POST['role'] ?? '') === 'admin' ? 'admin' : 'user';
        db()->prepare('UPDATE users SET role = ? WHERE id = ?')->execute([$role, $id]);
        flash('Роль користувача змінено.');
    } elseif (($_POST['action'] ?? '') === 'delete') {
        db()->prepare('DELETE FROM users WHERE id = ?')->execute([$id]);
        flash('Користувача видалено.');
    }
    redirect('admin/users.php');
}

$users = db()->query('SELECT id, login, email, full_name, role, created_at FROM users ORDER BY id')->fetchAll();

$pageTitle = 'Користувачі';
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/admin_menu.php';
?>

<h2>Керування користувачами</h2>

<table class="admin-table">
    <thead>
        <tr><th>ID</th><th>Логін</th><th>Ім'я</th><th>E-mail</th><th>Дата реєстрації</th><th>Роль</th><th>Дії</th></tr>
    </thead>
    <tbody>
    <?php foreach ($users as $u): ?>
        <tr>
            <td><?= $u['id'] ?></td>
            <td><?= h($u['login']) ?></td>
            <td><?= h($u['full_name']) ?></td>
            <td><?= h($u['email']) ?></td>
            <td><?= date('d.m.Y', strtotime($u['created_at'])) ?></td>
            <td>
                <?php if ((int)$u['id'] === (int)$me['id']): ?>
                    <span class="badge">адміністратор (ви)</span>
                <?php else: ?>
                    <form method="post" class="inline-form">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= $u['id'] ?>">
                        <input type="hidden" name="action" value="role">
                        <select name="role" class="auto-submit">
                            <option value="user" <?= $u['role'] === 'user' ? 'selected' : '' ?>>користувач</option>
                            <option value="admin" <?= $u['role'] === 'admin' ? 'selected' : '' ?>>адміністратор</option>
                        </select>
                    </form>
                <?php endif; ?>
            </td>
            <td class="actions">
                <?php if ((int)$u['id'] !== (int)$me['id']): ?>
                    <form method="post" data-confirm="Видалити користувача <?= h($u['login']) ?>?">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= $u['id'] ?>">
                        <input type="hidden" name="action" value="delete">
                        <button type="submit" class="btn btn-small btn-danger">Видалити</button>
                    </form>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<?php require __DIR__ . '/../includes/footer.php'; ?>

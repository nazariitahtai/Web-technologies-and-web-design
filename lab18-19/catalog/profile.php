<?php
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$pageTitle = 'Профіль';
require __DIR__ . '/includes/header.php';
?>
<h2>Профіль користувача</h2>
<table class="data">
    <tr><th>Логін</th><td><?= e($user['name']) ?></td></tr>
    <tr><th>E-mail</th><td><?= e($user['email']) ?></td></tr>
    <tr><th>Роль</th><td><?= $user['role'] === 'admin' ? 'Адміністратор' : 'Користувач' ?></td></tr>
    <tr><th>Доступні можливості</th>
        <td><?= isAdmin() ? 'Перегляд каталогу, керування товарами, перегляд користувачів' : 'Перегляд каталогу' ?></td></tr>
    <tr><th>Ідентифікатор сеансу</th><td><?= e(session_id()) ?></td></tr>
</table>
<?php require __DIR__ . '/includes/footer.php'; ?>

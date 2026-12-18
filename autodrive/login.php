<?php

require_once __DIR__ . '/includes/auth.php';

if (is_logged_in()) {
    redirect('catalog.php');
}

$error = '';
$login = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();

    $login    = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($login === '' || $password === '') {
        $error = 'Введіть логін і пароль.';
    } elseif (login_user($login, $password)) {
        flash('Вітаємо, ' . current_user()['full_name'] . '!');
        redirect(is_admin() ? 'admin/index.php' : 'catalog.php');
    } else {
        $error = 'Невірний логін або пароль.';
    }
}

$pageTitle = 'Вхід';
require __DIR__ . '/includes/header.php';
?>

<div class="form-box">
    <h2>Вхід на сайт</h2>

    <?php if ($error): ?>
        <div class="flash flash-error"><?= h($error) ?></div>
    <?php endif; ?>

    <form method="post" id="loginForm" novalidate>
        <?= csrf_field() ?>

        <div class="field">
            <label for="login">Логін або e-mail</label>
            <input type="text" id="login" name="login" value="<?= h($login) ?>" autofocus>
            <span class="error-msg"></span>
        </div>

        <div class="field">
            <label for="password">Пароль</label>
            <input type="password" id="password" name="password">
            <span class="error-msg"></span>
        </div>

        <label class="checkbox"><input type="checkbox" class="show-password"> Показати пароль</label>

        <button type="submit" class="btn btn-wide">Увійти</button>
        <p class="center">Немає облікового запису? <a href="register.php">Зареєструватися</a></p>
    </form>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>

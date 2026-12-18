<?php

require_once __DIR__ . '/includes/auth.php';

if (is_logged_in()) {
    redirect('catalog.php');
}

$errors = [];
$data   = ['login' => '', 'email' => '', 'full_name' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();

    $data['login']     = trim($_POST['login'] ?? '');
    $data['email']     = trim($_POST['email'] ?? '');
    $data['full_name'] = trim($_POST['full_name'] ?? '');
    $password          = $_POST['password'] ?? '';
    $password2         = $_POST['password2'] ?? '';

    if (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $data['login'])) {
        $errors['login'] = 'Логін: 3-30 символів (латинські літери, цифри, _).';
    }
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Введіть коректну адресу e-mail.';
    }
    if (mb_strlen($data['full_name']) < 3 || mb_strlen($data['full_name']) > 100) {
        $errors['full_name'] = 'Вкажіть ім\'я та прізвище (від 3 символів).';
    }
    if (strlen($password) < 6 || !preg_match('/[A-Za-z]/', $password) || !preg_match('/\d/', $password)) {
        $errors['password'] = 'Пароль: не менше 6 символів, хоча б одна літера та одна цифра.';
    }
    if ($password !== $password2) {
        $errors['password2'] = 'Паролі не збігаються.';
    }

    if (!$errors) {
        $stmt = db()->prepare('SELECT login, email FROM users WHERE login = ? OR email = ?');
        $stmt->execute([$data['login'], $data['email']]);
        foreach ($stmt->fetchAll() as $row) {
            if (strcasecmp($row['login'], $data['login']) === 0) {
                $errors['login'] = 'Користувач з таким логіном уже існує.';
            }
            if (strcasecmp($row['email'], $data['email']) === 0) {
                $errors['email'] = 'Цей e-mail уже зареєстровано.';
            }
        }
    }

    if (!$errors) {
        $stmt = db()->prepare('INSERT INTO users (login, email, full_name, password, role) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([
            $data['login'],
            $data['email'],
            $data['full_name'],
            password_hash($password, PASSWORD_DEFAULT),
            'user',
        ]);

        login_user($data['login'], $password);
        flash('Реєстрація успішна! Ласкаво просимо до каталогу.');
        redirect('catalog.php');
    }
}

$pageTitle = 'Реєстрація';
require __DIR__ . '/includes/header.php';
?>

<div class="form-box">
    <h2>Реєстрація</h2>
    <p class="muted center">Заповніть форму, щоб отримати доступ до каталогу автомобілів.</p>

    <form method="post" id="registerForm" novalidate>
        <?= csrf_field() ?>

        <div class="field">
            <label for="login">Логін *</label>
            <input type="text" id="login" name="login" value="<?= h($data['login']) ?>" maxlength="30">
            <span class="error-msg"><?= h($errors['login'] ?? '') ?></span>
        </div>

        <div class="field">
            <label for="email">E-mail *</label>
            <input type="email" id="email" name="email" value="<?= h($data['email']) ?>" maxlength="100">
            <span class="error-msg"><?= h($errors['email'] ?? '') ?></span>
        </div>

        <div class="field">
            <label for="full_name">Ім'я та прізвище *</label>
            <input type="text" id="full_name" name="full_name" value="<?= h($data['full_name']) ?>" maxlength="100">
            <span class="error-msg"><?= h($errors['full_name'] ?? '') ?></span>
        </div>

        <div class="field">
            <label for="password">Пароль *</label>
            <input type="password" id="password" name="password">
            <span class="error-msg"><?= h($errors['password'] ?? '') ?></span>
        </div>

        <div class="field">
            <label for="password2">Повторіть пароль *</label>
            <input type="password" id="password2" name="password2">
            <span class="error-msg"><?= h($errors['password2'] ?? '') ?></span>
        </div>

        <label class="checkbox"><input type="checkbox" class="show-password"> Показати пароль</label>

        <button type="submit" class="btn btn-wide">Зареєструватися</button>
        <p class="center">Вже маєте обліковий запис? <a href="login.php">Увійти</a></p>
    </form>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>

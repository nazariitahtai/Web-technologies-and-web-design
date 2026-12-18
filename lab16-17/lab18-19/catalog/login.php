<?php
require_once __DIR__ . '/includes/auth.php';

if (isLogged()) {
    redirect('index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf();
    $name = trim($_POST['name'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($name === '' || $password === '') {
        setFlash('error', 'Введіть логін і пароль.');
        redirect('login.php');
    }

    if (loginUser($name, $password)) {
        setFlash('ok', 'Вхід виконано успішно.');
        redirect('index.php');
    }

    setFlash('error', 'Неправильний логін або пароль.');
    redirect('login.php');
}

$pageTitle = 'Вхід';
require __DIR__ . '/includes/header.php';
?>
<div class="card login-box">
    <h2>Вхід у систему</h2>
    <form method="post">
        <?= csrfField() ?>
        <label for="name">Логін</label>
        <input type="text" name="name" id="name" maxlength="50" required>
        <label for="password">Пароль</label>
        <input type="password" name="password" id="password" required>
        <button type="submit" class="btn">Увійти</button>
    </form>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>

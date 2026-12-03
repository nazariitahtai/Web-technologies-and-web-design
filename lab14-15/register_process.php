<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.html');
    exit;
}

$name = trim($_POST['name']);
$email = trim($_POST['email']);
$password = $_POST['password'];
$password2 = $_POST['password2'];

$errors = [];

if ($name === '' || $email === '' || $password === '' || $password2 === '') {
    $errors[] = 'Усі поля повинні бути заповнені';
} else {
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Введіть коректний e-mail';
    }
    if (strlen($password) < 6) {
        $errors[] = 'Пароль має містити мінімум 6 символів';
    }
    if ($password !== $password2) {
        $errors[] = 'Паролі не збігаються';
    }
}

$users = [];

if (count($errors) === 0) {
    $users[] = [
        "Ім'я та прізвище" => $name,
        'E-mail' => $email,
        'Пароль' => str_repeat('*', strlen($password))
    ];
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Результат реєстрації - AutoDrive</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="main">
    <header class="header header-small">
        <a href="index.html" class="logo">AutoDrive</a>
        <p>Електронний каталог легкових автомобілів</p>
    </header>

    <nav class="menu">
        <ul id="nav">
            <li><a href="index.html">Головна</a></li>
            <li><a href="order.html">Замовлення запчастин</a></li>
            <li><a href="add_car.html">Додати автомобіль</a></li>
            <li class="nav-right"><a href="login.html">Вхід</a></li>
            <li><a href="register.html">Реєстрація</a></li>
        </ul>
    </nav>

    <main class="content">
        <div class="result-box">
            <h2>Результат реєстрації</h2>
<?php if (count($errors) > 0): ?>
            <div class="flash flash-error">
                <p><b>Реєстрацію не виконано:</b></p>
<?php foreach ($errors as $error): ?>
                <p><?php echo $error; ?></p>
<?php endforeach; ?>
            </div>
            <a href="register.html" class="btn">Повернутися до форми</a>
<?php else: ?>
            <div class="flash flash-success">Користувача зареєстровано. Дані записано в масив.</div>
            <table class="admin-table">
<?php foreach ($users[0] as $field => $value): ?>
                <tr><th><?php echo $field; ?></th><td><?php echo htmlspecialchars($value); ?></td></tr>
<?php endforeach; ?>
            </table>
            <p class="muted">Кількість користувачів у масиві: <?php echo count($users); ?></p>
            <a href="login.html" class="btn">Перейти до входу</a>
<?php endif; ?>
        </div>
    </main>

    <footer class="footer" id="contacts">
        <p><b>AutoDrive</b> - електронний каталог легкових автомобілів</p>
        <p>Розробник: Тахтай Н.В., група ІТ-41/1 | Курсова робота, варіант 17</p>
        <p>Email: nazarii.takhtai@student.sumdu.edu.ua</p>
        <p>Сумський державний університет, 2026</p>
    </footer>
</div>
</body>
</html>

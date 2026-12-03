<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: add_car.html');
    exit;
}

$brand = trim($_POST['brand']);
$model = trim($_POST['model']);
$category = $_POST['category'];
$year = trim($_POST['year']);
$price = trim($_POST['price']);
$fuel = $_POST['fuel'];
$description = trim($_POST['description']);

$errors = [];

if ($brand === '' || $model === '' || $year === '' || $price === '') {
    $errors[] = 'Заповніть виробника, модель, рік і ціну';
} else {
    if (!ctype_digit($year) || $year < 1950 || $year > date('Y')) {
        $errors[] = 'Рік випуску має бути числом від 1950 до ' . date('Y');
    }
    if (!is_numeric($price) || $price <= 0) {
        $errors[] = 'Ціна має бути додатним числом';
    }
}

$cars = [
    ['Виробник' => 'Toyota', 'Модель' => 'Camry', 'Категорія' => 'Седан', 'Рік' => 2022, 'Ціна' => 34500, 'Пальне' => 'Бензин'],
    ['Виробник' => 'Honda', 'Модель' => 'Civic', 'Категорія' => 'Хетчбек', 'Рік' => 2021, 'Ціна' => 24900, 'Пальне' => 'Бензин'],
    ['Виробник' => 'Tesla', 'Модель' => 'Model 3', 'Категорія' => 'Електромобіль', 'Рік' => 2023, 'Ціна' => 42000, 'Пальне' => 'Електро']
];

if (count($errors) === 0) {
    $cars[] = [
        'Виробник' => $brand,
        'Модель' => $model,
        'Категорія' => $category,
        'Рік' => (int) $year,
        'Ціна' => (float) $price,
        'Пальне' => $fuel
    ];
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Результат додавання - AutoDrive</title>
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
            <h2>Результат додавання автомобіля</h2>
<?php if (count($errors) > 0): ?>
            <div class="flash flash-error">
                <p><b>Автомобіль не додано:</b></p>
<?php foreach ($errors as $error): ?>
                <p><?php echo $error; ?></p>
<?php endforeach; ?>
            </div>
            <a href="add_car.html" class="btn">Повернутися до форми</a>
<?php else: ?>
            <div class="flash flash-success">Автомобіль додано в масив. Поточний каталог:</div>
            <table class="admin-table">
                <tr>
<?php foreach (array_keys($cars[0]) as $field): ?>
                    <th><?php echo $field; ?></th>
<?php endforeach; ?>
                </tr>
<?php foreach ($cars as $i => $car): ?>
                <tr<?php if ($i === count($cars) - 1) echo ' class="new"'; ?>>
<?php foreach ($car as $value): ?>
                    <td><?php echo htmlspecialchars($value); ?></td>
<?php endforeach; ?>
                </tr>
<?php endforeach; ?>
            </table>
<?php if ($description !== ''): ?>
            <p><b>Опис:</b> <?php echo htmlspecialchars($description); ?></p>
<?php endif; ?>
            <p class="muted">Кількість автомобілів у масиві: <?php echo count($cars); ?></p>
            <a href="add_car.html" class="btn">Додати ще один</a>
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

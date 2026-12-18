<?php

require_once __DIR__ . '/../includes/auth.php';
require_admin();

$db = db();
$counts = [
    'cars'       => $db->query('SELECT COUNT(*) FROM cars')->fetchColumn(),
    'categories' => $db->query('SELECT COUNT(*) FROM categories')->fetchColumn(),
    'brands'     => $db->query('SELECT COUNT(*) FROM brands')->fetchColumn(),
    'users'      => $db->query('SELECT COUNT(*) FROM users')->fetchColumn(),
];

$latest = $db->query(
    'SELECT c.id, c.model, c.price, b.name AS brand
       FROM cars c JOIN brands b ON b.id = c.brand_id
      ORDER BY c.id DESC LIMIT 5'
)->fetchAll();

$pageTitle = 'Адмін-панель';
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/admin_menu.php';
?>

<h2>Панель адміністратора</h2>

<div class="stats admin-stats">
    <a class="stat" href="cars.php"><span><?= $counts['cars'] ?></span>автомобілів</a>
    <a class="stat" href="categories.php"><span><?= $counts['categories'] ?></span>категорій</a>
    <a class="stat" href="brands.php"><span><?= $counts['brands'] ?></span>виробників</a>
    <a class="stat" href="users.php"><span><?= $counts['users'] ?></span>користувачів</a>
</div>

<div class="about">
    <h3>Останні додані автомобілі</h3>
    <table class="admin-table">
        <tr><th>ID</th><th>Автомобіль</th><th>Ціна</th><th></th></tr>
        <?php foreach ($latest as $car): ?>
            <tr>
                <td><?= $car['id'] ?></td>
                <td><?= h($car['brand'] . ' ' . $car['model']) ?></td>
                <td><?= format_price($car['price']) ?></td>
                <td><a href="car_form.php?id=<?= $car['id'] ?>">Редагувати</a></td>
            </tr>
        <?php endforeach; ?>
    </table>
    <p><a href="car_form.php" class="btn">+ Додати автомобіль</a></p>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>

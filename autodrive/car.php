<?php

require_once __DIR__ . '/includes/auth.php';
require_login();

$id = (int)($_GET['id'] ?? 0);

$stmt = db()->prepare(
    'SELECT c.*, b.name AS brand, b.country, cat.name AS category
       FROM cars c
       JOIN brands b       ON b.id = c.brand_id
       JOIN categories cat ON cat.id = c.category_id
      WHERE c.id = ?'
);
$stmt->execute([$id]);
$car = $stmt->fetch();

if (!$car) {
    http_response_code(404);
    flash('Автомобіль не знайдено.', 'error');
    redirect('catalog.php');
}

$stmt = db()->prepare(
    'SELECT c.id, c.model, c.price, c.image, b.name AS brand
       FROM cars c JOIN brands b ON b.id = c.brand_id
      WHERE c.category_id = ? AND c.id <> ?
      ORDER BY c.price LIMIT 3'
);
$stmt->execute([$car['category_id'], $car['id']]);
$similar = $stmt->fetchAll();

$title     = $car['brand'] . ' ' . $car['model'];
$pageTitle = $title;
require __DIR__ . '/includes/header.php';
?>

<nav class="breadcrumbs">
    <a href="catalog.php">Каталог</a> &rsaquo;
    <a href="catalog.php?cat=<?= $car['category_id'] ?>"><?= h($car['category']) ?></a> &rsaquo;
    <span><?= h($title) ?></span>
</nav>

<div class="car-details">
    <div class="car-photo">
        <img src="<?= car_image($car['image']) ?>" alt="<?= h($title) ?>">
    </div>

    <div class="car-info">
        <h2><?= h($title) ?></h2>
        <div class="price price-big"><?= format_price($car['price']) ?></div>

        <table class="specs">
            <caption>Технічні характеристики</caption>
            <tr><th>Виробник</th><td><?= h($car['brand']) ?> (<?= h($car['country']) ?>)</td></tr>
            <tr><th>Категорія</th><td><?= h($car['category']) ?></td></tr>
            <tr><th>Рік випуску</th><td><?= (int)$car['year'] ?></td></tr>
            <tr><th>Двигун</th><td><?= h($car['engine']) ?></td></tr>
            <tr><th>Потужність</th><td><?= (int)$car['power_hp'] ?> к.с.</td></tr>
            <tr><th>Тип пального</th><td><?= h($car['fuel']) ?></td></tr>
            <tr><th>Коробка передач</th><td><?= h($car['transmission']) ?></td></tr>
            <tr><th>Привід</th><td><?= h($car['drive']) ?></td></tr>
            <tr><th>Колір</th><td><?= h($car['color']) ?></td></tr>
        </table>
    </div>
</div>

<div class="about">
    <h3>Опис</h3>
    <p><?= nl2br(h($car['description'])) ?></p>
</div>

<?php if ($similar): ?>
    <h3>Інші автомобілі категорії «<?= h($car['category']) ?>»</h3>
    <div class="photorow">
        <?php foreach ($similar as $s): ?>
            <a class="photo car-card" href="car.php?id=<?= $s['id'] ?>">
                <img src="<?= car_image($s['image']) ?>" alt="<?= h($s['brand'] . ' ' . $s['model']) ?>">
                <p><?= h($s['brand'] . ' ' . $s['model']) ?></p>
                <div class="price"><?= format_price($s['price']) ?></div>
            </a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<p><a href="catalog.php?cat=<?= $car['category_id'] ?>" class="btn btn-light">&larr; Повернутися до каталогу</a></p>

<?php require __DIR__ . '/includes/footer.php'; ?>

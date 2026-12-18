<?php

require_once __DIR__ . '/../includes/auth.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    csrf_check();
    $id = (int)$_POST['delete_id'];

    $stmt = db()->prepare('SELECT image FROM cars WHERE id = ?');
    $stmt->execute([$id]);
    $image = $stmt->fetchColumn();

    db()->prepare('DELETE FROM cars WHERE id = ?')->execute([$id]);

    if ($image && str_starts_with($image, 'car_') && is_file(UPLOAD_DIR . $image)) {
        unlink(UPLOAD_DIR . $image);
    }

    flash('Автомобіль видалено.');
    redirect('admin/cars.php');
}

$q = trim($_GET['q'] ?? '');
$sql = 'SELECT c.id, c.model, c.year, c.price, c.fuel, c.image, b.name AS brand, cat.name AS category
          FROM cars c
          JOIN brands b       ON b.id = c.brand_id
          JOIN categories cat ON cat.id = c.category_id';
$params = [];
if ($q !== '') {
    $sql   .= ' WHERE c.model LIKE ? OR b.name LIKE ?';
    $params = ['%' . $q . '%', '%' . $q . '%'];
}
$sql .= ' ORDER BY c.id';
$stmt = db()->prepare($sql);
$stmt->execute($params);
$cars = $stmt->fetchAll();

$pageTitle = 'Автомобілі';
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/admin_menu.php';
?>

<h2>Керування автомобілями</h2>

<div class="toolbar">
    <a href="car_form.php" class="btn">+ Додати автомобіль</a>
    <form method="get" class="inline-form">
        <input type="search" name="q" value="<?= h($q) ?>" placeholder="Пошук за назвою">
        <button type="submit" class="btn btn-light">Знайти</button>
    </form>
</div>

<table class="admin-table">
    <thead>
        <tr>
            <th>ID</th><th>Фото</th><th>Автомобіль</th><th>Категорія</th>
            <th>Рік</th><th>Пальне</th><th>Ціна</th><th>Дії</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($cars as $car): ?>
        <tr>
            <td><?= $car['id'] ?></td>
            <td><img class="thumb" src="<?= car_image($car['image']) ?>" alt=""></td>
            <td><?= h($car['brand'] . ' ' . $car['model']) ?></td>
            <td><?= h($car['category']) ?></td>
            <td><?= (int)$car['year'] ?></td>
            <td><?= h($car['fuel']) ?></td>
            <td><?= format_price($car['price']) ?></td>
            <td class="actions">
                <a href="car_form.php?id=<?= $car['id'] ?>" class="btn btn-small">Редагувати</a>
                <form method="post" data-confirm="Видалити автомобіль <?= h($car['brand'] . ' ' . $car['model']) ?>?">
                    <?= csrf_field() ?>
                    <input type="hidden" name="delete_id" value="<?= $car['id'] ?>">
                    <button type="submit" class="btn btn-small btn-danger">Видалити</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    <?php if (!$cars): ?>
        <tr><td colspan="8">Автомобілів не знайдено.</td></tr>
    <?php endif; ?>
    </tbody>
</table>

<?php require __DIR__ . '/../includes/footer.php'; ?>

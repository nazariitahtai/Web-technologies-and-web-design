<?php

require_once __DIR__ . '/includes/auth.php';
require_login();

$catId    = (int)($_GET['cat'] ?? 0);
$q        = trim($_GET['q'] ?? '');
$brandId  = (int)($_GET['brand'] ?? 0);
$fuel     = $_GET['fuel'] ?? '';
$priceMin = $_GET['price_min'] ?? '';
$priceMax = $_GET['price_max'] ?? '';
$sort     = $_GET['sort'] ?? 'new';

$sorts = [
    'new'        => ['Спочатку нові',        'c.year DESC, c.id DESC'],
    'price_asc'  => ['Ціна: від дешевих',    'c.price ASC'],
    'price_desc' => ['Ціна: від дорогих',    'c.price DESC'],
    'name'       => ['За назвою (А-Я)',      'b.name ASC, c.model ASC'],
];
if (!isset($sorts[$sort])) {
    $sort = 'new';
}

$where  = [];
$params = [];

if ($catId > 0) {
    $where[]        = 'c.category_id = :cat';
    $params[':cat'] = $catId;
}
if ($q !== '') {
    $where[]      = 'c.model LIKE :q';
    $params[':q'] = '%' . $q . '%';
}
if ($brandId > 0) {
    $where[]          = 'c.brand_id = :brand';
    $params[':brand'] = $brandId;
}
if (in_array($fuel, FUEL_TYPES, true)) {
    $where[]         = 'c.fuel = :fuel';
    $params[':fuel'] = $fuel;
} else {
    $fuel = '';
}
if ($priceMin !== '' && is_numeric($priceMin)) {
    $where[]         = 'c.price >= :pmin';
    $params[':pmin'] = (float)$priceMin;
}
if ($priceMax !== '' && is_numeric($priceMax)) {
    $where[]         = 'c.price <= :pmax';
    $params[':pmax'] = (float)$priceMax;
}

$sql = 'SELECT c.id, c.model, c.year, c.price, c.fuel, c.transmission, c.power_hp, c.image,
               b.name AS brand, cat.name AS category
          FROM cars c
          JOIN brands b       ON b.id = c.brand_id
          JOIN categories cat ON cat.id = c.category_id';
if ($where) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}
$sql .= ' ORDER BY ' . $sorts[$sort][1];

$stmt = db()->prepare($sql);
$stmt->execute($params);
$cars = $stmt->fetchAll();

$categories = db()->query(
    'SELECT cat.id, cat.name, COUNT(c.id) AS cnt
       FROM categories cat LEFT JOIN cars c ON c.category_id = cat.id
      GROUP BY cat.id, cat.name ORDER BY cat.id'
)->fetchAll();
$totalCars = array_sum(array_column($categories, 'cnt'));
$brands    = db()->query('SELECT id, name FROM brands ORDER BY name')->fetchAll();

$currentCat = null;
foreach ($categories as $c) {
    if ((int)$c['id'] === $catId) {
        $currentCat = $c;
    }
}

$pageTitle = $currentCat ? $currentCat['name'] : 'Каталог';
require __DIR__ . '/includes/header.php';
?>

<h2><?= $currentCat ? h($currentCat['name']) : 'Каталог легкових автомобілів' ?></h2>

<div class="catalog">

    <aside class="sidebar">
        <h3>Категорії</h3>
        <ul>
            <li><a href="catalog.php" class="<?= $catId === 0 ? 'active' : '' ?>">Усі автомобілі <span><?= $totalCars ?></span></a></li>
            <?php foreach ($categories as $c): ?>
                <li>
                    <a href="catalog.php?cat=<?= $c['id'] ?>" class="<?= (int)$c['id'] === $catId ? 'active' : '' ?>">
                        <?= h($c['name']) ?> <span><?= (int)$c['cnt'] ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </aside>

    <section class="catalog-main">

        <form method="get" class="filters" id="filterForm" novalidate>
            <?php if ($catId): ?><input type="hidden" name="cat" value="<?= $catId ?>"><?php endif; ?>

            <div class="field field-search">
                <label for="q">Пошук за назвою</label>
                <input type="search" id="q" name="q" value="<?= h($q) ?>" placeholder="Напр.: Camry, Civic">
            </div>

            <div class="field">
                <label for="brand">Виробник</label>
                <select id="brand" name="brand">
                    <option value="0">Усі виробники</option>
                    <?php foreach ($brands as $b): ?>
                        <option value="<?= $b['id'] ?>" <?= (int)$b['id'] === $brandId ? 'selected' : '' ?>><?= h($b['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="field">
                <label for="fuel">Пальне</label>
                <select id="fuel" name="fuel">
                    <option value="">Будь-яке</option>
                    <?php foreach (FUEL_TYPES as $f): ?>
                        <option <?= $f === $fuel ? 'selected' : '' ?>><?= $f ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="field field-price">
                <label>Ціна, $</label>
                <div class="price-range">
                    <input type="number" name="price_min" id="price_min" min="0" step="100" placeholder="від" value="<?= h($priceMin) ?>">
                    <input type="number" name="price_max" id="price_max" min="0" step="100" placeholder="до" value="<?= h($priceMax) ?>">
                </div>
                <span class="error-msg"></span>
            </div>

            <div class="field">
                <label for="sort">Сортування</label>
                <select id="sort" name="sort">
                    <?php foreach ($sorts as $key => $s): ?>
                        <option value="<?= $key ?>" <?= $key === $sort ? 'selected' : '' ?>><?= $s[0] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="filter-buttons">
                <button type="submit" class="btn">Знайти</button>
                <a href="catalog.php<?= $catId ? '?cat=' . $catId : '' ?>" class="btn btn-light">Скинути</a>
            </div>
        </form>

        <p class="found">Знайдено автомобілів: <b><?= count($cars) ?></b>
            <?= $q !== '' ? ' за запитом «' . h($q) . '»' : '' ?></p>

        <?php if (!$cars): ?>
            <div class="empty">За вказаними умовами автомобілів не знайдено. Змініть параметри пошуку.</div>
        <?php else: ?>
            <div class="photorow">
                <?php foreach ($cars as $car): ?>
                    <div class="photo car-card">
                        <a href="car.php?id=<?= $car['id'] ?>">
                            <img src="<?= car_image($car['image']) ?>" alt="<?= h($car['brand'] . ' ' . $car['model']) ?>">
                        </a>
                        <p><?= h($car['brand'] . ' ' . $car['model']) ?></p>
                        <div class="car-meta">
                            <?= (int)$car['year'] ?> р. · <?= h($car['fuel']) ?> · <?= (int)$car['power_hp'] ?> к.с.
                        </div>
                        <div class="price"><?= format_price($car['price']) ?></div>
                        <a href="car.php?id=<?= $car['id'] ?>" class="btn btn-small">Детальніше</a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>

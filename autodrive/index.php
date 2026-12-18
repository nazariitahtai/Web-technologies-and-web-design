<?php

require_once __DIR__ . '/includes/auth.php';

$categories = db()->query(
    'SELECT cat.id, cat.name, cat.description, cat.image, COUNT(c.id) AS cars_count
       FROM categories cat
       LEFT JOIN cars c ON c.category_id = cat.id
      GROUP BY cat.id, cat.name, cat.description, cat.image
      ORDER BY cat.id'
)->fetchAll();

$stats = db()->query(
    'SELECT COUNT(*) AS total, MIN(price) AS min_price, COUNT(DISTINCT brand_id) AS brands FROM cars'
)->fetch();

$pageTitle = 'Головна';
$bigHeader = true;
require __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <h1>Ласкаво просимо до AutoDrive!</h1>
    <p>
        AutoDrive - електронний каталог легкових автомобілів. Тут ви знайдете седани, хетчбеки,
        кросовери та електромобілі популярних виробників з докладними технічними характеристиками та цінами.
    </p>

    <div class="stats">
        <div class="stat"><span><?= (int)$stats['total'] ?></span>автомобілів у каталозі</div>
        <div class="stat"><span><?= count($categories) ?></span>категорії</div>
        <div class="stat"><span><?= (int)$stats['brands'] ?></span>виробників</div>
        <div class="stat"><span>від <?= format_price($stats['min_price']) ?></span>ціна</div>
    </div>

    <?php if (!is_logged_in()): ?>
        <div class="notice">
            Перегляд каталогу доступний лише зареєстрованим користувачам.
            <div class="hero-buttons">
                <a href="register.php" class="btn">Зареєструватися</a>
                <a href="login.php" class="btn btn-light">Увійти</a>
            </div>
        </div>
    <?php else: ?>
        <div class="hero-buttons">
            <a href="catalog.php" class="btn">Перейти до каталогу</a>
        </div>
    <?php endif; ?>
</section>

<h2>Категорії автомобілів</h2>
<div class="photorow">
    <?php foreach ($categories as $cat): ?>
        <?php $link = is_logged_in() ? 'catalog.php?cat=' . $cat['id'] : 'login.php'; ?>
        <a class="photo category-card" href="<?= $link ?>">
            <img src="<?= car_image($cat['image']) ?>" alt="<?= h($cat['name']) ?>">
            <p><?= h($cat['name']) ?></p>
            <span class="muted"><?= h($cat['description']) ?></span>
            <span class="badge"><?= (int)$cat['cars_count'] ?> авто</span>
        </a>
    <?php endforeach; ?>
</div>

<div class="about" id="about">
    <h2>Про AutoDrive</h2>
    <p>
        Сайт розроблено як web-орієнтовану інформаційну систему для електронної торгівлі легковими
        автомобілями. Зареєстровані користувачі можуть переглядати автомобілі за категоріями,
        шукати модель за назвою, фільтрувати пропозиції за виробником, типом пального та ціною,
        а також переглядати докладну інформацію про кожен автомобіль.
    </p>
    <p>
        Інформація зберігається у базі даних MySQL, а адміністратор сайту керує каталогом
        через окрему панель адміністрування.
    </p>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>

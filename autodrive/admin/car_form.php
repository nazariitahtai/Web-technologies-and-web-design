<?php

require_once __DIR__ . '/../includes/auth.php';
require_admin();

$id     = (int)($_GET['id'] ?? 0);
$isEdit = $id > 0;
$errors = [];

$car = [
    'category_id' => '', 'brand_id' => '', 'model' => '', 'year' => date('Y'),
    'price' => '', 'engine' => '', 'power_hp' => '', 'fuel' => 'Бензин',
    'transmission' => 'Автоматична', 'drive' => 'Передній', 'color' => '',
    'description' => '', 'image' => null,
];

if ($isEdit) {
    $stmt = db()->prepare('SELECT * FROM cars WHERE id = ?');
    $stmt->execute([$id]);
    $car = $stmt->fetch();
    if (!$car) {
        flash('Автомобіль не знайдено.', 'error');
        redirect('admin/cars.php');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();

    foreach (['category_id', 'brand_id', 'model', 'year', 'price', 'engine', 'power_hp',
              'fuel', 'transmission', 'drive', 'color', 'description'] as $field) {
        $car[$field] = trim($_POST[$field] ?? '');
    }

    if ((int)$car['category_id'] <= 0)                      $errors['category_id'] = 'Оберіть категорію.';
    if ((int)$car['brand_id'] <= 0)                         $errors['brand_id'] = 'Оберіть виробника.';
    if ($car['model'] === '' || mb_strlen($car['model']) > 100) $errors['model'] = 'Вкажіть назву моделі (до 100 символів).';
    $maxYear = (int)date('Y') + 1;
    if (!ctype_digit($car['year']) || $car['year'] < 1950 || $car['year'] > $maxYear)
        $errors['year'] = "Рік має бути від 1950 до $maxYear.";
    if (!is_numeric($car['price']) || $car['price'] <= 0 || $car['price'] > 10000000)
        $errors['price'] = 'Ціна має бути додатним числом.';
    if ($car['engine'] === '')                              $errors['engine'] = 'Вкажіть двигун (напр. 2.0 л).';
    if (!ctype_digit($car['power_hp']) || $car['power_hp'] < 30 || $car['power_hp'] > 2000)
        $errors['power_hp'] = 'Потужність: від 30 до 2000 к.с.';
    if (!in_array($car['fuel'], FUEL_TYPES, true))          $errors['fuel'] = 'Невірний тип пального.';
    if (!in_array($car['transmission'], TRANSMISSIONS, true)) $errors['transmission'] = 'Невірний тип КПП.';
    if (!in_array($car['drive'], DRIVES, true))             $errors['drive'] = 'Невірний тип приводу.';
    if ($car['color'] === '')                               $errors['color'] = 'Вкажіть колір.';

    $uploadError = null;
    $newImage = upload_car_image($_FILES['image'] ?? ['error' => UPLOAD_ERR_NO_FILE], $uploadError);
    if ($uploadError) {
        $errors['image'] = $uploadError;
    }
    if ($newImage) {
        $car['image'] = $newImage;
    }

    if (!$errors) {
        $values = [
            (int)$car['category_id'], (int)$car['brand_id'], $car['model'], (int)$car['year'],
            (float)$car['price'], $car['engine'], (int)$car['power_hp'], $car['fuel'],
            $car['transmission'], $car['drive'], $car['color'], $car['description'], $car['image'],
        ];

        if ($isEdit) {
            $values[] = $id;
            db()->prepare(
                'UPDATE cars SET category_id = ?, brand_id = ?, model = ?, year = ?, price = ?, engine = ?,
                        power_hp = ?, fuel = ?, transmission = ?, drive = ?, color = ?, description = ?, image = ?
                  WHERE id = ?'
            )->execute($values);
            flash('Зміни збережено.');
        } else {
            db()->prepare(
                'INSERT INTO cars (category_id, brand_id, model, year, price, engine, power_hp, fuel,
                                   transmission, drive, color, description, image)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
            )->execute($values);
            flash('Автомобіль додано до каталогу.');
        }
        redirect('admin/cars.php');
    }
}

$categories = get_categories();
$brands     = db()->query('SELECT id, name FROM brands ORDER BY name')->fetchAll();

$pageTitle = $isEdit ? 'Редагування автомобіля' : 'Новий автомобіль';
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/admin_menu.php';

function err(array $errors, string $field): string
{
    return '<span class="error-msg">' . h($errors[$field] ?? '') . '</span>';
}
?>

<h2><?= $pageTitle ?></h2>

<form method="post" enctype="multipart/form-data" class="admin-form" id="carForm" novalidate>
    <?= csrf_field() ?>

    <div class="form-grid">
        <div class="field">
            <label for="category_id">Категорія *</label>
            <select id="category_id" name="category_id">
                <option value="">— оберіть —</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= (int)$car['category_id'] === (int)$c['id'] ? 'selected' : '' ?>><?= h($c['name']) ?></option>
                <?php endforeach; ?>
            </select>
            <?= err($errors, 'category_id') ?>
        </div>

        <div class="field">
            <label for="brand_id">Виробник *</label>
            <select id="brand_id" name="brand_id">
                <option value="">— оберіть —</option>
                <?php foreach ($brands as $b): ?>
                    <option value="<?= $b['id'] ?>" <?= (int)$car['brand_id'] === (int)$b['id'] ? 'selected' : '' ?>><?= h($b['name']) ?></option>
                <?php endforeach; ?>
            </select>
            <?= err($errors, 'brand_id') ?>
        </div>

        <div class="field">
            <label for="model">Модель *</label>
            <input type="text" id="model" name="model" value="<?= h($car['model']) ?>" maxlength="100">
            <?= err($errors, 'model') ?>
        </div>

        <div class="field">
            <label for="year">Рік випуску *</label>
            <input type="number" id="year" name="year" value="<?= h($car['year']) ?>" min="1950" max="<?= date('Y') + 1 ?>">
            <?= err($errors, 'year') ?>
        </div>

        <div class="field">
            <label for="price">Ціна, $ *</label>
            <input type="number" id="price" name="price" value="<?= h($car['price']) ?>" min="1" step="0.01">
            <?= err($errors, 'price') ?>
        </div>

        <div class="field">
            <label for="engine">Двигун *</label>
            <input type="text" id="engine" name="engine" value="<?= h($car['engine']) ?>" placeholder="2.0 л" maxlength="30">
            <?= err($errors, 'engine') ?>
        </div>

        <div class="field">
            <label for="power_hp">Потужність, к.с. *</label>
            <input type="number" id="power_hp" name="power_hp" value="<?= h($car['power_hp']) ?>" min="30" max="2000">
            <?= err($errors, 'power_hp') ?>
        </div>

        <div class="field">
            <label for="color">Колір *</label>
            <input type="text" id="color" name="color" value="<?= h($car['color']) ?>" maxlength="30">
            <?= err($errors, 'color') ?>
        </div>

        <div class="field">
            <label for="fuel">Тип пального</label>
            <select id="fuel" name="fuel">
                <?php foreach (FUEL_TYPES as $v): ?>
                    <option <?= $car['fuel'] === $v ? 'selected' : '' ?>><?= $v ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="field">
            <label for="transmission">Коробка передач</label>
            <select id="transmission" name="transmission">
                <?php foreach (TRANSMISSIONS as $v): ?>
                    <option <?= $car['transmission'] === $v ? 'selected' : '' ?>><?= $v ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="field">
            <label for="drive">Привід</label>
            <select id="drive" name="drive">
                <?php foreach (DRIVES as $v): ?>
                    <option <?= $car['drive'] === $v ? 'selected' : '' ?>><?= $v ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="field">
            <label for="image">Фотографія (JPG, PNG, WEBP, до 3 МБ)</label>
            <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp">
            <?= err($errors, 'image') ?>
        </div>
    </div>

    <div class="field">
        <label for="description">Опис</label>
        <textarea id="description" name="description" rows="5"><?= h($car['description']) ?></textarea>
    </div>

    <div class="preview">
        <img id="imagePreview" src="<?= car_image($car['image']) ?>" alt="Попередній перегляд">
    </div>

    <button type="submit" class="btn"><?= $isEdit ? 'Зберегти зміни' : 'Додати автомобіль' ?></button>
    <a href="cars.php" class="btn btn-light">Скасувати</a>
</form>

<?php require __DIR__ . '/../includes/footer.php'; ?>

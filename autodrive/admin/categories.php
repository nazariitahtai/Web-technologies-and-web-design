<?php

require_once __DIR__ . '/../includes/auth.php';
require_admin();

$errors = [];
$editId = (int)($_GET['edit'] ?? 0);
$form   = ['name' => '', 'description' => '', 'image' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();

    if (isset($_POST['delete_id'])) {
        try {
            db()->prepare('DELETE FROM categories WHERE id = ?')->execute([(int)$_POST['delete_id']]);
            flash('Категорію видалено.');
        } catch (PDOException $e) {
            flash('Неможливо видалити категорію, у якій є автомобілі.', 'error');
        }
        redirect('admin/categories.php');
    }

    $form['name']        = trim($_POST['name'] ?? '');
    $form['description'] = trim($_POST['description'] ?? '');
    $form['image']       = trim($_POST['image'] ?? '');
    $id                  = (int)($_POST['id'] ?? 0);

    if (mb_strlen($form['name']) < 2 || mb_strlen($form['name']) > 50) {
        $errors['name'] = 'Назва категорії: від 2 до 50 символів.';
    } else {
        $stmt = db()->prepare('SELECT COUNT(*) FROM categories WHERE name = ? AND id <> ?');
        $stmt->execute([$form['name'], $id]);
        if ($stmt->fetchColumn() > 0) {
            $errors['name'] = 'Категорія з такою назвою вже існує.';
        }
    }

    if (!$errors) {
        if ($id > 0) {
            db()->prepare('UPDATE categories SET name = ?, description = ?, image = ? WHERE id = ?')
                ->execute([$form['name'], $form['description'], $form['image'] ?: null, $id]);
            flash('Категорію оновлено.');
        } else {
            db()->prepare('INSERT INTO categories (name, description, image) VALUES (?, ?, ?)')
                ->execute([$form['name'], $form['description'], $form['image'] ?: null]);
            flash('Категорію додано.');
        }
        redirect('admin/categories.php');
    }
    $editId = $id;
} elseif ($editId > 0) {
    $stmt = db()->prepare('SELECT name, description, image FROM categories WHERE id = ?');
    $stmt->execute([$editId]);
    $form = $stmt->fetch() ?: $form;
}

$categories = db()->query(
    'SELECT cat.id, cat.name, cat.description, COUNT(c.id) AS cnt
       FROM categories cat LEFT JOIN cars c ON c.category_id = cat.id
      GROUP BY cat.id, cat.name, cat.description ORDER BY cat.id'
)->fetchAll();

$pageTitle = 'Категорії';
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/admin_menu.php';
?>

<h2>Керування категоріями</h2>

<div class="admin-columns">
    <table class="admin-table">
        <thead><tr><th>ID</th><th>Назва</th><th>Опис</th><th>Авто</th><th>Дії</th></tr></thead>
        <tbody>
        <?php foreach ($categories as $c): ?>
            <tr>
                <td><?= $c['id'] ?></td>
                <td><?= h($c['name']) ?></td>
                <td class="small"><?= h(mb_strimwidth((string)$c['description'], 0, 70, '…')) ?></td>
                <td><?= (int)$c['cnt'] ?></td>
                <td class="actions">
                    <a href="?edit=<?= $c['id'] ?>" class="btn btn-small">Редагувати</a>
                    <form method="post" data-confirm="Видалити категорію «<?= h($c['name']) ?>»?">
                        <?= csrf_field() ?>
                        <input type="hidden" name="delete_id" value="<?= $c['id'] ?>">
                        <button type="submit" class="btn btn-small btn-danger">Видалити</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <form method="post" class="admin-form side-form" id="categoryForm" novalidate>
        <h3><?= $editId ? 'Редагування категорії' : 'Нова категорія' ?></h3>
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= $editId ?>">

        <div class="field">
            <label for="name">Назва *</label>
            <input type="text" id="name" name="name" value="<?= h($form['name']) ?>" maxlength="50">
            <span class="error-msg"><?= h($errors['name'] ?? '') ?></span>
        </div>
        <div class="field">
            <label for="description">Опис</label>
            <textarea id="description" name="description" rows="4"><?= h($form['description']) ?></textarea>
        </div>
        <div class="field">
            <label for="image">Фото категорії (ім'я файлу з images/cars)</label>
            <input type="text" id="image" name="image" value="<?= h($form['image']) ?>" placeholder="camry.jpg">
        </div>

        <button type="submit" class="btn"><?= $editId ? 'Зберегти' : 'Додати' ?></button>
        <?php if ($editId): ?><a href="categories.php" class="btn btn-light">Скасувати</a><?php endif; ?>
    </form>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>

<?php

require_once __DIR__ . '/../includes/auth.php';
require_admin();

$errors = [];
$editId = (int)($_GET['edit'] ?? 0);
$form   = ['name' => '', 'country' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();

    if (isset($_POST['delete_id'])) {
        try {
            db()->prepare('DELETE FROM brands WHERE id = ?')->execute([(int)$_POST['delete_id']]);
            flash('Виробника видалено.');
        } catch (PDOException $e) {
            flash('Неможливо видалити виробника, автомобілі якого є в каталозі.', 'error');
        }
        redirect('admin/brands.php');
    }

    $form['name']    = trim($_POST['name'] ?? '');
    $form['country'] = trim($_POST['country'] ?? '');
    $id              = (int)($_POST['id'] ?? 0);

    if (mb_strlen($form['name']) < 2 || mb_strlen($form['name']) > 50) {
        $errors['name'] = 'Назва виробника: від 2 до 50 символів.';
    } else {
        $stmt = db()->prepare('SELECT COUNT(*) FROM brands WHERE name = ? AND id <> ?');
        $stmt->execute([$form['name'], $id]);
        if ($stmt->fetchColumn() > 0) {
            $errors['name'] = 'Такий виробник уже існує.';
        }
    }
    if (mb_strlen($form['country']) < 2) {
        $errors['country'] = 'Вкажіть країну виробника.';
    }

    if (!$errors) {
        if ($id > 0) {
            db()->prepare('UPDATE brands SET name = ?, country = ? WHERE id = ?')
                ->execute([$form['name'], $form['country'], $id]);
            flash('Дані виробника оновлено.');
        } else {
            db()->prepare('INSERT INTO brands (name, country) VALUES (?, ?)')
                ->execute([$form['name'], $form['country']]);
            flash('Виробника додано.');
        }
        redirect('admin/brands.php');
    }
    $editId = $id;
} elseif ($editId > 0) {
    $stmt = db()->prepare('SELECT name, country FROM brands WHERE id = ?');
    $stmt->execute([$editId]);
    $form = $stmt->fetch() ?: $form;
}

$brands = db()->query(
    'SELECT b.id, b.name, b.country, COUNT(c.id) AS cnt
       FROM brands b LEFT JOIN cars c ON c.brand_id = b.id
      GROUP BY b.id, b.name, b.country ORDER BY b.name'
)->fetchAll();

$pageTitle = 'Виробники';
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/admin_menu.php';
?>

<h2>Керування виробниками</h2>

<div class="admin-columns">
    <table class="admin-table">
        <thead><tr><th>ID</th><th>Виробник</th><th>Країна</th><th>Авто</th><th>Дії</th></tr></thead>
        <tbody>
        <?php foreach ($brands as $b): ?>
            <tr>
                <td><?= $b['id'] ?></td>
                <td><?= h($b['name']) ?></td>
                <td><?= h($b['country']) ?></td>
                <td><?= (int)$b['cnt'] ?></td>
                <td class="actions">
                    <a href="?edit=<?= $b['id'] ?>" class="btn btn-small">Редагувати</a>
                    <form method="post" data-confirm="Видалити виробника «<?= h($b['name']) ?>»?">
                        <?= csrf_field() ?>
                        <input type="hidden" name="delete_id" value="<?= $b['id'] ?>">
                        <button type="submit" class="btn btn-small btn-danger">Видалити</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <form method="post" class="admin-form side-form" id="brandForm" novalidate>
        <h3><?= $editId ? 'Редагування виробника' : 'Новий виробник' ?></h3>
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= $editId ?>">

        <div class="field">
            <label for="name">Назва *</label>
            <input type="text" id="name" name="name" value="<?= h($form['name']) ?>" maxlength="50">
            <span class="error-msg"><?= h($errors['name'] ?? '') ?></span>
        </div>
        <div class="field">
            <label for="country">Країна *</label>
            <input type="text" id="country" name="country" value="<?= h($form['country']) ?>" maxlength="50">
            <span class="error-msg"><?= h($errors['country'] ?? '') ?></span>
        </div>

        <button type="submit" class="btn"><?= $editId ? 'Зберегти' : 'Додати' ?></button>
        <?php if ($editId): ?><a href="brands.php" class="btn btn-light">Скасувати</a><?php endif; ?>
    </form>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>

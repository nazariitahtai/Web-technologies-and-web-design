<?php
require_once __DIR__ . '/includes/auth.php';
requireAdmin();

$db = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf();
    $action = $_POST['action'] ?? '';
    $id = (int)($_POST['goodsid'] ?? 0);
    $model = trim($_POST['namemodel'] ?? '');
    $catid = (int)($_POST['catid'] ?? 0);
    $price = (float)str_replace(',', '.', $_POST['price'] ?? '0');
    $description = trim($_POST['description'] ?? '');

    if ($action === 'add' || $action === 'edit') {
        $errors = [];
        if (mb_strlen($model) < 2 || mb_strlen($model) > 100) {
            $errors[] = 'Назва моделі має містити від 2 до 100 символів.';
        }
        if ($catid <= 0) {
            $errors[] = 'Оберіть категорію.';
        }
        if ($price <= 0) {
            $errors[] = 'Ціна має бути більшою за нуль.';
        }
        if ($errors) {
            setFlash('error', implode(' ', $errors));
            redirect($action === 'edit' ? 'goods.php?edit=' . $id : 'goods.php');
        }
    }

    if ($action === 'add') {
        $stmt = $db->prepare('INSERT INTO goods (namemodel, catid, price, description) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('sids', $model, $catid, $price, $description);
        $stmt->execute();
        setFlash('ok', 'Товар додано.');
    } elseif ($action === 'edit') {
        $stmt = $db->prepare('UPDATE goods SET namemodel = ?, catid = ?, price = ?, description = ? WHERE goodsid = ?');
        $stmt->bind_param('sidsi', $model, $catid, $price, $description, $id);
        $stmt->execute();
        setFlash('ok', 'Зміни збережено.');
    } elseif ($action === 'delete') {
        $stmt = $db->prepare('DELETE FROM goods WHERE goodsid = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        setFlash('ok', 'Товар видалено.');
    }

    redirect('goods.php');
}

$editRow = null;
if (isset($_GET['edit'])) {
    $stmt = $db->prepare('SELECT goodsid, namemodel, catid, price, description FROM goods WHERE goodsid = ?');
    $editId = (int)$_GET['edit'];
    $stmt->bind_param('i', $editId);
    $stmt->execute();
    $editRow = $stmt->get_result()->fetch_assoc();
}

$categories = $db->query('SELECT catid, catname FROM categories ORDER BY catid')->fetch_all(MYSQLI_ASSOC);
$goods = $db->query(
    'SELECT g.goodsid, g.namemodel, g.price, c.catname
     FROM goods g JOIN categories c ON c.catid = g.catid
     ORDER BY g.goodsid'
);

$pageTitle = 'Керування товарами';
require __DIR__ . '/includes/header.php';
?>
<h2>Керування товарами</h2>
<div class="grid">
    <div>
        <table class="data">
            <tr><th>ID</th><th>Модель</th><th>Категорія</th><th>Ціна, $</th><th>Дії</th></tr>
            <?php while ($g = $goods->fetch_assoc()): ?>
                <tr>
                    <td><?= e($g['goodsid']) ?></td>
                    <td><?= e($g['namemodel']) ?></td>
                    <td><?= e($g['catname']) ?></td>
                    <td><?= e(number_format((float)$g['price'], 0, ',', ' ')) ?></td>
                    <td class="actions">
                        <a class="btn small" href="goods.php?edit=<?= e($g['goodsid']) ?>">Редагувати</a>
                        <form method="post" onsubmit="return confirm('Видалити товар?');">
                            <?= csrfField() ?>
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="goodsid" value="<?= e($g['goodsid']) ?>">
                            <button type="submit" class="btn small danger">Видалити</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>

    <div class="card">
        <h3><?= $editRow ? 'Редагування товару' : 'Новий товар' ?></h3>
        <form method="post">
            <?= csrfField() ?>
            <input type="hidden" name="action" value="<?= $editRow ? 'edit' : 'add' ?>">
            <?php if ($editRow): ?>
                <input type="hidden" name="goodsid" value="<?= e($editRow['goodsid']) ?>">
            <?php endif; ?>
            <label for="namemodel">Модель *</label>
            <input type="text" name="namemodel" id="namemodel" maxlength="100" required value="<?= e($editRow['namemodel'] ?? '') ?>">
            <label for="catid">Категорія *</label>
            <select name="catid" id="catid" required>
                <option value="">Оберіть категорію</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= e($c['catid']) ?>" <?= (int)($editRow['catid'] ?? 0) === (int)$c['catid'] ? 'selected' : '' ?>><?= e($c['catname']) ?></option>
                <?php endforeach; ?>
            </select>
            <label for="price">Ціна, $ *</label>
            <input type="number" name="price" id="price" step="0.01" min="0.01" required value="<?= e($editRow['price'] ?? '') ?>">
            <label for="description">Опис</label>
            <textarea name="description" id="description" rows="4"><?= e($editRow['description'] ?? '') ?></textarea>
            <button type="submit" class="btn"><?= $editRow ? 'Зберегти' : 'Додати' ?></button>
            <?php if ($editRow): ?>
                <a class="btn light" href="goods.php">Скасувати</a>
            <?php endif; ?>
        </form>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>

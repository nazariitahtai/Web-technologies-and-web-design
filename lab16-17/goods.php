<?php
require_once __DIR__ . '/includes/functions.php';

$db = db();

function goodsRedirect(string $action, int $goodsid): void
{
    redirect($action === 'edit' ? 'goods.php?edit=' . $goodsid : 'goods.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $goodsid = (int)($_POST['goodsid'] ?? 0);

    if ($action === 'delete') {
        $stmt = $db->prepare('SELECT image FROM goods WHERE goodsid = ?');
        $stmt->bind_param('i', $goodsid);
        $stmt->execute();
        $old = $stmt->get_result()->fetch_assoc();

        $stmt = $db->prepare('DELETE FROM goods WHERE goodsid = ?');
        $stmt->bind_param('i', $goodsid);
        $stmt->execute();

        if ($old) {
            deleteImage($old['image']);
        }
        setFlash('ok', 'Товар видалено.');
        redirect('goods.php');
    }

    $name = trim($_POST['namemodel'] ?? '');
    $catid = (int)($_POST['catid'] ?? 0);
    $priceRaw = str_replace(',', '.', trim($_POST['price'] ?? ''));
    $description = trim($_POST['description'] ?? '');
    $price = filter_var($priceRaw, FILTER_VALIDATE_FLOAT);

    if (mb_strlen($name) < 2 || mb_strlen($name) > 100) {
        setFlash('error', 'Назва має містити від 2 до 100 символів.');
        goodsRedirect($action, $goodsid);
    }
    if ($price === false || $price < 0) {
        setFlash('error', 'Вкажіть коректну ціну.');
        goodsRedirect($action, $goodsid);
    }

    $newImage = null;
    $hasFile = isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE;
    if ($hasFile) {
        [$ok, $result] = uploadImage($_FILES['image'], 'goods');
        if (!$ok) {
            setFlash('error', $result);
            goodsRedirect($action, $goodsid);
        }
        $newImage = $result;
    }

    if ($action === 'add') {
        $stmt = $db->prepare('INSERT INTO goods (namemodel, catid, image, price, description) VALUES (?, ?, ?, ?, ?)');
        $stmt->bind_param('sisds', $name, $catid, $newImage, $price, $description);
        $stmt->execute();
        setFlash('ok', 'Товар додано.');
    } elseif ($action === 'edit') {
        $stmt = $db->prepare('SELECT image FROM goods WHERE goodsid = ?');
        $stmt->bind_param('i', $goodsid);
        $stmt->execute();
        $old = $stmt->get_result()->fetch_assoc();
        $image = $newImage ?? ($old['image'] ?? null);

        $stmt = $db->prepare('UPDATE goods SET namemodel = ?, catid = ?, image = ?, price = ?, description = ? WHERE goodsid = ?');
        $stmt->bind_param('sisdsi', $name, $catid, $image, $price, $description, $goodsid);
        $stmt->execute();

        if ($newImage !== null && $old) {
            deleteImage($old['image']);
        }
        setFlash('ok', 'Зміни збережено.');
    }

    redirect('goods.php');
}

$editRow = null;
if (isset($_GET['edit'])) {
    $stmt = $db->prepare('SELECT * FROM goods WHERE goodsid = ?');
    $editId = (int)$_GET['edit'];
    $stmt->bind_param('i', $editId);
    $stmt->execute();
    $editRow = $stmt->get_result()->fetch_assoc();
}

$categories = $db->query('SELECT catid, catname FROM categories ORDER BY catname')->fetch_all(MYSQLI_ASSOC);

$goods = $db->query(
    'SELECT g.goodsid, g.namemodel, g.image, g.price, c.catname
     FROM goods g
     JOIN categories c ON c.catid = g.catid
     ORDER BY g.goodsid'
);

$pageTitle = 'Товари';
require __DIR__ . '/includes/header.php';
?>
<h2>Керування товарами</h2>
<div class="grid">
    <div>
        <table class="data">
            <tr><th>ID</th><th>Фото</th><th>Назва</th><th>Категорія</th><th>Ціна, $</th><th>Дії</th></tr>
            <?php while ($row = $goods->fetch_assoc()): ?>
                <tr>
                    <td><?= e($row['goodsid']) ?></td>
                    <td>
                        <?php if ($row['image'] && is_file(UPLOAD_DIR . $row['image'])): ?>
                            <img class="thumb" src="<?= e(UPLOAD_URL . $row['image']) ?>" alt="<?= e($row['namemodel']) ?>">
                        <?php else: ?>
                            <div class="no-photo">Немає фото</div>
                        <?php endif; ?>
                    </td>
                    <td><?= e($row['namemodel']) ?></td>
                    <td><?= e($row['catname']) ?></td>
                    <td><?= e(number_format((float)$row['price'], 2, '.', ' ')) ?></td>
                    <td class="actions">
                        <a class="btn small" href="goods.php?edit=<?= e($row['goodsid']) ?>">Редагувати</a>
                        <form method="post" onsubmit="return confirm('Видалити товар?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="goodsid" value="<?= e($row['goodsid']) ?>">
                            <button type="submit" class="btn small danger">Видалити</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>

    <div class="card">
        <h3><?= $editRow ? 'Редагування товару' : 'Новий товар' ?></h3>
        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="action" value="<?= $editRow ? 'edit' : 'add' ?>">
            <?php if ($editRow): ?>
                <input type="hidden" name="goodsid" value="<?= e($editRow['goodsid']) ?>">
            <?php endif; ?>

            <label for="namemodel">Назва *</label>
            <input type="text" name="namemodel" id="namemodel" maxlength="100" required value="<?= e($editRow['namemodel'] ?? '') ?>">

            <label for="catid">Категорія *</label>
            <select name="catid" id="catid" required>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= e($category['catid']) ?>" <?= ($editRow['catid'] ?? 0) == $category['catid'] ? 'selected' : '' ?>>
                        <?= e($category['catname']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="price">Ціна, $ *</label>
            <input type="number" name="price" id="price" min="0" step="0.01" required value="<?= e($editRow['price'] ?? '') ?>">

            <label for="description">Опис</label>
            <textarea name="description" id="description"><?= e($editRow['description'] ?? '') ?></textarea>

            <label for="image">Зображення</label>
            <?php if ($editRow && $editRow['image'] && is_file(UPLOAD_DIR . $editRow['image'])): ?>
                <img class="preview" src="<?= e(UPLOAD_URL . $editRow['image']) ?>" alt="Поточне фото">
            <?php endif; ?>
            <input type="file" name="image" id="image" accept="image/*">

            <button type="submit" class="btn"><?= $editRow ? 'Зберегти' : 'Додати' ?></button>
            <?php if ($editRow): ?>
                <a class="btn light" href="goods.php">Скасувати</a>
            <?php endif; ?>
        </form>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>

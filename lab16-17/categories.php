<?php
require_once __DIR__ . '/includes/functions.php';

$db = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $catid = (int)($_POST['catid'] ?? 0);
    $name = trim($_POST['catname'] ?? '');

    try {
        if ($action === 'add' || $action === 'edit') {
            if (mb_strlen($name) < 2 || mb_strlen($name) > 50) {
                setFlash('error', 'Назва категорії має містити від 2 до 50 символів.');
                redirect($action === 'edit' ? 'categories.php?edit=' . $catid : 'categories.php');
            }
        }

        if ($action === 'add') {
            $stmt = $db->prepare('INSERT INTO categories (catname) VALUES (?)');
            $stmt->bind_param('s', $name);
            $stmt->execute();
            setFlash('ok', 'Категорію додано.');
        } elseif ($action === 'edit') {
            $stmt = $db->prepare('UPDATE categories SET catname = ? WHERE catid = ?');
            $stmt->bind_param('si', $name, $catid);
            $stmt->execute();
            setFlash('ok', 'Зміни збережено.');
        } elseif ($action === 'delete') {
            $stmt = $db->prepare('SELECT COUNT(*) FROM goods WHERE catid = ?');
            $stmt->bind_param('i', $catid);
            $stmt->execute();
            $count = $stmt->get_result()->fetch_row()[0];

            if ($count > 0) {
                setFlash('error', 'Неможливо видалити категорію, у якій є товари.');
            } else {
                $stmt = $db->prepare('DELETE FROM categories WHERE catid = ?');
                $stmt->bind_param('i', $catid);
                $stmt->execute();
                setFlash('ok', 'Категорію видалено.');
            }
        }
    } catch (mysqli_sql_exception $exception) {
        if ($exception->getCode() === 1062) {
            setFlash('error', 'Категорія з такою назвою вже існує.');
        } else {
            setFlash('error', 'Помилка бази даних.');
        }
    }

    redirect('categories.php');
}

$editRow = null;
if (isset($_GET['edit'])) {
    $stmt = $db->prepare('SELECT catid, catname FROM categories WHERE catid = ?');
    $editId = (int)$_GET['edit'];
    $stmt->bind_param('i', $editId);
    $stmt->execute();
    $editRow = $stmt->get_result()->fetch_assoc();
}

$categories = $db->query(
    'SELECT c.catid, c.catname, COUNT(g.goodsid) AS total
     FROM categories c
     LEFT JOIN goods g ON g.catid = c.catid
     GROUP BY c.catid, c.catname
     ORDER BY c.catid'
);

$pageTitle = 'Категорії';
require __DIR__ . '/includes/header.php';
?>
<h2>Керування категоріями</h2>
<div class="grid">
    <div>
        <table class="data">
            <tr><th>ID</th><th>Назва</th><th>Товарів</th><th>Дії</th></tr>
            <?php while ($row = $categories->fetch_assoc()): ?>
                <tr>
                    <td><?= e($row['catid']) ?></td>
                    <td><?= e($row['catname']) ?></td>
                    <td><?= e($row['total']) ?></td>
                    <td class="actions">
                        <a class="btn small" href="categories.php?edit=<?= e($row['catid']) ?>">Редагувати</a>
                        <form method="post" onsubmit="return confirm('Видалити категорію?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="catid" value="<?= e($row['catid']) ?>">
                            <button type="submit" class="btn small danger">Видалити</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>

    <div class="card">
        <h3><?= $editRow ? 'Редагування категорії' : 'Нова категорія' ?></h3>
        <form method="post">
            <input type="hidden" name="action" value="<?= $editRow ? 'edit' : 'add' ?>">
            <?php if ($editRow): ?>
                <input type="hidden" name="catid" value="<?= e($editRow['catid']) ?>">
            <?php endif; ?>
            <label for="catname">Назва *</label>
            <input type="text" name="catname" id="catname" maxlength="50" required value="<?= e($editRow['catname'] ?? '') ?>">
            <button type="submit" class="btn"><?= $editRow ? 'Зберегти' : 'Додати' ?></button>
            <?php if ($editRow): ?>
                <a class="btn light" href="categories.php">Скасувати</a>
            <?php endif; ?>
        </form>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>

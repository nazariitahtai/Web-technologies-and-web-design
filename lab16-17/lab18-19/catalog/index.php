<?php
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$db = db();
$catid = (int)($_GET['cat'] ?? 0);

$categories = $db->query('SELECT catid, catname FROM categories ORDER BY catid')->fetch_all(MYSQLI_ASSOC);

if ($catid > 0) {
    $stmt = $db->prepare(
        'SELECT g.goodsid, g.namemodel, g.image, g.price, g.description, c.catname
         FROM goods g JOIN categories c ON c.catid = g.catid
         WHERE g.catid = ? ORDER BY g.goodsid'
    );
    $stmt->bind_param('i', $catid);
    $stmt->execute();
    $goods = $stmt->get_result();
} else {
    $goods = $db->query(
        'SELECT g.goodsid, g.namemodel, g.image, g.price, g.description, c.catname
         FROM goods g JOIN categories c ON c.catid = g.catid
         ORDER BY g.goodsid'
    );
}

$pageTitle = 'Каталог';
require __DIR__ . '/includes/header.php';
?>
<h2>Вітаємо, <?= e($user['name']) ?>!</h2>
<p>
    <a class="btn small <?= $catid === 0 ? '' : 'light' ?>" href="index.php">Усі</a>
    <?php foreach ($categories as $c): ?>
        <a class="btn small <?= $catid === (int)$c['catid'] ? '' : 'light' ?>" href="index.php?cat=<?= e($c['catid']) ?>"><?= e($c['catname']) ?></a>
    <?php endforeach; ?>
</p>
<table class="data">
    <tr>
        <th>Фото</th><th>Модель</th><th>Категорія</th><th>Ціна, $</th><th>Опис</th>
        <?php if (isAdmin()): ?><th>Дії</th><?php endif; ?>
    </tr>
    <?php while ($g = $goods->fetch_assoc()): ?>
        <tr>
            <td>
                <?php if ($g['image'] && is_file(__DIR__ . '/upload/' . $g['image'])): ?>
                    <img class="thumb" src="<?= e(UPLOAD_URL . $g['image']) ?>" alt="<?= e($g['namemodel']) ?>">
                <?php endif; ?>
            </td>
            <td><?= e($g['namemodel']) ?></td>
            <td><?= e($g['catname']) ?></td>
            <td><?= e(number_format((float)$g['price'], 0, ',', ' ')) ?></td>
            <td><?= e($g['description']) ?></td>
            <?php if (isAdmin()): ?>
                <td class="actions">
                    <a class="btn small" href="goods.php?edit=<?= e($g['goodsid']) ?>">Редагувати</a>
                </td>
            <?php endif; ?>
        </tr>
    <?php endwhile; ?>
</table>
<?php require __DIR__ . '/includes/footer.php'; ?>

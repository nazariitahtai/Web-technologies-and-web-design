<?php
$pageTitle = 'Перегляд таблиць';
require __DIR__ . '/includes/header.php';
$db = db();
?>
<div class="card">
    <h2>Інформація про автомобілі</h2>

    <h3>Таблиця categories</h3>
    <?php printTable($db, 'categories'); ?>

    <h3>Таблиця goods</h3>
    <?php printTable($db, 'goods'); ?>

    <h3>Товари разом із назвами категорій</h3>
    <?php
    printResult($db->query(
        'SELECT g.goodsid, g.namemodel, c.catname, g.price
         FROM goods g
         JOIN categories c ON c.catid = g.catid
         ORDER BY c.catname, g.namemodel'
    ));
    ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>

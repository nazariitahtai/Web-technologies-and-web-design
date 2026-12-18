<?php
require_once __DIR__ . '/includes/functions.php';

$db = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = 'BMW 3 Series';
    $catid = 1;
    $price = 30000;
    $description = 'Тестовий запис, доданий сценарієм insert_example.php.';

    $stmt = $db->prepare('INSERT INTO goods (namemodel, catid, price, description) VALUES (?, ?, ?, ?)');
    $stmt->bind_param('sids', $name, $catid, $price, $description);
    $stmt->execute();

    setFlash('ok', 'Запис додано до таблиці goods (id ' . $db->insert_id . ').');
    redirect('insert_example.php');
}

$pageTitle = 'Додавання запису';
require __DIR__ . '/includes/header.php';
?>
<div class="card">
    <h2>Додавання запису до таблиці</h2>
    <form method="post">
        <p>Кнопка додає до таблиці goods автомобіль BMW 3 Series у категорію «Седани».</p>
        <button type="submit" class="btn">Додати запис</button>
    </form>
</div>

<div class="card">
    <h3>Таблиця goods</h3>
    <?php printTable($db, 'goods'); ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>

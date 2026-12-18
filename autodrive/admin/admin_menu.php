<?php

$adminPage = basename($_SERVER['SCRIPT_NAME']);
$adminLinks = [
    'index.php'      => 'Огляд',
    'cars.php'       => 'Автомобілі',
    'categories.php' => 'Категорії',
    'brands.php'     => 'Виробники',
    'users.php'      => 'Користувачі',
];
?>
<nav class="admin-menu">
    <?php foreach ($adminLinks as $file => $label): ?>
        <a href="<?= $file ?>" class="<?= ($adminPage === $file || ($file === 'cars.php' && $adminPage === 'car_form.php')) ? 'active' : '' ?>"><?= $label ?></a>
    <?php endforeach; ?>
</nav>

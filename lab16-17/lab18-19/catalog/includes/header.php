<?php
require_once __DIR__ . '/auth.php';
$flash = takeFlash();
$user = currentUser();
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle ?? 'Каталог автомобілів') ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="top">
    <h1>Каталог автомобілів</h1>
    <nav>
        <?php if ($user): ?>
            <a href="index.php">Каталог</a>
            <a href="profile.php">Профіль</a>
            <?php if (isAdmin()): ?>
                <a href="goods.php">Керування товарами</a>
                <a href="users.php">Користувачі</a>
            <?php endif; ?>
        <?php else: ?>
            <a href="login.php">Вхід</a>
        <?php endif; ?>
    </nav>
    <?php if ($user): ?>
        <div class="userbox">
            <?= e($user['name']) ?>
            <span class="badge <?= e($user['role']) ?>"><?= $user['role'] === 'admin' ? 'адміністратор' : 'користувач' ?></span>
            | <a href="logout.php">Вийти</a>
        </div>
    <?php endif; ?>
</header>
<main>
<?php if ($flash): ?>
    <div class="flash <?= e($flash['type']) ?>"><?= e($flash['text']) ?></div>
<?php endif; ?>

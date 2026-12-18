<?php

$pageTitle = $pageTitle ?? 'AutoDrive';
$bigHeader = $bigHeader ?? false;
$user      = current_user();
$menuCats  = $user ? get_categories() : [];
$flashMsg  = get_flash();
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= h($pageTitle) ?> - AutoDrive</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>css/style.css">
</head>
<body>
<div class="main">

    <header class="header<?= $bigHeader ? '' : ' header-small' ?>">
        <a href="<?= BASE_URL ?>index.php" class="logo">AutoDrive</a>
        <p>Електронний каталог легкових автомобілів</p>
        <?php if ($bigHeader): ?>
            <img src="<?= BASE_URL ?>images/header.jpg" alt="Автомобіль">
        <?php endif; ?>
    </header>

    <nav class="menu">
        <button type="button" class="menu-toggle" id="menuToggle" aria-label="Меню">&#9776; Меню</button>
        <ul id="nav">
            <li><a href="<?= BASE_URL ?>index.php">Головна</a></li>

            <?php if ($user): ?>
                <li>
                    <a href="<?= BASE_URL ?>catalog.php">Каталог</a>
                    <ul>
                        <li><a href="<?= BASE_URL ?>catalog.php">Усі автомобілі</a></li>
                        <?php foreach ($menuCats as $c): ?>
                            <li><a href="<?= BASE_URL ?>catalog.php?cat=<?= $c['id'] ?>"><?= h($c['name']) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </li>
            <?php endif; ?>

            <li><a href="<?= BASE_URL ?>index.php#about">Про нас</a></li>
            <li><a href="#contacts">Контакти</a></li>

            <?php if (!$user): ?>
                <li class="nav-right"><a href="<?= BASE_URL ?>login.php">Вхід</a></li>
                <li><a href="<?= BASE_URL ?>register.php">Реєстрація</a></li>
            <?php else: ?>
                <?php if ($user['role'] === 'admin'): ?>
                    <li class="nav-right"><a href="<?= BASE_URL ?>admin/index.php">Адмін-панель</a></li>
                <?php endif; ?>
                <li class="<?= $user['role'] === 'admin' ? '' : 'nav-right' ?>">
                    <a href="<?= BASE_URL ?>logout.php" title="Вийти з облікового запису">
                        &#128100; <?= h($user['login']) ?> (вийти)
                    </a>
                </li>
            <?php endif; ?>
        </ul>
    </nav>

    <main class="content">
        <?php if ($flashMsg): ?>
            <div class="flash flash-<?= h($flashMsg['type']) ?>"><?= h($flashMsg['message']) ?></div>
        <?php endif; ?>

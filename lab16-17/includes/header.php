<?php
require_once __DIR__ . '/functions.php';
$flash = takeFlash();
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle ?? 'Лабораторна робота 16-17') ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="top">
    <h1>Каталог автомобілів</h1>
    <nav>
        <a href="index.php">Головна</a>
        <a href="upload.php">Завантаження файлу</a>
        <a href="view.php">Перегляд таблиць</a>
        <a href="insert_example.php">Додавання запису</a>
        <a href="categories.php">Категорії</a>
        <a href="goods.php">Товари</a>
    </nav>
</header>
<main>
<?php if ($flash): ?>
    <div class="flash <?= e($flash['type']) ?>"><?= e($flash['text']) ?></div>
<?php endif; ?>

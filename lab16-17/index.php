<?php
$pageTitle = 'Лабораторна робота 16-17';
require __DIR__ . '/includes/header.php';
?>
<div class="card">
    <h2>Лабораторна робота №16-17</h2>
    <p>Взаємодія РНР-сценаріїв з файловою системою та базами даних. Електронний каталог легкових автомобілів (варіант 17).</p>
    <table class="data">
        <tr><th>Сторінка</th><th>Призначення</th></tr>
        <tr><td><a href="upload.php">upload.php</a></td><td>Завантаження зображення на сервер</td></tr>
        <tr><td><a href="view.php">view.php</a></td><td>Виведення вмісту таблиць бази даних на web-сторінку</td></tr>
        <tr><td><a href="insert_example.php">insert_example.php</a></td><td>Додавання запису до таблиці</td></tr>
        <tr><td><a href="categories.php">categories.php</a></td><td>Адміністрування таблиці категорій</td></tr>
        <tr><td><a href="goods.php">goods.php</a></td><td>Адміністрування таблиці товарів із завантаженням фото</td></tr>
    </table>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>

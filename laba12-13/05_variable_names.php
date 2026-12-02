<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Змінні, що містять імена інших змінних</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Змінні, що містять імена інших змінних</h1>
<?php
$apples = 4;
$oranges = 3;

$fruitname = "oranges";
echo "Кількість апельсинів: {$$fruitname}.<br>";

$fruitname = "apples";
echo "Кількість яблук: {$$fruitname}.<br>";
?>
</body>
</html>

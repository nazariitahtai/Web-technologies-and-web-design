<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Використання циклу DO-WHILE</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Використання циклу DO-WHILE</h1>
<?php
$valute = 1;
$i = 1;

do {
    $valute *= 2;
    $i += 1;
    echo "Число " . $valute . "<br>";
} while ($i <= 10);
?>
</body>
</html>

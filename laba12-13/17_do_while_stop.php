<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Зупинка циклу, коли значення дорівнює 4</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Зупинка циклу, коли значення дорівнює 4</h1>
<?php
$valute = 1;
$i = 1;

do {
    $valute *= 2;
    $i += 1;

    if ($valute == 4) {
        echo "Кінець циклу";
        break;
    }

    echo "Число " . $valute . "<br>";
} while ($i <= 10);
?>
</body>
</html>

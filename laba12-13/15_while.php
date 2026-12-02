<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Використання циклу WHILE</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Використання циклу WHILE</h1>
<?php
$valute = 1;
$i = 1;

while ($i <= 10) {
    $valute *= 2;
    $i += 1;
    echo "Число " . $valute . "<br>";
}
?>
</body>
</html>

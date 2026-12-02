<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Використання констант</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Використання констант</h1>
<?php
define("pi", 3.14);
define("adresa", "Sumy, Kirova Street, 10");

echo "Математична константа Пі дорівнює ", pi, "<br>";
echo "Рядкова константа адреса приймає значення ", adresa, "<br>";
?>
</body>
</html>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Використання оператора if-else</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Використання оператора if-else</h1>
<?php
$temperature = 27;

echo "Температура: $temperature<br>";

if ($temperature >= 25 && $temperature <= 30) {
    echo "Температура комфортна";
} else {
    echo "Температура не комфортна";
}
?>
</body>
</html>

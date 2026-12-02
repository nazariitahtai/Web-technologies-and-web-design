<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Використання оператора switch</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Використання оператора switch</h1>
<?php
$temperature = 28;

echo "Температура: $temperature<br>";

switch ($temperature) {
    case 23:
    case 24:
    case 25:
    case 26:
        echo "Приємна погода";
        break;
    case 27:
    case 28:
    case 29:
    case 30:
        echo "Все ще приємна погода";
        break;
    case 31:
    case 32:
    case 33:
        echo "Становится жарковато";
        break;
    default:
        echo "Значення поза діапазоном";
}
?>
</body>
</html>

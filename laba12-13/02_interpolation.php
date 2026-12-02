<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Інтерполяція змінних</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Інтерполяція змінних</h1>
<?php
echo "Приймаємо кількість яблук - 1.<br>";
$apples = 1;
echo "Кількість яблук: ", $apples, "<br>";
echo "Додаємо 3 яблука.<br>";
$apples = $apples + 3;
echo "Тепер кількість яблук: $apples";
?>
</body>
</html>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Завдання 3. Масив чисел (варіант 17)</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Завдання 3. Масив чисел (варіант 17)</h1>
<?php
$numbers = [4, 9, 15, 2, 12, 7, 18, 5, 21, 10];
$replaced = [];

echo "<h3>Початковий масив</h3>";
echo "<table><tr><th>Номер</th><th>Значення</th></tr>";
foreach ($numbers as $i => $value) {
    echo "<tr><td>$i</td><td>$value</td></tr>";
}
echo "</table>";

for ($i = 0; $i < count($numbers); $i++) {
    if ($numbers[$i] % 3 == 0) {
        $numbers[$i] = 5;
        $replaced[$i] = $numbers[$i];
    }
}

echo "<h3>Масив після заміни елементів, кратних 3, на число 5</h3>";
echo "<table><tr><th>Номер</th><th>Значення</th></tr>";
foreach ($numbers as $i => $value) {
    if (isset($replaced[$i])) {
        echo "<tr class=\"mark\"><td>$i</td><td>$value</td></tr>";
    } else {
        echo "<tr><td>$i</td><td>$value</td></tr>";
    }
}
echo "</table>";

echo "<h3>Замінені елементи</h3>";
echo "<table><tr><th>Номер</th><th>Нове значення</th></tr>";
foreach ($replaced as $i => $value) {
    echo "<tr><td>$i</td><td>$value</td></tr>";
}
echo "</table>";
?>
</body>
</html>

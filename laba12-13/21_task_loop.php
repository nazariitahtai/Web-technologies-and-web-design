<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Завдання 2. Сума квадратів менша за N (варіант 17)</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Завдання 2. Сума квадратів менша за N (варіант 17)</h1>
<?php
$N = 100;
$n = 0;
$sum = 0;

echo "<table>";
echo "<tr><th>n</th><th>n&sup2;</th><th>Сума квадратів 1..n</th></tr>";

while ($sum + ($n + 1) * ($n + 1) < $N) {
    $n++;
    $sum += $n * $n;
    echo "<tr><td>$n</td><td>", $n * $n, "</td><td>$sum</td></tr>";
}

echo "</table>";
echo "Найбільше n, при якому сума квадратів менша за $N: n = $n (сума = $sum)";
?>
</body>
</html>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Завдання 1. Обчислення за умовою (варіант 17)</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Завдання 1. Обчислення за умовою (варіант 17)</h1>
<?php
$pairs = [[6, 3], [4, 4], [2, 5]];

echo "<table>";
echo "<tr><th>a</th><th>b</th><th>Умова</th><th>X</th></tr>";

foreach ($pairs as $pair) {
    $a = $pair[0];
    $b = $pair[1];

    if ($a > $b) {
        $condition = "a &gt; b";
        $x = 2 * $a / $b + 1;
    } elseif ($a == $b) {
        $condition = "a = b";
        $x = -445;
    } else {
        $condition = "a &lt; b";
        $x = ($b + 5) / $a;
    }

    echo "<tr><td>$a</td><td>$b</td><td>$condition</td><td>", round($x, 2), "</td></tr>";
}

echo "</table>";
?>
</body>
</html>

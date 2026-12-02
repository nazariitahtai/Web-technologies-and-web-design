<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Інкремент і складене присвоєння</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Інкремент і складене присвоєння</h1>
<?php
$b = $a = 5;
$c = $a++;
$e = $d = ++$b;
$d = 2 * ($d++);
$g = 2 * (++$e);
$h = $g += 10;
echo $h;
?>
</body>
</html>

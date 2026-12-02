<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Визначення типів змінних</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Визначення типів змінних</h1>
<?php
$a = 121;
$b = "abc";
$c = TRUE;

echo $a . " - ";
echo gettype($a) . "<br>";
echo $b . " - ";
echo gettype($b) . "<br>";
echo $c . " - ";
echo gettype($c) . "<br>";
?>
</body>
</html>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Зміна типу даних змінної</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Зміна типу даних змінної</h1>
<?php
$str = "15000";
$new_str = (int) $str;
$a = 10000;
echo $new_str + $a;
?>
</body>
</html>

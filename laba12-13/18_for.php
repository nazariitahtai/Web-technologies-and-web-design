<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Використання циклу FOR</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Використання циклу FOR</h1>
<?php
echo "Варіант 1: ";
for ($i = 1; $i <= 10; $i++) {
    echo $i, " ";
}

echo "<br>Варіант 2: ";
for ($i = 1; ; $i++) {
    if ($i > 10) {
        break;
    }
    echo $i, " ";
}
?>
</body>
</html>

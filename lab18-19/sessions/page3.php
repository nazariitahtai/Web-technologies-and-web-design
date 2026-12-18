<?php
session_start();
$before = $_SESSION['test'] ?? 'змінну не задано';
unset($_SESSION['test']);
$after = $_SESSION['test'] ?? 'змінну не задано';
session_destroy();
?>
<!DOCTYPE html>
<html lang="uk">
<head>
<meta charset="UTF-8">
<title>Сторінка 3</title>
</head>
<body>
<h2>Сторінка 3</h2>
<p>Значення $_SESSION['test'] до unset(): <?php echo $before; ?></p>
<p>Значення $_SESSION['test'] після unset(): <?php echo $after; ?></p>
<p>Сеанс знищено функцією session_destroy().</p>
<a href="page2.php">Повернутися на сторінку 2</a>
</body>
</html>

<?php
session_start();
?>
<!DOCTYPE html>
<html lang="uk">
<head>
<meta charset="UTF-8">
<title>Сторінка 2</title>
</head>
<body>
<h2>Сторінка 2</h2>
<p>Ідентифікатор сеансу: <?php echo session_id(); ?></p>
<p>Ви перейшли на другу сторінку. Виведемо на екран змінну, задану на першій сторінці:<br>
<?php echo $_SESSION['test'] ?? 'змінну не задано'; ?></p>
<a href="page3.php">Перейти на сторінку 3</a>
</body>
</html>

<?php
session_start();
$_SESSION['test'] = 'Hello world!';
?>
<!DOCTYPE html>
<html lang="uk">
<head>
<meta charset="UTF-8">
<title>Сторінка 1</title>
</head>
<body>
<h2>Сторінка 1</h2>
<p>Ідентифікатор сеансу: <?php echo session_id(); ?></p>
<p>The content of session variable<br>
<?php echo $_SESSION['test']; ?></p>
<a href="page2.php">Перейти на сторінку 2</a>
</body>
</html>

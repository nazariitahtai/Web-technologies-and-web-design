<?php
session_start();
?>
<!DOCTYPE html>
<html lang="uk">
<head>
<meta charset="UTF-8">
<title>Передача ідентифікатора сеансу без cookies</title>
</head>
<body>
<center>
<h1>Передача ідентифікатора сеансу без cookies</h1>
<?php
$_SESSION['temperature'] = '36.6';
echo 'Температура: ' . $_SESSION['temperature'];
?>
<br>
Для відображення температури на наступній сторінці натисніть OK:
<form action="phpsession2.php" method="post">
<input type="hidden" name="PHPSESSID" value="<?php echo session_id(); ?>">
<input type="submit" value="OK">
</form>
</center>
</body>
</html>

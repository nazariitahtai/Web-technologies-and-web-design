<?php
session_start();
$name = $_POST['user_name'] ?? '';
$pass = $_POST['user_pass'] ?? '';
if ($name === 'user' && $pass === '111') {
    $_SESSION['logged_user'] = $name;
    header('Location: secretplace.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
<meta charset="UTF-8">
<title>Помилка авторизації</title>
</head>
<body>
Ви ввели неправильний пароль!<br>
<a href="index.php">Повернутися до форми</a>
</body>
</html>

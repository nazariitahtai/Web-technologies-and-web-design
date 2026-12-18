<?php
if (isset($_POST['PHPSESSID']) && preg_match('/^[a-zA-Z0-9,-]{22,128}$/', $_POST['PHPSESSID'])) {
    session_id($_POST['PHPSESSID']);
}
session_start();
?>
<!DOCTYPE html>
<html lang="uk">
<head>
<meta charset="UTF-8">
<title>Зчитування даних сеансу</title>
</head>
<body>
<center>
<h1>Зчитування даних сеансу</h1>
<?php
if (isset($_SESSION['temperature'])) {
    echo 'Значення температури складає ' . $_SESSION['temperature'];
}
?>
</center>
</body>
</html>

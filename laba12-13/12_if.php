<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Використання оператора if</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Використання оператора if</h1>
<?php
$minutes = 4;

if ($minutes > 3) {
    echo "Ваш час вичерпано!<br>";
    echo "Будь ласка, покладіть слухавку.";
    $hang_up_now = TRUE;
}
?>
</body>
</html>

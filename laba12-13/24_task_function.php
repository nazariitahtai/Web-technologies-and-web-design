<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Гіперпосилання зі скороченим текстом (варіант 17)</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Гіперпосилання зі скороченим текстом (варіант 17)</h1>
<?php
function shortLink($text, $length, $url)
{
    if (mb_strlen($text) > $length) {
        $text = mb_substr($text, 0, $length) . "...";
    }

    return "<a href=\"$url\">$text</a>";
}

$title = "Сумський державний університет - офіційний сайт";
$url = "https://sumdu.edu.ua";

echo "<p>Повний текст: $title</p>";
echo "<p>", shortLink($title, 15, $url), "</p>";
echo "<p>", shortLink($title, 30, $url), "</p>";
echo "<p>", shortLink("СумДУ", 30, $url), "</p>";
?>
</body>
</html>

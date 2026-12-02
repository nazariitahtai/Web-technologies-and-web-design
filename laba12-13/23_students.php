<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Середній бал студентів групи</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Середній бал студентів групи</h1>
<?php
$students = [
    "Тахтай" => 4.7,
    "Шевченко" => 4.2,
    "Коваленко" => 3.8,
    "Бондаренко" => 4.5,
    "Мельник" => 3.5,
    "Ткаченко" => 4.0,
    "Кравченко" => 4.9,
    "Олійник" => 3.9
];

function showStudents($students)
{
    echo "<table>";
    echo "<tr><th>Прізвище</th><th>Середній бал</th></tr>";

    foreach ($students as $surname => $grade) {
        echo "<tr><td>$surname</td><td>$grade</td></tr>";
    }

    echo "</table>";
}

function groupAverage($students)
{
    return array_sum($students) / count($students);
}

showStudents($students);
echo "Середній бал групи: ", round(groupAverage($students), 2);
?>
</body>
</html>

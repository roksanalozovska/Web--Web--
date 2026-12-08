<html">
<head>
    <title>Завдання 28</title>
</head>
<body>
<?php
$students = [
    "Лозовська" => 95.5,
    "Статівка" => 97.0,
    "Писана" => 78.5,
    "Сагайдак" => 91.0,
    "Пушкар" => 88.5
];

function showTable($arr) {
    echo "<table border='1' cellpadding='5' cellspacing='0'>";
    echo "<tr><th>Прізвище</th><th>Середній бал</th></tr>";
    foreach ($arr as $surname => $mark) {
        echo "<tr><td>$surname</td><td>$mark</td></tr>";
    }
    echo "</table>";
}

function calcAverage($arr) {
    return array_sum($arr) / count($arr);
}

showTable($students);
echo "<br>Середній бал групи: " . calcAverage($students);
?>
</body>
</html>
<html>
<head>
    <title>Завдання 26 (Варіант 9)</title>
</head>
<body>
<?php
$n = 20;
$sum = 0;
$count = 0;

for ($i = 1; $i <= $n; $i++) {
    $element = 2 * $i - 1;
    $sum += $element;
    $count++;
}

echo "Кількість елементів ряду: $count<br>";
echo "Сума елементів ряду: $sum";
?>
</body>
</html>
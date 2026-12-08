<html>
<head>
    <title>Завдання 27 (Варіант 9)</title>
</head>
<body>
<?php
$A = [12, 5, 28, 3, 19, 41, 7, 15, 30, 10];
$average = array_sum($A) / count($A);

echo "Масив A: " . implode(", ", $A) . "<br>";
echo "Середнє арифметичне: $average<br>";
echo "Елементи, більші за середнє арифметичне: ";

foreach ($A as $value) {
    if ($value > $average) {
        echo $value . " ";
    }
}
?>
</body>
</html>
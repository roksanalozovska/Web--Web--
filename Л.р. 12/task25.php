<html>
<head>
    <title>Завдання 25 (Варіант 9)</title>
</head>
<body>
<?php
$a = 8;
$b = 4;

if ($a > $b) {
    $X = $b * $a + 1;
} elseif ($a == $b) {
    $X = -10;
} else {
    $X = ($a - 5) / $b;
}

echo "При a = $a, b = $b: X = $X";
?>
</body>
</html>
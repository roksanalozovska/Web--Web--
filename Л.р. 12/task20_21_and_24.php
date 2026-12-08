<html>
<head>
    <title>Завдання 20-21, 24</title>
</head>
<body>

<H1>Завдання 20–21. Використання циклу WHILE</H1>
<?php
$valute=1;
$i=1;
while($i<=10)
{
    $valute*=2;
    $i+=1;
    echo "Число " . $valute . "<br />";
}
?>
<hr>

<H1>Завдання 24. Використання циклу FOR</H1>
<?php
// Варіант 1
for ($i = 1; $i <= 10; $i++) {
    echo $i;
}
echo "<br>";
// Варіант 2
for ($i = 1;;$i++) {
    if ($i > 10) break;
    echo $i;
}
?>

</body>
</html>
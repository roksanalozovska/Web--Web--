<html>
<head>
    <title>Завдання 22</title>
</head>
<body>
<H1>Використання циклу DO-WHILE</H1>
<?php
$valute = 1;
$i = 1;
do {
    $valute *= 2;
    $i += 1;
    echo "Число " . $valute . "<br />";
} while ($i <= 10);
?>
</body>
</html>
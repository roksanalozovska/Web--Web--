<html>
<head>
    <title>Завдання 23</title>
</head>
<body>
<H1>Переривання циклу при $valute = 4</H1>
<?php
$valute = 1;
$i = 1;
do {
    $valute *= 2;
    $i += 1;
    echo "Число " . $valute . "<br />";
    if ($valute == 4) {
        echo "Кінець циклу";
        break;
    }
} while ($i <= 10);
?>
</body>
</html>
<html>
<head>
    <title>Завдання 18</title>
</head>
<body>
<?php
$temp = 28;
switch (true) {
    case ($temp >= 23 && $temp <= 26):
        echo "Приємна погода";
        break;
    case ($temp >= 27 && $temp <= 30):
        echo "Все ще приємна погода";
        break;
    case ($temp >= 31 && $temp <= 33):
        echo "Становится жарковато";
        break;
}
?>
</body>
</html>
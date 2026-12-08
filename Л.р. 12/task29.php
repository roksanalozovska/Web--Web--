<html>
<head>
    <title>Завдання 29 (Варіант 9)</title>
</head>
<body>
<?php
function createTable($rows, $cols) {
    echo "<table border='1' cellpadding='8' cellspacing='0'>";
    for ($i = 1; $i <= $rows; $i++) {
        echo "<tr>";
        for ($j = 1; $j <= $cols; $j++) {
            echo "<td>Комірка ($i, $j)</td>";
        }
        echo "</tr>";
    }
    echo "</table>";
}

createTable(4, 5);
?>
</body>
</html>
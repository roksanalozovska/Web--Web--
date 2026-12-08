<html>
<head>
    <title>Завдання 1-9</title>
</head>
<body>

<h3>Завдання 1–2. Присвоєння значень змінним</h3>
<center>
<font color="green"><h1>Присвоєння значення змінним</h1></font>
</center>
<font size="5">
<?php
echo "Приймаємо кількість яблук - 1.<br>";
$apples = 1;
echo "Кількість яблук: ", $apples, "<br>";
echo "Додаємо 3 яблука.<br>";
$apples+=3;
echo "Тепер кількість яблук: ", $apples, "<br>";
?>
</font>
<hr>

<h3>Завдання 3–4. Інтерполяція змінних</h3>
<H1>Інтерполяція змінних</H1>
<?php
echo " Приймаємо кількість яблук - 1.<BR>";
$apples=1;
echo "Кількість яблук: ", $apples, "<BR>";
echo "Додаємо 3 яблука. <BR>";
$apples=$apples+3;
echo "Теперь кількість яблук: $apples";
?>
<hr>

<h3>Завдання 5–6. Функція gettype()</h3>
<?php
echo "Визначення типів змінних <br>";
$a = 121;
$b = "abc";
$c = TRUE;
echo $a." - ";
echo gettype($a)."<br>";
echo $b." - ";
echo gettype($b)."<br>";
echo $c." - ";
echo gettype($c)."<br>";
?>
<hr>

<h3>Завдання 7. Явна зміна типу даних</h3>
<?php
$str = "15000";
$new_str = (integer) $str;
$a=10000;
echo $new_str + $a;
?>
<hr>

<h3>Завдання 8–9. Змінні, що містять імена інших змінних</h3>
<H1>Змінні, що містять в собі імена інших змінних</H1>
<?php
$apples=4;
$oranges=3;
$fruitname="oranges";
echo "Кількість апельсинів: ${$fruitname}.<BR>";
$fruitname="apples";
echo "Кількість яблук: ${$fruitname}.<BR>";
?>

</body>
</html>
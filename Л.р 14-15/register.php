<html>
<head>
<title>Реєстрація користувача - ElectroMarket</title>
</head>
<body>
<h2>Реєстрація покупця (Магазин електрообладнання)</h2>
<form action="register.php" method="post">
    ПІБ: <br><input type="text" name="fullname" size="35" required><br><br>
    Email: <br><input type="email" name="email" size="35" required><br><br>
    Телефон: <br><input type="text" name="phone" size="35" required><br><br>
    Пароль: <br><input type="password" name="password" size="35" required><br><br>
    <input type="submit" name="reg_submit" value="Зареєструватися">
</form>

<?php
if (isset($_POST['reg_submit'])) {
    $userData = [
        "ПІБ" => $_POST['fullname'],
        "Email" => $_POST['email'],
        "Телефон" => $_POST['phone'],
        "Пароль" => $_POST['password']
    ];

    echo "<hr><h3>Дані успішно записано у PHP-масив:</h3>";
    foreach ($userData as $key => $value) {
        echo "<b>$key:</b> $value <br>";
    }
    echo "<pre>";
    print_r($userData);
    echo "</pre>";
}
?>
</body>
</html>
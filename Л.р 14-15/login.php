<html>
<head>
<title>Авторизація - ElectroMarket</title>
</head>
<body>
<h2>Вхід в особистий кабінет</h2>
<form action="login.php" method="post">
    Логін або Email: <br><input type="text" name="login" size="35" required><br><br>
    Пароль: <br><input type="password" name="pass" size="35" required><br><br>
    <input type="submit" name="login_submit" value="Увійти">
</form>

<?php
if (isset($_POST['login_submit'])) {
    $authData = [
        "Логін" => $_POST['login'],
        "Пароль" => $_POST['pass'],
        "Час входу" => date("H:i:s d.m.Y")
    ];

    echo "<hr><h3>Дані авторизації у PHP-масиві:</h3>";
    foreach ($authData as $key => $value) {
        echo "<b>$key:</b> $value <br>";
    }
    echo "<pre>";
    print_r($authData);
    echo "</pre>";
}
?>
</body>
</html>
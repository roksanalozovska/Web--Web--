<html>
<head>
<title>Додавання товару - ElectroMarket</title>
</head>
<body>
<h2>Додавання електрообладнання до каталогу</h2>
<form action="add_product.php" method="post">
    Назва товару: <br><input type="text" name="title" size="40" required><br><br>
    Категорія: <br>
    <select name="category">
        <option value="Автоматичні вимикачі">Автоматичні вимикачі</option>
        <option value="Кабельно-провідникова продукція">Кабельно-провідникова продукція</option>
        <option value="Стабілізатори напруги">Стабілізатори напруги</option>
        <option value="Освітлювальні прилади">Освітлювальні прилади</option>
    </select><br><br>
    Потужність / Номінальний струм: <br><input type="text" name="power" size="25" required><br><br>
    Ціна (грн): <br><input type="number" name="price" size="15" required><br><br>
    Кількість на складі: <br><input type="number" name="stock" size="15" required><br><br>
    <input type="submit" name="add_submit" value="Додати товар">
</form>

<?php
if (isset($_POST['add_submit'])) {
    $productData = [
        "Назва" => $_POST['title'],
        "Категорія" => $_POST['category'],
        "Характеристики" => $_POST['power'],
        "Ціна (грн)" => $_POST['price'],
        "Кількість" => $_POST['stock']
    ];

    echo "<hr><h3>Новий товар збережено у PHP-масив:</h3>";
    foreach ($productData as $key => $value) {
        echo "<b>$key:</b> $value <br>";
    }
    echo "<pre>";
    print_r($productData);
    echo "</pre>";
}
?>
</body>
</html>
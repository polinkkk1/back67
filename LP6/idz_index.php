<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['user_email'] = $_POST['user_email'] ?? '';
    $_SESSION['user_item'] = $_POST['user_item'] ?? '';
    $_SESSION['user_name'] = $_POST['user_name'] ?? '';

    header("Location: idz_2.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Вариант 13 - Задание 1</title>
</head>
<body style="font-family: Arial, sans-serif; margin: 20px;">
    <p>Нажмите "Сброс" и заполните заказ.</p>
    <button type="button" onclick="document.getElementById('orderForm').reset();">Сброс</button>
    <br><br>
    <form id="orderForm" action="" method="POST">
        <p>Ваше имя: <input type="text" name="user_name" value="Прохоров Виктор Сергеевич" style="width:250px;"></p>
        <p>Ваш адрес: <input type="text" name="user_email" value="prohwik@mail.ru" style="width:250px;"></p>
        <p>Прислать: <input type="text" name="user_item" value="Методические указания" style="width:250px;"></p>
        <input type="submit" value="Послать заказ">
    </form>
    <hr>
    <p><b>Имя пользователя:</b> Прохоров Виктор Сергеевич</p>
    <p><b>ID Сессии:</b> <?php echo session_id(); ?></p>
</body>
</html>
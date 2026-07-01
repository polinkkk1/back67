<?php
session_start();
echo "<h2>Задание 3. Файлы</h2>";
$a = $_SESSION['user_name'] ?? 'Прохоров Виктор Сергеевич';
$b = $_SESSION['user_email'] ?? 'prohwik@mail.ru';

file_put_contents('fio.txt', "Имя: $a\nАдрес: $b");

echo "<p>Данные записаны в <b>fio.txt</b>!</p>";
echo "<p>\$a = $a <br> \$b = $b</p>";
echo "<br><a href='idz_database.php'>Перейти к Заданию 4 (Массивы вместо БД)</a>";
?>
<?php
session_start();
echo "<h2>Страничка idz_2.php (Данные из сессии)</h2>";
if (isset($_SESSION['user_email'])) {
    echo "<p><b>Ваш адрес (Email):</b> " . htmlspecialchars($_SESSION['user_email']) . "</p>";
    echo "<p><b>Прислать:</b> " . htmlspecialchars($_SESSION['user_item']) . "</p>";
}
echo "<br><a href='idz_index.php'>Назад к форме</a> | <a href='idz_3.php'>Перейти к Заданию 3 (Файлы)</a>";
?>
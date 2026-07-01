<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Проверяем, если форма была отправлена, обрабатываем её
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    require 'phpmailer/Exception.php';
    require 'phpmailer/PHPMailer.php';
    require 'phpmailer/SMTP.php';

    $name = htmlspecialchars($_POST['username']);
    $email = htmlspecialchars($_POST['useremail']);
    $msg = htmlspecialchars($_POST['usermessage']);

    $mail = new PHPMailer(true);

    try {
        $mail->CharSet = 'UTF-8';
        $mail->setFrom('form@my-idz.local', 'Модуль ИДЗ');
        $mail->addAddress('admin-project@example.com'); // Почта админа вашего ИДЗ

        // Обработка загруженного файла (анкеты/резюме)
        if (isset($_FILES['userfile']) && $_FILES['userfile']['error'] === UPLOAD_ERR_OK) {
            $mail->addAttachment($_FILES['userfile']['tmp_name'], $_FILES['userfile']['name']);
        }

        $mail->isHTML(true);
        $mail->Subject = "ИДЗ: Новая заявка/анкета от {$name}";
        $mail->Body    = "<h2>Новое сообщение с сайта ИДЗ</h2>
                          <p><b>Имя:</b> {$name}</p>
                          <p><b>Email:</b> {$email}</p>
                          <p><b>Текст/Анкета:</b><br>{$msg}</p>";

        // Эмулируем локальное сохранение формы, обходя блокировки OpenServer v6
        $mail->preSend();
        $mimeData = $mail->getSentMIMEMessage();
        file_put_contents('mail_task3_idz_dump.eml', $mimeData);

        $status = "<p style='color: #27ae60; background: #e8f8f5; padding: 15px; border-radius: 6px; border-left: 4px solid #2ecc71; font-weight: bold;'>Заявка успешно обработана локально! Файл 'mail_task3_idz_dump.eml' создан в папке проекта.</p>";
    } catch (Exception $e) {
        $status = "<p style='color: #c0392b; background: #f9ebea; padding: 15px; border-radius: 6px; border-left: 4px solid #e74c3c;'>Ошибка отправки: {$mail->ErrorInfo}</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Пункт 3: Модуль ИДЗ</title>
    <style>
        body { 
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; 
            padding: 40px 20px; 
            background: #eef2f7; 
            color: #333;
        }
        .form-box { 
            background: #ffffff; 
            padding: 35px; 
            border-radius: 12px; 
            max-width: 480px; 
            margin: 0 auto; 
            box-shadow: 0 8px 24px rgba(44, 62, 80, 0.1); 
            border-top: 5px solid #2c3e50;
        }
        h2 {
            font-size: 22px;
            color: #2c3e50;
            margin-top: 0;
            margin-bottom: 25px;
            text-align: center;
        }
        label {
            font-size: 14px;
            font-weight: 600;
            color: #5a6c7d;
            display: block;
            margin-bottom: 5px;
        }
        input[type="text"], 
        input[type="email"], 
        textarea { 
            width: 100%; 
            padding: 12px; 
            margin-bottom: 18px; 
            box-sizing: border-box; 
            border: 1px solid #ced4da;
            border-radius: 6px;
            background: #fdfdfd;
            font-size: 14px;
            transition: all 0.2s ease;
        }
        input:focus, textarea:focus {
            border-color: #34495e;
            outline: none;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.15);
        }
        input[type="file"] {
            margin-bottom: 22px;
            font-size: 13px;
        }
        button { 
            background: #2c3e50; 
            color: white; 
            padding: 14px; 
            border: none; 
            width: 100%; 
            cursor: pointer; 
            font-size: 15px; 
            font-weight: bold; 
            border-radius: 6px;
            transition: background 0.2s ease;
        }
        button:hover { 
            background: #1a252f; 
        }
        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #7f8c8d;
            text-decoration: none;
            font-size: 14px;
        }
        .back-link:hover {
            text-decoration: underline;
            color: #2c3e50;
        }
    </style>
</head>
<body>

<div class="form-box">
    <h2>Форма обратной связи / Анкета для ИДЗ</h2>
    
    <?php if(isset($status)) echo $status; ?>

    <form action="task3.php" method="POST" enctype="multipart/form-data">
        <label>Ваше имя:</label>
        <input type="text" name="username" placeholder="Имя" required>

        <label>Ваш Email:</label>
        <input type="email" name="useremail" placeholder="Email" required>

        <label>Ваше сообщение / Интересы:</label>
        <textarea name="usermessage" rows="4" placeholder="Введите текст сообщения..." required></textarea>

        <label>Прикрепить анкету (Файл):</label>
        <input type="file" name="userfile">

        <button type="submit">Отправить данные</button>
    </form>
    
    <br>
    <a href="index.php" class="back-link">← Вернуться на главную</a>
</div>

</body>
</html>
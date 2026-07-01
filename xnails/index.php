<?php

// 1. Включаем отображение ошибок, чтобы сразу видеть, если что-то пойдет не так
ini_set('display_errors', 1);
error_reporting(E_ALL);

// 2. Стартуем сессию (необходима для работы корзины/записей, которые есть в контроллере)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 3. Умная автоматическая загрузка классов (Autoload)
spl_autoload_register(function ($class) {
    // Преобразуем Namespace в обычный путь (Models\Service -> Models/Service.php)
    $classPath = str_replace('\\', DIRECTORY_SEPARATOR, $class) . '.php';
    
    // Полный путь к файлу от текущей папки корня
    $fullPath = __DIR__ . DIRECTORY_SEPARATOR . $classPath;

    // Шаг А: Если файл нашелся сразу по точному совпадению регистра — подключаем
    if (file_exists($fullPath)) {
        require_once $fullPath;
        return;
    }

    // Шаг Б: Запасной вариант на случай, если папки на диске названы маленькими буквами (models/Service.php)
    $lowerClassPath = strtolower($classPath);
    $dir = __DIR__;
    
    $parts = explode(DIRECTORY_SEPARATOR, $lowerClassPath);
    $foundPath = $dir;

    foreach ($parts as $part) {
        if (!is_dir($foundPath)) {
            return;
        }
        $items = array_diff(scandir($foundPath), ['.', '..']);
        $matched = false;
        foreach ($items as $item) {
            if (strtolower($item) === $part) {
                $foundPath .= DIRECTORY_SEPARATOR . $item;
                $matched = true;
                break;
            }
        }
        if (!$matched) {
            return; // Файл не существует на диске
        }
    }

    if (file_exists($foundPath)) {
        require_once $foundPath;
    }
});

// 4. Инициализируем главный контроллер студии и запускаем его метод index()
try {
    $controller = new \Controllers\StudioController();
    $controller->index();
} catch (\Throwable $e) {
    echo "<div style='color: red; font-weight: bold; padding: 20px; border: 1px solid red; margin: 20px;'>";
    echo "Критическая ошибка приложения: " . htmlspecialchars($e->getMessage()) . "<br>";
    echo "В файле: " . $e->getFile() . " на строке " . $e->getLine();
    echo "</div>";
}
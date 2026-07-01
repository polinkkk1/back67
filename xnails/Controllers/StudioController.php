<?php
namespace Controllers;

// 1. Принудительно подключаем конфигурацию БД и файлы всех моделей напрямую
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../Models/Service.php';
require_once __DIR__ . '/../Models/Category.php';
require_once __DIR__ . '/../Models/Blog.php';

// 2. Импортируем пространства имен для корректной работы ООП
use Config\Database;
use Models\Service;
use Models\Category;
use Models\Blog;

class StudioController {
    
    public function index() {
        // Инициализируем модели
        $serviceModel  = new Service();
        $categoryModel = new Category();
        $blogModel     = new Blog();

        // 1. Получаем параметры фильтрации и пагинации
        $search   = trim($_GET['search'] ?? '');
        $category = trim($_GET['category'] ?? '');
        $sort     = trim($_GET['sort'] ?? '');
        $page     = max(1, (int)($_GET['page'] ?? 1));
        
        $limit    = 4; // Количество услуг на одну страницу
        $offset   = ($page - 1) * $limit;

        // 2. Обработка действий (Добавление в визит / Очистка)
        $this->handleActions($serviceModel);

        // 3. Сбор динамических данных из БД для инъекции во View
        $services       = $serviceModel->getFilteredServices($search, $category, $sort, $limit, $offset);
        $totalServices  = $serviceModel->getCount($search, $category);
        $totalPages     = (int) ceil($totalServices / $limit);
        
        $categoriesList = $categoryModel->getAll();
        $blogList       = $blogModel->getLatest();

        // 4. Подготовка корзины (визита) для модального окна
        $cartItems = [];
        if (!empty($_SESSION['nails_cart'])) {
            $cartItems = $serviceModel->getByIds($_SESSION['nails_cart']);
        }

        // Сообщение об успешной записи
        $successMessage = $_SESSION['success_appointment'] ?? '';
        unset($_SESSION['success_appointment']);

        // 5. Подключаем твой готовый HTML-файл (View тоже с большой буквы, как в структуре проекта)
        require_once __DIR__ . '/../Views/index.php';
    }

    private function handleActions($serviceModel) {
        $action = $_GET['action'] ?? '';
        
        // Добавление услуги в сессию-визит
        if ($action === 'select_service' && isset($_GET['id'])) {
            $id = (int)$_GET['id'];
            if (!isset($_SESSION['nails_cart'])) {
                $_SESSION['nails_cart'] = [];
            }
            if (!in_array($id, $_SESSION['nails_cart'])) {
                $_SESSION['nails_cart'][] = $id;
            }
            // Перенаправляем, чтобы убрать action из URL
            unset($_GET['action'], $_GET['id']);
            header('Location: index.php?' . http_build_query($_GET) . '#services-catalog');
            exit;
        }

        // Очистить визит
        if ($action === 'clear_cart') {
            unset($_SESSION['nails_cart']);
            header('Location: index.php#services-catalog');
            exit;
        }

        // Оформление записи (кнопка в модалке)
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['make_appointment'])) {
            // Здесь должна быть логика сохранения в таблицу записей (например, $appointmentModel->create(...))
            unset($_SESSION['nails_cart']);
            $_SESSION['success_appointment'] = "Вы успешно записаны! Наш администратор свяжется с вами в ближайшее время.";
            header('Location: index.php#services-catalog');
            exit;
        }
    }
}
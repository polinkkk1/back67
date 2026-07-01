<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>XNAILS — Студии маникюра в Санкт-Петербурге</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght=300;400;500;600&family=Playfair+Display:ital,wght=0,400;0,500;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <script src="https://api-maps.yandex.ru/2.1/?lang=ru_RU" type="text/javascript"></script>
</head>
<body>

    <header class="header sticky-top py-3">
        <nav class="navbar navbar-expand-lg navbar-light p-0">
            <div class="container">
                <a class="navbar-brand fw-bold tracking-wider text-uppercase" href="index.php">XNAILS</a>
                
                <div class="d-flex align-items-center order-lg-last ms-3">
                    <button class="btn btn-outline-dark rounded-0 position-relative shadow-none" data-bs-toggle="modal" data-bs-target="#modalOrder">
                        <i class="bi bi-calendar-check me-2"></i> Визит
                        <?php if (!empty($_SESSION['nails_cart'])): ?>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-circle bg-dark text-white small">
                                <?= count($_SESSION['nails_cart']) ?>
                            </span>
                        <?php endif; ?>
                    </button>
                </div>

                <button class="navbar-toggler border-0 shadow-none" type="button" id="customBurgerBtn">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse justify-content-end" id="mainMenu">
                    <ul class="navbar-nav mb-2 mb-lg-0 text-uppercase small tracking-wider">
                        <li class="nav-item"><a class="nav-link custom-nav-link" href="#about">О нас</a></li>
                        <li class="nav-item"><a class="nav-link custom-nav-link" href="#services-catalog">Услуги</a></li>
                        <li class="nav-item"><a class="nav-link custom-nav-link" href="#news-block">Акции</a></li>
                        <li class="nav-item"><a class="nav-link custom-nav-link" href="#contacts">Контакты</a></li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <section class="hero-section position-relative overflow-hidden py-5 bg-custom-main">
        <div class="glow-blur position-absolute top-0 start-0"></div>
        <div class="container position-relative z-1 py-5">
            <div class="row align-items-center min-vh-75">
                <div class="col-lg-6">
                    <span class="text-secondary text-uppercase small tracking-wider mb-3 d-block">Премиальный сервис в СПБ</span>
                    <h1 class="display-4 fw-normal font-serif mb-4">Твои ногти — твоя лучшая визитная карточка</h1>
                    <p class="text-secondary mb-5 lead">Профессиональный уход, безопасные материалы и атмосфера заботы о себе в самом сердце Петербурга.</p>
                    <a href="#services-catalog" class="btn btn--dark px-4 py-3 text-uppercase small tracking-wider rounded-0">Выбрать услуги</a>
                </div>
            </div>
        </div>
    </section>

    <section id="news-block" class="py-5 border-top border-dark">
        <div class="container py-4">
            <div class="row mb-5">
                <div class="col-lg-6">
                    <span class="text-secondary text-uppercase small tracking-wider d-block mb-2">События студии</span>
                    <h2 class="font-serif display-6">Новости & Акции</h2>
                </div>
            </div>

            <div class="row">
                <?php if (!empty($blogList)): ?>
                    <?php foreach ($blogList as $blog): ?>
                        <div class="col-md-6 mb-4">
                            <div class="card h-100 rounded-0 border-dark bg-transparent">
                                <div class="card-body p-4 d-flex flex-column justify-content-between">
                                    <div>
                                        <h5 class="fw-bold text-uppercase fs-6 tracking-wider mb-2">
                                            <?= htmlspecialchars($blog['title']) ?>
                                        </h5>
                                        <p class="text-secondary small mb-3">
                                            <?= htmlspecialchars($blog['excerpt']) ?>
                                        </p>
                                    </div>
                                    <span class="text-muted small align-self-start">
                                        <?= date('d.m.Y', strtotime($blog['posted_at'])) ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-secondary">На данный момент свежих новостей и акций нет.</p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section id="services-catalog" class="py-5 bg-light border-top border-dark">
        <div class="container py-4">
            <div class="row mb-4">
                <div class="col-12 text-center">
                    <span class="text-secondary text-uppercase small tracking-wider d-block mb-2">Меню процедур</span>
                    <h2 class="font-serif display-6 mb-4">Каталог Услуг XNAILS</h2>
                </div>
            </div>

            <?php if (!empty($successMessage)): ?>
                <div class="alert alert-success rounded-0 border-success text-center mb-5 tracking-wider text-uppercase small">
                    <?= $successMessage ?>
                </div>
            <?php endif; ?>

            <form method="GET" action="index.php#services-catalog" class="row g-2 mb-5">
                <div class="col-md-4">
                    <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" class="form-control rounded-0 border-dark shadow-none bg-transparent" placeholder="Название процедуры...">
                </div>
                <div class="col-md-3">
                    <select name="category" class="form-select rounded-0 border-dark shadow-none bg-transparent">
                        <option value="">Все категории услуг</option>
                        <?php foreach ($categoriesList as $cat): ?>
                            <option value="<?= $cat['slug'] ?>" <?= $category === $cat['slug'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['title']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="sort" class="form-select rounded-0 border-dark shadow-none bg-transparent">
                        <option value="">Сортировка цен</option>
                        <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Сначала доступные</option>
                        <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Сначала премиум</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-dark w-100 rounded-0 text-uppercase small tracking-wider">Применить</button>
                </div>
            </form>

            <div class="row">
                <?php if (empty($services)): ?>
                    <div class="col-12 text-center py-5">
                        <p class="text-secondary lead">По вашему запросу процедуры не найдены. Попробуйте изменить параметры фильтра.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($services as $item): ?>
                        <div class="col-md-4 col-lg-3 mb-4">
                            <div class="card h-100 rounded-0 border-dark p-3 bg-custom-main d-flex flex-column justify-content-between">
                                <div>
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <span class="badge bg-dark rounded-0 text-uppercase tracking-wider px-2 py-1" style="font-size:9px;">
                                            <?= htmlspecialchars($item['category_title']) ?>
                                        </span>
                                        <?php if($item['is_new']): ?>
                                            <span class="badge bg-secondary rounded-0 text-uppercase tracking-wider px-2 py-1" style="font-size:9px;">NEW</span>
                                        <?php endif; ?>
                                    </div>
                                    <h6 class="fw-bold text-uppercase tracking-wider font-sans mb-2"><?= htmlspecialchars($item['title']) ?></h6>
                                    <p class="small text-secondary mb-3" style="font-size:12px;"><?= htmlspecialchars($item['description']) ?></p>
                                </div>
                                <div>
                                    <div class="text-muted small mb-3"><i class="bi bi-clock me-1"></i> <?= $item['duration'] ?> мин.</div>
                                    <div class="d-flex justify-content-between align-items-center pt-2 border-top border-secondary border-opacity-25">
                                        <span class="fw-bold font-serif"><?= number_format($item['price'], 0, '.', ' ') ?> ₽</span>
                                        
                                        <a href="index.php?action=select_service&id=<?= $item['id'] ?>&category=<?= urlencode($category) ?>&search=<?= urlencode($search) ?>&sort=<?= urlencode($sort) ?>#services-catalog" class="btn btn-sm btn-outline-dark rounded-0 px-3 tracking-wider text-uppercase font-sans" style="font-size:11px;">
                                            Выбрать
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <?php if ($totalPages > 1): ?>
                <nav class="mt-5">
                    <ul class="pagination justify-content-center m-0">
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <li class="page-item <?= $page === $i ? 'active' : '' ?>">
                                <a class="page-link rounded-0 border-dark text-dark shadow-none p-3 px-4 <?= $page === $i ? 'bg-dark text-white' : 'bg-transparent' ?>" 
                                   href="index.php?page=<?= $i ?>&search=<?= urlencode($search) ?>&category=<?= urlencode($category) ?>&sort=<?= urlencode($sort) ?>#services-catalog">
                                    <?= $i ?>
                                </a>
                            </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
            <?php endif; ?>

        </div>
    </section>

    <section id="contacts" class="py-5 border-top border-dark">
        <div class="container py-4">
            <div class="row g-4">
                <div class="col-lg-4">
                    <span class="text-secondary text-uppercase small tracking-wider d-block mb-2">Где мы находимся</span>
                    <h2 class="font-serif display-6 mb-4">Наши Студии</h2>
                    <div class="d-flex flex-column gap-2" id="studioSelector">
                        <button class="btn border-dark rounded-0 text-start active-tab p-3 shadow-none tracking-wider text-uppercase font-sans small mb-2" data-studio="nevsky">Невский проспект</button>
                        <button class="btn border-dark rounded-0 text-start text-secondary p-3 shadow-none tracking-wider text-uppercase font-sans small" data-studio="petra">Петроградская</button>
                    </div>
                    <div id="studioDetails" class="mt-4 py-3 border-top border-dark">
                        </div>
                </div>
                <div class="col-lg-8">
                    <div id="ymapContainer" style="width: 100%; height: 400px;" class="border border-dark"></div>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-dark text-white py-4 border-top border-dark">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <span class="fw-bold tracking-wider text-uppercase">XNAILS © <?= date('Y') ?></span>
                </div>
                <div class="col-md-6 text-center text-md-end text-secondary small pt-2 pt-md-0">
                    ИДЗ по веб-программированию. Все права защищены.
                </div>
            </div>
        </div>
    </footer>

    <div class="modal fade" id="modalOrder" tabindex="-1" aria-labelledby="modalOrderLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-0 border-dark bg-custom-main">
                <div class="modal-header border-0 pb-0 justify-content-end">
                    <button type="button" class="btn-close shadow-none fs-4 text-dark" data-bs-dismiss="modal" aria-label="Закрыть"></button>
                </div>
                <div class="modal-body px-4 pb-5 pt-0">
                    <h3 class="modal-title fs-6 fw-bold text-uppercase mb-4 tracking-wider text-center" id="modalOrderLabel">Оформление Записи</h3>
                    
                    <div class="mb-4 border-bottom border-dark pb-3">
                        <h6 class="fw-bold text-uppercase tracking-wider mb-3" style="font-size:11px;">Выбранный комплекс процедур:</h6>
                        <?php 
                        if (!empty($_SESSION['nails_cart'])) {
                            // StudioController подготовил для нас массив $cartItems на основе сессии
                            $totalSum = 0;
                            foreach ($cartItems as $item) {
                                $totalSum += $item['price'];
                                echo "<div class='d-flex justify-content-between small align-items-center mb-2 font-sans'>
                                        <span class='text-dark'>• " . htmlspecialchars($item['title']) . "</span>
                                        <span class='fw-bold text-nowrap'>" . number_format($item['price'], 0, '.', ' ') . " ₽</span>
                                      </div>";
                            }
                            echo "<div class='d-flex justify-content-between fw-bold mt-3 border-top border-dark pt-3 text-uppercase tracking-wider' style='font-size:13px;'>
                                    <span>Итого к оплате:</span>
                                    <span>" . number_format($totalSum, 0, '.', ' ') . " ₽</span>
                                  </div>";
                            echo "<div class='mt-3 text-start'><a href='index.php?action=clear_cart' class='text-danger small text-decoration-none'><i class='bi bi-trash3 me-1'></i> Очистить список выбранных услуг</a></div>";
                        } else {
                            echo "<p class='text-secondary small font-sans mb-0'>Вы пока не выбрали ни одной услуги. Пожалуйста, закройте окно и нажмите кнопку «Выбрать» на карточках интересующих процедур в каталоге.</p>";
                        }
                        ?>
                    </div>

                    <form class="modal-box__form" method="POST" action="index.php">
                        <input type="hidden" name="make_appointment" value="1">
                        
                        <div class="mb-3">
                            <input type="text" name="uname" placeholder="Ваше имя" class="form-control rounded-0 border-secondary py-2 px-3 shadow-none text-dark bg-transparent" required>
                        </div>
                        <div class="mb-3">
                            <input type="tel" name="uphone" placeholder="Номер телефона" class="form-control rounded-0 border-secondary py-2 px-3 shadow-none text-dark bg-transparent" required>
                        </div>
                        <div class="mb-4">
                            <input type="email" name="uemail" placeholder="Ваш E-mail (опционально)" class="form-control rounded-0 border-secondary py-2 px-3 shadow-none text-dark bg-transparent">
                        </div>
                        
                        <button type="submit" class="btn btn--dark w-100 py-3 text-uppercase tracking-wider small rounded-0" <?= empty($_SESSION['nails_cart']) ? 'disabled' : '' ?>>
                            Подтвердить запись
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
</body>
</html>
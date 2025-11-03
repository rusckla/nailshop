<?php
header('Content-Type: text/html; charset=utf-8');
session_start();

function correctImagePath($path) {
    // Если путь уже правильный, возвращаем как есть
    if (strpos($path, 'http') === 0) {
        return $path;
    }
    
    // Убираем лишние части пути
    $path = str_replace('../i967020e.beget.tech/public_html/4/NailShop/', '', $path);
    $path = str_replace('_/j967020e.beget.tech', '', $path);
    
    // Убираем лишние точки и слеши в начале
    $path = ltrim($path, './');
    
    return $path;
}

// Проверка существования файлов перед подключением
$required_files = [
    'config/database.php',
    'models/User.php',
    'models/Session.php'
];

foreach ($required_files as $file) {
    if (!file_exists($file)) {
        die("Ошибка: Файл $file не найден. Проверьте пути к файлам.");
    }
}

require_once 'config/database.php';
require_once 'models/User.php';
require_once 'models/Session.php';

// Проверка авторизации
if(!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = "Для написания отзыва необходимо авторизоваться";
    header("Location: profile.php");
    exit;
}

$database = new Database();
$db = $database->getConnection();

$user = new User($db);
$user->id = $_SESSION['user_id'];
$user->readOne();


// Проверка наличия product_id
// В review.php
if(!isset($_GET['product_id']) || empty($_GET['product_id'])) {
    $_SESSION['error'] = "Товар не указан";
    header("Location: catalog.php");
    exit;
}

$product_id = (int)$_GET['product_id'];

// Получение информации о товаре - таблица products (правильно)
try {
    $stmt = $db->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if(!$product) {
        $_SESSION['error'] = "Товар не найден";
        header("Location: catalog.php");
        exit;
    }
} catch (PDOException $e) {
    $_SESSION['error'] = "Ошибка при загрузке товара";
    header("Location: catalog.php");
    exit;
}

// Проверка, не оставлял ли уже пользователь отзыв на этот товар
try {
    $stmt = $db->prepare("SELECT id FROM reviews WHERE user_id = ? AND product_id = ?");
    $stmt->execute([$user->id, $product_id]);
    $existing_review = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if($existing_review) {
        $_SESSION['error'] = "Вы уже оставляли отзыв на этот товар";
        header("Location: catalog.php?id=" . $product_id);
        exit;
    }
} catch (PDOException $e) {
    // Если таблицы reviews нет, продолжаем
}

// Обработка отправки отзыва
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'submit_review') {
    $rating = isset($_POST['rating']) ? (int)$_POST['rating'] : 0;
    $comment = trim($_POST['comment'] ?? '');
    
    $errors = [];
    
    // Валидация
    if($rating < 1 || $rating > 5) {
        $errors[] = "Пожалуйста, выберите оценку от 1 до 5 звезд";
    }
    
    if(empty($comment)) {
        $errors[] = "Пожалуйста, напишите текст отзыва";
    } elseif(strlen($comment) < 10) {
        $errors[] = "Отзыв должен содержать минимум 10 символов";
    } elseif(strlen($comment) > 1000) {
        $errors[] = "Отзыв не должен превышать 1000 символов";
    }
    
    if(empty($errors)) {
        try {
            // Создаем таблицу reviews если её нет
            $db->exec("
                CREATE TABLE IF NOT EXISTS `reviews` (
                    `id` INT PRIMARY KEY AUTO_INCREMENT,
                    `user_id` INT NOT NULL,
                    `product_id` INT NOT NULL,
                    `rating` TINYINT NOT NULL,
                    `comment` TEXT NOT NULL,
                    `status` VARCHAR(20) DEFAULT 'pending',
                    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                )
            ");
            
            $stmt = $db->prepare("
                INSERT INTO reviews (user_id, product_id, rating, comment, status) 
                VALUES (?, ?, ?, ?, 'pending')
            ");
            
            $stmt->execute([$user->id, $product_id, $rating, $comment]);
            
            $_SESSION['success'] = "Ваш отзыв успешно отправлен и ожидает модерации";
            header("Location: catalog.php?id=" . $product_id);
            exit;
            
        } catch (PDOException $e) {
            $errors[] = "Ошибка при сохранении отзыва: " . $e->getMessage();
        }
    }
}

// Получение сообщений из сессии
if(isset($_SESSION['error'])) {
    $error_message = $_SESSION['error'];
    unset($_SESSION['error']);
}

if(isset($_SESSION['success'])) {
    $success_message = $_SESSION['success'];
    unset($_SESSION['success']);
}

// Обработка выхода
if(isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_destroy();
    if(isset($_COOKIE['remember_token'])) {
        $session = new Session($db);
        $session->token = $_COOKIE['remember_token'];
        $session->delete();
        setcookie('remember_token', '', time() - 3600, "/");
    }
    header("Location: profile.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <!-- Yandex.Metrika counter -->
    <script type="text/javascript">
        (function(m,e,t,r,i,k,a){
            m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
            m[i].l=1*new Date();
            for (var j = 0; j < document.scripts.length; j++) {if (document.scripts[j].src === r) { return; }}
            k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)
        })(window, document,'script','https://mc.yandex.ru/metrika/tag.js?id=104468038', 'ym');
    
        ym(104468038, 'init', {ssr:true, webvisor:true, clickmap:true, ecommerce:"dataLayer", accurateTrackBounce:true, trackLinks:true});
    </script>
    <noscript><div><img src="https://mc.yandex.ru/watch/104468038" style="position:absolute; left:-9999px;" alt="" /></div></noscript>
    <!-- /Yandex.Metrika counter -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Написать отзыв | NailShop</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Общие стили */
        :root {
            --white: #FFFFFF;
            --light-gray: #F8F8F8;
            --medium-gray: #E8E8E8;
            --dark-gray: #555555;
            --soft-pink: #F9E2E2;
            --peach: #FAD6C1;
            --lavender: #E6E6FA;
            --accent-color: #D4A5A5;
            --text-color: #333333;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Montserrat', sans-serif;
            color: var(--text-color);
            background-color: var(--white);
            line-height: 1.6;
        }
        
        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        a {
            text-decoration: none;
            color: inherit;
            transition: color 0.3s ease;
        }
        
        a:hover {
            color: var(--accent-color);
        }
        
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background-color: var(--accent-color);
            color: var(--white);
            border: none;
            border-radius: 4px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .btn:hover {
            background-color: #C89595;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        
        .btn-large {
            padding: 15px 30px;
            font-size: 1.1rem;
            width: 100%;
        }
        
        .btn-outline {
            background-color: transparent;
            border: 1px solid var(--accent-color);
            color: var(--accent-color);
        }
        
        .btn-outline:hover {
            background-color: var(--accent-color);
            color: var(--white);
        }
        
        h1, h2, h3, h4 {
            font-family: 'Playfair Display', serif;
            margin-bottom: 1rem;
            font-weight: 600;
        }
        
        h2 {
            font-size: 1.8rem;
            margin-bottom: 1.5rem;
        }
        
        /* Header */
        header {
            background-color: var(--white);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 0;
        }
        
        .logo {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            font-weight: 600;
            color: var(--accent-color);
        }
        
        nav ul {
            display: flex;
            list-style: none;
        }
        
        nav ul li {
            margin-left: 2rem;
        }
        
        .header-icons {
            display: flex;
            align-items: center;
        }
        
        .header-icons a {
            margin-left: 1.5rem;
            font-size: 1.2rem;
        }
        
        .user-menu {
            position: relative;
            display: flex;
            align-items: center;
            cursor: pointer;
            margin-left: 1.5rem;
        }
        
        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background-color: var(--soft-pink);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--accent-color);
            font-weight: 600;
            margin-right: 0.5rem;
        }
        
        .user-name {
            font-weight: 500;
        }
        
        .dropdown-menu {
            position: absolute;
            top: 100%;
            right: 0;
            background-color: var(--white);
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            padding: 0.5rem 0;
            min-width: 200px;
            display: none;
            z-index: 100;
        }
        
        .dropdown-menu.active {
            display: block;
        }
        
        .dropdown-menu a {
            display: block;
            padding: 0.8rem 1.5rem;
            transition: background-color 0.3s ease;
        }
        
        .dropdown-menu a:hover {
            background-color: var(--light-gray);
        }
        
        .dropdown-menu a i {
            margin-right: 0.5rem;
            width: 20px;
            text-align: center;
        }
        
        /* Хлебные крошки */
        .breadcrumbs {
            padding: 1.5rem 0;
            background-color: var(--light-gray);
        }
        
        .breadcrumbs ul {
            display: flex;
            list-style: none;
        }
        
        .breadcrumbs li {
            margin-right: 0.5rem;
            font-size: 0.9rem;
        }
        
        .breadcrumbs li:not(:last-child)::after {
            content: "›";
            margin-left: 0.5rem;
            color: var(--dark-gray);
        }
        
        /* Основной контент ЛК */
        .account-container {
            display: flex;
            margin: 2rem 0;
            gap: 2rem;
        }
        
        /* Сайдбар меню ЛК */
        .account-sidebar {
            width: 250px;
            flex-shrink: 0;
        }
        
        .account-menu {
            background-color: var(--white);
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }
        
        .account-menu-item {
            display: flex;
            align-items: center;
            padding: 1rem 1.5rem;
            border-bottom: 1px solid var(--medium-gray);
            transition: background-color 0.3s ease;
        }
        
        .account-menu-item:last-child {
            border-bottom: none;
        }
        
        .account-menu-item:hover {
            background-color: var(--light-gray);
        }
        
        .account-menu-item.active {
            background-color: var(--soft-pink);
            color: var(--accent-color);
            font-weight: 500;
        }
        
        .account-menu-item i {
            margin-right: 0.8rem;
            width: 20px;
            text-align: center;
        }
        
        .review-form-container {
            max-width: 600px;
            margin: 0 auto;
            padding: 2rem;
        }
        
        .product-preview {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 2rem;
            padding: 1.5rem;
            background: var(--light-gray);
            border-radius: 8px;
        }
        
        .product-preview-image {
            width: 80px;
            height: 80px;
            border-radius: 8px;
            overflow: hidden;
        }
        
        .product-preview-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .product-preview-info {
            flex: 1;
        }
        
        .product-preview-name {
            font-weight: 600;
            margin-bottom: 0.3rem;
        }
        
        .product-preview-brand {
            color: var(--dark-gray);
        }
        
        .rating-section {
            margin-bottom: 2rem;
        }
        
        .rating-title {
            font-weight: 500;
            margin-bottom: 1rem;
        }
        
        .rating-stars {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }
        
        .star {
            font-size: 2rem;
            color: #ddd;
            cursor: pointer;
            transition: color 0.2s ease;
        }
        
        .star:hover,
        .star.active {
            color: #FFC107;
        }
        
        .rating-labels {
            display: flex;
            justify-content: space-between;
            color: var(--dark-gray);
            font-size: 0.9rem;
        }
        
        .comment-section {
            margin-bottom: 2rem;
        }
        
        .comment-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
        }
        
        .comment-textarea {
            width: 100%;
            min-height: 150px;
            padding: 1rem;
            border: 1px solid var(--medium-gray);
            border-radius: 8px;
            font-family: 'Montserrat', sans-serif;
            font-size: 1rem;
            resize: vertical;
            transition: border-color 0.3s ease;
        }
        
        .comment-textarea:focus {
            outline: none;
            border-color: var(--accent-color);
        }
        
        .char-counter {
            text-align: right;
            color: var(--dark-gray);
            font-size: 0.9rem;
            margin-top: 0.5rem;
        }
        
        .form-actions {
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
        }
        
        .requirements {
            background: var(--light-gray);
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 2rem;
            font-size: 0.9rem;
        }
        
        .requirements h4 {
            margin-bottom: 0.5rem;
            color: var(--accent-color);
        }
        
        .requirements ul {
            margin: 0;
            padding-left: 1.2rem;
        }
        
        .requirements li {
            margin-bottom: 0.3rem;
        }
    </style>
</head>
<body>
        <!-- Header -->
    <header>
        <div class="container header-container">
            <a href="index.php" class="logo">NailShop</a>
            <nav>
                <ul>
                    <li><a href="index.php">Главная</a></li>
                    <li><a href="catalog.php">Каталог</a></li>
                    <li><a href="promotions.php">Акции</a></li>
                    <li><a href="about.php">О нас</a></li>
                    <li><a href="contacts.php">Контакты</a></li>
                </ul>
            </nav>
            <div class="header-icons">
                <a href="favorites.php"><i class="far fa-heart"></i></a>
                <a href="cart.php"><i class="fas fa-shopping-cart"></i></a>
                <a href="profile.php"><i class="far fa-user"></i></a>
            </div>
        </div>
    </header>

    <!-- Хлебные крошки -->
    <div class="breadcrumbs">
        <div class="container">
            <ul>
                <li><a href="index.php">Главная</a></li>
                <li><a href="catalog.php">Каталог</a></li>
                <li>Написать отзыв</li>
            </ul>
        </div>
    </div>

    <!-- Основной контент -->
    <div class="container account-container">
        <!-- Сайдбар меню ЛК -->
        <aside class="account-sidebar">
            <div class="account-menu">
                <a href="lk.php" class="account-menu-item">
                    <i class="fas fa-user"></i>
                    <span>Профиль</span>
                </a>
                <a href="favorites.php" class="account-menu-item">
                    <i class="fas fa-heart"></i>
                    <span>Избранное</span>
                </a>
                <a href="cart.php" class="account-menu-item active">
                    <i class="fas fa-shopping-cart"></i>
                    <span>Корзина</span>
                </a>
                <a href="orders.php" class="account-menu-item">
                    <i class="fas fa-history"></i>
                    <span>История заказов</span>
                </a>
                <a href="?action=logout" class="account-menu-item">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Выход</span>
                </a>
            </div>
        </aside>

        <!-- Основная область -->
        <main class="account-content">
            <section class="account-section">
                <div class="section-header">
                    <h2>Написать отзыв</h2>
                </div>
                
                <?php if(isset($error_message)): ?>
                    <div class="error-message"><?php echo $error_message; ?></div>
                <?php endif; ?>
                
                <?php if(isset($success_message)): ?>
                    <div class="success-message"><?php echo $success_message; ?></div>
                <?php endif; ?>
                
                <div class="review-form-container">
                    <!-- Предпросмотр товара -->
                    <div class="product-preview">
                        <div class="product-preview-image">
                            <img src="<?php echo correctImagePath($product['image']); ?>" 
                                 alt="<?php echo htmlspecialchars($product['name']); ?>"
                                 onerror="this.src='https://via.placeholder.com/200x200/F9E2E2/555555?text=Нет+фото'">
                        </div>
                        <div class="product-preview-info">
                            <div class="product-preview-name"><?php echo htmlspecialchars($product['name']); ?></div>
                            <div class="product-preview-brand"><?php echo htmlspecialchars($product['brand']); ?></div>
                        </div>
                    </div>
                    
                    <!-- Требования к отзыву -->
                    <div class="requirements">
                        <h4>Требования к отзыву:</h4>
                        <ul>
                            <li>Вы должны быть авторизованным пользователем</li>
                            <li>Вы можете оставить только один отзыв на товар</li>
                            <li>Отзыв должен содержать минимум 10 символов</li>
                            <li>Все отзывы проходят модерацию</li>
                        </ul>
                    </div>
                    
                    <!-- Форма отзыва -->
                    <form method="POST" id="review-form">
                        <input type="hidden" name="action" value="submit_review">
                        
                        <!-- Рейтинг -->
                        <div class="rating-section">
                            <div class="rating-title">Ваша оценка *</div>
                            <div class="rating-stars" id="rating-stars">
                                <span class="star" data-rating="1"><i class="far fa-star"></i></span>
                                <span class="star" data-rating="2"><i class="far fa-star"></i></span>
                                <span class="star" data-rating="3"><i class="far fa-star"></i></span>
                                <span class="star" data-rating="4"><i class="far fa-star"></i></span>
                                <span class="star" data-rating="5"><i class="far fa-star"></i></span>
                            </div>
                            <div class="rating-labels">
                                <span>Плохо</span>
                                <span>Отлично</span>
                            </div>
                            <input type="hidden" name="rating" id="selected-rating" value="0" required>
                        </div>
                        
                        <!-- Комментарий -->
                        <div class="comment-section">
                            <label class="comment-label" for="comment">Ваш отзыв *</label>
                            <textarea 
                                name="comment" 
                                id="comment" 
                                class="comment-textarea" 
                                placeholder="Поделитесь вашим мнением о товаре..." 
                                maxlength="1000"
                            ><?php echo isset($_POST['comment']) ? htmlspecialchars($_POST['comment']) : ''; ?></textarea>
                            <div class="char-counter">
                                <span id="char-count">0</span>/1000 символов
                            </div>
                        </div>
                        
                        <!-- Кнопки -->
                        <div class="form-actions">
                            <a type="submit" class="btn btn-outline">Отмена</a>
                            <button type="submit" class="btn">Отправить отзыв</button>
                        </div>
                    </form>
                </div>
            </section>
        </main>
    </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Рейтинг звездами
        const stars = document.querySelectorAll('.star');
        const selectedRating = document.getElementById('selected-rating');
        
        let currentRating = 0;
        
        function updateStars(rating) {
            stars.forEach((star, index) => {
                const starIcon = star.querySelector('i');
                if (index < rating) {
                    starIcon.className = 'fas fa-star';
                    star.classList.add('active');
                } else {
                    starIcon.className = 'far fa-star';
                    star.classList.remove('active');
                }
            });
        }
        
        stars.forEach(star => {
            star.addEventListener('click', function() {
                const rating = parseInt(this.getAttribute('data-rating'));
                currentRating = rating;
                selectedRating.value = rating;
                updateStars(rating);
            });
            
            // Ховер эффект
            star.addEventListener('mouseenter', function() {
                const rating = parseInt(this.getAttribute('data-rating'));
                updateStars(rating);
            });
            
            star.addEventListener('mouseleave', function() {
                updateStars(currentRating);
            });
        });
        
        // Счетчик символов
        const commentTextarea = document.getElementById('comment');
        const charCount = document.getElementById('char-count');
        
        if (commentTextarea && charCount) {
            commentTextarea.addEventListener('input', function() {
                charCount.textContent = this.value.length;
            });
            
            // Инициализация счетчика
            charCount.textContent = commentTextarea.value.length;
        }
        
        // Валидация формы
        const reviewForm = document.getElementById('review-form');
        if (reviewForm) {
            reviewForm.addEventListener('submit', function(e) {
                const rating = parseInt(selectedRating.value);
                const comment = commentTextarea ? commentTextarea.value.trim() : '';
                
                if (rating < 1 || rating > 5) {
                    e.preventDefault();
                    alert('Пожалуйста, выберите оценку');
                    return;
                }
                
                if (comment.length < 10) {
                    e.preventDefault();
                    alert('Отзыв должен содержать минимум 10 символов');
                    return;
                }
            });
        }
    });
    </script>
</body>
</html>
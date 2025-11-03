<?php
header('Content-Type: text/html; charset=utf-8');
session_start();

function correctImagePath($path) {
    // Если путь уже правильный, возвращаем как есть
    if (strpos($path, 'http') === 0) {
        return $path;
    }
    
    // Убираем лишние части пути
    $path = str_replace('_/j967020e.beget.tech', '', $path);
    $path = str_replace('../i967020e.beget.tech/public_html/4/NailShop/', '', $path);
    $path = str_replace('1967020e.beget.tech/4/1967020e.beget.tech/public.html/4/NailShop/', '', $path);
    
    // Убираем лишние точки и слеши в начале
    $path = ltrim($path, './');
    
    return $path;
}

// Проверка существования файлов перед подключением
$required_files = [
    'config/database.php',
    'models/User.php',
    'models/Session.php',
    'models/Favorite.php'
];

foreach ($required_files as $file) {
    if (!file_exists($file)) {
        die("Ошибка: Файл $file не найден. Проверьте пути к файлам.");
    }
}

require_once 'config/database.php';
require_once 'models/User.php';
require_once 'models/Session.php';
require_once 'models/Favorite.php';

// Проверка авторизации
if(!isset($_SESSION['user_id'])) {
    header("Location: profile.php");
    exit;
}

$database = new Database();
$db = $database->getConnection();

// Проверка соединения с БД
if (!$db) {
    die("Ошибка подключения к базе данных");
}

$user = new User($db);
$user->id = $_SESSION['user_id'];
$user->readOne();

$favorite = new Favorite($db);
$favorite->user_id = $_SESSION['user_id'];

// Обработка удаления из избранного
if(isset($_GET['action']) && $_GET['action'] == 'remove_favorite' && isset($_GET['id'])) {
    $favorite->product_id = (int)$_GET['id'];
    
    if($favorite->delete()) {
        $_SESSION['favorite_success'] = "Товар удален из избранного";
    } else {
        $_SESSION['favorite_error'] = "Ошибка при удалении товара";
    }
    header("Location: favorites.php");
    exit;
}

// Обработка добавления в корзину из избранного
if(isset($_GET['action']) && $_GET['action'] == 'add_to_cart' && isset($_GET['id'])) {
    $product_id = (int)$_GET['id'];
    
    // Инициализируем корзину в сессии если её нет
    if(!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    // Проверяем, есть ли уже товар в корзине
    $found = false;
    foreach($_SESSION['cart'] as &$item) {
        if($item['id'] == $product_id) {
            $item['quantity']++;
            $found = true;
            break;
        }
    }
    
    if(!$found) {
        // Получаем информацию о товаре из БД
        $stmt = $db->prepare("SELECT id, name, brand, price, image FROM products WHERE id = ?");
        $stmt->execute([$product_id]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if($product) {
            $_SESSION['cart'][] = [
                'id' => $product['id'],
                'name' => $product['name'],
                'brand' => $product['brand'],
                'price' => $product['price'],
                'image' => $product['image'],
                'quantity' => 1
            ];
            $_SESSION['favorite_success'] = "Товар добавлен в корзину";
        } else {
            $_SESSION['favorite_error'] = "Товар не найден";
        }
    } else {
        $_SESSION['favorite_success'] = "Товар уже в корзине, количество увеличено";
    }
    
    header("Location: favorites.php");
    exit;
}

// Обработка добавления всех в корзину
if(isset($_POST['action']) && $_POST['action'] == 'add_all_to_cart') {
    if(!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    // Получаем все избранные товары
    $favorites_stmt = $favorite->getUserFavorites();
    $added_count = 0;
    
    while($product = $favorites_stmt->fetch(PDO::FETCH_ASSOC)) {
        $found = false;
        
        // Проверяем, есть ли уже товар в корзине
        foreach($_SESSION['cart'] as &$item) {
            if($item['id'] == $product['id']) {
                $item['quantity']++;
                $found = true;
                break;
            }
        }
        
        if(!$found) {
            $_SESSION['cart'][] = [
                'id' => $product['id'],
                'name' => $product['name'],
                'brand' => $product['brand'],
                'price' => $product['price'],
                'image' => $product['image'],
                'quantity' => 1
            ];
            $added_count++;
        }
    }
    
    if($added_count > 0) {
        $_SESSION['favorite_success'] = "Все товары ($added_count шт.) добавлены в корзину";
    } else {
        $_SESSION['favorite_success'] = "Все товары уже были в корзине";
    }
    
    header("Location: favorites.php");
    exit;
}

// Получение избранных товаров
try {
    $favorites_stmt = $favorite->getUserFavorites();
    $favorite_products = [];
    while($row = $favorites_stmt->fetch(PDO::FETCH_ASSOC)) {
        $favorite_products[] = $row;
    }
} catch (Exception $e) {
    $favorite_error = "Ошибка при загрузке избранных товаров: " . $e->getMessage();
    $favorite_products = [];
}

// Получение сообщений из сессии
if(isset($_SESSION['favorite_success'])) {
    $favorite_success = $_SESSION['favorite_success'];
    unset($_SESSION['favorite_success']);
}

if(isset($_SESSION['favorite_error'])) {
    $favorite_error = $_SESSION['favorite_error'];
    unset($_SESSION['favorite_error']);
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
    <title>Избранное | NailShop</title>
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
        
        /* Основная область ЛК */
        .account-content {
            flex: 1;
        }
        
        .account-section {
            background-color: var(--white);
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            padding: 2rem;
            margin-bottom: 2rem;
        }
        
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--medium-gray);
        }
        
        .success-message {
            background-color: #e8f5e8;
            color: #2e7d32;
            padding: 10px 15px;
            border-radius: 4px;
            margin-bottom: 1rem;
            border-left: 4px solid #2e7d32;
        }
        
        .error-message {
            background-color: #ffebee;
            color: #c62828;
            padding: 10px 15px;
            border-radius: 4px;
            margin-bottom: 1rem;
            border-left: 4px solid #c62828;
        }
        
        /* Сетка товаров */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .product-card {
            background-color: var(--white);
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease;
            position: relative;
        }
        
        .product-card:hover {
            transform: translateY(-5px);
        }
        
        .product-badges {
            position: absolute;
            top: 10px;
            left: 10px;
            display: flex;
            flex-direction: column;
            gap: 5px;
            z-index: 2;
        }
        
        .badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.7rem;
            font-weight: 600;
            color: var(--white);
        }
        
        .badge-new {
            background-color: var(--lavender);
            color: var(--text-color);
        }
        
        .badge-sale {
            background-color: var(--accent-color);
        }
        
        .badge-hit {
            background-color: var(--peach);
            color: var(--text-color);
        }
        
        .remove-favorite {
            position: absolute;
            top: 10px;
            right: 10px;
            background: rgba(255, 255, 255, 0.9);
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 2;
            transition: all 0.3s ease;
            border: none;
            color: var(--dark-gray);
        }
        
        .remove-favorite:hover {
            background: var(--white);
            transform: scale(1.1);
            color: var(--accent-color);
        }
        
        .product-image {
            height: 200px;
            overflow: hidden;
        }
        
        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .product-info {
            padding: 1.5rem;
        }
        
        .product-brand {
            font-size: 0.8rem;
            color: var(--dark-gray);
            margin-bottom: 0.3rem;
        }
        
        .product-name {
            font-weight: 500;
            margin-bottom: 0.5rem;
            height: 2.5rem;
            overflow: hidden;
        }
        
        .product-price {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }
        
        .current-price {
            font-weight: 600;
            color: var(--accent-color);
        }
        
        .old-price {
            font-size: 0.9rem;
            color: var(--dark-gray);
            text-decoration: line-through;
        }
        
        .product-actions {
            display: flex;
            gap: 0.5rem;
        }
        
        .add-to-cart {
            flex: 1;
        }
        
        /* Сообщение о пустом избранном */
        .empty-favorites {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--dark-gray);
        }
        
        .empty-favorites i {
            font-size: 4rem;
            color: var(--medium-gray);
            margin-bottom: 1.5rem;
        }
        
        .empty-favorites h3 {
            margin-bottom: 1rem;
            color: var(--dark-gray);
        }
        
        .empty-favorites p {
            margin-bottom: 2rem;
            font-size: 1.1rem;
        }
        
        /* Кнопка добавления всех в корзину */
        .add-all-container {
            text-align: center;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid var(--medium-gray);
        }
        
        /* Адаптивность */
        @media (max-width: 1024px) {
            .account-container {
                flex-direction: column;
            }
            
            .account-sidebar {
                width: 100%;
            }
            
            .account-menu {
                display: flex;
                overflow-x: auto;
            }
            
            .account-menu-item {
                flex-shrink: 0;
                border-bottom: none;
                border-right: 1px solid var(--medium-gray);
            }
            
            .account-menu-item:last-child {
                border-right: none;
            }
        }
        
        @media (max-width: 768px) {
            .header-container {
                flex-direction: column;
                padding: 1rem 0;
            }
            
            nav ul {
                margin: 1rem 0;
            }
            
            nav ul li {
                margin: 0 1rem;
            }
            
            .header-icons {
                margin-top: 1rem;
            }
            
            .user-menu {
                margin-left: 1rem;
            }
            
            .products-grid {
                grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            }
            
            .account-menu {
                flex-direction: column;
            }
            
            .account-menu-item {
                border-right: none;
                border-bottom: 1px solid var(--medium-gray);
            }
        }
        
        @media (max-width: 480px) {
            .products-grid {
                grid-template-columns: 1fr;
            }
            
            .section-header {
                flex-direction: column;
                gap: 1rem;
                align-items: flex-start;
            }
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
                <a href="favorites.php" class="active"><i class="fas fa-heart"></i></a>
                <a href="cart.php"><i class="fas fa-shopping-cart"></i></a>
                <div class="user-menu">
                    <div class="user-avatar">
                        <?php
                        // Используем mb_substr для корректной работы с UTF-8
                        if(function_exists('mb_substr')) {
                            $first_letter = !empty($user->first_name) ? mb_substr($user->first_name, 0, 1, 'UTF-8') : 'П';
                            $last_letter = !empty($user->last_name) ? mb_substr($user->last_name, 0, 1, 'UTF-8') : '';
                            echo $first_letter . $last_letter;
                        } else {
                            // Альтернатива если mbstring не установлен
                            $first_letter = !empty($user->first_name) ? $user->first_name[0] : 'П';
                            $last_letter = !empty($user->last_name) ? $user->last_name[0] : '';
                            echo $first_letter . $last_letter;
                        }
                        ?>
                    </div>
                    <div class="user-name"><?php echo htmlspecialchars($user->first_name); ?></div>
                </div>
            </div>
        </div>
    </header>

    <!-- Хлебные крошки -->
    <section class="breadcrumbs">
        <div class="container">
            <ul>
                <li><a href="index.php">Главная</a></li>
                <li><a href="lk.php">Профиль</a></li>
                <li>Избранное</li>
            </ul>
        </div>
    </section>

    <!-- Основной контент ЛК -->
    <div class="container account-container">
        <!-- Сайдбар меню ЛК -->
        <aside class="account-sidebar">
            <div class="account-menu">
                <a href="lk.php" class="account-menu-item">
                    <i class="fas fa-user"></i>
                    <span>Профиль</span>
                </a>
                <a href="favorites.php" class="account-menu-item active">
                    <i class="fas fa-heart"></i>
                    <span>Избранное</span>
                </a>
                <a href="cart.php" class="account-menu-item">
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
        
        <!-- Основная область ЛК -->
        <main class="account-content">
            <section class="account-section">
                <div class="section-header">
                    <h2>Избранное</h2>
                    <?php if(!empty($favorite_products)): ?>
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="action" value="add_all_to_cart">
                            <button type="submit" class="btn">
                                <i class="fas fa-shopping-cart"></i> Добавить все в корзину
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
                
                <?php if(isset($favorite_success)): ?>
                    <div class="success-message"><?php echo $favorite_success; ?></div>
                <?php endif; ?>
                
                <?php if(empty($favorite_products)): ?>
                    <div class="empty-favorites">
                        <i class="far fa-heart"></i>
                        <h3>Вы еще ничего не добавили в избранное</h3>
                        <p>Найдите интересующие товары и добавьте их здесь, чтобы не потерять</p>
                        <a href="catalog.php" class="btn">Перейти в каталог</a>
                    </div>
                <?php else: ?>
                    <div class="products-grid">
                        <?php foreach($favorite_products as $product): ?>
                        <div class="product-card">
                            <div class="product-badges">
                                <?php if($product['badge'] == 'new'): ?>
                                    <span class="badge badge-new">Новинка</span>
                                <?php elseif($product['badge'] == 'sale'): ?>
                                    <span class="badge badge-sale">Акция</span>
                                <?php elseif($product['badge'] == 'hit'): ?>
                                    <span class="badge badge-hit">Хит</span>
                                <?php endif; ?>
                            </div>
                            
                            <button class="remove-favorite" onclick="removeFromFavorites(<?php echo $product['id']; ?>)">
                                <i class="fas fa-times"></i>
                            </button>
                            
                            <div class="product-image">
                                <?php
                                $correctedImage = correctImagePath($product['image']);
                                ?>
                                <img src="<?php echo $correctedImage; ?>" 
                                     alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                     class="main-image"
                                     onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMzAwIiBoZWlnaHQ9IjMwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjRjlFMkUyIi8+PHRleHQgeD0iNTAlIiB5PSI1MCUiIGZvbnQtZmFtaWx5PSJBcmlhbCIgZm9udC1zaXplPSIxNCIgZmlsbD0iIzU1NTU1NSIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZHk9Ii4zZW0iPuKEoiDQmNC90LTQtdC60YE8L3RleHQ+PC9zdmc+'">
                                <?php if(!empty($product['hover_image'])): ?>
                                    <img src="<?php echo correctImagePath($product['hover_image']); ?>" 
                                         alt="<?php echo htmlspecialchars($product['name']); ?> - пример" 
                                         class="hover-image">
                                <?php endif; ?>
                            </div>
                            
                            <div class="product-info">
                                <div class="product-brand"><?php echo htmlspecialchars($product['brand']); ?></div>
                                <div class="product-name"><?php echo htmlspecialchars($product['name']); ?></div>
                                <div class="product-price">
                                    <span class="current-price"><?php echo number_format($product['price'], 0, '', ' '); ?> ₽</span>
                                    <?php if($product['old_price'] > 0): ?>
                                        <span class="old-price"><?php echo number_format($product['old_price'], 0, '', ' '); ?> ₽</span>
                                    <?php endif; ?>
                                </div>
                                <div class="product-actions">
                                    <button class="btn add-to-cart" data-product-id="<?php echo $product['id']; ?>">
                                        <i class="fas fa-shopping-cart"></i> В корзину
                                    </button>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="add-all-container">
                        <form method="POST">
                            <input type="hidden" name="action" value="add_all_to_cart">
                            <button type="submit" class="btn">
                                <i class="fas fa-shopping-cart"></i> Добавить все товары в корзину
                            </button>
                        </form>
                    </div>
                <?php endif; ?>
            </section>
        </main>
    </div>

    <script>
        // Удаление из избранного
        function removeFromFavorites(productId) {
            if(confirm('Удалить товар из избранного?')) {
                window.location.href = 'favorites.php?action=remove_favorite&id=' + productId;
            }
        }

        // Добавление в корзину
        document.querySelectorAll('.add-to-cart').forEach(button => {
            button.addEventListener('click', function() {
                const productId = this.getAttribute('data-product-id');
                const productCard = this.closest('.product-card');
                const productName = productCard.querySelector('.product-name').textContent;
                
                // В реальном приложении здесь будет AJAX запрос к серверу
                const originalText = this.innerHTML;
                this.innerHTML = '<i class="fas fa-check"></i> Добавлено!';
                this.style.backgroundColor = '#06D6A0';
                this.disabled = true;
                
                setTimeout(() => {
                    this.innerHTML = originalText;
                    this.style.backgroundColor = '';
                    this.disabled = false;
                }, 2000);
                
                console.log(`Товар "${productName}" (ID: ${productId}) добавлен в корзину`);
                
                // Здесь можно добавить AJAX запрос:
                /*
                fetch('add_to_cart.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        product_id: productId,
                        quantity: 1
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if(data.success) {
                        // Успешное добавление
                    }
                });
                */
            });
        });

        // Добавление всех товаров в корзину
        document.querySelector('form[action=""]').addEventListener('submit', function(e) {
            if(!confirm('Добавить все товары из избранного в корзину?')) {
                e.preventDefault();
            }
        });
    </script>
</body>
</html>
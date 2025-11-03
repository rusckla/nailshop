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
    header("Location: profile.php");
    exit;
}

$database = new Database();
$db = $database->getConnection();

$user = new User($db);
$user->id = $_SESSION['user_id'];
$user->readOne();

// Инициализация корзины если её нет
if(!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Получаем текущую корзину из сессии
$cart_items = $_SESSION['cart'];

// Получаем рекомендуемые товары из БД
try {
    $stmt = $db->query("SELECT * FROM products WHERE id IN (4, 5, 6) LIMIT 3");
    $recommended_products = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Если нет доступа к БД, используем статические данные
    $recommended_products = [
        [
            'id' => 4,
            'name' => 'Топ матовый "Идеальный финиш"',
            'brand' => 'OPI',
            'price' => 950,
            'old_price' => 0,
            'image' => 'https://via.placeholder.com/150x150/E6E6FA/555555?text=Топ+матовый',
            'badge' => 'hit'
        ],
        [
            'id' => 5,
            'name' => 'Набор кистей "Арт-дизайн"',
            'brand' => 'Irisk',
            'price' => 1890,
            'old_price' => 0,
            'image' => 'https://via.placeholder.com/150x150/F9E2E2/555555?text=Набор+кистей',
            'badge' => 'new'
        ],
        [
            'id' => 6,
            'name' => 'Пудра для дизайна "Металлик"',
            'brand' => 'Bluesky',
            'price' => 1150,
            'old_price' => 0,
            'image' => 'https://via.placeholder.com/150x150/D4A5A5/FFFFFF?text=Пудра+металлик',
            'badge' => 'sale'
        ]
    ];
}

// Обработка действий
if(isset($_POST['action'])) {
    $product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
    
    switch($_POST['action']) {
        case 'update_quantity':
            $quantity = (int)$_POST['quantity'];
            if($quantity <= 0) {
                // Удаляем товар если количество 0
                $_SESSION['cart'] = array_filter($_SESSION['cart'], function($item) use ($product_id) {
                    return $item['id'] != $product_id;
                });
                $_SESSION['cart_success'] = "Товар удален из корзины";
            } else {
                // Обновляем количество
                foreach($_SESSION['cart'] as &$item) {
                    if($item['id'] == $product_id) {
                        $item['quantity'] = $quantity;
                        break;
                    }
                }
                $_SESSION['cart_success'] = "Количество товара обновлено";
            }
            break;
            
        case 'remove_item':
            // Удаляем товар из корзины
            $_SESSION['cart'] = array_filter($_SESSION['cart'], function($item) use ($product_id) {
                return $item['id'] != $product_id;
            });
            $_SESSION['cart_success'] = "Товар удален из корзины";
            break;
            
        case 'apply_promo':
            $promo_code = $_POST['promo_code'];
            if($promo_code == 'NAIL10') {
                $_SESSION['cart_success'] = "Промокод применен! Скидка 10%";
                $_SESSION['promo_discount'] = 0.1; // 10% скидка
            } else {
                $_SESSION['cart_error'] = "Промокод недействителен";
                unset($_SESSION['promo_discount']);
            }
            break;
            
        case 'add_to_cart':
            // Добавление рекомендуемого товара в корзину
            $product_to_add = null;
            
            // Ищем товар в рекомендованных
            foreach($recommended_products as $product) {
                if($product['id'] == $product_id) {
                    $product_to_add = $product;
                    break;
                }
            }
            
            // Если не нашли в рекомендованных, ищем в БД
            if(!$product_to_add) {
                try {
                    $stmt = $db->prepare("SELECT * FROM products WHERE id = ?");
                    $stmt->execute([$product_id]);
                    $product_to_add = $stmt->fetch(PDO::FETCH_ASSOC);
                } catch (PDOException $e) {
                    $_SESSION['cart_error'] = "Ошибка при добавлении товара";
                    break;
                }
            }
            
            if($product_to_add) {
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
                    // Добавляем новый товар
                    $_SESSION['cart'][] = [
                        'id' => $product_to_add['id'],
                        'name' => $product_to_add['name'],
                        'brand' => $product_to_add['brand'],
                        'price' => $product_to_add['price'],
                        'image' => $product_to_add['image'],
                        'quantity' => 1
                    ];
                }
                
                $_SESSION['cart_success'] = "Товар добавлен в корзину";
            } else {
                $_SESSION['cart_error'] = "Товар не найден";
            }
            break;
    }
    
    // Обновляем локальную переменную
    $cart_items = $_SESSION['cart'];
    header("Location: cart.php");
    exit;
}

// Расчеты
$subtotal = 0;
foreach ($cart_items as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}

// Применяем скидку если есть промокод
$discount = 0;
if(isset($_SESSION['promo_discount'])) {
    $discount = $subtotal * $_SESSION['promo_discount'];
}

$delivery_cost = $subtotal >= 3000 ? 0 : 350;
$total = $subtotal - $discount + $delivery_cost;

// Получение сообщений из сессии
if(isset($_SESSION['cart_success'])) {
    $cart_success = $_SESSION['cart_success'];
    unset($_SESSION['cart_success']);
}

if(isset($_SESSION['cart_error'])) {
    $cart_error = $_SESSION['cart_error'];
    unset($_SESSION['cart_error']);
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
    <title>Корзина | NailShop</title>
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
        
        /* Обновленные стили для корзины */
        .account-content {
            flex: 1;
            min-width: 0; /* Предотвращает выход за пределы */
        }

        .account-section {
            background-color: var(--white);
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            padding: 1rem;
            margin-bottom: 2rem;
            overflow: hidden; /* Предотвращает выход контента */
        }

        .cart-container {
            display: grid;
            grid-template-columns: minmax(0, 2fr) minmax(300px, 1fr); /* Ограничиваем минимальную ширину */
            gap: 2rem;
            align-items: start;
            max-width: 1400px;
            margin: 0 auto;
        }

        .cart-items {
            background: var(--white);
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }

        .cart-item {
            display: grid;
            grid-template-columns: 100px 1fr 180px 120px 50px; /* Широкие колонки */
            align-items: center;
            gap: 20px;
            padding: 20px 0;
            border-bottom: 1px solid var(--medium-gray);
        }

        .cart-item-image {
            width: 80px;
            height: 80px;
            flex-shrink: 0;
        }

        .cart-item-image img {
             width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 8px;
        }

       .cart-item-details {
            flex: 1;
            min-width: 200px; /* Минимальная ширина для названия */
            padding: 0 15px;
            overflow: visible; /* Разрешаем показ контента */
        }

        .cart-item-brand {
            font-size: 0.9rem;
            color: var(--dark-gray);
            margin-bottom: 0.3rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .cart-item-name {
            font-weight: 500;
            margin-bottom: 0.5rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .cart-item-price {
            font-weight: 600;
            color: var(--accent-color);
            font-size: 1.1rem;
        }

        .cart-item-brand {
            font-size: 0.9rem;
            color: var(--dark-gray);
            margin-bottom: 0.3rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .cart-item-controls {
            display: flex;
            align-items: center;
            gap: 1rem;
            flex-shrink: 0;
        }

        .quantity-controls {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-shrink: 0;
        }

        .quantity-btn {
            width: 32px;
            height: 32px;
            border: 1px solid var(--medium-gray);
            background: var(--white);
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            flex-shrink: 0;
        }

        .quantity-btn:hover {
            background: var(--light-gray);
            border-color: var(--accent-color);
        }

        .quantity-input {
            width: 50px;
            height: 32px;
            border: 1px solid var(--medium-gray);
            border-radius: 4px;
            text-align: center;
            font-family: 'Montserrat', sans-serif;
            flex-shrink: 0;
        }

        .cart-item-total {
            font-weight: 600;
            font-size: 1.1rem;
            min-width: 100px;
            text-align: right;
            flex-shrink: 0;
        }

        .remove-item {
            background: none;
            border: none;
            color: var(--dark-gray);
            cursor: pointer;
            padding: 8px;
            border-radius: 4px;
            transition: all 0.3s ease;
            flex-shrink: 0;
        }

        .remove-item:hover {
            background: var(--light-gray);
            color: var(--accent-color);
        }

        /* Блок итогов */
        .cart-summary {
            background: var(--light-gray);
            padding: 1.5rem;
            border-radius: 8px;
            height: fit-content;
            position: sticky;
            top: 2rem;
            min-width: 300px; /* Минимальная ширина */
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--medium-gray);
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .summary-row.total {
            font-weight: 600;
            font-size: 1.2rem;
            color: var(--accent-color);
            border-bottom: none;
            margin-bottom: 1.5rem;
        }

        .free-delivery {
            color: #2e7d32;
            font-size: 0.9rem;
            margin-top: 0.5rem;
            width: 100%;
        }

        .promo-code {
            margin: 1.5rem 0;
        }

        .promo-input {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .promo-input input {
            flex: 1;
            min-width: 150px;
            padding: 10px 15px;
            border: 1px solid var(--medium-gray);
            border-radius: 4px;
            font-family: 'Montserrat', sans-serif;
        }

        /* Рекомендации */
        .recommendations {
            margin-top: 3rem;
            width: 100%;
        }

        .recommendations-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 1.5rem;
            margin-top: 1.5rem;
        }

        .recommendation-card {
            background: var(--white);
            border-radius: 8px;
            padding: 1rem;
            text-align: center;
            border: 1px solid var(--medium-gray);
            transition: transform 0.3s ease;
            min-width: 0; /* Разрешаем сжатие */
        }

        .recommendation-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .recommendation-image {
            width: 100%;
            height: 150px;
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 1rem;
        }

        .recommendation-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .recommendation-name {
            font-weight: 500;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .recommendation-price {
            font-weight: 600;
            color: var(--accent-color);
            margin-bottom: 0.5rem;
        }

        .add-to-cart-btn {
            padding: 8px 16px;
            font-size: 0.9rem;
            width: 100%;
            margin-top: 0.5rem;
        }

        .empty-cart {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--dark-gray);
            width: 100%;
        }

        .empty-cart i {
            font-size: 4rem;
            color: var(--medium-gray);
            margin-bottom: 1.5rem;
        }

        .empty-cart h3 {
            margin-bottom: 1rem;
            color: var(--dark-gray);
        }

        .empty-cart p {
            margin-bottom: 2rem;
            font-size: 1.1rem;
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
            
            .cart-container {
                grid-template-columns: 1fr;
                gap: 20px;
            }

                .cart-summary {
                position: static;
                order: -1;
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
            
            .cart-item {
                grid-template-columns: 80px 1fr;
                grid-template-areas: 
                    "image details"
                    "image controls"
                    "total remove";
                gap: 12px;
                padding: 15px;
            }
            
            .cart-item-image {
                grid-area: image;
                width: 80px;
                height: 80px;
            }
            
            .cart-item-details {
                grid-area: details;
            }
            
            .cart-item-controls {
                grid-area: controls;
                justify-content: flex-start;
            }
            
            .cart-item-total {
                grid-area: total;
                text-align: left;
                font-size: 16px;
            }
            
            .account-menu {
                flex-direction: column;
            }
            
            .account-menu-item {
                border-right: none;
                border-bottom: 1px solid var(--medium-gray);
            }
            
            .recommendations-grid {
                grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
                gap: 15px;
            }

            .account-content {
                padding: 0 10px;
            }

                .remove-item {
                grid-area: remove;
                justify-self: end;
                align-self: start;
            }
        }
        
        @media (max-width: 480px) {
            .section-header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .cart-item {
                padding: 12px;
            }
            
            .promo-input {
                flex-direction: column;
            }
            
            .recommendations-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .empty-cart {
                padding: 40px 15px;
            }
            
            .empty-cart i {
                font-size: 48px;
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
                <a href="favorites.php"><i class="fas fa-heart"></i></a>
                <a href="cart.php" class="active"><i class="fas fa-shopping-cart"></i></a>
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
                <li>Корзина</li>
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
        
        <!-- Основная область ЛК -->
        <main class="account-content">
            <section class="account-section">
                <div class="section-header">
                    <h2>Корзина</h2>
                    <span><?php echo count($cart_items); ?> товар(а)</span>
                </div>
                
                <?php if(isset($cart_success)): ?>
                    <div class="success-message"><?php echo $cart_success; ?></div>
                <?php endif; ?>
                
                <?php if(isset($cart_error)): ?>
                    <div class="error-message"><?php echo $cart_error; ?></div>
                <?php endif; ?>
                
                <?php if(empty($cart_items)): ?>
                    <div class="empty-cart">
                        <i class="fas fa-shopping-cart"></i>
                        <h3>Ваша корзина пуста</h3>
                        <p>Добавьте товары из каталога, чтобы сделать заказ</p>
                        <a href="catalog.php" class="btn">Перейти в каталог</a>
                    </div>
                <?php else: ?>
                    <div class="cart-container">
                        <div class="cart-items">
                            <?php foreach($cart_items as $item): ?>
                            <div class="cart-item">
                                <div class="cart-item-image">
                                    <img src="<?php echo correctImagePath($item['image']); ?>" 
                                         alt="<?php echo htmlspecialchars($item['name']); ?>"
                                         onerror="this.src='https://via.placeholder.com/100x100/F9E2E2/555555?text=Нет+фото'">
                                </div>
                                
                                <div class="cart-item-details">
                                    <div class="cart-item-brand"><?php echo htmlspecialchars($item['brand']); ?></div>
                                    <div class="cart-item-name"><?php echo htmlspecialchars($item['name']); ?></div>
                                    <div class="cart-item-price"><?php echo number_format($item['price'], 0, '', ' '); ?> ₽</div>
                                </div>
                                
                                <div class="cart-item-controls">
                                    <form method="POST" class="quantity-controls">
                                        <input type="hidden" name="action" value="update_quantity">
                                        <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                                        <button type="button" class="quantity-btn minus" onclick="updateQuantity(<?php echo $item['id']; ?>, <?php echo $item['quantity'] - 1; ?>)">-</button>
                                        <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1" max="99" class="quantity-input" readonly>
                                        <button type="button" class="quantity-btn plus" onclick="updateQuantity(<?php echo $item['id']; ?>, <?php echo $item['quantity'] + 1; ?>)">+</button>
                                    </form>
                                </div>
                                
                                <div class="cart-item-total">
                                    <?php echo number_format($item['price'] * $item['quantity'], 0, '', ' '); ?> ₽
                                </div>
                                
                                <form method="POST">
                                    <input type="hidden" name="action" value="remove_item">
                                    <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                                    <button type="submit" class="remove-item" onclick="return confirm('Удалить товар из корзины?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <div class="cart-summary">
                            <h3>Итоги заказа</h3>
                            
                            <div class="summary-row">
                                <span>Промежуточная сумма:</span>
                                <span><?php echo number_format($subtotal, 0, '', ' '); ?> ₽</span>
                            </div>
                            
                            <div class="summary-row">
                                <span>Доставка:</span>
                                <span>
                                    <?php if($delivery_cost == 0): ?>
                                        Бесплатно
                                        <div class="free-delivery">✓ Бесплатная доставка от 3 000 ₽</div>
                                    <?php else: ?>
                                        <?php echo number_format($delivery_cost, 0, '', ' '); ?> ₽
                                        <div class="free-delivery">Бесплатная доставка от 3 000 ₽</div>
                                    <?php endif; ?>
                                </span>
                            </div>
                            
                            <div class="promo-code">
                                <form method="POST" class="promo-input">
                                    <input type="hidden" name="action" value="apply_promo">
                                    <input type="text" name="promo_code" placeholder="Промокод" required>
                                    <button type="submit" class="btn">Применить</button>
                                </form>
                            </div>
                            
                            <div class="summary-row total">
                                <span>Итого к оплате:</span>
                                <span><?php echo number_format($total, 0, '', ' '); ?> ₽</span>
                            </div>
                            
                            <a href="checkout.php" class="btn btn-large">
                                <i class="fas fa-credit-card"></i> Перейти к оформлению
                            </a>
                        </div>
                    </div>
                <?php endif; ?>
            </section>
        </main>
    </div>

    <script>
    // Функция для обновления количества
    function updateQuantity(productId, newQuantity) {
        if(newQuantity < 1) return;
        
        const form = document.createElement('form');
        form.method = 'POST';
        form.style.display = 'none';
        
        const actionInput = document.createElement('input');
        actionInput.name = 'action';
        actionInput.value = 'update_quantity';
        form.appendChild(actionInput);
        
        const productInput = document.createElement('input');
        productInput.name = 'product_id';
        productInput.value = productId;
        form.appendChild(productInput);
        
        const quantityInput = document.createElement('input');
        quantityInput.name = 'quantity';
        quantityInput.value = newQuantity;
        form.appendChild(quantityInput);
        
        document.body.appendChild(form);
        form.submit();
    }

    // Обработка кнопок "В корзину" для рекомендуемых товаров
    document.addEventListener('DOMContentLoaded', function() {
        const addToCartButtons = document.querySelectorAll('.add-to-cart-btn');
        
        addToCartButtons.forEach(button => {
            button.addEventListener('click', function() {
                const productId = this.getAttribute('data-product-id');
                
                const form = document.createElement('form');
                form.method = 'POST';
                form.style.display = 'none';
                
                const actionInput = document.createElement('input');
                actionInput.name = 'action';
                actionInput.value = 'add_to_cart';
                form.appendChild(actionInput);
                
                const productInput = document.createElement('input');
                productInput.name = 'product_id';
                productInput.value = productId;
                form.appendChild(productInput);
                
                document.body.appendChild(form);
                form.submit();
            });
        });
    });
    </script>
</body>
</html>
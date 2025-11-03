<?php
header('Content-Type: text/html; charset=utf-8');
session_start();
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

// Получение заказов пользователя
try {
    $stmt = $db->prepare("
        SELECT o.*, 
               COUNT(oi.id) as items_count,
               SUM(oi.product_price * oi.quantity) as items_total
        FROM orders o 
        LEFT JOIN order_items oi ON o.id = oi.order_id 
        WHERE o.user_id = ? 
        GROUP BY o.id 
        ORDER BY o.created_at DESC
    ");
    $stmt->execute([$user->id]);
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Получаем товары для каждого заказа
    foreach($orders as &$order) {
        $stmt = $db->prepare("SELECT * FROM order_items WHERE order_id = ?");
        $stmt->execute([$order['id']]);
        $order['items'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
} catch (PDOException $e) {
    $orders_error = "Ошибка при загрузке заказов: " . $e->getMessage();
    $orders = [];
}

// Получение сообщений из сессии
if(isset($_SESSION['order_success'])) {
    $order_success = $_SESSION['order_success'];
    unset($_SESSION['order_success']);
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
    <title>Мои заказы - NailShop</title>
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
            padding: 2rem;
            margin-bottom: 2rem;
            overflow: hidden; /* Предотвращает выход контента */
        }

        .cart-container {
            display: grid;
            grid-template-columns: minmax(0, 2fr) minmax(300px, 1fr); /* Ограничиваем минимальную ширину */
            gap: 2rem;
            align-items: start;
        }

        .cart-items {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
            min-width: 0; /* Важно для flex-элементов */
        }

        .cart-item {
            display: grid;
            grid-template-columns: 100px minmax(0, 1fr) auto auto auto; /* Автоматические колонки */
            gap: 1.5rem;
            padding: 1.5rem;
            border: 1px solid var(--medium-gray);
            border-radius: 8px;
            align-items: center;
            width: 100%;
        }

        .cart-item-image {
            width: 100px;
            height: 100px;
            border-radius: 8px;
            overflow: hidden;
            flex-shrink: 0;
        }

        .cart-item-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .cart-item-details {
            min-width: 0; /* Разрешаем сжатие */
            overflow: hidden; /* Скрываем выходящий контент */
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

        .orders-list {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .order-card {
            background: var(--white);
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .order-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem;
            background: var(--light-gray);
            border-bottom: 1px solid var(--medium-gray);
            flex-wrap: wrap;
            gap: 1rem;
        }

        .order-info {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .order-number {
            font-family: 'Playfair Display', serif;
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--accent-color);
        }

        .order-date {
            color: var(--dark-gray);
            font-size: 0.9rem;
        }

        .order-status {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 500;
            text-transform: uppercase;
        }

        .status-pending {
            background: #FFF3CD;
            color: #856404;
        }

        .status-processing {
            background: #CCE5FF;
            color: #004085;
        }

        .status-shipped {
            background: #D1ECF1;
            color: #0C5460;
        }

        .status-delivered {
            background: #D4EDDA;
            color: #155724;
        }

        .status-cancelled {
            background: #F8D7DA;
            color: #721C24;
        }

        .order-summary {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            gap: 1rem;
            padding: 1.5rem;
            align-items: center;
        }

        .order-items-preview {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .order-items-images {
            display: flex;
        }

        .order-item-image {
            width: 50px;
            height: 50px;
            border-radius: 6px;
            overflow: hidden;
            border: 2px solid var(--white);
            margin-left: -10px;
            position: relative;
        }

        .order-item-image:first-child {
            margin-left: 0;
        }

        .order-item-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .order-items-count {
            font-weight: 500;
            color: var(--dark-gray);
        }

        .order-total {
            font-weight: 600;
            font-size: 1.2rem;
            color: var(--accent-color);
            text-align: center;
        }

        .order-actions {
            display: flex;
            gap: 0.5rem;
            justify-content: flex-end;
        }

        .btn-sm {
            padding: 8px 16px;
            font-size: 0.9rem;
        }

        .order-details {
            padding: 0 1.5rem 1.5rem;
            border-top: 1px solid var(--medium-gray);
            margin-top: 1rem;
        }

        .order-items-details {
            margin-bottom: 1.5rem;
        }

        .order-item-detail {
            display: grid;
            grid-template-columns: 60px 1fr auto auto;
            gap: 1rem;
            padding: 1rem 0;
            border-bottom: 1px solid var(--medium-gray);
            align-items: center;
        }

        .order-item-detail:last-child {
            border-bottom: none;
        }

        .order-item-image-detail {
            width: 60px;
            height: 60px;
            border-radius: 6px;
            overflow: hidden;
        }

        .order-item-image-detail img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .order-item-info {
            min-width: 0;
        }

        .order-item-name {
            font-weight: 500;
            margin-bottom: 0.3rem;
            white-space: nowrap;
        }

        .order-item-brand {
            color: var(--dark-gray);
            font-size: 0.9rem;
        }

        .order-item-quantity {
            text-align: center;
            color: var(--dark-gray);
        }

        .order-item-price {
            text-align: right;
            font-weight: 600;
        }

        .order-totals {
            background: var(--light-gray);
            padding: 1.5rem;
            border-radius: 8px;
            margin-top: 1.5rem;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.8rem;
            padding-bottom: 0.8rem;
            border-bottom: 1px solid var(--medium-gray);
        }

        .total-row:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
            font-weight: 600;
            font-size: 1.1rem;
            color: var(--accent-color);
        }

        .empty-orders {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--dark-gray);
        }

        .empty-orders i {
            font-size: 4rem;
            color: var(--medium-gray);
            margin-bottom: 1.5rem;
        }

        .empty-orders h3 {
            margin-bottom: 1rem;
            color: var(--dark-gray);
        }

        .empty-orders p {
            margin-bottom: 2rem;
            font-size: 1.1rem;
        }

        .order-address {
            background: var(--light-gray);
            padding: 1rem;
            border-radius: 6px;
            margin-top: 1rem;
            font-size: 0.9rem;
        }

        .order-address h4 {
            margin-bottom: 0.5rem;
            font-size: 1rem;
        }

        @media (max-width: 768px) {
            .order-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .order-summary {
                grid-template-columns: 1fr;
                gap: 1.5rem;
                text-align: center;
            }

            .order-items-preview {
                justify-content: center;
            }

            .order-actions {
                justify-content: center;
            }

            .order-item-detail {
                grid-template-columns: 50px 1fr;
                grid-template-areas: 
                    "image info"
                    "quantity price";
                gap: 0.8rem;
            }

            .order-item-image-detail {
                grid-area: image;
            }

            .order-item-info {
                grid-area: info;
            }

            .order-item-quantity {
                grid-area: quantity;
                text-align: left;
            }

            .order-item-price {
                grid-area: price;
                text-align: right;
            }
        }

        @media (max-width: 480px) {
            .order-actions {
                flex-direction: column;
                width: 100%;
            }

            .btn-sm {
                width: 100%;
            }

            .order-items-images {
                flex-wrap: wrap;
                justify-content: center;
            }

            .order-item-image {
                margin-left: 0;
                margin-bottom: 5px;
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
    <div class="breadcrumbs">
        <div class="container">
            <ul>
                <li><a href="index.php">Главная</a></li>
                <li>Профиль</li>
                <li>История заказов</li>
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
                    <a href="cart.php" class="account-menu-item">
                        <i class="fas fa-shopping-cart"></i>
                        <span>Корзина</span>
                    </a>
                    <a href="orders.php" class="account-menu-item active">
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
                        <h2>Мои заказы</h2>
                        <span><?php echo count($orders); ?> заказ(ов)</span>
                    </div>
                    
                    <?php if(isset($order_success)): ?>
                        <div class="success-message"><?php echo $order_success; ?></div>
                    <?php endif; ?>
                    
                    <?php if(isset($orders_error)): ?>
                        <div class="error-message"><?php echo $orders_error; ?></div>
                    <?php endif; ?>
                    
                    <?php if(empty($orders)): ?>
                        <div class="empty-orders">
                            <i class="fas fa-box-open"></i>
                            <h3>У вас пока нет заказов</h3>
                            <p>Сделайте свой первый заказ в нашем магазине</p>
                            <a href="catalog.php" class="btn">Перейти в каталог</a>
                        </div>
                    <?php else: ?>
                        <div class="orders-list">
                            <?php foreach($orders as $order): ?>
                            <div class="order-card">
                                <div class="order-header">
                                    <div class="order-info">
                                        <div class="order-number">Заказ #<?php echo $order['id']; ?></div>
                                        <div class="order-date">
                                            <?php echo date('d.m.Y H:i', strtotime($order['created_at'])); ?>
                                        </div>
                                    </div>
                                    <div class="order-status status-<?php echo $order['status']; ?>">
                                        <?php 
                                        $status_labels = [
                                            'pending' => 'Ожидает обработки',
                                            'processing' => 'В обработке',
                                            'shipped' => 'Отправлен',
                                            'delivered' => 'Доставлен',
                                            'cancelled' => 'Отменен'
                                        ];
                                        echo $status_labels[$order['status']] ?? $order['status'];
                                        ?>
                                    </div>
                                </div>
                                
                                <div class="order-summary">
                                    
                                    <div class="order-total">
                                        <?php echo number_format($order['total_amount'], 0, '', ' '); ?> ₽
                                    </div>
                                    
                                    <div class="order-actions">
                                        <button class="btn btn-sm btn-outline view-order-details" data-order-id="<?php echo $order['id']; ?>">
                                            <i class="fas fa-eye"></i> Подробнее
                                        </button>
                                        <?php if($order['status'] == 'pending'): ?>
                                        <button class="btn btn-sm btn-outline cancel-order" data-order-id="<?php echo $order['id']; ?>">
                                            <i class="fas fa-times"></i> Отменить
                                        </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                
                                <!-- Детали заказа (скрыты по умолчанию) -->
                                <div class="order-details" id="order-details-<?php echo $order['id']; ?>" style="display: none;">
                                    <div class="order-items-details">
                                        <h4>Состав заказа</h4>
                                        <?php foreach($order['items'] as $item): ?>
                                        <div class="order-item-detail">
                                            <div class="order-item-info">
                                                <div class="order-item-name"><?php echo htmlspecialchars($item['product_name']); ?></div>
                                                <div class="order-item-brand"><?php echo htmlspecialchars($item['product_brand'] ?? ''); ?></div>
                                            </div>
                                            <div class="order-item-quantity">
                                                <?php echo $item['quantity']; ?> шт.
                                            </div>
                                            <div class="order-item-price">
                                                <?php echo number_format($item['product_price'] * $item['quantity'], 0, '', ' '); ?> ₽
                                            </div>
                                        </div>
                                        <?php endforeach; ?>
                                    </div>
                                    
                                    <div class="order-totals">
                                        <div class="total-row">
                                            <span>Промежуточная сумма:</span>
                                            <span><?php echo number_format($order['items_total'], 0, '', ' '); ?> ₽</span>
                                        </div>
                                        <div class="total-row">
                                            <span>Доставка:</span>
                                            <span>
                                                <?php 
                                                $delivery_cost_order = $order['delivery_method'] == 'pickup' ? 0 : ($order['items_total'] >= 3000 ? 0 : 350);
                                                echo $delivery_cost_order == 0 ? 'Бесплатно' : number_format($delivery_cost_order, 0, '', ' ') . ' ₽';
                                                ?>
                                            </span>
                                        </div>
                                        <div class="total-row">
                                            <span>Итого:</span>
                                            <span><?php echo number_format($order['total_amount'], 0, '', ' '); ?> ₽</span>
                                        </div>
                                    </div>
                                    
                                    <div class="order-address">
                                        <h4>Адрес доставки</h4>
                                        <p>
                                            <?php echo htmlspecialchars($order['first_name'] . ' ' . $order['last_name']); ?><br>
                                            <?php echo htmlspecialchars($order['address']); ?><br>
                                            <?php echo htmlspecialchars($order['city'] . ', ' . $order['postal_code']); ?><br>
                                            Телефон: <?php echo htmlspecialchars($order['phone']); ?><br>
                                            Email: <?php echo htmlspecialchars($order['email']); ?>
                                        </p>
                                    </div>
                                    
                                    <?php if(!empty($order['notes'])): ?>
                                    <div class="order-address">
                                        <h4>Комментарий к заказу</h4>
                                        <p><?php echo htmlspecialchars($order['notes']); ?></p>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </section>
            </main>
        </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Активация dropdown меню
            const userMenu = document.querySelector('.user-menu');
            const dropdown = document.querySelector('.dropdown-menu');
            
            userMenu.addEventListener('click', function(e) {
                e.stopPropagation();
                dropdown.classList.toggle('active');
            });
            
            document.addEventListener('click', function() {
                dropdown.classList.remove('active');
            });

            // Показать/скрыть детали заказа
            const viewButtons = document.querySelectorAll('.view-order-details');
            viewButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const orderId = this.getAttribute('data-order-id');
                    const details = document.getElementById('order-details-' + orderId);
                    
                    if(details.style.display === 'none') {
                        details.style.display = 'block';
                        this.innerHTML = '<i class="fas fa-eye-slash"></i> Скрыть';
                    } else {
                        details.style.display = 'none';
                        this.innerHTML = '<i class="fas fa-eye"></i> Подробнее';
                    }
                });
            });

            // Отмена заказа
            const cancelButtons = document.querySelectorAll('.cancel-order');
            cancelButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const orderId = this.getAttribute('data-order-id');
                    if(confirm('Вы уверены, что хотите отменить этот заказ?')) {
                        // Здесь можно добавить AJAX запрос для отмены заказа
                        alert('Запрос на отмену заказа отправлен');
                    }
                });
            });
        });
    </script>
</body>
</html>
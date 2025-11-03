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

// Проверка, что корзина не пуста
if(!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit;
}

$database = new Database();
$db = $database->getConnection();

$user = new User($db);
$user->id = $_SESSION['user_id'];
$user->readOne();

// Получаем корзину из сессии
$cart_items = $_SESSION['cart'];

// Получаем сохраненные адреса пользователя
try {
    $stmt = $db->prepare("SELECT * FROM user_addresses WHERE user_id = ? ORDER BY is_default DESC, created_at DESC");
    $stmt->execute([$user->id]);
    $user_addresses = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $user_addresses = [];
}

// Если нет сохраненных адресов, используем данные из профиля
if(empty($user_addresses) && ($user->address || $user->city || $user->postal_code)) {
    $user_addresses[] = [
        'id' => 0,
        'title' => 'Профиль',
        'address' => $user->address,
        'city' => $user->city,
        'postal_code' => $user->postal_code,
        'is_default' => true
    ];
}

// Расчеты
$subtotal = 0;
foreach ($cart_items as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}

$delivery_cost = $subtotal >= 3000 ? 0 : 350;
$discount = isset($_SESSION['promo_discount']) ? $subtotal * $_SESSION['promo_discount'] : 0;
$total = $subtotal - $discount + $delivery_cost;
// Обработка оформления заказа
if(isset($_POST['action']) && $_POST['action'] == 'place_order') {
    // Валидация данных
    $required_fields = ['first_name', 'last_name', 'email', 'phone', 'address', 'city', 'postal_code'];
    $errors = [];
    
    foreach($required_fields as $field) {
        if(empty($_POST[$field])) {
            $errors[] = "Поле " . ucfirst(str_replace('_', ' ', $field)) . " обязательно для заполнения";
        }
    }
    
    if(!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Некорректный email адрес";
    }
    
    if(empty($errors)) {
        try {
            // Если выбран сохраненный адрес, получаем его данные
            $selected_address = null;
            if(isset($_POST['address_id']) && $_POST['address_id'] > 0) {
                $stmt = $db->prepare("SELECT * FROM user_addresses WHERE id = ? AND user_id = ?");
                $stmt->execute([$_POST['address_id'], $user->id]);
                $selected_address = $stmt->fetch(PDO::FETCH_ASSOC);
            }
            
            // Сохранение заказа в БД
            $stmt = $db->prepare("INSERT INTO orders (user_id, total_amount, status, first_name, last_name, email, phone, address, city, postal_code, delivery_method, payment_method, notes) 
                                 VALUES (?, ?, 'pending', ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            
            $stmt->execute([
                $user->id,
                $total,
                $_POST['first_name'],
                $_POST['last_name'],
                $_POST['email'],
                $_POST['phone'],
                $selected_address ? $selected_address['address'] : $_POST['address'],
                $selected_address ? $selected_address['city'] : $_POST['city'],
                $selected_address ? $selected_address['postal_code'] : $_POST['postal_code'],
                $_POST['delivery_method'],
                $_POST['payment_method'],
                $_POST['notes'] ?? ''
            ]);
            
            $order_id = $db->lastInsertId();
            
            // Сохранение товаров заказа
            foreach($cart_items as $item) {
                $stmt = $db->prepare("INSERT INTO order_items (order_id, product_id, product_name, product_price, quantity) 
                                     VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([
                    $order_id,
                    $item['id'],
                    $item['name'],
                    $item['price'],
                    $item['quantity']
                ]);
            }
            
            // Сохранение нового адреса если нужно
            if(isset($_POST['save_address']) && $_POST['save_address'] == '1' && !$selected_address) {
                $title = !empty($_POST['address_title']) ? $_POST['address_title'] : 'Основной';
                
                $stmt = $db->prepare("INSERT INTO user_addresses (user_id, title, address, city, postal_code, is_default) 
                                     VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([
                    $user->id,
                    $title,
                    $_POST['address'],
                    $_POST['city'],
                    $_POST['postal_code'],
                    // Сделать основным если это первый адрес
                    empty($user_addresses) ? 1 : 0
                ]);
            }
            
            // Очистка корзины и промокода
            unset($_SESSION['cart']);
            unset($_SESSION['promo_discount']);
            
            $_SESSION['order_success'] = "Заказ успешно оформлен! Номер вашего заказа: #" . $order_id;
            header("Location: orders.php");
            exit;
            
        } catch (PDOException $e) {
            $errors[] = "Ошибка при оформлении заказа: " . $e->getMessage();
        }
    }
    
    if(!empty($errors)) {
        $checkout_error = implode("<br>", $errors);
    }
}

// Получение сообщений из сессии
if(isset($_SESSION['checkout_error'])) {
    $checkout_error = $_SESSION['checkout_error'];
    unset($_SESSION['checkout_error']);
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
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Оформление заказа - NailShop</title>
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
        }        /* Общие стили */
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

        .checkout-container {
            display: grid;
            grid-template-columns: minmax(0, 2fr) minmax(300px, 1fr);
            gap: 2rem;
            align-items: start;
        }

        .checkout-form {
            background: var(--white);
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .form-section {
            margin-bottom: 2.5rem;
        }

        .form-section h3 {
            font-family: 'Playfair Display', serif;
            margin-bottom: 1.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid var(--soft-pink);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--dark-gray);
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid var(--medium-gray);
            border-radius: 4px;
            font-family: 'Montserrat', sans-serif;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--accent-color);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }

        .radio-group {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .radio-option {
            display: flex;
            align-items: center;
            padding: 1rem;
            border: 1px solid var(--medium-gray);
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .radio-option:hover {
            border-color: var(--accent-color);
        }

        .radio-option input[type="radio"] {
            margin-right: 1rem;
        }

        .radio-content {
            flex: 1;
        }

        .radio-title {
            font-weight: 600;
            margin-bottom: 0.3rem;
        }

        .radio-description {
            font-size: 0.9rem;
            color: var(--dark-gray);
        }

        .radio-price {
            font-weight: 600;
            color: var(--accent-color);
        }

        .order-summary {
            background: var(--light-gray);
            padding: 1.5rem;
            border-radius: 8px;
            height: fit-content;
            position: sticky;
            top: 2rem;
        }

        .order-items {
            max-height: 300px;
            overflow-y: auto;
            margin-bottom: 1.5rem;
        }

        .order-item {
            display: flex;
            align-items: center;
            padding: 1rem 0;
            border-bottom: 1px solid var(--medium-gray);
        }

        .order-item:last-child {
            border-bottom: none;
        }

        .order-item-image {
            width: 60px;
            height: 60px;
            border-radius: 8px;
            overflow: hidden;
            margin-right: 1rem;
            flex-shrink: 0;
        }

        .order-item-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .order-item-details {
            flex: 1;
            min-width: 0;
        }

        .order-item-name {
            font-weight: 500;
            margin-bottom: 0.3rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .order-item-meta {
            font-size: 0.9rem;
            color: var(--dark-gray);
        }

        .secure-payment {
            text-align: center;
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid var(--medium-gray);
        }

        .secure-payment i {
            color: #4CAF50;
            margin-right: 0.5rem;
        }

        .error-message {
            background: #f8d7da;
            color: #721c24;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
            border: 1px solid #f5c6cb;
        }

        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
            border: 1px solid #c3e6cb;
        }

        @media (max-width: 768px) {
            .checkout-container {
                grid-template-columns: 1fr;
            }

            .order-summary {
                position: static;
                order: -1;
            }

            .form-row {
                grid-template-columns: 1fr;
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
                <li><a href="cart.php">Корзина</a></li>
                <li>Оформление заказа</li>
            </ul>
        </div>
    </div>

    <!-- Основной контент -->
    <div class="container">
        <div class="account-container">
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
                        <h2>Оформление заказа</h2>
                    </div>
                    
                    <?php if(isset($checkout_error)): ?>
                        <div class="error-message"><?php echo $checkout_error; ?></div>
                    <?php endif; ?>
                    
                    <div class="checkout-container">
                        <!-- Форма оформления заказа -->
                        <div class="checkout-form">
                            <form method="POST">
                                <input type="hidden" name="action" value="place_order">
                                
                                <!-- Контактная информация -->
                                <div class="form-section">
                                    <h3>Контактная информация</h3>
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label for="first_name">Имя *</label>
                                            <input type="text" id="first_name" name="first_name" 
                                                   value="<?php echo htmlspecialchars($user->first_name ?? ''); ?>" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="last_name">Фамилия *</label>
                                            <input type="text" id="last_name" name="last_name" 
                                                   value="<?php echo htmlspecialchars($user->last_name ?? ''); ?>" required>
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label for="email">Email *</label>
                                            <input type="email" id="email" name="email" 
                                                   value="<?php echo htmlspecialchars($user->email ?? ''); ?>" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="phone">Телефон *</label>
                                            <input type="tel" id="phone" name="phone" 
                                                   value="<?php echo htmlspecialchars($user->phone ?? ''); ?>" required>
                                        </div>
                                    </div>
                                </div>

                                <!-- Адрес доставки -->
                                <div class="form-section">
                                    <h3>Адрес доставки</h3>
                                    
                                    <!-- Выбор из сохраненных адресов -->
                                    <?php if(!empty($user_addresses)): ?>
                                    <div class="radio-group" style="margin-bottom: 1.5rem;">
                                        <?php foreach($user_addresses as $address): ?>
                                        <label class="radio-option">
                                            <input type="radio" name="address_id" value="<?php echo $address['id']; ?>" 
                                                <?php echo $address['is_default'] ? 'checked' : ''; ?> 
                                                data-address='<?php echo json_encode($address); ?>'>
                                            <div class="radio-content">
                                                <div class="radio-title"><?php echo htmlspecialchars($address['title']); ?></div>
                                                <div class="radio-description"><?php echo htmlspecialchars($address['address'] . ', ' . $address['city'] . ', ' . $address['postal_code']); ?></div>
                                            </div>
                                            <?php if($address['is_default']): ?>
                                            <div class="radio-badge">Основной</div>
                                            <?php endif; ?>
                                        </label>
                                        <?php endforeach; ?>
                                    </div>
                                    <?php endif; ?>
                                    
                                    <!-- Или ввести новый адрес -->
                                    <div class="form-group">
                                        <label for="address_title">Название адреса (например: Дом, Работа)</label>
                                        <input type="text" id="address_title" name="address_title" placeholder="Дом">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="address">Адрес *</label>
                                        <input type="text" id="address" name="address" 
                                            value="<?php echo htmlspecialchars($user->address ?? ''); ?>" required>
                                    </div>
                                    
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label for="city">Город *</label>
                                            <input type="text" id="city" name="city" 
                                                value="<?php echo htmlspecialchars($user->city ?? ''); ?>" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="postal_code">Почтовый индекс *</label>
                                            <input type="text" id="postal_code" name="postal_code" 
                                                value="<?php echo htmlspecialchars($user->postal_code ?? ''); ?>" required>
                                        </div>
                                    </div>
                                    
                                    <!-- Чекбокс для сохранения адреса -->
                                    <div class="form-group">
                                        <label style="display: flex; align-items: center; gap: 0.5rem;">
                                            <input type="checkbox" name="save_address" value="1" checked>
                                            <span>Сохранить этот адрес в адресной книге</span>
                                        </label>
                                    </div>
                                </div>

                                <!-- Способ доставки -->
                                <div class="form-section">
                                    <h3>Способ доставки</h3>
                                    <div class="radio-group">
                                        <label class="radio-option">
                                            <input type="radio" name="delivery_method" value="courier" checked>
                                            <div class="radio-content">
                                                <div class="radio-title">Курьерская доставка</div>
                                                <div class="radio-description">Доставка курьером по указанному адресу</div>
                                            </div>
                                            <div class="radio-price">
                                                <?php echo $delivery_cost == 0 ? 'Бесплатно' : number_format($delivery_cost, 0, '', ' ') . ' ₽'; ?>
                                            </div>
                                        </label>
                                        <label class="radio-option">
                                            <input type="radio" name="delivery_method" value="pickup">
                                            <div class="radio-content">
                                                <div class="radio-title">Самовывоз</div>
                                                <div class="radio-description">Забрать заказ из нашего магазина</div>
                                            </div>
                                            <div class="radio-price">Бесплатно</div>
                                        </label>
                                    </div>
                                </div>

                                <!-- Способ оплаты -->
                                <div class="form-section">
                                    <h3>Способ оплаты</h3>
                                    <div class="radio-group">
                                        <label class="radio-option">
                                            <input type="radio" name="payment_method" value="card" checked>
                                            <div class="radio-content">
                                                <div class="radio-title">Банковская карта</div>
                                                <div class="radio-description">Оплата онлайн банковской картой</div>
                                            </div>
                                        </label>
                                        <label class="radio-option">
                                            <input type="radio" name="payment_method" value="cash">
                                            <div class="radio-content">
                                                <div class="radio-title">Наличные</div>
                                                <div class="radio-description">Оплата наличными при получении</div>
                                            </div>
                                        </label>
                                    </div>
                                </div>

                                <!-- Комментарий к заказу -->
                                <div class="form-section">
                                    <h3>Комментарий к заказу</h3>
                                    <div class="form-group">
                                        <textarea id="notes" name="notes" placeholder="Дополнительные пожелания к заказу..."></textarea>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-large">
                                    <i class="fas fa-credit-card"></i> Подтвердить заказ
                                </button>
                            </form>
                        </div>

                        <!-- Итоги заказа -->
                        <div class="order-summary">
                            <h3>Ваш заказ</h3>
                            
                            <div class="order-items">
                                <?php foreach($cart_items as $item): ?>
                                <div class="order-item">
                                    <div class="order-item-image">
                                        <img src="<?php echo $item['image']; ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                                    </div>
                                    <div class="order-item-details">
                                        <div class="order-item-name"><?php echo htmlspecialchars($item['name']); ?></div>
                                        <div class="order-item-meta">
                                            <?php echo $item['quantity']; ?> × <?php echo number_format($item['price'], 0, '', ' '); ?> ₽
                                        </div>
                                    </div>
                                    <div class="order-item-total">
                                        <?php echo number_format($item['price'] * $item['quantity'], 0, '', ' '); ?> ₽
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            
                            <div class="summary-row">
                                <span>Промежуточная сумма:</span>
                                <span><?php echo number_format($subtotal, 0, '', ' '); ?> ₽</span>
                            </div>
                            
                            <?php if($discount > 0): ?>
                            <div class="summary-row">
                                <span>Скидка по промокоду:</span>
                                <span>-<?php echo number_format($discount, 0, '', ' '); ?> ₽</span>
                            </div>
                            <?php endif; ?>
                            
                            <div class="summary-row">
                                <span>Доставка:</span>
                                <span>
                                    <?php if($delivery_cost == 0): ?>
                                        Бесплатно
                                    <?php else: ?>
                                        <?php echo number_format($delivery_cost, 0, '', ' '); ?> ₽
                                    <?php endif; ?>
                                </span>
                            </div>
                            
                            <div class="summary-row total">
                                <span>Итого к оплате:</span>
                                <span><?php echo number_format($total, 0, '', ' '); ?> ₽</span>
                            </div>
                            
                            <div class="secure-payment">
                                <i class="fas fa-lock"></i>
                                <span>Безопасная оплата</span>
                            </div>
                        </div>
                    </div>
                </section>
            </main>
        </div>
    </div>

    <script>
    // Автозаполнение полей адреса при выборе сохраненного адреса
    document.addEventListener('DOMContentLoaded', function() {
        const addressRadios = document.querySelectorAll('input[name="address_id"]');
        
        addressRadios.forEach(radio => {
            radio.addEventListener('change', function() {
                if(this.checked) {
                    const addressData = JSON.parse(this.getAttribute('data-address'));
                    
                    // Заполняем поля формы данными выбранного адреса
                    document.getElementById('address').value = addressData.address || '';
                    document.getElementById('city').value = addressData.city || '';
                    document.getElementById('postal_code').value = addressData.postal_code || '';
                    document.getElementById('address_title').value = addressData.title || '';
                    
                    // Делаем поля только для чтения
                    document.getElementById('address').readOnly = true;
                    document.getElementById('city').readOnly = true;
                    document.getElementById('postal_code').readOnly = true;
                }
            });
        });
        
        // Разблокировка полей при клике на них
        const addressFields = ['address', 'city', 'postal_code'];
        addressFields.forEach(fieldId => {
            const field = document.getElementById(fieldId);
            field.addEventListener('click', function() {
                this.readOnly = false;
                // Снимаем выбор с радиокнопок
                addressRadios.forEach(radio => radio.checked = false);
            });
        });
    });
    </script>
</body>
</html>
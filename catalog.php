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

$database = new Database();
$db = $database->getConnection();

// Получаем пользователя если авторизован
$user = null;
$favorite = null;
if(isset($_SESSION['user_id'])) {
    $user = new User($db);
    $user->id = $_SESSION['user_id'];
    $user->readOne();
    
    $favorite = new Favorite($db);
    $favorite->user_id = $_SESSION['user_id'];
}

// Обработка добавления в избранное
if(isset($_GET['action']) && $_GET['action'] == 'add_favorite' && isset($_GET['id'])) {
    if(!isset($_SESSION['user_id'])) {
        header("Location: profile.php");
        exit;
    }
    
    $favorite->product_id = (int)$_GET['id'];
    
    if($favorite->create()) {
        $_SESSION['catalog_success'] = "Товар добавлен в избранное";
    } else {
        $_SESSION['catalog_error'] = "Товар уже в избранном";
    }
    
    // Простой редирект без query string
    header("Location: catalog.php");
    exit;
}

// Обработка добавления в корзину
if(isset($_POST['action']) && $_POST['action'] == 'add_to_cart' && isset($_POST['product_id'])) {
    // Проверка авторизации
    if(!isset($_SESSION['user_id'])) {
        $_SESSION['catalog_error'] = "Для добавления товаров в корзину необходимо авторизоваться";
        header("Location: profile.php");
        exit;
    }
    
    $product_id = (int)$_POST['product_id'];
    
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
        $stmt = $db->prepare("SELECT name, brand, price, image FROM products WHERE id = ?");
        $stmt->execute([$product_id]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if($product) {
            $_SESSION['cart'][] = [
                'id' => $product_id,
                'name' => $product['name'],
                'brand' => $product['brand'],
                'price' => $product['price'],
                'image' => $product['image'],
                'quantity' => 1
            ];
        }
    }
    
    $_SESSION['catalog_success'] = "Товар добавлен в корзину";
    header("Location: catalog.php" . (!empty($_SERVER['QUERY_STRING']) ? '?' . $_SERVER['QUERY_STRING'] : ''));
    exit;
}

if(isset($_GET['id']) && !isset($_GET['product_id'])) {
    $_SESSION['product_id_for_review'] = (int)$_GET['id'];
}

// Получение сообщений из сессии
if(isset($_SESSION['catalog_success'])) {
    $catalog_success = $_SESSION['catalog_success'];
    unset($_SESSION['catalog_success']);
}

if(isset($_SESSION['catalog_error'])) {
    $catalog_error = $_SESSION['catalog_error'];
    unset($_SESSION['catalog_error']);
}

// Получение товаров из базы данных
try {
    // Базовый запрос
    $sql = "SELECT * FROM products WHERE 1=1";
    $params = [];
    
    // Поиск по названию
    if(isset($_GET['search']) && !empty($_GET['search'])) {
        $sql .= " AND (name LIKE ? OR brand LIKE ?)";
        $search_term = '%' . $_GET['search'] . '%';
        $params[] = $search_term;
        $params[] = $search_term;
    }
    
    // Фильтр по категории
    if(isset($_GET['category']) && !empty($_GET['category'])) {
        $sql .= " AND category = ?";
        $params[] = $_GET['category'];
    }
    
    // Фильтр по брендам
    if(isset($_GET['brands']) && is_array($_GET['brands'])) {
        $placeholders = str_repeat('?,', count($_GET['brands']) - 1) . '?';
        $sql .= " AND brand IN ($placeholders)";
        $params = array_merge($params, $_GET['brands']);
    }
    
    // Фильтр по цене
    $min_price = isset($_GET['min_price']) ? (float)$_GET['min_price'] : 0;
    $max_price = isset($_GET['max_price']) ? (float)$_GET['max_price'] : 10000;
    $sql .= " AND price BETWEEN ? AND ?";
    $params[] = $min_price;
    $params[] = $max_price;
    
    // Фильтр по цвету
    if(isset($_GET['colors']) && is_array($_GET['colors'])) {
        $placeholders = str_repeat('?,', count($_GET['colors']) - 1) . '?';
        $sql .= " AND (
            CASE 
                WHEN `name` LIKE '%роза%' THEN 'розовый'
                WHEN `name` LIKE '%лавандовый%' OR `name` LIKE '%туман%' THEN 'лавандовый'
                WHEN `name` LIKE '%коралловый%' THEN 'коралловый'
                WHEN `name` LIKE '%база%' OR `name` LIKE '%топ%' THEN 'прозрачный'
                ELSE 'другой'
            END
        ) IN ($placeholders)";
        $params = array_merge($params, $_GET['colors']);
    }
    
    // Фильтр по объему
    if(isset($_GET['volumes']) && is_array($_GET['volumes'])) {
        $placeholders = str_repeat('?,', count($_GET['volumes']) - 1) . '?';
        $sql .= " AND volume IN ($placeholders)";
        $params = array_merge($params, $_GET['volumes']);
    }
    
    // Фильтр по наличию
    if(isset($_GET['in_stock']) && $_GET['in_stock'] == '1') {
        $sql .= " AND in_stock = 1";
    }
    
    // Сортировка
    $sort = isset($_GET['sort']) ? $_GET['sort'] : 'popular';
    switch($sort) {
        case 'price_asc':
            $sql .= " ORDER BY price ASC";
            break;
        case 'price_desc':
            $sql .= " ORDER BY price DESC";
            break;
        case 'new':
            $sql .= " ORDER BY created_at DESC";
            break;
        case 'popular':
        default:
            $sql .= " ORDER BY sales_count DESC, created_at DESC";
            break;
    }
    
    // Пагинация
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $per_page = 12;
    $offset = ($page - 1) * $per_page;
    $sql .= " LIMIT $per_page OFFSET $offset";
    
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Получение общего количества для пагинации
    $count_sql = "SELECT COUNT(*) as total FROM products WHERE 1=1";
    $count_params = [];
    
    if(isset($_GET['search']) && !empty($_GET['search'])) {
        $count_sql .= " AND (name LIKE ? OR brand LIKE ?)";
        $search_term = '%' . $_GET['search'] . '%';
        $count_params[] = $search_term;
        $count_params[] = $search_term;
    }
    
    if(isset($_GET['category']) && !empty($_GET['category'])) {
        $count_sql .= " AND category = ?";
        $count_params[] = $_GET['category'];
    }
    
    $count_stmt = $db->prepare($count_sql);
    $count_stmt->execute($count_params);
    $total_products = $count_stmt->fetch(PDO::FETCH_ASSOC)['total'];
    $total_pages = ceil($total_products / $per_page);
    
} catch (PDOException $e) {
    die("Ошибка при загрузке товаров: " . $e->getMessage());
}

// Получение категорий, брендов, цветов и объемов из БД для фильтров
try {
    // Категории
    $categories_stmt = $db->query("SELECT DISTINCT category, category_name FROM products WHERE category IS NOT NULL");
    $categories = $categories_stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Бренды
    $brands_stmt = $db->query("SELECT DISTINCT brand FROM products WHERE brand IS NOT NULL ORDER BY brand");
    $brands = $brands_stmt->fetchAll(PDO::FETCH_COLUMN);
    
    // Цвета
    $colors_stmt = $db->query("SELECT DISTINCT color FROM products WHERE color IS NOT NULL ORDER BY color");
    $colors = $colors_stmt->fetchAll(PDO::FETCH_COLUMN);
    
    // Объемы
    $volumes_stmt = $db->query("SELECT DISTINCT volume FROM products WHERE volume IS NOT NULL AND volume != '' ORDER BY volume");
    $volumes = $volumes_stmt->fetchAll(PDO::FETCH_COLUMN);
    
} catch (PDOException $e) {
    die("Ошибка при загрузке фильтров: " . $e->getMessage());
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
    <title>Каталог товаров | NailShop</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Стили из предыдущего ответа (они остаются без изменений) */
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
            padding: 10px 20px;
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
        
        .btn-small {
            padding: 8px 16px;
            font-size: 0.9rem;
        }
        
        h1, h2, h3, h4 {
            font-family: 'Playfair Display', serif;
            margin-bottom: 1rem;
            font-weight: 600;
        }
        
        /* Header стили */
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
        
        /* Основной контент каталога */
        .catalog-container {
            display: flex;
            margin: 2rem 0;
            gap: 2rem;
        }
        
        /* Фильтры */
        .filters {
            width: 280px;
            flex-shrink: 0;
        }
        
        .filter-section {
            background-color: var(--white);
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }
        
        .filter-title {
            font-weight: 600;
            margin-bottom: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .filter-title span {
            font-size: 0.9rem;
            color: var(--dark-gray);
            cursor: pointer;
        }
        
        .search-box {
            position: relative;
            margin-bottom: 1rem;
        }
        
        .search-box input {
            width: 100%;
            padding: 10px 15px 10px 40px;
            border: 1px solid var(--medium-gray);
            border-radius: 4px;
            font-family: 'Montserrat', sans-serif;
        }
        
        .search-box i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--dark-gray);
        }
        
        .filter-options {
            max-height: 200px;
            overflow-y: auto;
        }
        
        .filter-group {
            margin-bottom: 1rem;
        }
        
        .filter-group label {
            display: flex;
            align-items: center;
            margin-bottom: 0.5rem;
            cursor: pointer;
            font-size: 0.9rem;
        }
        
        .filter-group input {
            margin-right: 0.5rem;
        }
        
        .price-range {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1rem;
        }
        
        .price-range input {
            width: 45%;
            padding: 8px;
            border: 1px solid var(--medium-gray);
            border-radius: 4px;
        }
        
        .color-options {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }
        
        .color-option {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            cursor: pointer;
            border: 2px solid transparent;
        }
        
        .color-option.active {
            border-color: var(--accent-color);
        }
        
        .filter-buttons {
            display: flex;
            gap: 1rem;
        }
        
        .filter-buttons .btn {
            flex: 1;
            text-align: center;
        }
        
        /* Основная часть каталога */
        .catalog-main {
            flex: 1;
        }
        
        .catalog-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }
        
        .sort-options {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .sort-options select {
            padding: 8px 12px;
            border: 1px solid var(--medium-gray);
            border-radius: 4px;
            font-family: 'Montserrat', sans-serif;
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
        
        .product-favorite {
            position: absolute;
            top: 10px;
            right: 10px;
            background: rgba(255, 255, 255, 0.8);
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
        }
        
        .product-favorite:hover {
            background: var(--white);
            transform: scale(1.1);
        }
        
        .product-favorite.active {
            color: var(--accent-color);
        }
        
        .product-image {
            position: relative;
            height: 200px;
            overflow: hidden;
            width: 100%;
        }
        
        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: opacity 0.3s ease;
        }
        
        .product-image .main-image {
            position: relative;
            z-index: 1;
        }
        
        .product-image .hover-image {
            position: absolute;
            top: 0;
            left: 0;
            opacity: 0;
            z-index: 2;
        }
        
        .product-image:hover .main-image {
            opacity: 1; /* Основное изображение остается видимым */
        }
        
        .product-image:hover .hover-image {
            opacity: 1; /* Hover изображение появляется поверх */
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
            justify-content: space-between;
            align-items: center;
        }
        
        .add-to-cart {
            flex: 1;
            margin-right: 0.5rem;
        }
        
        /* Пагинация */
        .pagination {
            display: flex;
            justify-content: center;
            margin: 3rem 0;
        }
        
        .pagination-list {
            display: flex;
            list-style: none;
            gap: 0.5rem;
        }
        
        .pagination-item a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 4px;
            border: 1px solid var(--medium-gray);
            transition: all 0.3s ease;
        }
        
        .pagination-item.active a {
            background-color: var(--accent-color);
            color: var(--white);
            border-color: var(--accent-color);
        }
        
        .pagination-item a:hover {
            background-color: var(--light-gray);
        }
        
        /* Сообщения */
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
        
        /* Footer */
        footer {
            background-color: var(--dark-gray);
            color: var(--white);
            padding: 4rem 0 2rem;
            margin-top: 3rem;
        }
        
        .footer-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }
        
        .footer-column h3 {
            font-size: 1.2rem;
            margin-bottom: 1.5rem;
            position: relative;
            padding-bottom: 0.5rem;
        }
        
        .footer-column h3::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 40px;
            height: 2px;
            background-color: var(--accent-color);
        }
        
        .footer-column ul {
            list-style: none;
        }
        
        .footer-column ul li {
            margin-bottom: 0.8rem;
        }
        
        .social-icons {
            display: flex;
            gap: 1rem;
        }
        
        .social-icons a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            transition: background-color 0.3s ease;
        }
        
        .social-icons a:hover {
            background-color: var(--accent-color);
        }
        
        .footer-bottom {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.9rem;
        }

        /* Модальное окно товара */
        .product-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 10000;
        }

        .modal-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(5px);
        }

        .modal-content {
            position: relative;
            background: white;
            margin: 2rem auto;
            width: 95%;
            max-width: 1200px;
            max-height: 95vh;
            border-radius: 12px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .modal-close {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: white;
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 10;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .modal-close:hover {
            background: var(--light-gray);
            transform: rotate(90deg);
        }

        .product-modal-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            padding: 2rem;
            max-height: calc(95vh - 4rem);
            overflow-y: auto;
        }

        /* Левая часть - изображения */
        .modal-images {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .main-image-container {
            width: 100%;
            height: 400px;
            border-radius: 8px;
            overflow: hidden;
            background: var(--light-gray);
        }

        .modal-main-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .image-thumbnails {
            display: flex;
            gap: 0.5rem;
            overflow-x: auto;
        }

        .thumbnail {
            width: 80px;
            height: 80px;
            border-radius: 6px;
            overflow: hidden;
            cursor: pointer;
            border: 2px solid transparent;
            transition: all 0.3s ease;
            flex-shrink: 0;
        }

        .thumbnail.active {
            border-color: var(--accent-color);
        }

        .thumbnail img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Правая часть - информация */
        .modal-info {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .modal-badges {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .modal-badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 500;
            text-transform: uppercase;
        }

        .badge-new {
            background: #E3F2FD;
            color: #1976D2;
        }

        .badge-sale {
            background: #FFEBEE;
            color: #D32F2F;
        }

        .badge-hit {
            background: #F3E5F5;
            color: #7B1FA2;
        }

        .modal-product-name {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            font-weight: 600;
            margin: 0;
            line-height: 1.2;
        }

        .modal-product-brand {
            font-size: 1.1rem;
            color: var(--dark-gray);
            font-weight: 500;
        }

        .modal-price {
            display: flex;
            align-items: center;
            gap: 1rem;
            font-size: 1.5rem;
            font-weight: 600;
        }

        .current-price {
            color: var(--accent-color);
        }

        .old-price {
            color: var(--dark-gray);
            text-decoration: line-through;
            font-size: 1.2rem;
            font-weight: 400;
        }

        .modal-description,
        .modal-specs,
        .modal-reviews {
            padding-top: 1rem;
            border-top: 1px solid var(--medium-gray);
        }

        .modal-description h3,
        .modal-specs h3,
        .modal-reviews h3 {
            font-size: 1.2rem;
            margin-bottom: 1rem;
            color: var(--text-color);
        }

        .modal-description p {
            line-height: 1.6;
            color: var(--dark-gray);
        }

        .specs-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.8rem;
        }

        .spec-item {
            display: flex;
            justify-content: space-between;
            padding: 0.5rem 0;
            border-bottom: 1px solid var(--light-gray);
        }

        .spec-name {
            color: var(--dark-gray);
        }

        .spec-value {
            font-weight: 500;
        }

        .reviews-list {
            max-height: 200px;
            overflow-y: auto;
            margin-bottom: 1rem;
        }

        .review-item {
            padding: 1rem 0;
            border-bottom: 1px solid var(--light-gray);
        }

        .review-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.5rem;
        }

        .review-author {
            font-weight: 500;
        }

        .review-date {
            color: var(--dark-gray);
            font-size: 0.9rem;
        }

        .review-rating {
            color: #FFC107;
            margin-bottom: 0.5rem;
        }

        .review-text {
            line-height: 1.5;
            color: var(--dark-gray);
        }

        .modal-actions {
            display: flex;
            gap: 1rem;
            padding-top: 1rem;
            border-top: 1px solid var(--medium-gray);
        }

        .modal-cart-form {
            flex: 1;
        }

        .favorite-btn-modal.active {
            background: var(--accent-color);
            color: white;
        }

        .favorite-btn-modal.active i {
            color: white;
        }

        @media (max-width: 480px) {
            .modal-content {
                margin: 1rem auto;
                width: 98%;
            }
            
            .main-image-container {
                height: 250px;
            }
            
            .thumbnail {
                width: 60px;
                height: 60px;
            }
        }

        /* Адаптивность */
        @media (max-width: 1024px) {
            .catalog-container {
                flex-direction: column;
            }
            
            .filters {
                width: 100%;
            }
            
            .filter-sections {
                display: grid;
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
                gap: 1rem;
            }
            
            .filter-section {
                margin-bottom: 0;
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
            
            .catalog-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }
            
            .products-grid {
                grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
            }

            .product-modal-container {
                grid-template-columns: 1fr;
                gap: 1.5rem;
                padding: 1rem;
            }
            
            .main-image-container {
                height: 300px;
            }
            
            .modal-product-name {
                font-size: 1.5rem;
            }
            
            .modal-actions {
                flex-direction: column;
            }
            
            .specs-grid {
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
                <a href="favorites.php"><i class="far fa-heart"></i></a>
                <a href="cart.php"><i class="fas fa-shopping-cart"></i></a>
                <a href="profile.php"><i class="far fa-user"></i></a>
            </div>
        </div>
    </header>

    <!-- Хлебные крошки -->
    <section class="breadcrumbs">
        <div class="container">
            <ul>
                <li><a href="index.php">Главная</a></li>
                <li>Каталог товаров</li>
            </ul>
        </div>
    </section>

    <!-- Основной контент каталога -->
    <div class="container catalog-container">
        <!-- Фильтры -->
        <aside class="filters">
            <form method="GET" id="filter-form">
                <div class="filter-sections">
                    <div class="filter-section">
                        <div class="search-box">
                            <i class="fas fa-search"></i>
                            <input type="text" name="search" placeholder="Поиск по названию..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                        </div>
                    </div>
                    
                    <div class="filter-section">
                        <div class="filter-title">
                            <h3>Категории</h3>
                            <span class="reset-category">Сбросить</span>
                        </div>
                        <div class="filter-options">
                            <?php foreach($categories as $category): ?>
                            <div class="filter-group">
                                <label>
                                    <input type="radio" name="category" value="<?php echo $category['category']; ?>" 
                                           <?php echo (isset($_GET['category']) && $_GET['category'] == $category['category']) ? 'checked' : ''; ?>>
                                    <?php echo htmlspecialchars($category['category_name']); ?>
                                </label>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                    <div class="filter-section">
                        <div class="filter-title">
                            <h3>Бренды</h3>
                            <span class="reset-brands">Сбросить</span>
                        </div>
                        <div class="filter-options">
                            <?php foreach($brands as $brand): ?>
                            <div class="filter-group">
                                <label>
                                    <input type="checkbox" name="brands[]" value="<?php echo htmlspecialchars($brand); ?>"
                                           <?php echo (isset($_GET['brands']) && in_array($brand, $_GET['brands'])) ? 'checked' : ''; ?>>
                                    <?php echo htmlspecialchars($brand); ?>
                                </label>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                    <div class="filter-section">
                        <div class="filter-title">
                            <h3>Цена</h3>
                        </div>
                        <div class="price-range">
                            <input type="number" name="min_price" placeholder="0" min="0" 
                                   value="<?php echo isset($_GET['min_price']) ? htmlspecialchars($_GET['min_price']) : '0'; ?>">
                            <input type="number" name="max_price" placeholder="10000" min="0" 
                                   value="<?php echo isset($_GET['max_price']) ? htmlspecialchars($_GET['max_price']) : '10000'; ?>">
                        </div>
                        <input type="range" min="0" max="10000" value="<?php echo isset($_GET['max_price']) ? $_GET['max_price'] : '5000'; ?>" class="slider" style="width: 100%;">
                    </div>
                    
                    <div class="filter-section">
                        <div class="filter-title">
                            <h3>Цвет</h3>
                        </div>
                        <div class="filter-options">
                            <?php foreach($colors as $color): ?>
                            <div class="filter-group">
                                <label>
                                    <input type="checkbox" name="colors[]" value="<?php echo htmlspecialchars($color); ?>"
                                           <?php echo (isset($_GET['colors']) && in_array($color, $_GET['colors'])) ? 'checked' : ''; ?>>
                                    <?php echo htmlspecialchars($color); ?>
                                </label>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                    <div class="filter-section">
                        <div class="filter-title">
                            <h3>Объем</h3>
                        </div>
                        <div class="filter-options">
                            <?php foreach($volumes as $volume): ?>
                            <div class="filter-group">
                                <label>
                                    <input type="checkbox" name="volumes[]" value="<?php echo htmlspecialchars($volume); ?>"
                                           <?php echo (isset($_GET['volumes']) && in_array($volume, $_GET['volumes'])) ? 'checked' : ''; ?>>
                                    <?php echo htmlspecialchars($volume); ?>
                                </label>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                    <div class="filter-section">
                        <div class="filter-group">
                            <label>
                                <input type="checkbox" name="in_stock" value="1" 
                                       <?php echo (isset($_GET['in_stock']) && $_GET['in_stock'] == '1') ? 'checked' : ''; ?>>
                                В наличии
                            </label>
                        </div>
                    </div>
                    
                    <div class="filter-section">
                        <div class="filter-buttons">
                            <button type="submit" class="btn">Применить</button>
                            <button type="button" class="btn btn-outline" id="reset-filters">Сбросить</button>
                        </div>
                    </div>
                </div>
            </form>
        </aside>
        
        <!-- Основная часть каталога -->
        <main class="catalog-main">
            <div class="catalog-header">
                <h1>Каталог товаров</h1>
                <div class="catalog-controls">
                    <div class="sort-options">
                        <span>Сортировка:</span>
                        <select name="sort" onchange="this.form.submit()" form="filter-form">
                            <option value="popular" <?php echo (isset($_GET['sort']) && $_GET['sort'] == 'popular') ? 'selected' : ''; ?>>По популярности</option>
                            <option value="price_asc" <?php echo (isset($_GET['sort']) && $_GET['sort'] == 'price_asc') ? 'selected' : ''; ?>>По цене (возрастание)</option>
                            <option value="price_desc" <?php echo (isset($_GET['sort']) && $_GET['sort'] == 'price_desc') ? 'selected' : ''; ?>>По цене (убывание)</option>
                            <option value="new" <?php echo (isset($_GET['sort']) && $_GET['sort'] == 'new') ? 'selected' : ''; ?>>По новизне</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <?php if(isset($catalog_success)): ?>
                <div class="success-message"><?php echo $catalog_success; ?></div>
            <?php endif; ?>
            
            <?php if(isset($catalog_error)): ?>
                <div class="error-message"><?php echo $catalog_error; ?></div>
            <?php endif; ?>
            
            <div class="products-grid">
                <?php if(empty($products)): ?>
                    <div style="grid-column: 1 / -1; text-align: center; padding: 3rem; color: var(--dark-gray);">
                        <i class="fas fa-search" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                        <h3>Товары не найдены</h3>
                        <p>Попробуйте изменить параметры фильтрации</p>
                    </div>
                <?php else: ?>
                    <?php foreach($products as $product): ?>
                    <div class="product-card" data-product-id="<?php echo $product['id']; ?>">
                        <div class="product-badges">
                            <?php if($product['badge'] == 'new'): ?>
                                <span class="badge badge-new">Новинка</span>
                            <?php elseif($product['badge'] == 'sale'): ?>
                                <span class="badge badge-sale">Акция</span>
                            <?php elseif($product['badge'] == 'hit'): ?>
                                <span class="badge badge-hit">Хит</span>
                            <?php endif; ?>
                        </div>
                        
                        <?php if($user): ?>
                            <button class="product-favorite <?php echo ($favorite && $favorite->isFavorite($product['id'])) ? 'active' : ''; ?>" 
                                    onclick="toggleFavorite(<?php echo $product['id']; ?>)">
                                <i class="<?php echo ($favorite && $favorite->isFavorite($product['id'])) ? 'fas' : 'far'; ?> fa-heart"></i>
                            </button>
                        <?php else: ?>
                            <button class="product-favorite" onclick="location.href='profile.php'">
                                <i class="far fa-heart"></i>
                            </button>
                        <?php endif; ?>
                        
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
                                <?php if(isset($_SESSION['user_id'])): ?>
                                    <form method="POST" class="add-to-cart-form">
                                        <input type="hidden" name="action" value="add_to_cart">
                                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                        <button type="submit" class="btn add-to-cart-btn">
                                            <i class="fas fa-shopping-cart"></i> В корзину
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <a href="profile.php" class="btn add-to-cart-btn" onclick="showLoginAlert()">
                                        <i class="fas fa-shopping-cart"></i> В корзину
                                    </a>
                                <?php endif; ?>
                                
                                <?php if(isset($_SESSION['user_id'])): ?>
                                    <a href="?action=add_favorite&id=<?php echo $product['id']; ?>" class="favorite-btn">
                                        <i class="far fa-heart"></i>
                                    </a>
                                <?php else: ?>
                                    <a href="profile.php" class="favorite-btn" onclick="showLoginAlert()">
                                        <i class="far fa-heart"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            
            <!-- Пагинация -->
            <?php if($total_pages > 1): ?>
            <div class="pagination">
                <ul class="pagination-list">
                    <?php if($page > 1): ?>
                        <li class="pagination-item">
                            <a href="<?php echo modify_url(['page' => $page - 1]); ?>">❮</a>
                        </li>
                    <?php endif; ?>
                    
                    <?php for($i = 1; $i <= $total_pages; $i++): ?>
                        <li class="pagination-item <?php echo $i == $page ? 'active' : ''; ?>">
                            <a href="<?php echo modify_url(['page' => $i]); ?>"><?php echo $i; ?></a>
                        </li>
                    <?php endfor; ?>
                    
                    <?php if($page < $total_pages): ?>
                        <li class="pagination-item">
                            <a href="<?php echo modify_url(['page' => $page + 1]); ?>">❯</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
            <?php endif; ?>
        </main>
    </div>

    <!-- Модальное окно деталей товара -->
    <div id="product-modal" class="product-modal">
        <div class="modal-overlay"></div>
        <div class="modal-content">
            <button class="modal-close" id="modal-close">
                <i class="fas fa-times"></i>
            </button>
            
            <div class="product-modal-container">
                <!-- Левая часть - изображения -->
                <div class="modal-images">
                    <div class="main-image-container">
                        <img id="modal-main-image" src="" alt="" class="modal-main-image">
                    </div>
                    <div class="image-thumbnails" id="image-thumbnails">
                        <!-- Миниатюры будут добавляться через JS -->
                    </div>
                </div>
                
                <!-- Правая часть - информация -->
                <div class="modal-info">
                    <div class="modal-badges" id="modal-badges">
                        <!-- Бейджи будут добавляться через JS -->
                    </div>
                    
                    <h2 id="modal-product-name" class="modal-product-name"></h2>
                    <div id="modal-product-brand" class="modal-product-brand"></div>
                    
                    <div class="modal-price" id="modal-price">
                        <!-- Цена будет добавляться через JS -->
                    </div>
                    
                    <div class="modal-description">
                        <h3>Описание</h3>
                        <p id="modal-description-text">Описание товара появится здесь...</p>
                    </div>
                    
                    <div class="modal-specs">
                        <h3>Характеристики</h3>
                        <div class="specs-grid" id="modal-specs">
                            <!-- Характеристики будут добавляться через JS -->
                        </div>
                    </div>
                    
                    <div class="modal-reviews">
                        <h3>Отзывы <span class="reviews-count" id="reviews-count">(0)</span></h3>
                        <div class="reviews-list" id="reviews-list">
                            <!-- Отзывы загружаются через JS -->
                        </div>
                        <?php if(isset($_SESSION['user_id'])): ?>
                            <a href="review.php?product_id=<?php echo $_GET['id'] ?? ''; ?>" class="btn btn-outline" id="add-review-btn">
                                Написать отзыв
                            </a>
                        <?php else: ?>
                            <p>Авторизуйтесь, чтобы оставить отзыв</p>
                        <?php endif; ?>
                    </div>
                    
                    <div class="modal-actions">
                        <form method="POST" class="add-to-cart-form modal-cart-form">
                            <input type="hidden" name="action" value="add_to_cart">
                            <input type="hidden" id="modal-product-id" name="product_id" value="">
                            <button type="submit" class="btn btn-large">
                                <i class="fas fa-shopping-cart"></i> Добавить в корзину
                            </button>
                        </form>
                        
                        <button class="btn-outline favorite-btn-modal" id="favorite-btn-modal">
                            <i class="far fa-heart"></i> В избранное
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-container">
                <div class="footer-column">
                    <h3>О NailShop</h3>
                    <p>Мы предоставляем профессиональные материалы для маникюра высочайшего качества с 2018 года.</p>
                </div>
                <div class="footer-column">
                    <h3>Полезные ссылки</h3>
                    <ul>
                        <li><a href="catalog.php">Каталог</a></li>
                        <li><a href="#">Акции</a></li>
                        <li><a href="#">Доставка и оплата</a></li>
                        <li><a href="#">Гарантия</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Контакты</h3>
                    <ul>
                        <li>📍 г. Москва, ул. Примерная, д. 10</li>
                        <li>📞 +7 (495) 123-45-67</li>
                        <li>✉️ info@nailshop.ru</li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Социальные сети</h3>
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-tiktok"></i></a>
                        <a href="#"><i class="fab fa-vk"></i></a>
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 NailShop. Все права защищены. <a href="#">Политика конфиденциальности</a></p>
            </div>
        </div>
    </footer>

    <?php
    // Функция для модификации URL с параметрами
    function modify_url($modifications = []) {
        $params = $_GET;
        foreach($modifications as $key => $value) {
            $params[$key] = $value;
        }
        return 'catalog.php?' . http_build_query($params);
    }
    ?>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Сброс фильтров
        const resetFiltersBtn = document.getElementById('reset-filters');
        if (resetFiltersBtn) {
            resetFiltersBtn.addEventListener('click', function() {
                window.location.href = 'catalog.php';
            });
        }
        
        // Сброс категорий
        const resetCategoryBtn = document.querySelector('.reset-category');
        if (resetCategoryBtn) {
            resetCategoryBtn.addEventListener('click', function() {
                document.querySelectorAll('input[name="category"]').forEach(radio => {
                    radio.checked = false;
                });
                const filterForm = document.getElementById('filter-form');
                if (filterForm) filterForm.submit();
            });
        }
        
        // Сброс брендов
        const resetBrandsBtn = document.querySelector('.reset-brands');
        if (resetBrandsBtn) {
            resetBrandsBtn.addEventListener('click', function() {
                document.querySelectorAll('input[name="brands[]"]').forEach(checkbox => {
                    checkbox.checked = false;
                });
                const filterForm = document.getElementById('filter-form');
                if (filterForm) filterForm.submit();
            });
        }
        
        // Обработка добавления в корзину
        document.querySelectorAll('.add-to-cart-form').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const button = this.querySelector('.add-to-cart-btn, .add-to-cart');
                if (!button) return;
                
                const originalText = button.innerHTML;
                const originalBgColor = button.style.backgroundColor;
                
                button.innerHTML = '<i class="fas fa-check"></i> Добавлено!';
                button.style.backgroundColor = '#06D6A0';
                button.disabled = true;
                
                // Отправляем форму через короткую задержку для UX
                setTimeout(() => {
                    this.submit();
                }, 500);
                
                // Восстанавливаем кнопку через 2 секунды (на случай ошибки)
                setTimeout(() => {
                    button.innerHTML = originalText;
                    button.style.backgroundColor = originalBgColor;
                    button.disabled = false;
                }, 2000);
                
                ym(104468038, 'reachGoal', 'add_to_cart');
            });
        });
        
        // Обновление ползунка цены
        const priceSlider = document.querySelector('input[type="range"]');
        const maxPriceInput = document.querySelector('input[name="max_price"]');
        
        if(priceSlider && maxPriceInput) {
            priceSlider.addEventListener('input', function() {
                maxPriceInput.value = this.value;
            });
            
            maxPriceInput.addEventListener('change', function() {
                priceSlider.value = this.value;
            });
            
            maxPriceInput.addEventListener('input', function() {
                priceSlider.value = this.value;
            });
        }

        // ЕДИНАЯ функция показа модального окна авторизации
        function showLoginModal() {
            // Проверяем, нет ли уже открытого модального окна
            if (document.querySelector('.login-modal-overlay')) {
                return;
            }
            
            const modal = document.createElement('div');
            modal.className = 'login-modal-overlay';
            modal.style.cssText = `
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0,0,0,0.5);
                display: flex;
                align-items: center;
                justify-content: center;
                z-index: 10000;
            `;
            
            modal.innerHTML = `
                <div style="background: white; padding: 2rem; border-radius: 8px; text-align: center; max-width: 400px; width: 90%; margin: 1rem;">
                    <h3 style="margin-bottom: 1rem; color: var(--text-color);">Требуется авторизация</h3>
                    <p style="margin-bottom: 1.5rem; color: var(--dark-gray);">Для добавления товаров в корзину или избранное необходимо войти в систему</p>
                    <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                        <a href="profile.php" class="btn" style="background: var(--accent-color); color: white; text-decoration: none; padding: 10px 20px; border-radius: 4px;">Войти</a>
                        <button class="btn btn-outline" style="padding: 10px 20px; border: 1px solid var(--accent-color); color: var(--accent-color); background: transparent; border-radius: 4px; cursor: pointer;">Отмена</button>
                    </div>
                </div>
            `;
            
            document.body.appendChild(modal);
            
            // Обработчик закрытия модального окна
            const closeBtn = modal.querySelector('.btn-outline');
            closeBtn.addEventListener('click', function() {
                document.body.removeChild(modal);
            });
            
            // Закрытие по клику на overlay
            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    document.body.removeChild(modal);
                }
            });
            
            // Закрытие по ESC
            const closeHandler = function(e) {
                if (e.key === 'Escape') {
                    document.body.removeChild(modal);
                    document.removeEventListener('keydown', closeHandler);
                }
            };
            document.addEventListener('keydown', closeHandler);
        }

        // Удаляем все onclick атрибуты и ставим единый обработчик
        const authLinks = document.querySelectorAll('a[href="profile.php"]');
        authLinks.forEach(link => {
            // Удаляем старый onclick
            if (link.getAttribute('onclick') && link.getAttribute('onclick').includes('showLoginAlert')) {
                link.removeAttribute('onclick');
            }
            
            // Добавляем новый обработчик
            link.addEventListener('click', function(e) {
                // Проверяем, это ссылка из каталога (корзина/избранное) или обычная ссылка входа
                const isCatalogAction = this.closest('.product-actions') || 
                                    this.textContent.includes('корзину') || 
                                    this.textContent.includes('избранное');
                
                if (isCatalogAction) {
                    e.preventDefault();
                    showLoginModal();
                }
                // Для обычных ссылок "Войти" - разрешаем переход
            });
        });

        // Функция открытия модального окна товара
        function openProductModal(productData) {
            const modal = document.getElementById('product-modal');
            if (!modal) return;
            
            // Заполняем данные товара
            document.getElementById('modal-product-name').textContent = productData.name;
            document.getElementById('modal-product-brand').textContent = productData.brand;
            document.getElementById('modal-product-id').value = productData.id;
            
            // Устанавливаем product_id в data-атрибут для отзывов
            const reviewsSection = document.getElementById('modal-reviews-section');
            if (reviewsSection) {
                reviewsSection.setAttribute('data-product-id', productData.id);
            }
            
            // Устанавливаем основное изображение
            const mainImage = document.getElementById('modal-main-image');
            mainImage.src = productData.image;
            mainImage.alt = productData.name;
            
            // Обработка цены
            const priceContainer = document.getElementById('modal-price');
            if (productData.old_price > 0) {
                priceContainer.innerHTML = `
                    <span class="current-price">${numberFormat(productData.price)} ₽</span>
                    <span class="old-price">${numberFormat(productData.old_price)} ₽</span>
                `;
            } else {
                priceContainer.innerHTML = `<span class="current-price">${numberFormat(productData.price)} ₽</span>`;
            }
            
            // Бейджи
            const badgesContainer = document.getElementById('modal-badges');
            badgesContainer.innerHTML = '';
            if (productData.badge && productData.badge !== 'none') {
                const badgeText = {
                    'new': 'Новинка',
                    'sale': 'Акция', 
                    'hit': 'Хит'
                }[productData.badge];
                
                const badgeClass = `badge-${productData.badge}`;
                badgesContainer.innerHTML = `<span class="modal-badge ${badgeClass}">${badgeText}</span>`;
            }
            
            // Описание (если есть в данных)
            const descriptionText = document.getElementById('modal-description-text');
            descriptionText.textContent = productData.description || 'Описание товара пока отсутствует.';
            
            // Характеристики
            const specsContainer = document.getElementById('modal-specs');
            specsContainer.innerHTML = `
                <div class="spec-item">
                    <span class="spec-name">Бренд:</span>
                    <span class="spec-value">${productData.brand}</span>
                </div>
                <div class="spec-item">
                    <span class="spec-name">Категория:</span>
                    <span class="spec-value">${productData.category_name || 'Гель-лак'}</span>
                </div>
                <div class="spec-item">
                    <span class="spec-name">Объем:</span>
                    <span class="spec-value">${productData.volume || '15 мл'}</span>
                </div>
                <div class="spec-item">
                    <span class="spec-name">Цвет:</span>
                    <span class="spec-value">${getColorFromName(productData.name)}</span>
                </div>
            `;
            
            // Миниатюры изображений
            const thumbnailsContainer = document.getElementById('image-thumbnails');
            thumbnailsContainer.innerHTML = '';
            
            // Основное изображение как первая миниатюра
            addThumbnail(productData.image, productData.name, true);
            
            // Дополнительные изображения (если есть)
            if (productData.hover_image) {
                addThumbnail(productData.hover_image, productData.name + ' - пример', false);
            }
            
            // Загружаем отзывы
            loadReviews(productData.id);
            
            // Кнопка избранного
            setupFavoriteButton(productData.id);
            
            // Показываем модальное окно
            modal.style.display = 'block';
            document.body.style.overflow = 'hidden';
        }

        // Вспомогательные функции
        function numberFormat(number) {
            return number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, " ");
        }

        function getColorFromName(name) {
            if (name.includes('роза')) return 'Розовый';
            if (name.includes('лавандовый') || name.includes('туман')) return 'Лавандовый';
            if (name.includes('коралловый')) return 'Коралловый';
            if (name.includes('база') || name.includes('топ')) return 'Прозрачный';
            return 'Разноцветный';
        }

        function addThumbnail(src, alt, isActive = false) {
            const thumbnailsContainer = document.getElementById('image-thumbnails');
            if (!thumbnailsContainer) return;
            
            const thumbnail = document.createElement('div');
            thumbnail.className = `thumbnail ${isActive ? 'active' : ''}`;
            thumbnail.innerHTML = `<img src="${src}" alt="${alt}">`;
            
            thumbnail.addEventListener('click', function() {
                // Убираем активный класс у всех миниатюр
                document.querySelectorAll('.thumbnail').forEach(thumb => {
                    thumb.classList.remove('active');
                });
                
                // Добавляем активный класс текущей миниатюре
                this.classList.add('active');
                
                // Меняем основное изображение
                const mainImage = document.getElementById('modal-main-image');
                if (mainImage) {
                    mainImage.src = src;
                }
            });
            
            thumbnailsContainer.appendChild(thumbnail);
        }

        // Функция загрузки отзывов
        function loadReviews(productId) {
            console.log('Loading reviews for product:', productId);
            
            const reviewsList = document.getElementById('reviews-list');
            const reviewsCount = document.getElementById('reviews-count');
            
            if (!reviewsList || !reviewsCount) {
                console.log('Reviews elements not found');
                return;
            }
            
            // Показываем загрузку
            reviewsList.innerHTML = '<p>Загрузка отзывов...</p>';
            
            // AJAX запрос для получения отзывов
            fetch(`get_reviews.php?product_id=${productId}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('Received reviews data:', data);
                    
                    if (data.success && data.reviews) {
                        if (data.reviews.length > 0) {
                            // Фильтруем отзывы - показываем все, независимо от статуса
                            const displayReviews = data.reviews; // Можно добавить фильтрацию если нужно
                            
                            reviewsList.innerHTML = displayReviews.map(review => `
                                <div class="review-item ${review.status === 'pending' ? 'review-pending' : ''}">
                                    <div class="review-header">
                                        <span class="review-author">${review.user_name || 'Аноним'}</span>
                                        <span class="review-date">${formatDate(review.created_at)}</span>
                                        ${review.status === 'pending' ? '<span class="review-status">(на модерации)</span>' : ''}
                                    </div>
                                    <div class="review-rating">${'★'.repeat(review.rating)}${'☆'.repeat(5 - review.rating)}</div>
                                    <div class="review-text">${review.comment}</div>
                                </div>
                            `).join('');
                            
                            reviewsCount.textContent = `(${displayReviews.length})`;
                        } else {
                            reviewsList.innerHTML = '<p>Пока нет отзывов об этом товаре</p>';
                            reviewsCount.textContent = '(0)';
                        }
                    } else {
                        reviewsList.innerHTML = '<p>Ошибка при загрузке отзывов</p>';
                        console.error('API error:', data);
                    }
                })
                .catch(error => {
                    console.error('Error loading reviews:', error);
                    reviewsList.innerHTML = '<p>Ошибка при загрузке отзывов</p>';
                });
        }

        // Функция форматирования даты
        function formatDate(dateString) {
            if (!dateString) return '';
            try {
                const date = new Date(dateString);
                return date.toLocaleDateString('ru-RU');
            } catch (e) {
                return dateString;
            }
        }

        function setupFavoriteButton(productId) {
            const favoriteBtn = document.getElementById('favorite-btn-modal');
            if (!favoriteBtn) return;
            
            const isFavorite = false; // Здесь должна быть проверка из БД
            
            if (isFavorite) {
                favoriteBtn.classList.add('active');
                favoriteBtn.innerHTML = '<i class="fas fa-heart"></i> В избранном';
            } else {
                favoriteBtn.classList.remove('active');
                favoriteBtn.innerHTML = '<i class="far fa-heart"></i> В избранное';
            }
            
            favoriteBtn.onclick = function() {
                if (!<?php echo isset($_SESSION['user_id']) ? 'true' : 'false'; ?>) {
                    showLoginModal();
                    return;
                }
                
                // Здесь код добавления/удаления из избранного
                window.location.href = 'catalog.php?action=add_favorite&id=' + productId;
            };
        }

        // Закрытие модального окна товара
        function closeProductModal() {
            const modal = document.getElementById('product-modal');
            if (modal) {
                modal.style.display = 'none';
                document.body.style.overflow = 'auto';
            }
        }

        // Обработчик кнопки "Написать отзыв" в модальном окне
        function setupReviewButton() {
            const addReviewBtn = document.getElementById('add-review-btn');
            if (addReviewBtn) {
                // Удаляем старые обработчики
                addReviewBtn.replaceWith(addReviewBtn.cloneNode(true));
                
                // Получаем обновленную кнопку
                const newAddReviewBtn = document.getElementById('add-review-btn');
                
                newAddReviewBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    console.log('Кнопка "Написать отзыв" нажата');
                    
                    // Пробуем разные способы получить ID товара
                    let productId = null;
                    
                    // Способ 1: из скрытого поля в модальном окне
                    const productIdInput = document.getElementById('modal-product-id');
                    if (productIdInput && productIdInput.value) {
                        productId = productIdInput.value;
                    }
                    
                    // Способ 2: из data-атрибута секции отзывов
                    if (!productId) {
                        const reviewsSection = document.getElementById('modal-reviews-section');
                        if (reviewsSection) {
                            productId = reviewsSection.getAttribute('data-product-id');
                        }
                    }
                    
                    // Способ 3: из формы добавления в корзину
                    if (!productId) {
                        const addToCartForm = document.querySelector('.add-to-cart-form');
                        const formProductId = addToCartForm ? addToCartForm.querySelector('input[name="product_id"]') : null;
                        if (formProductId) {
                            productId = formProductId.value;
                        }
                    }
                    
                    console.log('Found Product ID:', productId);
                    
                    if (productId && productId !== '') {
                        window.location.href = 'review.php?product_id=' + productId;
                    } else {
                        alert('Ошибка: ID товара не найден');
                    }
                });
            }
        }

        // Инициализация обработчиков для модального окна товара
        function initProductModal() {
            const modalOverlay = document.querySelector('.modal-overlay');
            const modalClose = document.getElementById('modal-close');
            
            if (modalOverlay) {
                modalOverlay.addEventListener('click', closeProductModal);
            }
            
            if (modalClose) {
                modalClose.addEventListener('click', closeProductModal);
            }
            
            // Закрытие по ESC
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    closeProductModal();
                }
            });
            
            // Клик по карточке товара
            document.querySelectorAll('.product-card').forEach(card => {
                card.addEventListener('click', function(e) {
                    // Игнорируем клики по кнопкам внутри карточки
                    if (e.target.closest('button') || e.target.closest('a') || e.target.closest('form')) {
                        return;
                    }
                    
                    // Получаем данные из data-атрибутов или из элементов карточки
                    const productId = this.getAttribute('data-product-id') || 
                                    this.querySelector('input[name="product_id"]')?.value;
                    
                    if (productId) {
                        // Находим элементы с данными товара
                        const nameElement = this.querySelector('.product-name');
                        const brandElement = this.querySelector('.product-brand');
                        const priceElement = this.querySelector('.current-price');
                        const oldPriceElement = this.querySelector('.old-price');
                        const imageElement = this.querySelector('.product-image img');
                        const badgeElement = this.querySelector('.badge-new, .badge-sale, .badge-hit');
                        
                        if (nameElement && brandElement && priceElement && imageElement) {
                            const productData = {
                                id: productId,
                                name: nameElement.textContent,
                                brand: brandElement.textContent,
                                price: parseInt(priceElement.textContent.replace(/\s/g, '').replace('₽', '')),
                                old_price: oldPriceElement ? parseInt(oldPriceElement.textContent.replace(/\s/g, '').replace('₽', '')) : 0,
                                image: imageElement.src,
                                badge: badgeElement ? badgeElement.classList[1]?.replace('badge-', '') : 'none',
                                description: 'Подробное описание товара...',
                                volume: '15 мл',
                                category_name: 'Гель-лак'
                            };
                            
                            openProductModal(productData);
                            // Настраиваем кнопку отзыва после открытия модального окна
                            setTimeout(setupReviewButton, 100);
                        }
                    }
                });
            });
        }

        // Инициализируем модальное окно товара
        initProductModal();
    });

    // Глобальная функция для добавления в избранное (если используется в onclick)
    function toggleFavorite(productId) {
        if (!<?php echo isset($_SESSION['user_id']) ? 'true' : 'false'; ?>) {
            showLoginModal();
            return false;
        }
        
        window.location.href = 'catalog.php?action=add_favorite&id=' + productId;
        return false;
    }

    // Глобальная функция показа модального окна авторизации
    function showLoginModal() {
        // Проверяем, нет ли уже открытого модального окна
        if (document.querySelector('.login-modal-overlay')) {
            return;
        }
        
        const modal = document.createElement('div');
        modal.className = 'login-modal-overlay';
        modal.style.cssText = `
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10000;
        `;
        
        modal.innerHTML = `
            <div style="background: white; padding: 2rem; border-radius: 8px; text-align: center; max-width: 400px; width: 90%; margin: 1rem;">
                <h3 style="margin-bottom: 1rem; color: var(--text-color);">Требуется авторизация</h3>
                <p style="margin-bottom: 1.5rem; color: var(--dark-gray);">Для добавления товаров в корзину или избранное необходимо войти в систему</p>
                <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                    <a href="profile.php" class="btn" style="background: var(--accent-color); color: white; text-decoration: none; padding: 10px 20px; border-radius: 4px;">Войти</a>
                    <button class="btn btn-outline" style="padding: 10px 20px; border: 1px solid var(--accent-color); color: var(--accent-color); background: transparent; border-radius: 4px; cursor: pointer;">Отмена</button>
                </div>
            </div>
        `;
        
        document.body.appendChild(modal);
        
        // Обработчик закрытия модального окна
        const closeBtn = modal.querySelector('.btn-outline');
        closeBtn.addEventListener('click', function() {
            document.body.removeChild(modal);
        });
        
        // Закрытие по клику на overlay
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                document.body.removeChild(modal);
            }
        });
        
        // Закрытие по ESC
        const closeHandler = function(e) {
            if (e.key === 'Escape') {
                document.body.removeChild(modal);
                document.removeEventListener('keydown', closeHandler);
            }
        };
        document.addEventListener('keydown', closeHandler);
    }

    </script>
</body>
</html>
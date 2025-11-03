<?php
session_start();
require_once 'config/database.php';
require_once 'models/User.php';
require_once 'models/Address.php';
require_once 'models/Session.php'; // Добавляем подключение класса Session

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

$address = new Address($db);
$address->user_id = $_SESSION['user_id'];
$addresses = $address->readByUser();

// Обработка обновления профиля
if($_POST['action'] == 'update_profile') {
    $user->first_name = $_POST['first_name'];
    $user->last_name = $_POST['last_name'];
    $user->email = $_POST['email'];
    $user->phone = $_POST['phone'];
    $user->birthdate = $_POST['birthdate'];
    $user->newsletter = isset($_POST['newsletter']) ? 1 : 0;
    
    if($user->update()) {
        $_SESSION['user_name'] = $user->first_name . ' ' . $user->last_name;
        $profile_success = "Данные успешно обновлены";
    } else {
        $profile_error = "Ошибка при обновлении данных";
    }
}

// Обработка смены пароля
if($_POST['action'] == 'change_password') {
    if($_POST['new_password'] !== $_POST['confirm_password']) {
        $password_error = "Новые пароли не совпадают";
    } elseif(strlen($_POST['new_password']) < 6) {
        $password_error = "Пароль должен содержать минимум 6 символов";
    } elseif($user->changePassword($_POST['current_password'], $_POST['new_password'])) {
        $password_success = "Пароль успешно изменен";
    } else {
        $password_error = "Неверный текущий пароль";
    }
}

// Обработка добавления адреса
if($_POST['action'] == 'add_address') {
    $address = new Address($db);
    $address->user_id = $_SESSION['user_id'];
    $address->title = $_POST['title'];
    $address->address = $_POST['address'];
    $address->is_default = isset($_POST['is_default']) ? 1 : 0;
    
    if($address->create()) {
        $address_success = "Адрес успешно добавлен";
    } else {
        $address_error = "Ошибка при добавлении адреса";
    }
    header("Location: lk.php");
    exit;
}

// Обработка удаления адреса
if($_GET['action'] == 'delete_address' && isset($_GET['id'])) {
    $address = new Address($db);
    $address->id = $_GET['id'];
    $address->user_id = $_SESSION['user_id'];
    
    if($address->delete()) {
        $address_success = "Адрес успешно удален";
    } else {
        $address_error = "Ошибка при удалении адреса";
    }
    header("Location: lk.php");
    exit;
}

// Обработка установки адреса по умолчанию
if($_GET['action'] == 'set_default_address' && isset($_GET['id'])) {
    $address = new Address($db);
    $address->id = $_GET['id'];
    $address->user_id = $_SESSION['user_id'];
    
    if($address->setDefault()) {
        $address_success = "Адрес установлен как основной";
    } else {
        $address_error = "Ошибка при установке адреса";
    }
    header("Location: lk.php");
    exit;
}

// Обработка выхода
if($_GET['action'] == 'logout') {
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

// Перезагружаем список адресов после операций
$address = new Address($db);
$address->user_id = $_SESSION['user_id'];
$addresses = $address->readByUser();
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
    <title>Личный кабинет | NailShop</title>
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
        
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group.full-width {
            grid-column: 1 / -1;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            font-size: 0.9rem;
        }
        
        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid var(--medium-gray);
            border-radius: 4px;
            font-family: 'Montserrat', sans-serif;
            transition: border-color 0.3s ease;
        }
        
        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: var(--accent-color);
        }
        
        .checkbox-group {
            display: flex;
            align-items: center;
        }
        
        .checkbox-group input {
            margin-right: 0.5rem;
            width: auto;
        }
        
        .address-list {
            display: grid;
            gap: 1.5rem;
        }
        
        .address-card {
            border: 1px solid var(--medium-gray);
            border-radius: 8px;
            padding: 1.5rem;
            position: relative;
        }
        
        .address-card.default {
            border-color: var(--accent-color);
            background-color: var(--soft-pink);
        }
        
        .address-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
        }
        
        .address-title {
            font-weight: 500;
        }
        
        .address-badge {
            background-color: var(--accent-color);
            color: var(--white);
            padding: 0.3rem 0.8rem;
            border-radius: 4px;
            font-size: 0.8rem;
        }
        
        .address-actions {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }
        
        .address-actions button {
            background: none;
            border: none;
            color: var(--accent-color);
            cursor: pointer;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
        }
        
        .address-actions button i {
            margin-right: 0.3rem;
        }
        
        .add-address {
            border: 2px dashed var(--medium-gray);
            border-radius: 8px;
            padding: 2rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .add-address:hover {
            border-color: var(--accent-color);
            background-color: var(--light-gray);
        }
        
        .add-address i {
            font-size: 2rem;
            color: var(--accent-color);
            margin-bottom: 1rem;
        }

        /* Стили для модального окна */
        .modal {
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background-color: var(--white);
            padding: 2rem;
            border-radius: 8px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.2);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--medium-gray);
        }

        .modal-header h3 {
            margin: 0;
        }

        .close {
            font-size: 1.5rem;
            cursor: pointer;
            color: var(--dark-gray);
        }

        .close:hover {
            color: var(--accent-color);
        }

        .form-actions {
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
            margin-top: 1.5rem;
        }

        .no-addresses {
            text-align: center;
            padding: 3rem;
            color: var(--dark-gray);
            grid-column: 1 / -1;
        }

        .address-actions {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
            flex-wrap: wrap;
        }

        .address-actions .btn-outline {
            padding: 8px 16px;
            font-size: 0.9rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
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
            
            .form-grid {
                grid-template-columns: 1fr;
            }
            
            .account-menu {
                flex-direction: column;
            }
            
            .account-menu-item {
                border-right: none;
                border-bottom: 1px solid var(--medium-gray);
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
                <li>Профиль</li>
            </ul>
        </div>
    </section>

    <!-- Основной контент ЛК -->
    <div class="container account-container">
        <!-- Сайдбар меню ЛК -->
        <aside class="account-sidebar">
            <div class="account-menu">
                <a href="lk.php" class="account-menu-item active">
                    <i class="fas fa-user"></i>
                    <span>Профиль</span>
                </a>
                <a href="favorites.php" class="account-menu-item">
                    <i class="far fa-heart"></i>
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
            <!-- Личные данные -->
            <section class="account-section">
                <div class="section-header">
                    <h2>Личные данные</h2>
                    <button type="submit" form="profile-form" class="btn">Сохранить изменения</button>
                </div>
                
                <?php if(isset($profile_success)): ?>
                    <div class="success-message"><?php echo $profile_success; ?></div>
                <?php endif; ?>
                
                <?php if(isset($profile_error)): ?>
                    <div class="error-message"><?php echo $profile_error; ?></div>
                <?php endif; ?>
                
                <form class="form-grid" id="profile-form" method="POST">
                    <input type="hidden" name="action" value="update_profile">
                    
                    <div class="form-group">
                        <label for="first-name">Имя</label>
                        <input type="text" id="first-name" name="first_name" value="<?php echo htmlspecialchars($user->first_name); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="last-name">Фамилия</label>
                        <input type="text" id="last-name" name="last_name" value="<?php echo htmlspecialchars($user->last_name); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user->email); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Телефон</label>
                        <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($user->phone); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="birthdate">Дата рождения</label>
                        <input type="date" id="birthdate" name="birthdate" value="<?php echo htmlspecialchars($user->birthdate); ?>">
                    </div>
                    
                    <div class="form-group full-width">
                        <div class="checkbox-group">
                            <input type="checkbox" id="newsletter" name="newsletter" value="1" <?php echo $user->newsletter ? 'checked' : ''; ?>>
                            <label for="newsletter">Подписаться на рассылку о новых товарах и акциях</label>
                        </div>
                    </div>
                </form>
            </section>
            
            <!-- Смена пароля -->
            <section class="account-section">
                <div class="section-header">
                    <h2>Смена пароля</h2>
                </div>
                
                <?php if(isset($password_success)): ?>
                    <div class="success-message"><?php echo $password_success; ?></div>
                <?php endif; ?>
                
                <?php if(isset($password_error)): ?>
                    <div class="error-message"><?php echo $password_error; ?></div>
                <?php endif; ?>
                
                <form method="POST">
                    <input type="hidden" name="action" value="change_password">
                    
                    <div class="form-group">
                        <label for="current-password">Текущий пароль</label>
                        <input type="password" id="current-password" name="current_password" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="new-password">Новый пароль</label>
                        <input type="password" id="new-password" name="new_password" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="confirm-password">Подтверждение пароля</label>
                        <input type="password" id="confirm-password" name="confirm_password" required>
                    </div>
                    
                    <button type="submit" class="btn">Изменить пароль</button>
                </form>
            </section>
            
           <!-- Адресная книга -->
            <section class="account-section">
                <div class="section-header">
                    <h2>Адресная книга</h2>
                    <button class="btn" id="add-address-btn" type="button">Добавить адрес</button>
                </div>
                
                <?php if(isset($address_success)): ?>
                    <div class="success-message"><?php echo $address_success; ?></div>
                <?php endif; ?>
                
                <?php if(isset($address_error)): ?>
                    <div class="error-message"><?php echo $address_error; ?></div>
                <?php endif; ?>
                
                <div class="address-list">
                    <?php 
                    $has_addresses = false;
                    while($addr = $addresses->fetch(PDO::FETCH_ASSOC)): 
                        $has_addresses = true;
                    ?>
                    <div class="address-card <?php echo $addr['is_default'] ? 'default' : ''; ?>">
                        <div class="address-header">
                            <div class="address-title"><?php echo htmlspecialchars($addr['title']); ?></div>
                            <?php if($addr['is_default']): ?>
                                <div class="address-badge">Основной</div>
                            <?php endif; ?>
                        </div>
                        <div class="address-details">
                            <p><?php echo htmlspecialchars($addr['address']); ?></p>
                        </div>
                        <div class="address-actions">
                            <?php if(!$addr['is_default']): ?>
                                <a href="?action=set_default_address&id=<?php echo $addr['id']; ?>" class="btn-outline">
                                    <i class="fas fa-star"></i> Сделать основным
                                </a>
                            <?php endif; ?>
                            <a href="?action=delete_address&id=<?php echo $addr['id']; ?>" class="btn-outline" onclick="return confirm('Вы уверены, что хотите удалить этот адрес?')">
                                <i class="fas fa-trash"></i> Удалить
                            </a>
                        </div>
                    </div>
                    <?php endwhile; ?>
                    
                    <?php if(!$has_addresses): ?>
                        <div class="no-addresses">
                            <i class="fas fa-map-marker-alt" style="font-size: 3rem; color: var(--medium-gray); margin-bottom: 1rem;"></i>
                            <p>У вас пока нет сохраненных адресов</p>
                        </div>
                    <?php endif; ?>
                    
                    <div class="add-address" id="add-address-placeholder">
                        <i class="fas fa-plus"></i>
                        <div>Добавить новый адрес</div>
                    </div>
                </div>
            </section>

            <!-- Модальное окно добавления адреса -->
            <div id="address-modal" class="modal" style="display: none;">
                <div class="modal-content">
                    <div class="modal-header">
                        <h3>Добавить новый адрес</h3>
                        <span class="close">&times;</span>
                    </div>
                    <form method="POST" id="add-address-form">
                        <input type="hidden" name="action" value="add_address">
                        
                        <div class="form-group">
                            <label for="address-title">Название адреса *</label>
                            <input type="text" id="address-title" name="title" required placeholder="Например: Домашний адрес, Рабочий адрес">
                        </div>
                        
                        <div class="form-group">
                            <label for="address-text">Адрес *</label>
                            <textarea id="address-text" name="address" required placeholder="Введите полный адрес: город, улица, дом, квартира" rows="4"></textarea>
                        </div>
                        
                        <div class="form-group">
                            <div class="checkbox-group">
                                <input type="checkbox" id="is-default" name="is_default" value="1">
                                <label for="is-default">Сделать основным адресом</label>
                            </div>
                        </div>
                        
                        <div class="form-actions">
                            <button type="button" class="btn btn-outline" id="cancel-address">Отмена</button>
                            <button type="submit" class="btn">Сохранить адрес</button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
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

    <script>
        // Модальное окно для добавления адреса
        const modal = document.getElementById('address-modal');
        const addAddressBtn = document.getElementById('add-address-btn');
        const addAddressPlaceholder = document.getElementById('add-address-placeholder');
        const closeBtn = document.querySelector('.close');
        const cancelBtn = document.getElementById('cancel-address');

        // Открытие модального окна
        function openModal() {
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }

        // Закрытие модального окна
        function closeModal() {
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
            document.getElementById('add-address-form').reset();
        }

        // Обработчики событий
        addAddressBtn.addEventListener('click', openModal);
        addAddressPlaceholder.addEventListener('click', openModal);
        closeBtn.addEventListener('click', closeModal);
        cancelBtn.addEventListener('click', closeModal);

        // Закрытие при клике вне модального окна
        window.addEventListener('click', function(event) {
            if (event.target === modal) {
                closeModal();
            }
        });

        // Валидация формы добавления адреса
        document.getElementById('add-address-form').addEventListener('submit', function(e) {
            const title = document.getElementById('address-title').value.trim();
            const address = document.getElementById('address-text').value.trim();
            
            if (!title) {
                e.preventDefault();
                alert('Введите название адреса');
                return false;
            }
            
            if (!address) {
                e.preventDefault();
                alert('Введите адрес');
                return false;
            }
        });
    </script>
</body>
</html>
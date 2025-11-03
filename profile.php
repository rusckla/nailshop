<?php
session_start();
require_once 'config/database.php';
require_once 'models/User.php';
require_once 'models/Session.php'; // Добавляем подключение класса Session

// Если пользователь уже авторизован, перенаправляем в ЛК
if(isset($_SESSION['user_id'])) {
    header("Location: lk.php");
    exit;
}

$database = new Database();
$db = $database->getConnection();

// Обработка формы входа
if($_POST['action'] == 'login') {
    $user = new User($db);
    
    if($user->login($_POST['email'], $_POST['password'])) {
        // Создание сессии
        $_SESSION['user_id'] = $user->id;
        $_SESSION['user_name'] = $user->first_name . ' ' . $user->last_name;
        $_SESSION['user_email'] = $user->email;
        
        // Создание cookie сессии для "Запомнить меня"
        if(isset($_POST['remember'])) {
            $session = new Session($db);
            $session->user_id = $user->id;
            $session->token = bin2hex(random_bytes(32));
            $session->expires_at = date('Y-m-d H:i:s', strtotime('+30 days'));
            
            if($session->create()) {
                setcookie('remember_token', $session->token, time() + (30 * 24 * 60 * 60), "/");
            }
        }
        
        header("Location: lk.php");
        exit;
    } else {
        $login_error = "Неверный email или пароль";
    }
}

// Обработка формы регистрации
if($_POST['action'] == 'register') {
    $user = new User($db);
    
    $user->first_name = $_POST['first_name'];
    $user->last_name = $_POST['last_name'];
    $user->email = $_POST['email'];
    $user->phone = $_POST['phone'];
    $user->password = $_POST['password'];
    $user->birthdate = $_POST['birthdate'];
    $user->newsletter = isset($_POST['newsletter']) ? 1 : 0;
    
    // Валидация данных
    $errors = [];
    
    // Проверяем согласие с правилами
    if(!isset($_POST['agree-terms'])) {
        $errors[] = "Необходимо согласиться с правилами и политикой конфиденциальности";
    }
    
    // Проверяем длину пароля
    if(strlen($_POST['password']) < 6) {
        $errors[] = "Пароль должен содержать минимум 6 символов";
    }
    
    // Проверяем email
    if(!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Введите корректный email адрес";
    }
    
    // Проверяем существование email
    if($user->emailExists()) {
        $errors[] = "Пользователь с таким email уже существует";
    }
    
    // Если есть ошибки, показываем их
    if(!empty($errors)) {
        $register_error = implode("<br>", $errors);
    } else {
        // Регистрируем пользователя
        if($user->register()) {
            $_SESSION['user_id'] = $user->id;
            $_SESSION['user_name'] = $user->first_name . ' ' . $user->last_name;
            $_SESSION['user_email'] = $user->email;
            
            header("Location: lk.php");
            exit;
        } else {
            $register_error = "Ошибка регистрации. Попробуйте еще раз.";
        }
    }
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
    <title>Вход и регистрация | NailShop</title>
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
            display: flex;
            flex-direction: column;
            min-height: 100vh;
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
            width: 100%;
        }
        
        .btn:hover {
            background-color: #C89595;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        
        h1, h2, h3, h4 {
            font-family: 'Playfair Display', serif;
            margin-bottom: 1rem;
            font-weight: 600;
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
        }
        
        .header-icons a {
            margin-left: 1.5rem;
            font-size: 1.2rem;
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
        
        /* Основной контент */
        .auth-container {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-grow: 1;
            padding: 3rem 0;
            background: linear-gradient(135deg, var(--soft-pink) 0%, var(--lavender) 100%);
        }
        
        .auth-box {
            background-color: var(--white);
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            width: 100%;
            max-width: 450px;
        }
        
        .auth-tabs {
            display: flex;
            border-bottom: 1px solid var(--medium-gray);
        }
        
        .auth-tab {
            flex: 1;
            padding: 1.2rem;
            text-align: center;
            background: none;
            border: none;
            font-family: 'Montserrat', sans-serif;
            font-weight: 500;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
        }
        
        .auth-tab.active {
            color: var(--accent-color);
        }
        
        .auth-tab.active::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background-color: var(--accent-color);
        }
        
        .auth-tab:hover {
            background-color: var(--light-gray);
        }
        
        .auth-content {
            padding: 2.5rem;
        }
        
        .auth-form {
            display: none;
        }
        
        .auth-form.active {
            display: block;
            animation: fadeIn 0.5s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            font-size: 0.9rem;
        }
        
        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid var(--medium-gray);
            border-radius: 4px;
            font-family: 'Montserrat', sans-serif;
            transition: border-color 0.3s ease;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: var(--accent-color);
        }
        
        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }
        
        .checkbox-group {
            display: flex;
            align-items: center;
        }
        
        .checkbox-group input {
            margin-right: 0.5rem;
        }
        
        .forgot-password {
            font-size: 0.9rem;
            color: var(--accent-color);
        }
        
        .auth-divider {
            display: flex;
            align-items: center;
            margin: 2rem 0;
        }
        
        .auth-divider::before,
        .auth-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background-color: var(--medium-gray);
        }
        
        .auth-divider span {
            padding: 0 1rem;
            color: var(--dark-gray);
            font-size: 0.9rem;
        }
        
        .social-auth {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        
        .social-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 12px;
            border: 1px solid var(--medium-gray);
            border-radius: 4px;
            background: none;
            font-family: 'Montserrat', sans-serif;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .social-btn:hover {
            background-color: var(--light-gray);
        }
        
        .social-btn i {
            margin-right: 0.8rem;
            font-size: 1.2rem;
        }
        
        .social-btn.vk {
            color: #4680C2;
        }
        
        .social-btn.google {
            color: #DB4437;
        }
        
        .auth-switch {
            text-align: center;
            margin-top: 1.5rem;
            font-size: 0.9rem;
        }
        
        .auth-switch a {
            color: var(--accent-color);
            font-weight: 500;
        }
        
        .privacy-notice {
            font-size: 0.8rem;
            color: var(--dark-gray);
            margin-top: 1rem;
            text-align: center;
        }
        
        .privacy-notice a {
            color: var(--accent-color);
        }
        
        /* Footer */
        footer {
            background-color: var(--dark-gray);
            color: var(--white);
            padding: 3rem 0 2rem;
            margin-top: auto;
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
            
            .auth-content {
                padding: 2rem 1.5rem;
            }
        }
        
        @media (max-width: 480px) {
            .auth-tabs {
                flex-direction: column;
            }
            
            .auth-tab {
                padding: 1rem;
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
                <li>Вход и регистрация</li>
            </ul>
        </div>
    </section>

    <!-- Основной контент -->
    <section class="auth-container">
        <div class="auth-box">
            <div class="auth-tabs">
                <button class="auth-tab active" data-tab="login">Вход</button>
                <button class="auth-tab" data-tab="register">Регистрация</button>
            </div>
            
            <div class="auth-content">
                <!-- Форма входа -->
                <form class="auth-form active" id="login-form" method="POST">
                    <input type="hidden" name="action" value="login">
                    <h2>Вход в аккаунт</h2>
                    <p style="margin-bottom: 1.5rem; color: var(--dark-gray); font-size: 0.9rem;">Войдите, чтобы получить доступ к персональным скидкам и отслеживанию заказов</p>
                    
                    <?php if(isset($login_error)): ?>
                        <div class="error-message"><?php echo $login_error; ?></div>
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label for="login-email">Email</label>
                        <input type="email" id="login-email" name="email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="login-password">Пароль</label>
                        <input type="password" id="login-password" name="password" required>
                    </div>
                    
                    <div class="form-options">
                        <div class="checkbox-group">
                            <input type="checkbox" id="remember-me" name="remember" value="1">
                            <label for="remember-me">Запомнить меня</label>
                        </div>
                        <a href="forgot-password.php" class="forgot-password">Забыли пароль?</a>
                    </div>
                    
                    <button type="submit" class="btn">Войти</button>
                    
                    <div class="auth-switch">
                        У вас нет аккаунта? <a href="#" class="switch-to-register">Зарегистрироваться</a>
                    </div>
                </form>
                
                <!-- Форма регистрации -->
                <form class="auth-form" id="register-form" method="POST">
                    <input type="hidden" name="action" value="register">
                    <h2>Создание аккаунта</h2>
                    <p style="margin-bottom: 1.5rem; color: var(--dark-gray); font-size: 0.9rem;">Зарегистрируйтесь, чтобы получать персональные предложения и бонусы</p>
                    
                    <?php if(isset($register_error)): ?>
                        <div class="error-message">
                            <?php echo $register_error; ?>
                        </div>
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label for="register-first-name">Имя *</label>
                        <input type="text" id="register-first-name" name="first_name" value="<?php echo isset($_POST['first_name']) ? htmlspecialchars($_POST['first_name']) : ''; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="register-last-name">Фамилия *</label>
                        <input type="text" id="register-last-name" name="last_name" value="<?php echo isset($_POST['last_name']) ? htmlspecialchars($_POST['last_name']) : ''; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="register-email">Email *</label>
                        <input type="email" id="register-email" name="email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="register-phone">Телефон *</label>
                        <input type="tel" id="register-phone" name="phone" value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="register-password">Пароль * (минимум 6 символов)</label>
                        <input type="password" id="register-password" name="password" required minlength="6">
                    </div>
                    
                    <div class="form-group">
                        <label for="register-birthdate">Дата рождения</label>
                        <input type="date" id="register-birthdate" name="birthdate" value="<?php echo isset($_POST['birthdate']) ? htmlspecialchars($_POST['birthdate']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <div class="checkbox-group">
                            <input type="checkbox" id="newsletter" name="newsletter" value="1" <?php echo isset($_POST['newsletter']) ? 'checked' : ''; ?>>
                            <label for="newsletter">Подписаться на рассылку</label>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <div class="checkbox-group">
                            <input type="checkbox" id="agree-terms" name="agree-terms" <?php echo isset($_POST['agree-terms']) ? 'checked' : ''; ?> required>
                            <label for="agree-terms">Я согласен с <a href="terms.php">правилами</a> и <a href="privacy.php">политикой конфиденциальности</a> *</label>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn">Зарегистрироваться</button>
                    
                    <div class="auth-switch">
                        Уже есть аккаунт? <a href="#" class="switch-to-login">Войти</a>
                    </div>
                </form>
            </div>
        </div>
    </section>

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
                        <a href="admin_login.php"><i class="fab fa-facebook-f"></i></a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 NailShop. Все права защищены. <a href="#">Политика конфиденциальности</a></p>
            </div>
        </div>
    </footer>

    <script>
        // Переключение между вкладками
        document.querySelectorAll('.auth-tab').forEach(tab => {
            tab.addEventListener('click', () => {
                const targetTab = tab.getAttribute('data-tab');
                
                document.querySelectorAll('.auth-tab').forEach(t => {
                    t.classList.remove('active');
                });
                tab.classList.add('active');
                
                document.querySelectorAll('.auth-form').forEach(form => {
                    form.classList.remove('active');
                });
                document.getElementById(`${targetTab}-form`).classList.add('active');
            });
        });
        
        document.querySelector('.switch-to-register').addEventListener('click', (e) => {
            e.preventDefault();
            document.querySelector('[data-tab="register"]').click();
        });
        
        document.querySelector('.switch-to-login').addEventListener('click', (e) => {
            e.preventDefault();
            document.querySelector('[data-tab="login"]').click();
        });

        // Добавьте этот JavaScript в конец profile.php
        document.getElementById('register-form').addEventListener('submit', function(e) {
            const password = document.getElementById('register-password').value;
            const agreeTerms = document.getElementById('agree-terms').checked;
            
            if (password.length < 6) {
                e.preventDefault();
                alert('Пароль должен содержать минимум 6 символов');
                return false;
            }
            
            if (!agreeTerms) {
                e.preventDefault();
                alert('Необходимо согласиться с правилами и политикой конфиденциальности');
                return false;
            }
        });

        // Валидация email в реальном времени
        document.getElementById('register-email').addEventListener('blur', function() {
            const email = this.value;
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            
            if (email && !emailRegex.test(email)) {
                this.style.borderColor = 'red';
            } else {
                this.style.borderColor = '';
            }
        });

        // Расширенная валидация форм
class FormValidationUI {
    constructor() {
        this.init();
    }

    init() {
        this.setupRealTimeValidation();
        this.setupFormSubmission();
    }

    setupRealTimeValidation() {
        // Валидация email в реальном времени
        document.getElementById('register-email').addEventListener('blur', (e) => {
            this.validateField('email', e.target.value, e.target);
        });

        // Валидация пароля в реальном времени
        document.getElementById('register-password').addEventListener('input', (e) => {
            this.validateField('password', e.target.value, e.target);
        });

        // Валидация имени в реальном времени
        document.getElementById('register-first-name').addEventListener('blur', (e) => {
            this.validateField('first_name', e.target.value, e.target);
        });

        document.getElementById('register-last-name').addEventListener('blur', (e) => {
            this.validateField('last_name', e.target.value, e.target);
        });

        // Валидация телефона в реальном времени
        document.getElementById('register-phone').addEventListener('blur', (e) => {
            this.validateField('phone', e.target.value, e.target);
        });
    }

    validateField(fieldName, value, inputElement) {
        let validationResult;

        switch(fieldName) {
            case 'email':
                validationResult = FormValidator.validateEmail(value);
                break;
            case 'password':
                validationResult = FormValidator.validatePassword(value);
                break;
            case 'first_name':
            case 'last_name':
                validationResult = FormValidator.validateName(value);
                break;
            case 'phone':
                validationResult = FormValidator.validatePhone(value);
                break;
            default:
                return;
        }

        this.showFieldValidation(inputElement, validationResult);
    }

    showFieldValidation(inputElement, validationResult) {
        // Удаляем предыдущие сообщения об ошибках
        this.removeExistingError(inputElement);

        if (!validationResult.isValid && validationResult.message) {
            // Добавляем стиль ошибки
            inputElement.style.borderColor = '#ff4444';
            
            // Создаем сообщение об ошибке
            const errorElement = document.createElement('div');
            errorElement.className = 'field-error';
            errorElement.style.color = '#ff4444';
            errorElement.style.fontSize = '0.8rem';
            errorElement.style.marginTop = '0.25rem';
            errorElement.textContent = validationResult.message;
            
            inputElement.parentNode.appendChild(errorElement);
        } else {
            inputElement.style.borderColor = '#4CAF50';
        }
    }

    removeExistingError(inputElement) {
        const existingError = inputElement.parentNode.querySelector('.field-error');
        if (existingError) {
            existingError.remove();
        }
    }

    setupFormSubmission() {
        // Валидация формы регистрации перед отправкой
        document.getElementById('register-form').addEventListener('submit', (e) => {
            if (!this.validateRegistrationForm()) {
                e.preventDefault();
            }
        });

        // Валидация формы входа перед отправкой
        document.getElementById('login-form').addEventListener('submit', (e) => {
            if (!this.validateLoginForm()) {
                e.preventDefault();
            }
        });
    }

    validateRegistrationForm() {
        const formData = {
            first_name: document.getElementById('register-first-name').value,
            last_name: document.getElementById('register-last-name').value,
            email: document.getElementById('register-email').value,
            phone: document.getElementById('register-phone').value,
            password: document.getElementById('register-password').value,
            agree_terms: document.getElementById('agree-terms').checked
        };

        const validationResult = FormValidator.validateRegistrationForm(formData);

        // Очищаем все предыдущие ошибки
        this.clearAllErrors();

        if (!validationResult.isValid) {
            this.showFormErrors(validationResult.errors);
            return false;
        }

        return true;
    }

    validateLoginForm() {
        const formData = {
            email: document.getElementById('login-email').value,
            password: document.getElementById('login-password').value
        };

        const validationResult = FormValidator.validateLoginForm(formData);

        this.clearAllErrors();

        if (!validationResult.isValid) {
            this.showFormErrors(validationResult.errors);
            return false;
        }

        return true;
    }

    showFormErrors(errors) {
        Object.keys(errors).forEach(fieldName => {
            const inputElement = document.getElementById(`register-${fieldName}`) || 
                               document.getElementById(`login-${fieldName}`);
            if (inputElement) {
                inputElement.style.borderColor = '#ff4444';
                
                const errorElement = document.createElement('div');
                errorElement.className = 'field-error';
                errorElement.style.color = '#ff4444';
                errorElement.style.fontSize = '0.8rem';
                errorElement.style.marginTop = '0.25rem';
                errorElement.textContent = errors[fieldName];
                
                inputElement.parentNode.appendChild(errorElement);
            }
        });
    }

    clearAllErrors() {
        document.querySelectorAll('.field-error').forEach(error => error.remove());
        document.querySelectorAll('input').forEach(input => {
            input.style.borderColor = '';
        });
    }
}

// Инициализация валидации при загрузке страницы
document.addEventListener('DOMContentLoaded', () => {
    new FormValidationUI();
});
    </script>
</body>
</html>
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
    <title>Контакты | NailShop</title>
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
        
        h1, h2, h3, h4 {
            font-family: 'Playfair Display', serif;
            margin-bottom: 1rem;
            font-weight: 600;
        }
        
        h2 {
            font-size: 2rem;
            margin-bottom: 2rem;
        }
        
        section {
            padding: 4rem 0;
        }
        
        .text-center {
            text-align: center;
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
        
        /* Hero Section */
        .contacts-hero {
            background: linear-gradient(135deg, var(--soft-pink) 0%, var(--lavender) 100%);
            padding: 4rem 0;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .contacts-hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100"><rect width="100" height="100" fill="none"/><circle cx="50" cy="50" r="2" fill="white" opacity="0.2"/></svg>');
            background-size: 100px 100px;
        }
        
        .contacts-hero-content {
            position: relative;
            z-index: 1;
            max-width: 800px;
            margin: 0 auto;
        }
        
        .contacts-hero h1 {
            font-size: 2.8rem;
            margin-bottom: 1.5rem;
            color: var(--text-color);
        }
        
        .contacts-hero p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            color: var(--dark-gray);
        }
        
        /* Контактная информация */
        .contact-info {
            background-color: var(--white);
        }
        
        .contact-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
        }
        
        .contact-details {
            padding-right: 2rem;
        }
        
        .contact-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 2rem;
            padding: 1.5rem;
            background-color: var(--light-gray);
            border-radius: 8px;
            transition: transform 0.3s ease;
        }
        
        .contact-item:hover {
            transform: translateY(-5px);
        }
        
        .contact-icon {
            font-size: 1.5rem;
            margin-right: 1.5rem;
            color: var(--accent-color);
            flex-shrink: 0;
            width: 50px;
            height: 50px;
            background-color: var(--white);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .contact-content h3 {
            margin-bottom: 0.5rem;
        }
        
        .contact-content p {
            margin-bottom: 0.5rem;
        }
        
        .contact-link {
            color: var(--accent-color);
            font-weight: 500;
        }
        
        .work-schedule {
            margin-top: 2rem;
            padding: 1.5rem;
            background-color: var(--light-gray);
            border-radius: 8px;
        }
        
        .schedule-item {
            display: flex;
            justify-content: space-between;
            padding: 0.5rem 0;
            border-bottom: 1px solid var(--medium-gray);
        }
        
        .schedule-item:last-child {
            border-bottom: none;
        }
        
        /* Форма обратной связи */
        .contact-form-container {
            background-color: var(--white);
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
        }
        
        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid var(--medium-gray);
            border-radius: 4px;
            font-family: 'Montserrat', sans-serif;
            transition: border-color 0.3s ease;
        }
        
        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: var(--accent-color);
        }
        
        .form-group textarea {
            min-height: 150px;
            resize: vertical;
        }
        
        /* Карта */
        .map-section {
            background-color: var(--light-gray);
        }
        
        .map-container {
            height: 400px;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        .map-placeholder {
            height: 100%;
            background: linear-gradient(135deg, var(--peach) 0%, var(--lavender) 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: var(--text-color);
        }
        
        .map-placeholder i {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: var(--accent-color);
        }
        
        /* FAQ */
        .faq-section {
            background-color: var(--white);
        }
        
        .faq-container {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .faq-item {
            margin-bottom: 1rem;
            border: 1px solid var(--medium-gray);
            border-radius: 8px;
            overflow: hidden;
        }
        
        .faq-question {
            padding: 1.5rem;
            background-color: var(--light-gray);
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: 500;
            transition: background-color 0.3s ease;
        }
        
        .faq-question:hover {
            background-color: var(--soft-pink);
        }
        
        .faq-question i {
            transition: transform 0.3s ease;
        }
        
        .faq-item.active .faq-question i {
            transform: rotate(180deg);
        }
        
        .faq-answer {
            padding: 0 1.5rem;
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease, padding 0.3s ease;
        }
        
        .faq-item.active .faq-answer {
            padding: 1.5rem;
            max-height: 500px;
        }
        
        /* Footer */
        footer {
            background-color: var(--dark-gray);
            color: var(--white);
            padding: 4rem 0 2rem;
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
            
            .contacts-hero h1 {
                font-size: 2.2rem;
            }
            
            .contact-container {
                grid-template-columns: 1fr;
            }
            
            .contact-details {
                padding-right: 0;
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
                <li>Контакты</li>
            </ul>
        </div>
    </section>

    <!-- Hero Section -->
    <section class="contacts-hero">
        <div class="container contacts-hero-content">
            <h1>Свяжитесь с нами</h1>
            <p>Мы всегда рады помочь вам с выбором продукции и ответить на любые вопросы</p>
        </div>
    </section>

    <!-- Контактная информация -->
    <section class="contact-info">
        <div class="container contact-container">
            <div class="contact-details">
                <h2>Контактная информация</h2>
                <div class="contact-item">
                    <div class="contact-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div class="contact-content">
                        <h3>Адрес</h3>
                        <p>г. Москва, ул. Примерная, д. 10</p>
                        <p>БЦ "Профессионал", 3 этаж, офис 305</p>
                        <p class="contact-link"><i class="fas fa-info-circle"></i> Есть пункт самовывоза</p>
                    </div>
                </div>
                
                <div class="contact-item">
                    <div class="contact-icon">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div class="contact-content">
                        <h3>Телефон</h3>
                        <p><a href="tel:+74951234567" class="contact-link">+7 (495) 123-45-67</a></p>
                        <p>Многоканальный номер</p>
                    </div>
                </div>
                
                <div class="contact-item">
                    <div class="contact-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="contact-content">
                        <h3>Email</h3>
                        <p><a href="mailto:info@nailshop.ru" class="contact-link">info@nailshop.ru</a></p>
                        <p>Для общих вопросов и консультаций</p>
                    </div>
                </div>
                
                <div class="work-schedule">
                    <h3>График работы</h3>
                    <div class="schedule-item">
                        <span>Понедельник - Пятница</span>
                        <span>9:00 - 20:00</span>
                    </div>
                    <div class="schedule-item">
                        <span>Суббота</span>
                        <span>10:00 - 18:00</span>
                    </div>
                    <div class="schedule-item">
                        <span>Воскресенье</span>
                        <span>11:00 - 16:00</span>
                    </div>
                    <div class="schedule-item">
                        <span>Самовывоз</span>
                        <span>Ежедневно 10:00 - 19:00</span>
                    </div>
                </div>
            </div>
            
            <div class="contact-form-container">
                <h2>Форма обратной связи</h2>
                <p>Заполните форму ниже, и мы свяжемся с вами в ближайшее время</p>
                
                <form id="contact-form">
                    <div class="form-group">
                        <label for="name">Имя *</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Телефон</label>
                        <input type="tel" id="phone" name="phone">
                    </div>
                    
                    <div class="form-group">
                        <label for="subject">Тема</label>
                        <select id="subject" name="subject">
                            <option value="">Выберите тему</option>
                            <option value="consultation">Консультация по продукции</option>
                            <option value="order">Вопрос по заказу</option>
                            <option value="cooperation">Сотрудничество</option>
                            <option value="complaint">Жалоба</option>
                            <option value="other">Другое</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Сообщение *</label>
                        <textarea id="message" name="message" required></textarea>
                    </div>
                    
                    <button type="submit" class="btn">Отправить сообщение</button>
                </form>
            </div>
        </div>
    </section>

    <!-- Карта -->
    <section class="map-section">
        <div class="container">
            <h2 class="text-center">Как нас найти</h2>
            <div class="map-container">
                <div class="map-placeholder">
                    <i class="fas fa-map-marked-alt"></i>
                    <h3>Карта проезда</h3>
                    <p>г. Москва, ул. Примерная, д. 10</p>
                    <p>Ближайшее метро: "Примерная" (5 минут пешком)</p>
                    <p style="margin-top: 1rem;"><a href="#" class="btn" style="background-color: var(--accent-color); color: white;">Открыть в Яндекс.Картах</a></p>
                </div>
                <!-- Здесь будет встроена карта Яндекс.Карт или Google Maps -->
                <!-- <iframe src="https://yandex.ru/map-widget/v1/?um=constructor%3A..." width="100%" height="100%" frameborder="0"></iframe> -->
            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section class="faq-section">
        <div class="container">
            <h2 class="text-center">Часто задаваемые вопросы</h2>
            <div class="faq-container">
                <div class="faq-item">
                    <div class="faq-question">
                        <span>Как осуществляется доставка?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Мы осуществляем доставку по всей России через проверенных транспортных компаний (СДЭК, Boxberry, Почта России). В Москве и Московской области доступна курьерская доставка. Стоимость и сроки доставки зависят от выбранного способа и рассчитываются при оформлении заказа.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        <span>Какие способы оплаты вы принимаете?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Мы принимаем следующие способы оплаты: банковские карты (Visa, MasterCard, Мир), онлайн-платежи через Сбербанк Онлайн, Тинькофф и другие банки, наличные при самовывозе, безналичный расчет для юридических лиц.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        <span>Можно ли вернуть товар?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Да, в соответствии с законодательством РФ, вы можете вернуть товар надлежащего качества в течение 7 дней с момента получения. Товары надлежащего качества, не подошедшие по цвету, оттенку или размеру, можно обменять на аналогичные. Средства дезинфекции и некоторые другие товары возврату не подлежат.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        <span>Как узнать статус моего заказа?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Статус заказа можно отслеживать в личном кабинете на нашем сайте. Также мы отправляем SMS и email уведомления на всех этапах обработки и доставки заказа. Если у вас возникли вопросы по статусу заказа, вы всегда можете позвонить нам по телефону +7 (495) 123-45-67.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        <span>Предоставляете ли вы скидки постоянным клиентам?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Да, у нас действует программа лояльности для постоянных клиентов. При регистрации на сайте вы получаете 5% скидку на первую покупку. Далее с каждой покупкой накапливаются бонусы, которые можно тратить на следующие заказы. Также для мастеров и салонов красоты предусмотрены специальные условия сотрудничества.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        <span>Можно ли получить профессиональную консультацию по продукции?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Конечно! Наши менеджеры — практикующие мастера с опытом работы, которые помогут подобрать продукты именно для ваших задач. Вы можете получить консультацию по телефону, в онлайн-чате на сайте или при личном визите в наш магазин. Также мы регулярно проводим мастер-классы и вебинары по использованию продукции.</p>
                    </div>
                </div>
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
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 NailShop. Все права защищены. <a href="#">Политика конфиденциальности</a></p>
            </div>
        </div>
    </footer>

    <script>
        // Обработка формы обратной связи
        document.getElementById('contact-form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // В реальном приложении здесь был бы код отправки данных на сервер
            const formData = new FormData(this);
            const name = formData.get('name');
            
            // Временное уведомление об успешной отправке
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.textContent;
            submitBtn.textContent = 'Сообщение отправлено!';
            submitBtn.style.backgroundColor = '#06D6A0';
            
            setTimeout(() => {
                submitBtn.textContent = originalText;
                submitBtn.style.backgroundColor = '';
                this.reset();
            }, 3000);
            
            console.log(`Форма отправлена от имени: ${name}`);
        });
        
        // Аккордеон для FAQ
        document.querySelectorAll('.faq-question').forEach(question => {
            question.addEventListener('click', () => {
                const item = question.parentElement;
                const isActive = item.classList.contains('active');
                
                // Закрываем все открытые элементы
                document.querySelectorAll('.faq-item').forEach(el => {
                    el.classList.remove('active');
                });
                
                // Если элемент не был активен, открываем его
                if (!isActive) {
                    item.classList.add('active');
                }
            });
        });
        
        // Автоматическое открытие первого элемента FAQ
        document.querySelector('.faq-item').classList.add('active');
    </script>
</body>
</html>
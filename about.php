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
    <title>О нас | NailShop</title>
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
            text-align: center;
            margin-bottom: 2rem;
        }
        
        section {
            padding: 4rem 0;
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
        .about-hero {
            background: linear-gradient(135deg, var(--soft-pink) 0%, var(--lavender) 100%);
            padding: 5rem 0;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .about-hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100"><rect width="100" height="100" fill="none"/><circle cx="50" cy="50" r="2" fill="white" opacity="0.2"/></svg>');
            background-size: 100px 100px;
        }
        
        .about-hero-content {
            position: relative;
            z-index: 1;
            max-width: 800px;
            margin: 0 auto;
        }
        
        .about-hero h1 {
            font-size: 2.8rem;
            margin-bottom: 1.5rem;
            color: var(--text-color);
        }
        
        .about-hero p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            color: var(--dark-gray);
        }
        
        /* Наша история */
        .our-story {
            background-color: var(--white);
        }
        
        .story-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            align-items: center;
        }
        
        .story-image {
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }
        
        .story-image img {
            width: 100%;
            height: auto;
            display: block;
            transition: transform 0.5s ease;
        }
        
        .story-image:hover img {
            transform: scale(1.03);
        }
        
        .story-text {
            padding-left: 1rem;
        }
        
        /* Наша миссия */
        .our-mission {
            background-color: var(--light-gray);
            text-align: center;
        }
        
        .mission-content {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .mission-text {
            font-size: 1.3rem;
            font-style: italic;
            color: var(--dark-gray);
            margin-bottom: 2rem;
            position: relative;
            padding: 0 2rem;
        }
        
        .mission-text::before, .mission-text::after {
            content: """;
            font-size: 3rem;
            color: var(--accent-color);
            position: absolute;
            top: -1rem;
        }
        
        .mission-text::before {
            left: 0;
        }
        
        .mission-text::after {
            right: 0;
        }
        
        /* Наши ценности */
        .our-values {
            background-color: var(--white);
        }
        
        .values-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }
        
        .value-item {
            text-align: center;
            padding: 2rem 1.5rem;
            background-color: var(--light-gray);
            border-radius: 8px;
            transition: transform 0.3s ease;
        }
        
        .value-item:hover {
            transform: translateY(-5px);
        }
        
        .value-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            color: var(--accent-color);
        }
        
        .value-title {
            font-weight: 600;
            margin-bottom: 1rem;
        }
        
        /* Почему мы */
        .why-us {
            background-color: var(--light-gray);
        }
        
        .advantages-list {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .advantage-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 2rem;
            padding: 1.5rem;
            background-color: var(--white);
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }
        
        .advantage-icon {
            font-size: 1.5rem;
            margin-right: 1.5rem;
            color: var(--accent-color);
            flex-shrink: 0;
        }
        
        .advantage-content h3 {
            margin-bottom: 0.5rem;
        }
        
        /* Наша команда */
        .our-team {
            background-color: var(--white);
        }
        
        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }
        
        .team-member {
            text-align: center;
            padding: 1.5rem;
            border-radius: 8px;
            transition: transform 0.3s ease;
        }
        
        .team-member:hover {
            transform: translateY(-5px);
        }
        
        .member-photo {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            overflow: hidden;
            margin: 0 auto 1.5rem;
            border: 3px solid var(--soft-pink);
        }
        
        .member-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .member-name {
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        
        .member-role {
            color: var(--accent-color);
            font-weight: 500;
            margin-bottom: 1rem;
        }
        
        /* Сертификаты и партнеры */
        .certificates-partners {
            background-color: var(--light-gray);
        }
        
        .partners-section, .certificates-section {
            margin-bottom: 3rem;
        }
        
        .partners-grid, .certificates-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 2rem;
            align-items: center;
        }
        
        .partner-logo, .certificate-item {
            background-color: var(--white);
            padding: 1.5rem;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 120px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease;
        }
        
        .partner-logo:hover, .certificate-item:hover {
            transform: translateY(-5px);
        }
        
        .partner-logo img, .certificate-item img {
            max-width: 100%;
            max-height: 80px;
            filter: grayscale(100%);
            transition: filter 0.3s ease;
        }
        
        .partner-logo:hover img {
            filter: grayscale(0%);
        }
        
        /* CTA Section */
        .cta-section {
            background: linear-gradient(135deg, var(--peach) 0%, var(--lavender) 100%);
            padding: 4rem 0;
            text-align: center;
        }
        
        .cta-content {
            max-width: 700px;
            margin: 0 auto;
        }
        
        .cta-content h2 {
            margin-bottom: 1.5rem;
        }
        
        .cta-content p {
            margin-bottom: 2rem;
            font-size: 1.1rem;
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
            
            .about-hero h1 {
                font-size: 2.2rem;
            }
            
            .story-container {
                grid-template-columns: 1fr;
            }
            
            .story-text {
                padding-left: 0;
                padding-top: 1rem;
            }
            
            .mission-text {
                font-size: 1.1rem;
                padding: 0 1rem;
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
                <li>О нас</li>
            </ul>
        </div>
    </section>

    <!-- Hero Section -->
    <section class="about-hero">
        <div class="container about-hero-content">
            <h1>NailShop — ваш надежный партнер в мире nail-индустрии</h1>
            <p>Более 5 лет мы предоставляем профессионалам и любителям качественные материалы для создания безупречного маникюра</p>
        </div>
    </section>

    <!-- Наша история -->
    <section class="our-story">
        <div class="container">
            <h2>Наша история</h2>
            <div class="story-container">
                <div class="story-image">
                    <img src="foto/about/magazin.avif" alt="Первый магазин NailShop в 2018 году">
                </div>
                <div class="story-text">
                    <p>Все началось в 2018 году, когда основательница компании, Анна Иванова, будучи профессиональным мастером маникюра, столкнулась с проблемой поиска качественных и доступных материалов для своей работы.</p>
                    <p>Разочаровавшись в ограниченном выборе и нестабильном качестве продукции на рынке, Анна решила создать собственный бизнес, который бы решал эти проблемы для других мастеров.</p>
                    <p>Первый магазин NailShop открылся в Москве и быстро завоевал доверие местных мастеров благодаря тщательно отобранному ассортименту и экспертной консультации.</p>
                    <p>Сегодня NailShop — это сеть магазинов в 5 городах России и интернет-магазин, который обслуживает клиентов по всей стране. Мы гордимся тем, что остаемся верны нашим первоначальным принципам: качество, доступность и профессионализм.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Наша миссия -->
    <section class="our-mission">
        <div class="container mission-content">
            <h2>Наша миссия</h2>
            <div class="mission-text">
                Делать профессиональные материалы для маникюра доступными для каждого, помогая создавать красоту и уверенность в себе
            </div>
            <p>Мы верим, что качественный маникюр — это не роскошь, а неотъемлемая часть ухода за собой, доступная каждой женщине.</p>
        </div>
    </section>

    <!-- Наши ценности -->
    <section class="our-values">
        <div class="container">
            <h2>Наши ценности</h2>
            <div class="values-grid">
                <div class="value-item">
                    <div class="value-icon"><i class="fas fa-award"></i></div>
                    <div class="value-title">Качество</div>
                    <p>Мы тщательно тестируем каждую позицию в нашем ассортименте и работаем только с проверенными производителями.</p>
                </div>
                <div class="value-item">
                    <div class="value-icon"><i class="fas fa-graduation-cap"></i></div>
                    <div class="value-title">Экспертиза</div>
                    <p>Наша команда состоит из профессионалов с многолетним опытом работы в nail-индустрии.</p>
                </div>
                <div class="value-item">
                    <div class="value-icon"><i class="fas fa-heart"></i></div>
                    <div class="value-title">Забота о клиенте</div>
                    <p>Мы всегда готовы помочь с выбором продукции и ответить на любые вопросы о ее использовании.</p>
                </div>
                <div class="value-item">
                    <div class="value-icon"><i class="fas fa-handshake"></i></div>
                    <div class="value-title">Надежность</div>
                    <p>Мы дорожим нашей репутацией и гарантируем подлинность и свежесть всей продукции.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Почему мы -->
    <section class="why-us">
        <div class="container">
            <h2>Почему выбирают нас</h2>
            <div class="advantages-list">
                <div class="advantage-item">
                    <div class="advantage-icon"><i class="fas fa-check-circle"></i></div>
                    <div class="advantage-content">
                        <h3>Только оригинальная продукция</h3>
                        <p>Мы работаем напрямую с производителями и официальными дистрибьюторами, поэтому гарантируем 100% подлинность всех товаров.</p>
                    </div>
                </div>
                <div class="advantage-item">
                    <div class="advantage-icon"><i class="fas fa-shipping-fast"></i></div>
                    <div class="advantage-content">
                        <h3>Быстрая доставка</h3>
                        <p>Обрабатываем заказы в день оформления и доставляем их по всей России проверенными транспортными компаниями.</p>
                    </div>
                </div>
                <div class="advantage-item">
                    <div class="advantage-icon"><i class="fas fa-headset"></i></div>
                    <div class="advantage-content">
                        <h3>Профессиональная консультация</h3>
                        <p>Наши менеджеры — практикующие мастера с опытом работы, которые помогут подобрать продукты именно для ваших задач.</p>
                    </div>
                </div>
                <div class="advantage-item">
                    <div class="advantage-icon"><i class="fas fa-percentage"></i></div>
                    <div class="advantage-content">
                        <h3>Выгодные условия для профессионалов</h3>
                        <p>Предлагаем специальные цены и условия сотрудничества для салонов красоты и мастеров с подтвержденной квалификацией.</p>
                    </div>
                </div>
                <div class="advantage-item">
                    <div class="advantage-icon"><i class="fas fa-box-open"></i></div>
                    <div class="advantage-content">
                        <h3>Широкий ассортимент</h3>
                        <p>В нашем каталоге представлено более 2000 товаров от ведущих мировых брендов для всех этапов создания маникюра.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Наша команда -->
    <section class="our-team">
        <div class="container">
            <h2>Наша команда</h2>
            <div class="team-grid">
                <div class="team-member">
                    <div class="member-photo">
                        <img src="foto/about/anna.avif" alt="Анна Иванова">
                    </div>
                    <div class="member-name">Анна Иванова</div>
                    <div class="member-role">Основатель и CEO</div>
                    <p>Профессиональный мастер маникюра с 10-летним опытом. Создала NailShop, чтобы решить проблему качества материалов на рынке.</p>
                </div>
                <div class="team-member">
                    <div class="member-photo">
                        <img src="foto/about/maria.avif" alt="Мария Петрова">
                    </div>
                    <div class="member-name">Мария Петрова</div>
                    <div class="member-role">Главный технолог</div>
                    <p>Сертифицированный nail-технолог. Отвечает за тестирование новой продукции и обучение команды.</p>
                </div>
                <div class="team-member">
                    <div class="member-photo">
                        <img src="foto/about/svela.avif" alt="Светлана Козлова">
                    </div>
                    <div class="member-name">Светлана Козлова</div>
                    <div class="member-role">Менеджер по закупкам</div>
                    <p>Обеспечивает постоянное наличие товаров на складе и ведет переговоры с поставщиками.</p>
                </div>
                <div class="team-member">
                    <div class="member-photo">
                        <img src="foto/about/elena.avif" alt="Елена Смирнова">
                    </div>
                    <div class="member-name">Елена Смирнова</div>
                    <div class="member-role">Руководитель отдела клиентского сервиса</div>
                    <p>Решает любые вопросы клиентов и контролирует качество обслуживания.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Сертификаты и партнеры -->
    <section class="certificates-partners">
        <div class="container">
            <div class="partners-section">
                <h2>Наши партнеры</h2>
                <p class="text-center" style="margin-bottom: 2rem;">Мы гордимся сотрудничеством с ведущими мировыми брендами nail-индустрии</p>
                <div class="partners-grid">
                    <div class="partner-logo">
                        <img src="foto/about/cnd.avif" alt="CND">
                    </div>
                    <div class="partner-logo">
                        <img src="foto/about/opi.avif" alt="OPI">
                    </div>
                    <div class="partner-logo">
                        <img src="foto/about/essie.avif" alt="Essie">
                    </div>
                    <div class="partner-logo">
                        <img src="foto/about/kodi.avif" alt="Kodi">
                    </div>
                    <div class="partner-logo">
                        <img src="foto/about/Bluesky.avif" alt="Bluesky">
                    </div>
                    <div class="partner-logo">
                        <img src="foto/about/irisk.avif" alt="Irisk">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container cta-content">
            <h2>Готовы начать сотрудничество?</h2>
            <p>Присоединяйтесь к тысячам довольных клиентов, которые уже оценили преимущества работы с NailShop</p>
            <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                <a href="catalog.php" class="btn">Перейти в каталог</a>
                <a href="contacts.php" class="btn" style="background-color: transparent; border: 2px solid var(--accent-color); color: var(--text-color);">Связаться с нами</a>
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
        // Простая анимация появления элементов при скролле
        document.addEventListener('DOMContentLoaded', function() {
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };
            
            const observer = new IntersectionObserver(function(entries) {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, observerOptions);
            
            // Анимируем элементы при скролле
            const elementsToAnimate = document.querySelectorAll('.value-item, .advantage-item, .team-member, .partner-logo, .certificate-item');
            
            elementsToAnimate.forEach(el => {
                el.style.opacity = '0';
                el.style.transform = 'translateY(20px)';
                el.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                observer.observe(el);
            });
        });
    </script>
</body>
</html>
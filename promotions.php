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
    <title>Акции | NailShop</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    /* Общие стили и переменные */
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
        --sale-red: #FF6B6B;
        --sale-pink: #FFB6C1;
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
    
    section {
        padding: 4rem 0;
    }
    
    .text-center {
        text-align: center;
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

    /* Стили для страницы акций */
    .promotions-hero {
        background: linear-gradient(135deg, var(--soft-pink) 0%, var(--lavender) 100%);
        padding: 4rem 0;
        text-align: center;
    }

    .promotions-hero h1 {
        font-size: 3rem;
        margin-bottom: 1rem;
    }

    .promotions-hero p {
        font-size: 1.2rem;
        color: var(--dark-gray);
    }

    /* Промо-карточки */
    .promotions-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 2rem;
        margin: 3rem 0;
        align-items: stretch;
    }
    
    .promo-card {
        background: var(--white);
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(212, 165, 165, 0.15);
        overflow: hidden;
        position: relative;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        display: flex;
        flex-direction: column;
        height: 100%;
    }
    
    .promo-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(212, 165, 165, 0.25);
    }
    
    .promo-card-inner {
        display: flex;
        flex-direction: column;
        height: 100%;
        flex: 1;
    }
    
    .promo-visual {
        flex: 0 0 auto;
        background: linear-gradient(135deg, var(--sale-pink) 0%, var(--sale-red) 100%);
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        padding: 30px;
        color: white;
        position: relative;
        overflow: hidden;
        min-height: 200px;
    }
    
    .promo-visual::before {
        content: "";
        position: absolute;
        top: -50%;
        right: -50%;
        width: 100%;
        height: 100%;
        background: rgba(255, 255, 255, 0.1);
        transform: rotate(30deg);
    }
    
    .promo-badge {
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        padding: 8px 20px;
        border-radius: 20px;
        font-size: 0.9em;
        font-weight: 600;
        letter-spacing: 1px;
        margin-bottom: 20px;
    }
    
    .promo-badge.daily {
        background: linear-gradient(135deg, var(--sale-red), var(--sale-pink));
        color: var(--white);
    }
    
    .promo-icon {
        font-size: 4rem;
        margin: 20px 0;
        filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.1));
    }
    
    .promo-title {
        font-size: 1.8rem;
        font-weight: 700;
        text-align: center;
        margin-bottom: 10px;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }
    
    .promo-subtitle {
        font-size: 1rem;
        text-align: center;
        opacity: 0.9;
        max-width: 80%;
    }
    
    .promo-content {
        flex: 1;
        padding: 35px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 20px;
    }
    
    .category-title {
        color: var(--sale-red);
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 8px;
        flex: 0 0 auto;
    }
    
    .discount-section {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 20px;
        flex: 0 0 auto;
    }
    
    .discount-badge {
        background: #fff0f3;
        color: var(--sale-red);
        padding: 10px 15px;
        border-radius: 12px;
        font-size: 1.8rem;
        font-weight: 700;
    }
    
    .discount-text {
        color: #555;
        font-size: 1.1rem;
        line-height: 1.4;
    }
    
    .conditions {
        background: #f8f0f5;
        border-radius: 12px;
        padding: 20px;
        margin: 20px 0;
        flex: 1;
        min-height: 120px;
    }
    
    .conditions-title {
        color: var(--sale-red);
        font-size: 1rem;
        font-weight: 600;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .conditions-list {
        list-style: none;
        display: flex;
        flex-direction: column;
        height: 100%;
        justify-content: space-around;
    }
    
    .conditions-list li {
        padding: 8px 0;
        display: flex;
        align-items: center;
        gap: 10px;
        color: #666;
        font-size: 0.9rem;
        flex: 1;
        min-height: 40px;
    }
    
    .conditions-list li i {
        color: var(--sale-red);
        width: 16px;
    }
    
    .products-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
        margin: 20px 0;
        flex: 0 0 auto;
    }
    
    .product-tag {
        background: var(--lavender);
        color: var(--text-color);
        padding: 10px 15px;
        border-radius: 10px;
        font-size: 0.9rem;
        text-align: center;
        transition: all 0.3s ease;
    }
    
    .product-tag:hover {
        background: var(--sale-red);
        color: white;
        transform: translateY(-2px);
    }
    
    .action-section {
        display: flex;
        justify-content: center;
        align-items: center;
        margin-top: auto;
        flex: 0 0 auto;
    }
    
    .promo-button {
        background: linear-gradient(135deg, var(--sale-red), var(--sale-pink));
        color: white;
        border: none;
        padding: 14px 30px;
        border-radius: 12px;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .promo-button:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(255, 107, 149, 0.3);
    }
    
    .promo-period {
        color: #888;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    
    .purchase-counter {
        text-align: center;
        color: var(--dark-gray);
        font-size: 0.9em;
        font-style: italic;
        flex: 0 0 auto;
    }

    /* Социальные кнопки */
    .social-integration {
        margin-top: 20px;
        padding-top: 20px;
        border-top: 1px solid var(--light-gray);
        flex: 0 0 auto;
    }
    
    .social-title {
        color: var(--dark-gray);
        font-size: 0.9rem;
        font-weight: 600;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .social-buttons {
        display: flex;
        gap: 10px;
        justify-content: center;
    }
    
    .social-btn {
        display: flex;
        align-items: center;
        gap: 6px;
        padding: 8px 16px;
        border: none;
        border-radius: 8px;
        font-size: 0.8rem;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
        color: white;
    }
    
    .social-btn.vk {
        background: #4C75A3;
    }
    
    .social-btn.telegram {
        background: #0088cc;
    }
    
    .social-btn.whatsapp {
        background: #25D366;
    }
    
    .social-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }

    /* Анимации */
    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }
    
    @keyframes shake {
        0%, 90%, 100% { transform: translateX(0); }
        95% { transform: translateX(-5px); }
    }

    /* Секция типов акций */
    .promo-types {
        background: var(--light-gray);
    }

    .types-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
    }

    .type-card {
        background: var(--white);
        padding: 2rem;
        border-radius: 10px;
        text-align: center;
        transition: transform 0.3s ease;
    }

    .type-card:hover {
        transform: translateY(-3px);
    }

    .type-icon {
        font-size: 2.5rem;
        margin-bottom: 1rem;
    }

    .type-card.daily .type-icon { color: #e74c3c; }
    .type-card.weekly .type-icon { color: #3498db; }
    .type-card.monthly .type-icon { color: #2ecc71; }
    .type-card.seasonal .type-icon { color: #9b59b6; }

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
        
        .promotions-grid {
            grid-template-columns: 1fr;
        }
        
        .promotions-hero h1 {
            font-size: 2.2rem;
        }
        
        .promo-visual {
            min-height: 180px;
            padding: 25px;
        }
        
        .promo-content {
            padding: 25px;
            gap: 15px;
        }
        
        .conditions {
            min-height: auto;
        }
        
        .products-grid {
            grid-template-columns: 1fr;
        }
        
        .action-section {
            flex-direction: column;
            gap: 15px;
            align-items: stretch;
        }
        
        .social-buttons {
            flex-direction: column;
        }
        
        .social-btn {
            justify-content: center;
        }
    }
    
    @media (max-width: 480px) {
        .promo-content {
            padding: 1.25rem;
        }
        
        .promo-title {
            font-size: 1.2rem;
        }
        
        .discount-badge {
            font-size: 1.5rem;
        }
        
        .conditions-list li {
            font-size: 0.8rem;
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
    <div class="breadcrumbs">
        <div class="container">
            <ul>
                <li><a href="index.php">Главная</a></li>
                <li>Акции</li>
            </ul>
        </div>
    </div>

    <!-- Hero Section -->
    <section class="promotions-hero">
        <div class="container">
            <h1>Специальные предложения</h1>
            <p>Выгодные акции и скидки на товары для маникюра</p>
        </div>
    </section>

    <!-- Текущие акции -->
    <section class="current-promotions">
        <div class="container">
            <h2 class="text-center">Текущие акции</h2>
            <div class="promotions-grid">
                
                <!-- Акция дня -->
                <div class="promo-card">
                    <div class="promo-card-inner">
                        <div class="promo-visual">
                            <div class="promo-badge daily">АКЦИЯ ДНЯ</div>
                            <div class="promo-icon">
                                <i class="far fa-heart"></i>
                            </div>
                            <h2 class="promo-title">"Красная страсть"</h2>
                            <p class="promo-subtitle">Профессиональный гель-лак премиум-качества</p>
                        </div>
                        
                        <div class="promo-content">
                            <div class="category-title">
                                <i class="fas fa-palette"></i>
                                <span>Категория: Гель-лаки премиум</span>
                            </div>
                            
                            <div class="discount-section">
                                <div class="discount-badge">-45%</div>
                                <div class="discount-text">Только сегодня и только 15 штук!</div>
                            </div>
                            
                            <div class="promo-timer">
                                <div class="timer-text">До конца акции:</div>
                                <div class="timer-numbers">38:00:10</div>
                            </div>
                            
                            <div class="conditions">
                                <div class="conditions-title">
                                    <i class="fas fa-gift"></i>
                                    <span>Условия акции:</span>
                                </div>
                                <ul class="conditions-list">
                                    <li>
                                        <i class="fas fa-check-circle"></i>
                                        <span>Ограниченное количество: 15 шт.</span>
                                    </li>
                                    <li>
                                        <i class="fas fa-check-circle"></i>
                                        <span>Бесплатная доставка</span>
                                    </li>
                                    <li>
                                        <i class="fas fa-check-circle"></i>
                                        <span>Стойкость до 3 недель</span>
                                    </li>
                                    <li>
                                        <i class="fas fa-check-circle"></i>
                                        <span>Только для сегодняшних заказов</span>
                                    </li>
                                </ul>
                            </div>
                            
                            <div class="action-section">
                                <button class="promo-button urgent-btn">
                                    <a href="catalog.php">
                                    <i class="fas fa-bolt"></i>
                                    Успеть купить до конца дня</a>
                                </button>
                            </div>
                            
                            <div class="purchase-counter">Уже купили: 35 человек</div>
                        </div>
                    </div>
                </div>
    
                <!-- Недельная акция -->
                <div class="promo-card">
                    <div class="promo-card-inner">
                       <div class="weekly-promo">
                        <div class="promo-visual">
                            <div class="promo-badge">НЕДЕЛЯ СКИДОК</div>
                            <div class="promo-icon">
                                <i class="far fa-gem"></i>
                            </div>
                            <h2 class="promo-title">Неделя нейл-арта</h2>
                            <p class="promo-subtitle">Скидки на все товары для дизайна ногтей</p>
                        </div>
                        
                        <div class="promo-content">
                            <div>
                                <div class="category-title">
                                    <i class="fas fa-palette"></i>
                                    <span>Категория: Товары для нейл-арта</span>
                                </div>
                                
                                <div class="discount-section">
                                    <div class="discount-badge">-20%</div>
                                    <div class="discount-text">На все товары для дизайна ногтей при заказе от 1500 ₽</div>
                                </div>
                                
                                <div class="conditions">
                                    <div class="conditions-title">
                                        <i class="fas fa-gift"></i>
                                        <span>Условия акции:</span>
                                    </div>
                                    <ul class="conditions-list">
                                        <li>
                                            <i class="fas fa-check-circle"></i>
                                            <span>Минимальная сумма заказа: 1500 ₽</span>
                                        </li>
                                        <li>
                                            <i class="fas fa-check-circle"></i>
                                            <span>Скидка применяется автоматически</span>
                                        </li>
                                        <li>
                                            <i class="fas fa-check-circle"></i>
                                            <span>Акция действует на товары из категории</span>
                                        </li>
                                        <li>
                                            <i class="fas fa-check-circle"></i>
                                            <span>Не суммируется с другими акциями</span>
                                        </li>
                                    </ul>
                                </div>
                                
                                <div class="products-grid">
                                    <div class="product-tag">Кисти для нейл-арта</div>
                                    <div class="product-tag">Стемпинг пластины</div>
                                    <div class="product-tag">Наклейки и слайдеры</div>
                                    <div class="product-tag">Фольга и глиттер</div>
                                </div>
                            </div>
                            
                            <div class="action-section">
                                <button class="promo-button">
                                    <a href="catalog.php">
                                    <i class="fas fa-shopping-bag"></i>
                                    Перейти к товарам</a>
                                </button>
                            </div>
                            <div class="promo-period">
                                <i class="far fa-clock"></i>
                                <span>Акция действует до 15 декабря</span>
                            </div>
                        </div>
                    </div>
                    </div>
                </div>
    
                <!-- Месячная акция -->
                <div class="promo-card">
                    <div class="promo-card-inner">
                        <div class="promo-visual">
                            <div class="promo-badge monthly">МЕСЯЦ СКИДОК</div>
                            <div class="promo-icon">
                                <i class="fas fa-star"></i>
                            </div>
                            <h2 class="promo-title">Профессиональные наборы</h2>
                            <p class="promo-subtitle">Все для идеального маникюра в одном наборе</p>
                        </div>
                        
                        <div class="promo-content">
                            <div class="category-title">
                                <i class="fas fa-crown"></i>
                                <span>Категория: Профессиональные наборы</span>
                            </div>
                            
                            <div class="discount-section">
                                <div class="discount-badge">-20%</div>
                                <div class="discount-text">+ дополнительные бонусы при покупке</div>
                            </div>
                            
                            <!-- Многоуровневая система скидок -->
                            <div class="conditions">
                                <div class="conditions-title">
                                    <i class="fas fa-layer-group"></i>
                                    <span>Многоуровневые скидки:</span>
                                </div>
                                <ul class="conditions-list">
                                    <li>
                                        <i class="fas fa-check-circle"></i>
                                        <span><strong>Базовый набор:</strong> -20% + бесплатная доставка</span>
                                    </li>
                                    <li>
                                        <i class="fas fa-check-circle"></i>
                                        <span><strong>Расширенный набор:</strong> -25% + 2 бесплатных лака</span>
                                    </li>
                                </ul>
                            </div>
                            
                            <!-- Дополнительные бонусы -->
                            <div class="conditions">
                                <div class="conditions-title">
                                    <i class="fas fa-gift"></i>
                                    <span>Дополнительные бонусы:</span>
                                </div>
                                <ul class="conditions-list">
                                    <li>
                                        <i class="fas fa-video"></i>
                                        <span>Доступ к видео-урокам по нейл-арту</span>
                                    </li>
                                </ul>
                            </div>
                            
                            <div class="action-section">
                                <button class="promo-button">
                                    <a href="catalog.php">
                                    <i class="fas fa-box-open"></i>
                                    Смотреть все наборы</a>
                                </button>
                            </div>
                            <div class="promo-period">
                                <i class="far fa-calendar-alt"></i>
                                <span>Акция действует весь месяц</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Типы акций -->
    <section class="promo-types">
        <div class="container">
            <h2 class="text-center">Виды акций</h2>
            <div class="types-grid">
                <div class="type-card daily">
                    <div class="type-icon">🔥</div>
                    <h3>Акция дня</h3>
                    <p>Ежедневные горячие предложения с большими скидками</p>
                </div>
                <div class="type-card weekly">
                    <div class="type-icon">📅</div>
                    <h3>Недельные акции</h3>
                    <p>Специальные предложения, действующие всю неделю</p>
                </div>
                <div class="type-card monthly">
                    <div class="type-icon">📊</div>
                    <h3>Месячные кампании</h3>
                    <p>Долгосрочные акции на популярные категории товаров</p>
                </div>
                <div class="type-card seasonal">
                    <div class="type-icon">🎄</div>
                    <h3>Сезонные предложения</h3>
                    <p>Акции к праздникам и сменам сезонов</p>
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
    // Функция для удаления акции дня по истечении времени
    function checkAndRemoveExpiredPromo() {
        const dailyPromo = document.getElementById('daily-promo');
        const timerElement = document.querySelector('.timer-numbers');
        
        if (!dailyPromo || !timerElement) return;
        
        // Получаем оставшееся время из таймера
        const timeString = timerElement.textContent;
        const [hours, minutes, seconds] = timeString.split(':').map(Number);
        
        // Если время истекло (00:00:00 или отрицательное)
        if (hours <= 0 && minutes <= 0 && seconds <= 0) {
            // Добавляем анимацию исчезновения
            dailyPromo.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            dailyPromo.style.opacity = '0';
            dailyPromo.style.transform = 'translateY(-20px)';
            
            // Удаляем элемент после анимации
            setTimeout(() => {
                dailyPromo.remove();
                
                // Можно показать сообщение или другую акцию вместо удаленной
                showPromoEndedMessage();
            }, 500);
        }
    }
    
    // Функция для показа сообщения об окончании акции
    function showPromoEndedMessage() {
        const promoContainer = document.querySelector('.promo-cards-container') || 
                              document.querySelector('.container').querySelector('.promo-card').parentElement;
        
        const endedMessage = document.createElement('div');
        endedMessage.className = 'promo-ended-message';
        endedMessage.innerHTML = `
            <div class="promo-card">
                <div class="promo-card-inner">
                    <div class="promo-visual">
                        <div class="promo-badge">АКЦИЯ ЗАВЕРШЕНА</div>
                        <div class="promo-icon">
                            <i class="far fa-clock"></i>
                        </div>
                        <h2 class="promo-title">Акция дня завершена</h2>
                        <p class="promo-subtitle">Следите за новыми акциями!</p>
                    </div>
                    <div class="promo-content">
                        <div class="action-section">
                            <button class="promo-button">
                                <a href="catalog.php">
                                <i class="fas fa-shopping-bag"></i>
                                Посмотреть другие товары</a>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        // Вставляем сообщение перед другими акциями
        promoContainer.insertBefore(endedMessage, promoContainer.firstChild);
        
        // Анимация появления нового сообщения
        setTimeout(() => {
            endedMessage.style.opacity = '1';
            endedMessage.style.transform = 'translateY(0)';
        }, 50);
    }

    // Таймер обратного отсчета
    function updateTimer() {
        const timerElements = document.querySelectorAll('.timer-numbers');
        let allTimersExpired = true;
        
        timerElements.forEach(timer => {
            // Получаем текущее время из таймера или устанавливаем начальное
            let timeString = timer.textContent;
            let [hours, minutes, seconds] = timeString.split(':').map(Number);
            
            // Уменьшаем время на 1 секунду
            seconds--;
            
            if (seconds < 0) {
                seconds = 59;
                minutes--;
                
                if (minutes < 0) {
                    minutes = 59;
                    hours--;
                    
                    if (hours < 0) {
                        hours = 0;
                        minutes = 0;
                        seconds = 0;
                    }
                }
            }
            
            // Обновляем отображение таймера
            timer.textContent = `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
            
            // Проверяем, истекло ли время
            if (hours > 0 || minutes > 0 || seconds > 0) {
                allTimersExpired = false;
            }
        });
        
        // Проверяем и удаляем просроченные акции
        checkAndRemoveExpiredPromo();
        
        return allTimersExpired;
    }

    // Запускаем таймер
    let timerInterval = setInterval(() => {
        const allExpired = updateTimer();
        
        // Если все таймеры истекли, останавливаем интервал
        if (allExpired) {
            clearInterval(timerInterval);
        }
    }, 1000);

    // Анимация появления карточек
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);

    document.querySelectorAll('.promo-card, .type-card').forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(card);
    });

    // Дополнительно: автоматическое удаление через заданное время (на всякий случай)
    setTimeout(() => {
        checkAndRemoveExpiredPromo();
    }, 7 * 60 * 60 * 1000); // 7 часов (можно настроить под ваше начальное время)
</script>
</body>
</html>
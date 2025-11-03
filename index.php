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
    <title>NailShop - Профессиональные материалы для безупречного маникюра</title>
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
        
        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, var(--soft-pink) 0%, var(--lavender) 100%);
            padding: 6rem 0;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100"><rect width="100" height="100" fill="none"/><circle cx="50" cy="50" r="2" fill="white" opacity="0.2"/></svg>');
            background-size: 100px 100px;
        }
        
        .hero-content {
            position: relative;
            z-index: 1;
            max-width: 800px;
            margin: 0 auto;
        }
        
        .hero h1 {
            font-size: 3rem;
            margin-bottom: 1.5rem;
            color: var(--text-color);
        }
        
        .hero p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            color: var(--dark-gray);
        }
        
        /* Преимущества */
        .advantages {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 80px 0;
            position: relative;
            overflow: hidden;
        }

        .advantages::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--accent-color), transparent);
        }

        .advantages-title {
            text-align: center;
            font-size: 2.5rem;
            font-weight: 600;
            margin-bottom: 60px;
            color: var(--text-color);
            font-family: 'Playfair Display', serif;
        }

        .advantages-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 40px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .advantage-item {
            background: white;
            padding: 40px 30px;
            border-radius: 16px;
            text-align: center;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .advantage-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
            transition: left 0.5s ease;
        }

        .advantage-item:hover::before {
            left: 100%;
        }

        .advantage-item:hover {
            transform: translateY(-8px);
            box-shadow: 0 16px 48px rgba(0, 0, 0, 0.12);
        }

        .advantage-icon-wrapper {
            width: 80px;
            height: 80px;
            margin: 0 auto 25px;
            background: linear-gradient(135deg, var(--accent-color), #ff6b9d);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .advantage-icon-wrapper::after {
            content: '';
            position: absolute;
            top: -4px;
            left: -4px;
            right: -4px;
            bottom: -4px;
            background: linear-gradient(135deg, var(--accent-color), #ff6b9d);
            border-radius: 50%;
            z-index: -1;
            opacity: 0.3;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); opacity: 0.3; }
            50% { transform: scale(1.05); opacity: 0.2; }
            100% { transform: scale(1); opacity: 0.3; }
        }

        .advantage-icon-wrapper i {
            font-size: 2rem;
            color: white;
        }

        .advantage-title {
            font-size: 1.4rem;
            font-weight: 600;
            margin-bottom: 15px;
            color: var(--text-color);
            font-family: 'Playfair Display', serif;
        }

        .advantage-text {
            color: var(--dark-gray);
            line-height: 1.6;
            font-size: 1rem;
            margin: 0;
        }
        
        /* Категории */
        .categories-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
        }
        
        .category-item {
            position: relative;
            height: 250px;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        .category-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .category-item:hover img {
            transform: scale(1.05);
        }
        
        .category-name {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            padding: 1rem;
            background: linear-gradient(to top, rgba(0,0,0,0.7), transparent);
            color: var(--white);
            font-weight: 500;
        }
        
        /* Хиты продаж и новинки */
        .products-section {
            background-color: var(--light-gray);
        }
        
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 2rem;
        }
        
        .product-card {
            background-color: var(--white);
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        
        .product-card:hover {
            transform: translateY(-5px);
        }
        
        .product-image {
            height: 200px;
            overflow: hidden;
            position: relative;
            flex-shrink: 0; /* Запрещаем сжатие изображения */
        }
        
        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover; /* Важно: обрезает изображение по размеру контейнера */
            display: block;
            transition: transform 0.3s ease;
        }

        .product-card:hover .product-image img {
            transform: scale(1.05);
        }
        
        .product-info {
            padding: 1.5rem;
            flex-grow: 1; /* Занимает оставшееся пространство */
            display: flex;
            flex-direction: column;
            min-height: 120px; /* Минимальная высота для текста */
        }
        
        .product-name {
            font-weight: 500;
            margin-bottom: 0.5rem;
            flex-grow: 1;
        }
        
        .product-price {
            font-weight: 600;
            color: var(--accent-color);
            margin-bottom: 0;
            margin-top: auto; /* Прижимает цену к низу */
        }
        
        /* О нас */
        .about-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            align-items: center;
        }
        
        .about-image {
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }
        
        .about-image img {
            width: 100%;
            height: auto;
            display: block;
        }
        
        .about-text {
            padding-right: 1rem;
        }
        
        /* Отзывы */
        .reviews {
            background-color: var(--light-gray);
        }
        
        .reviews-carousel {
            position: relative;
            max-width: 800px;
            margin: 0 auto;
            overflow: hidden;
        }
        
        .reviews-track {
            display: flex;
            transition: transform 0.5s ease;
        }
        
        .review-item {
            min-width: 100%;
            padding: 2rem;
            background-color: var(--white);
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            text-align: center;
        }
        
        .review-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            overflow: hidden;
            margin: 0 auto 1rem;
        }
        
        .review-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .review-name {
            font-weight: 500;
            margin-bottom: 0.5rem;
        }
        
        .review-text {
            font-style: italic;
            color: var(--dark-gray);
        }
        
        .carousel-controls {
            display: flex;
            justify-content: center;
            margin-top: 2rem;
        }
        
        .carousel-btn {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            margin: 0 1rem;
            color: var(--accent-color);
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
            
            .hero h1 {
                font-size: 2.2rem;
            }
            
            .about-container {
                grid-template-columns: 1fr;
            }
            
            .about-text {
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

    <!-- Hero Section -->
    <section class="hero">
        <div class="container hero-content">
            <h1>Профессиональные материалы для безупречного маникюра</h1>
            <p>Только проверенные бренды и качественная продукция для создания идеального маникюра</p>
            <a href="catalog.php" class="btn">Смотреть каталог</a>
        </div>
    </section>

    <!-- Преимущества -->
    <section class="advantages">
        <div class="container">
            <h2 class="advantages-title">Почему выбирают NailShop</h2>
            <div class="advantages-grid">
                <div class="advantage-item">
                    <div class="advantage-icon-wrapper">
                        <i class="fas fa-truck"></i>
                    </div>
                    <h3 class="advantage-title">Бесплатная доставка</h3>
                    <p class="advantage-text">От 3000 рублей по всей России</p>
                </div>
                <div class="advantage-item">
                    <div class="advantage-icon-wrapper">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3 class="advantage-title">100% оригинальная продукция</h3>
                    <p class="advantage-text">Гарантия подлинности всех товаров</p>
                </div>
                <div class="advantage-item">
                    <div class="advantage-icon-wrapper">
                        <i class="fas fa-gem"></i>
                    </div>
                    <h3 class="advantage-title">Проверенные бренды</h3>
                    <p class="advantage-text">Работаем с лучшими производителями</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Популярные категории -->
    <section class="categories">
        <div class="container">
            <h2>Популярные категории</h2>
            <div class="categories-grid">
                <a href="catalog.php" class="category-item">
                    <img src="foto/index/geli.avif" alt="Гели-лаки">
                    <div class="category-name">Гели-лаки</div>
                </a>
                <a href="catalog.php" class="category-item">
                    <img src="foto/index/baza.avif" alt="База и топ">
                    <div class="category-name">База и топ</div>
                </a>
                <a href="catalog.php" class="category-item">
                    <img src="foto/index/insrt.avif" alt="Инструменты">
                    <div class="category-name">Инструменты</div>
                </a>
                <a href="catalog.php" class="category-item">
                    <img src="foto/index/narash.avif" alt="Наращивание">
                    <div class="category-name">Наращивание</div>
                </a>
            </div>
        </div>
    </section>

    <!-- Хиты продаж -->
    <section class="products-section">
        <div class="container">
            <h2>Хиты продаж</h2>
            <div class="products-grid">
                <div class="product-card">
                    <div class="product-image">
                        <img src="foto/index/Luxio.avif" alt="Гель-лак Премиум">
                    </div>
                    <div class="product-info">
                        <div class="product-name">Гель-лак "Премиум Коллекция"</div>
                        <div class="product-price">1 290 ₽</div>
                    </div>
                </div>
                <div class="product-card">
                    <div class="product-image">
                        <img src="foto/index/Luxio-gel.avif" alt="База гелевая">
                    </div>
                    <div class="product-info">
                        <div class="product-name">База гелевая "Профессионал"</div>
                        <div class="product-price">890 ₽</div>
                    </div>
                </div>
                <div class="product-card">
                    <div class="product-image">
                        <img src="foto/index/Инструменты-для-маникюра.avif" alt="Набор инструментов">
                    </div>
                    <div class="product-info">
                        <div class="product-name">Набор инструментов "Мастер"</div>
                        <div class="product-price">2 450 ₽</div>
                    </div>
                </div>
                <div class="product-card">
                    <div class="product-image">
                        <img src="foto/index/Матовый-топ-L’ALA.avif" alt="Топ матовый">
                    </div>
                    <div class="product-info">
                        <div class="product-name">Топ матовый "Идеальный финиш"</div>
                        <div class="product-price">950 ₽</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Новинки -->
    <section class="products">
        <div class="container">
            <h2>Новинки</h2>
            <div class="products-grid">
                <div class="product-card">
                    <div class="product-image">
                        <img src="foto/index/neon.avif" alt="Гель-лак новинка">
                    </div>
                    <div class="product-info">
                        <div class="product-name">Гель-лак "Неоновая коллекция"</div>
                        <div class="product-price">1 350 ₽</div>
                    </div>
                </div>
                <div class="product-card">
                    <div class="product-image">
                        <img src="foto/index/powder.avif" alt="Пудра для дизайна">
                    </div>
                    <div class="product-info">
                        <div class="product-name">Пудра для дизайна "Металлик"</div>
                        <div class="product-price">1 150 ₽</div>
                    </div>
                </div>
                <div class="product-card">
                    <div class="product-image">
                        <img src="foto/index/Nails.avif" alt="Кисти для дизайна">
                    </div>
                    <div class="product-info">
                        <div class="product-name">Набор кистей "Арт-дизайн"</div>
                        <div class="product-price">1 890 ₽</div>
                    </div>
                </div>
                <div class="product-card">
                    <div class="product-image">
                        <img src="foto/index/lamp.avif" alt="Лампа UV/LED">
                    </div>
                    <div class="product-info">
                        <div class="product-name">Лампа UV/LED "Профи 48W"</div>
                        <div class="product-price">3 990 ₽</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- О нас -->
    <section class="about">
        <div class="container about-container">
            <div class="about-image">
                <img src="foto/index/master.avif" alt="О NailShop">
            </div>
            <div class="about-text">
                <h2>О NailShop</h2>
                <p>Мы - команда профессионалов, которая более 5 лет предоставляет качественные материалы для маникюра как для домашнего использования, так и для салонов красоты.</p>
                <p>Наша философия - это сочетание высокого качества продукции, доступных цен и профессионального подхода к каждому клиенту.</p>
                <p>Мы тщательно отбираем бренды, с которыми работаем, чтобы предложить вам только лучшее.</p>
                <a href="about.php" class="btn">Подробнее о нас</a>
            </div>
        </div>
    </section>

    <!-- Отзывы -->
    <section class="reviews">
        <div class="container">
            <h2>Отзывы наших клиентов</h2>
            <div class="reviews-carousel">
                <div class="reviews-track">
                    <div class="review-item">
                        <div class="review-avatar">
                            <img src="foto/index/anna.avif" alt="Анна">
                        </div>
                        <div class="review-name">Анна</div>
                        <div class="review-text">"Пользуюсь продукцией NailShop уже больше года. Качество всегда на высоте, доставка быстрая. Особенно нравятся их гель-лаки - стойкость просто потрясающая!"</div>
                    </div>
                    <div class="review-item">
                        <div class="review-avatar">
                            <img src="foto/index/maria.avif" alt="Мария">
                        </div>
                        <div class="review-name">Мария</div>
                        <div class="review-text">"Как владелец салона красоты, я очень требовательна к качеству материалов. NailShop - мой надежный партнер уже 3 года. Всегда оригинальная продукция и отличный сервис."</div>
                    </div>
                    <div class="review-item">
                        <div class="review-avatar">
                            <img src="foto/index/elena.avif" alt="Елена">
                        </div>
                        <div class="review-name">Елена</div>
                        <div class="review-text">"Недавно начала делать маникюр дома и обратилась в NailShop за советом. Мне помогли подобрать все необходимое, теперь делаю профессиональный маникюр не выходя из дома!"</div>
                    </div>
                </div>
                <div class="carousel-controls">
                    <button class="carousel-btn prev">❮</button>
                    <button class="carousel-btn next">❯</button>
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
        // Простой скрипт для карусели отзывов
        document.addEventListener('DOMContentLoaded', function() {
            const track = document.querySelector('.reviews-track');
            const items = document.querySelectorAll('.review-item');
            const prevBtn = document.querySelector('.carousel-btn.prev');
            const nextBtn = document.querySelector('.carousel-btn.next');
            let currentIndex = 0;
            
            function updateCarousel() {
                track.style.transform = `translateX(-${currentIndex * 100}%)`;
            }
            
            prevBtn.addEventListener('click', function() {
                currentIndex = (currentIndex > 0) ? currentIndex - 1 : items.length - 1;
                updateCarousel();
            });
            
            nextBtn.addEventListener('click', function() {
                currentIndex = (currentIndex < items.length - 1) ? currentIndex + 1 : 0;
                updateCarousel();
            });
            
            // Автоматическое перелистывание каждые 5 секунд
            setInterval(function() {
                currentIndex = (currentIndex < items.length - 1) ? currentIndex + 1 : 0;
                updateCarousel();
            }, 5000);
        });

        document.addEventListener('DOMContentLoaded', function() {
            const burger = document.getElementById('burger');
            const mobileMenu = document.getElementById('mobileMenu');
            
            burger.addEventListener('click', function() {
                this.classList.toggle('active');
                mobileMenu.classList.toggle('active');
                
                // Блокировка скролла при открытом меню
                if (mobileMenu.classList.contains('active')) {
                    document.body.style.overflow = 'hidden';
                } else {
                    document.body.style.overflow = 'auto';
                }
            });
            
            // Закрытие меню при клике на ссылку
            const mobileLinks = mobileMenu.querySelectorAll('a');
            mobileLinks.forEach(link => {
                link.addEventListener('click', function() {
                    burger.classList.remove('active');
                    mobileMenu.classList.remove('active');
                    document.body.style.overflow = 'auto';
                });
            });
            
            // Закрытие меню при изменении размера окна
            window.addEventListener('resize', function() {
                if (window.innerWidth > 768) {
                    burger.classList.remove('active');
                    mobileMenu.classList.remove('active');
                    document.body.style.overflow = 'auto';
                }
            });
        });
    </script>
</body>
</html>
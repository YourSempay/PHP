<!doctype html>
<html lang="ru">

<head>

    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">
    <title>Хук - и суши!</title>

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&family=Pacifico&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }
|
        body {
            font-family: 'Montserrat', sans-serif;
            margin: 0;
            background: #fff7f2;
            color: #333;
            line-height: 1.6;
            scroll-behavior: smooth;
        }

        /* Заголовок */
        #headname1 {
            background-color: #ff6347;
            text-align: center;
            color: white;
            font-family: 'Pacifico', cursive;
            padding: 30px 20px;
            font-size: 36px;
            margin: -10px;

        }

        /* Навигаия */
        nav {
            background: #fff;
            display: flex;
            justify-content: center;
            gap: 40px;
            padding: 15px 0;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            border-radius: 0 0 20px 20px;
            z-index: 10;
        }

        nav a {
            text-decoration: none;
            color: #ff6347;
            font-weight: 600;
            font-size: 18px;
            position: relative;
            transition: color 0.3s;
        }
        nav a:hover,
        nav a:focus {
            color: #e5533c;
        }
        nav a::after {
            content: '';
            display: block;
            height: 3px;
            width: 0%;
            background: #ff6347;
            transition: width 0.3s;
            border-radius: 2px;
            position: absolute;
            left: 0;
            bottom: -6px;
        }
        nav a:hover::after {
            width: 100%;
        }

        /* Основа короч*/
        section {
            padding: 60px 20px 80px;
            max-width: 1200px;
            margin: 0 auto;
        }

        section h2 {
            text-align: center;
            margin-bottom: 40px;
            font-weight: 700;
            font-size: 36px;
            color: #ff6347;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
        }

        .menu {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            justify-content: center;
        }

        .roll-card {
            position: relative;
            background-color: #fff;
            border-radius: 15px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
            width: 280px;
            overflow: visible;
            transition: transform 0.6s, box-shadow 0.3s;

            cursor: pointer;
        }

        .roll-card:hover {
            transform: translateY(-8px) scale(1.1);
            box-shadow: 0 12px 25px rgba(0,0,0,0.15);


        }

        .roll-card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            display: block;
            filter: brightness(0.95);
            transition: filter 0.3s;
        }

        .roll-card:hover img {
            filter: brightness(1.05);
        }

        .roll-details {
            padding: 20px;
            text-align: center;
        }

        .roll-details h3 {
            margin: 0 0 15px;
            font-size: 24px;
            color: #ff6347;
            font-weight: 700;
            letter-spacing: 0.03em;
        }

        .price {
            font-weight: 700;
            font-size: 20px;
            margin-bottom: 20px;
            color: #555;
        }


        .discount-badge {
            position: absolute;
            top: 0;
            right: 0;
            width: 80px;
            height: 40px;
            background-color: #ff6347;
            border-radius: 40px;
            color: white;
            font-weight: 700;
            font-size: 14px;
            text-align: center;
            line-height: 40px;
            user-select: none;
            transform: rotate(25deg);

            box-shadow: 0 2px 6px rgba(255, 99, 71, 0.6);
            pointer-events: none;
            z-index: 1;
        }

        /*
        .discount-badge::after {
            content: "";
            border-radius: 40px;
            position: absolute;
            bottom: 0;
            left: 0;
            width: 40px;
            height: 40px;
            background-color: #ff6347;
            z-index: -1;
        }
        */

        .roll-card {
            position: relative;
        }

        .old-price {
            margin-left: 10px;
            color: #999;
            font-weight: 400;
            font-size: 16px;
            text-decoration: line-through;
        }

        .order-btn {
            display: inline-block;
            background-color: #ff6347;
            color: white;
            padding: 12px 25px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 600;
            font-size: 16px;
            box-shadow: 0 6px 10px rgba(255, 99, 71, 0.4);
            transition: background-color 0.3s, box-shadow 0.3s;
        }

        .order-btn:hover,
        .order-btn:focus {
            background-color: #e5533c;
            box-shadow: 0 8px 15px rgba(229, 83, 60, 0.6);
        }

        /* Контакты */
        #contacts p {
            text-align: center;
            font-size: 18px;
            margin: 10px 0;
            color: #444;
        }

        footer {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 20px;
            font-size: 16px;
            letter-spacing: 0.05em;
            user-select: none;
        }

        /* Flfbgyjcm */
        @media (max-width: 768px) {
            .menu {
                flex-direction: column;
                align-items: center;
            }
            .roll-card {
                width: 90%;
                max-width: 350px;
            }

            nav {
                gap: 25px;
            }
        }

        @media (max-width: 400px) {
            #headname1 {
                font-size: 32px;
                padding: 20px 10px;
            }
            section h2 {
                font-size: 28px;
            }
            nav a {
                font-size: 16px;
            }
            .order-btn {
                padding: 10px 20px;
                font-size: 14px;
            }
        }
    </style>

</head>
<body>

<header>
    <h1 id="headname1">
        Хук - и суши! <br> Самые вкусные роллы среди бойцовских рингов
    </h1>
</header>


<header>
    <nav>
        <a href="#menu">Меню</a>
        <a href="#reviews">Отзывы</a>
        <a href="#contacts">Контакты</a>
        <a href="/public/calculator.php">Калькулятор</a>
    </nav>
</header>

<!-- меню -->
<section id="menu">
    <h2>Наши роллы и сеты роллов</h2>
    <div class="menu">
        <div class="roll-card">
            <div class="discount-badge">-20%</div>
            <img src="https://www.bakenroll.az/ru/image/tamaqo-min.jpg" alt="Ролл Калифорния">
            <div class="roll-details">
                <h3>Эби Темпура</h3>
                <div class="price">
                    350 ₽
                    <span class="old-price">420 ₽</span>
                </div>
                <a href="#order" class="order-btn">Заказать</a>
            </div>
        </div>

        <div class="roll-card">
            <div class="discount-badge">-10%</div>
            <img src="https://www.bakenroll.az/ru/image/taki-roll.jpg" alt="Ролл Филадельфия">
            <div class="roll-details">
                <h3>Айрис Суджу</h3>
                <div class="price">
                    400 ₽
                    <span class="old-price">440 ₽</span>
                </div>
                <a href="#order" class="order-btn">Заказать</a>
            </div>
        </div>

        <div class="roll-card">
            <img src="https://www.bakenroll.az/ru/image/cuka-roll-retush.jpg" alt="Ролл Спайси Тунец">
            <div class="roll-details">
                <h3>Спайси Тунец</h3>
                <div class="price">420 ₽</div>
                <a href="#order" class="order-btn">Заказать</a>
            </div>
        </div>

        <div class="roll-card">
            <div class="discount-badge">-15%</div>
            <img src="https://www.bakenroll.az/ru/image/california-crab-roll.jpg" alt="Ролл Эби Темпура">
            <div class="roll-details">
                <h3>Филадельфия</h3>
                <div class="price">
                    430 ₽
                    <span class="old-price">495 ₽</span>
                </div>
                <a href="#order" class="order-btn">Заказать</a>
            </div>
        </div>

        <div class="roll-card">
            <div class="discount-badge">-25%</div>
            <img src="https://www.bakenroll.az/ru/image/roll-kaliforniya-khot.jpg" alt='Сет "Большой ролл-микс"'>
            <div class="roll-details">
                <h3>Эби Нойрис</h3>
                <div class="price">
                    650 ₽
                    <span class="old-price">813 ₽</span>
                </div>
                <a href="#order" class="order-btn">Заказать</a>
            </div>
        </div>

        <div class="roll-card">
            <div class="discount-badge">-20%</div>
            <img src="https://www.bakenroll.az/ru/image/amerika-hot-roll.jpg" alt='Сет "Супер роллы"'>
            <div class="roll-details">
                <h3>Акидю Темпура</h3>
                <div class="price">
                    600 ₽
                    <span class="old-price">720 ₽</span>
                </div>
                <a href="#order" class="order-btn">Заказать</a>
            </div>
        </div>

        <div class="roll-card">
            <img src="https://www.bakenroll.az/ru/image/bonito-roll.jpg" alt='Набор "Ассорти"'>
            <div class="roll-details">
                <h3>Ля Креветка</h3>
                <div class="price">790 ₽</div>
                <a href="#order" class="order-btn">Заказать</a>
            </div>
        </div>


        <div class="roll-card">
            <div class="discount-badge">-30%</div>
            <img src="https://www.bakenroll.az/ru/image/maki-with-smoked-eel.jpg" alt="Ролл Маки с копченым угрем">
            <div class="roll-details">
                <h3>Маки с копченым угрем</h3>
                <div class="price">
                    450 ₽
                    <span class="old-price">585 ₽</span>
                </div>
                <a href="#order" class="order-btn">Заказать</a>
            </div>
        </div>

        <div class="roll-card">
            <div class="discount-badge">-15%</div>
            <img src="https://www.bakenroll.az/ru/image/midori-goryachiy-roll-s-krevetkami.jpg" alt="Горячий ролл Мидори с креветками">
            <div class="roll-details">
                <h3>Горячий ролл Мидори с креветками</h3>
                <div class="price">
                    480 ₽
                    <span class="old-price">552 ₽</span>
                </div>
                <a href="#order" class="order-btn">Заказать</a>
            </div>
        </div>

    </div>
</section>

<section id="reviews">
    <h2>Отзывы</h2>
    <p style="text-align:center; max-width:600px; margin: 0 auto; color:#555;">
        «Очень вкусные роллы и быстрая доставка. Рекомендую всем любителям качественной продукции!» - Анастасия<br><br>
        «Отличное качество и лучшие цены. Просто супер!» - Иван
    </p>
</section>

<!-- контактс -->
<section id="contacts" style="max-width:800px; margin:auto;">
    <h2>Контакты</h2>
    <p>Телефон: <a href="tel:+79144567890" style="color:#ff6347; text-decoration:none;">+7 914 456 78 90</a></p>
    <p>Адрес: Владивосток, Бородинская 16</p>
    <p>Работаем ежедневно с 10:00 до 22:00</p>
</section>

<footer>
    <p>&copy; 2025 Доставка роллов. Все права защищены.</p>
</footer>

</body>
</html>
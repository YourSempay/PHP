<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Вход в аккаунт администратора</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            color: #333;
        }
        /* Заголовок */
        header {
            background-color: #fff;
            padding: 20px;
            text-align: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 40px;
        }
        header h1 {
            font-size: 36px;
            color: #ff6347;
            margin: 0;
            letter-spacing: 0.02em;
        }
        /* Основнf */
        .container {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        /* формы входа */
        .login-card {
            background-color: #fff;
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
            max-width: 400px;
            width: 100%;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .login-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 24px rgba(0,0,0,0.3);
        }
        /* Заголовок формы входа */
        .login-card h2 {
            margin-bottom: 20px;
            font-size: 28px;
            color: #ff6347;
            text-align: center;
        }
        /* Формы*/
        form {
            display: flex;
            flex-direction: column;
        }
        label {
            margin-bottom: 8px;
            font-weight: 600;
        }
        input[type="text"],
        input[type="password"] {
            padding: 12px 15px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 30px;
            font-size: 16px;
            outline: none;
            transition: border-color 0.3s;
        }
        input[type="text"]:focus,
        input[type="password"]:focus {
            border-color: #ff6347;
        }
        /* Кнопка входа */
        .login-btn {
            padding: 12px 25px;
            background-color: #ff6347;
            color: white;
            border: none;
            border-radius: 30px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s, box-shadow 0.3s;
            align-self: center;
        }
        .login-btn:hover,
        .login-btn:focus {
            background-color: #e5533c;
            box-shadow: 0 6px 10px rgba(229, 83, 60, 0.4);
            outline: none;
        }
        /* Подсказки и ссылки */
        .footer {
            text-align: center;
            padding: 15px;
            font-size: 14px;
            color: #555;
        }
        /* Адаптивность */
        @media (max-width: 500px) {
            .login-card {
                padding: 20px 25px;
            }
            header h1 {
                font-size: 28px;
            }
            .login-card h2 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>

<header>
    <h1>Административная панель</h1>
</header>

<div class="container">
    <div class="login-card">
        <h2>Войти в аккаунт</h2>
        <form action="/admin_login" method="POST">
            <label for="username">Логин</label>
            <input type="text" id="username" name="username" required placeholder="Введите логин" />

            <label for="password">Пароль</label>
            <input type="password" id="password" name="password" required placeholder="Введите пароль" />

            <button type="submit" class="login-btn">Войти</button>
        </form>
    </div>
</div>

<div class="footer">
    <p>&copy; 2025 Доставка роллов. Все права защищены.</p>
</div>

</body>
</html>
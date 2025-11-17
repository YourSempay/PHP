

<?php
$result = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $num1 = isset($_POST['num1']) ? trim($_POST['num1']) : '';
    $num2 = isset($_POST['num2']) ? trim($_POST['num2']) : '';
    $operation = isset($_POST['operation']) ? $_POST['operation'] : '';

    if (is_numeric($num1) && is_numeric($num2)) {
        $n1 = floatval($num1);
        $n2 = floatval($num2);
        switch ($operation) {
            case '+':
                $res = $n1 + $n2;
                break;
            case '-':
                $res = $n1 - $n2;
                break;
            case '*':
                $res = $n1 * $n2;
                break;
            case '/':
                if ($n2 == 0) {
                    $result = 'Ошибка: деление на ноль.';
                } else {
                    $res = $n1 / $n2;
                }
                break;
            default:
                $result = 'Неизвестная операция.';
        }
        if (!$result) {
            $result = "Результат: " . $res;
        }
    } else {
        $result = 'Пожалуйста, введите оба числа.';
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8" />
    <title>PHP калькуляятор</title>

    <style>


        #headname1 {
            font-family: Arial, sans-serif;
            background-color: #ff6347;
            text-align: center;
            color: white;
            padding: 70px 200px;
            font-size: 40px;
            margin: -8px;

        }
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
        body{
            background: #f4f4f4;
        }
        body1 {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px;
            margin: 200px;
        }

        form {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        input[type="number"], select {
            padding: 10px;
            font-size: 16px;
            border: 2px solid #ddd;
            border-radius: 8px;
            width: 200px;
        }
        button {
            padding: 12px;
            font-size: 16px;
            background-color: #ff6347;
            color: #fff;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.3s;
        }
        button:hover {
            background-color: #e5533c;
        }
        .result {
            margin-top: 20px;
            font-size: 18px;
            color: #333;
        }
        @media(max-width: 300px){
            form {
                width: 100%;
                padding: 10px;
            }
        }
    </style>
</head>
<body>

<header>
    <h1 id="headname1">
        ДА-ДА КАЛЬКУЛЯТОР В МАГАЗИНЕ СУШИ
    </h1>
</header>

<header>
    <nav>
        <a href="/public/index.php">Меню</a>
    </nav>
</header>
<body1>
    <form method="post" action="">
        <input type="number" name="num1" placeholder="Число 1" required value="<?php echo isset($num1) ? htmlspecialchars($num1) : ''; ?>" />
        <select name="operation" required>
            <option value="+" <?php if(isset($operation) && $operation=="+") echo "selected"; ?>>+</option>
            <option value="-" <?php if(isset($operation) && $operation=="-") echo "selected"; ?>>−</option>
            <option value="*" <?php if(isset($operation) && $operation=="*") echo "selected"; ?>>×</option>
            <option value="/" <?php if(isset($operation) && $operation=="/") echo "selected"; ?>>÷</option>
        </select>
        <input type="number" name="num2" placeholder="Число 2" required value="<?php echo isset($num2) ? htmlspecialchars($num2) : ''; ?>" />
        <button type="submit">Вычислить</button>
    </form>

    <div class="result"><?php echo htmlspecialchars($result); ?></div>

</body1>

</body>
</html>
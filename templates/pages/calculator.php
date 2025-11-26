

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
<?php include_once ('../headercalc.php');?>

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

<?php include_once ('../footer.php');?>

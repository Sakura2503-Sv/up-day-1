<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Анализ списка покупок</title>
    <style>
        body { font-family: Calibri, sans-serif; margin: 40px; background: #f4f6f8; }
        .card { background: white; padding: 25px; border-radius: 8px; max-width: 500px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        h2 { color: #1b365d; margin-top: 0; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #1b365d; }
        input[type="text"] { width: 100%; padding: 8px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        button { background: #1b365d; color: white; border: none; padding: 10px 15px; border-radius: 4px; cursor: pointer; font-size: 15px; }
        button:hover { background: #2b547e; }
        .result { margin-top: 20px; padding: 15px; background: #e8f0fe; border-left: 4px solid #1b365d; border-radius: 4px; line-height: 1.6; }
        code { background: #fff; padding: 2px 6px; border-radius: 3px; font-weight: bold; color: #1b365d; }
    </style>
</head>
<body>

<div class="card">
    <h2>Анализ списка покупок</h2>

    <form method="POST" action="">
        <div class="form-group">
            <label for="data">Список покупок (товар:цена через запятую):</label>
            <input type="text" id="data" name="data" value="<?= htmlspecialchars($_POST['data'] ?? 'молоко:80, хлеб:45, сыр:320, яблоки:150, кофе:540') ?>" required>
        </div>
        <button type="submit">Рассчитать отчёт</button>
    </form>

    <?php
    // 5. Собственная функция форматирования цены
    function formatPrice($p) {
        return $p . " руб.";
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // 1. Получаем строку из формы
        $data = $_POST['data'];

        // 3. Создаём два массива
        $names = [];
        $prices = [];

        // 2. Разделяем строку по запятым, а в цикле — по двоеточию с trim()
        foreach (explode(",", $data) as $item) {
            $parts = explode(":", trim($item));
            if (count($parts) === 2) {
                $names[] = trim($parts[0]);
                $prices[] = (int)trim($parts[1]);
            }
        }

        if (!empty($prices)) {
            // 4. Вычисляем сумму, максимум, минимум и среднюю цену
            $sum = array_sum($prices);
            $max = max($prices);
            $min = min($prices);
            $avg = round($sum / count($prices));

            echo '<div class="result">';
            echo "Общая сумма: <code>" . formatPrice($sum) . "</code><br>";
            echo "Самый дорогой товар: <code>" . formatPrice($max) . "</code><br>";
            echo "Самый дешёвый товар: <code>" . formatPrice($min) . "</code><br>";
            echo "Средняя цена: <code>" . formatPrice($avg) . "</code><br><br>";

            // 6. Сортируем товары по алфавиту и выводим одной строкой через запятую
            sort($names);
            echo "Список товаров по алфавиту: <code>" . implode(", ", $names) . "</code>";
            echo '</div>';
        }
    }
    ?>
</div>

</body>
</html>
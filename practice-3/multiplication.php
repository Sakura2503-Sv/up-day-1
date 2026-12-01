<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Генератор таблицы умножения</title>
    <style>
        body { font-family: Calibri, sans-serif; margin: 40px; background: #f4f6f8; }
        .card { background: white; padding: 25px; border-radius: 8px; max-width: 450px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        h2 { color: #1b365d; margin-top: 0; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #1b365d; }
        select { width: 100%; padding: 8px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        button { background: #1b365d; color: white; border: none; padding: 10px 15px; border-radius: 4px; cursor: pointer; font-size: 15px; }
        button:hover { background: #2b547e; }
        .result { margin-top: 20px; padding: 15px; background: #e8f0fe; border-left: 4px solid #1b365d; border-radius: 4px; line-height: 1.6; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; background: #fff; }
        th, td { padding: 8px; text-align: center; border: 1px solid #ccc; }
    </style>
</head>
<body>

<div class="card">
    <h2>Таблица умножения</h2>
    <form method="GET" action="">
        <div class="form-group">
            <label for="n">Выберите число:</label>
            <select id="n" name="n">
                <?php
                $selectedN = isset($_GET['n']) ? (int)$_GET['n'] : 2;
                for ($i = 2; $i <= 9; $i++) {
                    $sel = ($i === $selectedN) ? 'selected' : '';
                    echo "<option value='$i' $sel>$i</option>";
                }
                ?>
            </select>
        </div>
        <button type="submit">Показать</button>
    </form>

    <div class="result">
        <?php
        if (isset($_GET['n'])) {
            $n = (int)$_GET['n'];
            echo "<h3>Таблица умножения на $n</h3>";
            echo "<table>";
            echo "<tr><th>Выражение</th><th>Результат</th></tr>";
            for ($i = 1; $i <= 10; $i++) {
                $res = $n * $i;
                // Строки с чётным результатом выделяем цветом
                $bg = ($res % 2 == 0) ? "style='background:#ffe9d2'" : "";
                echo "<tr $bg><td>{$n} × {$i}</td><td><b>{$res}</b></td></tr>";
            }
            echo "</table>";
        } else {
            echo "Выберите число и нажмите «Показать».";
        }
        ?>
    </div>
</div>

</body>
</html>
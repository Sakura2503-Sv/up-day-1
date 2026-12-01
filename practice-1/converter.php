<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Конвертер валют</title>
    <style>
        body { font-family: Calibri, sans-serif; margin: 40px; background: #f4f6f8; }
        .card { background: white; padding: 25px; border-radius: 8px; max-width: 400px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #1b365d; }
        input[type="number"] { width: 100%; padding: 8px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        button { background: #1b365d; color: white; border: none; padding: 10px 15px; border-radius: 4px; cursor: pointer; font-size: 16px; }
        button:hover { background: #2b547e; }
        .result { margin-top: 20px; padding: 15px; background: #e8f0fe; border-left: 4px solid #1b365d; border-radius: 4px; }
    </style>
</head>
<body>

<div class="card">
    <h2>Конвертер валют с комиссией</h2>
    <form method="GET" action="">
        <div class="form-group">
            <label for="rub">Сумма в рублях:</label>
            <input type="number" step="any" id="rub" name="rub" value="<?= $_GET['rub'] ?? 15000 ?>" required>
        </div>
        <div class="form-group">
            <label for="usdRate">Курс доллара:</label>
            <input type="number" step="any" id="usdRate" name="usdRate" value="<?= $_GET['usdRate'] ?? 92.5 ?>" required>
        </div>
        <div class="form-group">
            <label for="eurRate">Курс евро:</label>
            <input type="number" step="any" id="eurRate" name="eurRate" value="<?= $_GET['eurRate'] ?? 99.8 ?>" required>
        </div>
        <button type="submit">Рассчитать</button>
    </form>

    <?php
    if (isset($_GET['rub']) && isset($_GET['usdRate']) && isset($_GET['eurRate'])) {
        $rub = (float)$_GET['rub'];
        $usdRate = (float)$_GET['usdRate'];
        $eurRate = (float)$_GET['eurRate'];
        if ($usdRate > 0 && $eurRate > 0) {
            // Расчёт с учётом комиссии 2% (умножаем на 0.98)
            $usd = ($rub / $usdRate) * 0.98;
            $eur = ($rub / $eurRate) * 0.98;

            $usdFormatted = round($usd, 2);
            $eurFormatted = round($eur, 2);

            echo '<div class="result">';
            echo "<strong>Результаты расчёта:</strong><br>";
            echo "{$rub} руб. = {$usdFormatted} долларов (с учётом комиссии)<br>";
            echo "{$rub} руб. = {$eurFormatted} евро (с учётом комиссии)<br>";

            // Проверка из 5 пункта задания
            if ($usd < 100) {
                echo "<br><span style='color: #d9534f; font-weight: bold;'>Сумма слишком мала для обмена</span>";
            }
            echo '</div>';
        } else {
            echo "<p style='color: red;'>Курс валюты должен быть больше нуля!</p>";
        }
    }
    ?>
</div>

</body>
</html>
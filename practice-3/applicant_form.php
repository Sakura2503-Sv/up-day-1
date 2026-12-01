<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Анкета абитуриента</title>
    <style>
        body { font-family: Calibri, sans-serif; margin: 40px; background: #f4f6f8; }
        .card { background: white; padding: 25px; border-radius: 8px; max-width: 480px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        h2 { color: #1b365d; margin-top: 0; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #1b365d; }
        input[type="text"], input[type="number"], select { width: 100%; padding: 8px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        .checkbox-group { display: flex; align-items: center; gap: 10px; }
        .checkbox-group input { width: auto; }
        button { background: #1b365d; color: white; border: none; padding: 10px 15px; border-radius: 4px; cursor: pointer; font-size: 15px; }
        button:hover { background: #2b547e; }
        .result { margin-top: 20px; padding: 15px; background: #e8f0fe; border-left: 4px solid #1b365d; border-radius: 4px; line-height: 1.6; }
        .error { color: red; margin-top: 10px; font-weight: bold; }
    </style>
</head>
<body>

<div class="card">
    <h2>Анкета абитуриента</h2>
    <form method="POST" action="">
        <div class="form-group">
            <label for="fio">ФИО:</label>
            <input type="text" id="fio" name="fio" value="<?= htmlspecialchars($_POST['fio'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label for="age">Возраст:</label>
            <input type="number" id="age" name="age" value="<?= htmlspecialchars($_POST['age'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label for="lang">Любимый язык программирования:</label>
            <select id="lang" name="lang">
                <?php
                $languages = ["PHP", "Python", "JavaScript", "C++"];
                $selectedLang = $_POST['lang'] ?? '';
                foreach ($languages as $l) {
                    $sel = ($l === $selectedLang) ? 'selected' : '';
                    echo "<option value='$l' $sel>$l</option>";
                }
                ?>
            </select>
        </div>
        <div class="form-group checkbox-group">
            <input type="checkbox" id="agree" name="agree" <?= isset($_POST['agree']) ? 'checked' : '' ?>>
            <label for="agree" style="margin-bottom:0; font-weight:normal;">Согласен на обработку данных</label>
        </div>
        <button type="submit">Отправить анкету</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $fio = trim($_POST['fio'] ?? '');
        $ageInput = trim($_POST['age'] ?? '');
        $lang = $_POST['lang'] ?? '';
        $hasAgree = isset($_POST['agree']);

        $hasError = false;
        $errorMsg = "";

        // Проверки по условию задания
        if ($ageInput === '' || (int)$ageInput < 14) {
            $hasError = true;
            $errorMsg = "Ошибка: Возраст не указан или меньше 14 лет!";
        } elseif (!$hasAgree) {
            $hasError = true;
            $errorMsg = "Предупреждение: Без согласия анкета не принимается!";
        } elseif ($fio === '') {
            $hasError = true;
            $errorMsg = "Ошибка: Заполните ФИО!";
        }

        if ($hasError) {
            echo "<div class='error'>{$errorMsg}</div>";
        } else {
            $safeFio = htmlspecialchars($fio);
            $safeAge = (int)$ageInput;
            $safeLang = htmlspecialchars($lang);

            echo "<div class='result'>";
            echo "<b>Анкета принята!</b><br>";
            echo "Имя: {$safeFio}<br>";
            echo "Возраст: {$safeAge}<br>";
            echo "Любимый язык: {$safeLang}<br>";
            if ($lang === 'PHP') {
                echo "<i>Отличный выбор!</i>";
            }
            echo "</div>";
        }
    }
    ?>
</div>

</body>
</html>
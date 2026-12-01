<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Генератор паролей</title>
    <style>
        body { font-family: Calibri, sans-serif; margin: 40px; background: #f4f6f8; }
        .card { background: white; padding: 25px; border-radius: 8px; max-width: 450px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        h2 { color: #1b365d; margin-top: 0; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #1b365d; }
        input[type="text"] { width: 100%; padding: 8px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        button { background: #1b365d; color: white; border: none; padding: 10px 15px; border-radius: 4px; cursor: pointer; font-size: 15px; }
        button:hover { background: #2b547e; }
        .result { margin-top: 20px; padding: 15px; background: #e8f0fe; border-left: 4px solid #1b365d; border-radius: 4px; line-height: 1.6; }
        code { background: #fff; padding: 2px 6px; border-radius: 3px; font-weight: bold; color: #d9534f; }
    </style>
</head>
<body>

<div class="card">
    <h2>Генератор паролей</h2>
    <form method="POST">
        <div class="form-group">
            <label for="login">Введите фамилию (латиницей):</label>
            <input type="text" id="login" name="login" value="<?= htmlspecialchars($_POST['login'] ?? 'ivanov') ?>">
        </div>
        <button type="submit">Сгенерировать</button>
    </form>

    <?php
    $login = !empty($_POST['login']) ? trim($_POST['login']) : 'ivanov';

    if ($login !== '') {
        $arr = ["!", "#", "$", "%"];

        $pass = strtoupper(substr($login, 0, 3)) 
              . rand(100, 999) 
              . $arr[rand(0, count($arr) - 1)];

        echo '<div class="result">';
        echo "Сгенерированный пароль: <code>" . $pass . "</code><br>";
        
        $len = strlen($pass);
        echo "Длина пароля: <strong>" . $len . "</strong> симв.<br>";

        if ($len < 8) {
            $pass = str_pad($pass, 8, "!", STR_PAD_RIGHT);
            echo "Итоговый пароль (после дополнения): <code>" . $pass . "</code><br>";
        } else {
            echo "Итоговый пароль: <code>" . $pass . "</code><br>";
        }

        $masked = substr($pass, 0, 2) . str_repeat("*", strlen($pass) - 2);
        echo "Замаскированный пароль: <code>" . $masked . "</code>";
        echo '</div>';
    }
    ?>
</div>

</body>
</html>
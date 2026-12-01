<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Задание: FizzBuzz</title>
    <style>
        body { font-family: Calibri, sans-serif; margin: 40px; background: #f4f6f8; }
        .card { background: white; padding: 25px; border-radius: 8px; max-width: 500px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        h2 { color: #1b365d; margin-top: 0; }
        ul { line-height: 1.6; padding-left: 20px; }
        .total { margin-top: 15px; padding: 12px; background: #e8f0fe; border-left: 4px solid #1b365d; border-radius: 4px; font-weight: bold; }
        .badge-fizz { color: #d9534f; font-weight: bold; }
        .badge-buzz { color: #f0ad4e; font-weight: bold; }
        .badge-fb { color: #6f42c1; font-weight: bold; }
    </style>
</head>
<body>

<div class="card">
    <h2>Результаты FizzBuzz (1 – 30)</h2>
    <ul>
    <?php
    $fizzCount = 0; // Счётчик выводов "Fizz"

    for ($i = 1; $i <= 30; $i++) {
        $parity = ($i % 2 == 0) ? "чётное" : "нечётное";

        echo "<li>";
        if ($i % 3 == 0 && $i % 5 == 0) {
            echo "<span class='badge-fb'>FizzBuzz</span> ({$parity}, т.к. делится на 3 и 5)";
        } elseif ($i % 3 == 0) {
            echo "<span class='badge-fizz'>Fizz</span> ({$parity}, т.к. 3)";
            $fizzCount++; // Увеличиваем счётчик только для "Fizz"
        } elseif ($i % 5 == 0) {
            echo "<span class='badge-buzz'>Buzz</span> ({$parity}, т.к. 5)";
        } else {
            echo "{$i} ({$parity})";
        }
        echo "</li>";
    }
    ?>
    </ul>

    <div class="total">
        Итого «Fizz» было напечатано: <?= $fizzCount ?> раз(а).
    </div>
</div>

</body>
</html>
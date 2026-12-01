<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Таблица умножения</title>
</head>
<body>
    <h2>Генератор таблицы умножения</h2>
    <form method="get">
        <label for="n">Выберите число:</label>
        <select name="n" id="n">
            <option value="2">2</option>
            <option value="3">3</option>
            <option value="4">4</option>
            <option value="5">5</option>
            <option value="6">6</option>
            <option value="7">7</option>
            <option value="8">8</option>
            <option value="9">9</option>
        </select>
        <button type="submit">Показать</button>
    </form>

<hr>

    <?php
    if (isset($_GET['n'])) {
        $n = (int)$_GET['n']; // Приводим к целому числу для безопасности
        echo "<h3>Таблица умножения на $n</h3>";
        echo "<table border='1' style='border-collapse: collapse; text-align: center;'>";

        for ($i = 1; $i <= 10; $i++) {
            $result = $n * $i;

            if ($result % 2 == 0) {
                $style = ' style="background:#ffe9d2;"';
            } else {
                $style = '';
            }

            echo "<tr$style>";
            echo "<td style='padding: 5px;'>$n × $i</td>";
            echo "<td style='padding: 5px;'><strong>$result</strong></td>";
            echo "</tr>";
        }

        echo "</table>";
    } else {
        echo "<p><em>Выберите число и нажмите «Показать»</em></p>";
    }
    ?>
</body>
</html>
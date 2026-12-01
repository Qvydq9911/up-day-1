<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Анкета абитуриента</title>
</head>
<body>
    <h2>Анкета абитуриента</h2>
    <form method="post">
        <p>
            <label>ФИО: <input type="text" name="fullname" required></label>
        </p>
        <p>
            <label>Возраст: <input type="number" name="age" min="1" required></label>
        </p>
        <p>
            <label>Любимый язык программирования:
                <select name="language">
                    <option value="PHP">PHP</option>
                    <option value="Python">Python</option>
                    <option value="JavaScript">JavaScript</option>
                    <option value="C++">C++</option>
                </select>
            </label>
        </p>
        <p>
            <label>
                <input type="checkbox" name="agree"> Согласен на обработку данных
            </label>
        </p>
        <p>
            <button type="submit">Отправить анкету</button>
        </p>
    </form>

    <hr>
    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $fullname = trim($_POST['fullname'] ?? '');
        $age = isset($_POST['age']) ? (int)$_POST['age'] : 0;
        $language = $_POST['language'] ?? '';
        $agree = isset($_POST['agree']);
        $errors = [];

        if (empty($fullname)) {
            $errors[] = "Поле «ФИО» обязательно для заполнения.";
        }

        if ($age < 14) {
            $errors[] = "Возраст должен быть не менее 14 лет.";
        }

        if (!$agree) {
            $errors[] = "Без согласия анкета не принимается.";
        }

        if (!empty($errors)) {
            echo "<p style='color: red;'><strong>Обнаружены ошибки:</strong><br>";
            echo "• " . implode("<br>• ", $errors) . "</p>";
        } else {
            echo "<h3 style='color: green;'>Анкета принята!</h3>";
            echo "<ul>";
            echo "<li><strong>Имя:</strong> " . htmlspecialchars($fullname) . "</li>";
            echo "<li><strong>Возраст:</strong> " . htmlspecialchars($age) . " лет</li>";
            echo "<li><strong>Любимый язык:</strong> " . htmlspecialchars($language) . "</li>";
            echo "</ul>";

            if ($language === 'PHP') {
                echo "<p><strong>Отличный выбор!</strong></p>";
            }
        }
    }
    ?>
</body>
</html>
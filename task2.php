<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Анкета</title>
</head>
<body>
<div style="max-width: 250px">
    <form method="POST" style="display: grid">
        <input type="text" placeholder="ФИО" name="fullname">
        <input type="number" placeholder="Возраст" name="age">
        <label for="lang">Любимый ЯП</label>
        <select name="lang" id="lang">
            <option value="PHP">PHP</option>
            <option value="Python">Python</option>
            <option value="JavaScript">JavaScript</option>
            <option value="C++">C++</option>
        </select>
        <div>
            <input type="checkbox" name="agree"> «Согласен на обработку данных»
        </div>
        <button type="submit">Отправить</button>
    </form>
</div>
<?php
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $fullname = trim($_POST['fullname'] ?? '');
    $age = (int)($_POST['age'] ?? 0);
    $lang = $_POST['lang'] ?? '';
    $agree = isset($_POST['agree']);

    $errors = [];

    if($fullname === '' || ($_POST['age'] ?? '') === ''){
        $errors[] = "Заполните все поля анкеты";
    }

    if($age < 14){
        $errors[] = "Возраст не указан или меньше 14";
    }

    if (!$agree) {
        $errors[] = "Нажмите согласие на обработку данных";
    }

    if (!empty($errors)) {
        foreach ($errors as $error) {
            echo '<p style="color:red">' . htmlspecialchars($error) . '</p>';
        }
    } else {
        echo '<div style="border: 1px solid #ccc; padding: 15px; max-width: 400px;">';
        echo '<h3>Анкета принята!</h3>';
        echo '<p><strong>Имя:</strong> ' . htmlspecialchars($fullname) . '</p>';
        echo '<p><strong>Возраст:</strong> ' . htmlspecialchars((string)$age) . '</p>';
        echo '<p><strong>Любимый язык:</strong> ' . htmlspecialchars($lang) . '</p>';

        if ($lang === 'PHP') {
            echo '<p style="color:green"><strong>Отличный выбор!</strong></p>';
        }

        echo '</div>';
    }
}
?>
</body>
</html>
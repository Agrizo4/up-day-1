<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Таблица умножения</title>
</head>
<body>

<form method="GET">
    <label for="number-select">Число:</label>
    <select name="n" id="number-select">
        <?php for ($i = 2; $i <= 9; $i++): ?>
            <option value="<?= $i ?>">
                <?= $i ?>
            </option>
        <?php endfor; ?>
    </select>
    <button type="submit">Показать</button>
</form>

<?php
if (isset($_GET["n"])) {
    $n = (int)$_GET["n"];
    echo "<h2>Таблица умножения на $n</h2>";
    echo "<table border='1'>";

    for ($i = 1; $i <= 10; $i++) {
        $res = $n * $i;
        $style = ($res % 2 === 0) ? ' style="background:#ffe9d2"' : '';
        echo "
        <tr$style>
            <td>$n × $i</td>
            <td>$res</td>
        </tr>
        ";
    }
    echo "</table>";
} else {
    echo '<p>Выберите число и нажмите "Показать"</p>';
}
?>
</body>
</html>

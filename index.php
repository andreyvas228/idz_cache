<?php
include "db.php";

$nurses = $pdo->query("SELECT name FROM nurse")->fetchAll(PDO::FETCH_ASSOC);
$departments = $pdo->query("SELECT DISTINCT department FROM nurse")->fetchAll(PDO::FETCH_ASSOC);
$shifts = $pdo->query("SELECT DISTINCT shift FROM nurse")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Лабораторна робота №3 AJAX</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>ЛР №3. AJAX</h1>

<h2>Перелік палат медсестри (TEXT)</h2>

<select id="nurse">
    <?php foreach ($nurses as $nurse): ?>
        <option value="<?= $nurse['name'] ?>">
            <?= $nurse['name'] ?>
        </option>
    <?php endforeach; ?>
</select>

<button onclick="loadWards()">Показати</button>

<div id="result1"></div>

<hr>

<h2>Медсестри відділення (XML)</h2>

<select id="department">
    <?php foreach ($departments as $department): ?>
        <option value="<?= $department['department'] ?>">
            <?= $department['department'] ?>
        </option>
    <?php endforeach; ?>
</select>

<button onclick="loadNursesXml()">Показати</button>

<div id="result2"></div>

<hr>

<h2>Чергування у зміну (JSON)</h2>

<select id="shift">
    <?php foreach ($shifts as $shift): ?>
        <option value="<?= $shift['shift'] ?>">
            <?= $shift['shift'] ?>
        </option>
    <?php endforeach; ?>
</select>

<button onclick="loadDutiesJson()">Показати</button>

<div id="result3"></div>

<script src="script.js"></script>

</body>
</html>
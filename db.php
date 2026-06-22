<?php

$host = "mysql-8.4";
$port = "3306";
$dbname = "iteh2lb1var4";
$user = "root";
$password = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8",
        $user,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    die("Помилка підключення: " . $e->getMessage());
}
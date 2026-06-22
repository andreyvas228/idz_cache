<?php

include "db.php";

$shift = $_GET["shift"] ?? "";

header("Content-Type: application/json; charset=utf-8");

$sql = "
SELECT nurse.name, nurse.date, nurse.department, ward.name AS ward
FROM nurse
JOIN nurse_ward ON nurse.id_nurse = nurse_ward.fid_nurse
JOIN ward ON ward.id_ward = nurse_ward.fid_ward
WHERE nurse.shift = ?
";

$stmt = $pdo->prepare($sql);
$stmt->execute([$shift]);

$result = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($result, JSON_UNESCAPED_UNICODE);
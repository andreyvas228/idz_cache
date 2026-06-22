<?php

include "db.php";

$nurseId = $_GET["nurse"] ?? "";

$sql = "
SELECT ward.name AS ward_name
FROM ward
JOIN nurse_ward ON ward.id_ward = nurse_ward.fid_ward
JOIN nurse ON nurse.id_nurse = nurse_ward.fid_nurse
WHERE nurse.name = ?
";

$stmt = $pdo->prepare($sql);
$stmt->execute([$nurseId]);

$wards = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<h3>Палати медсестри: $nurseId</h3>";

echo "<table border='1'>";
echo "<tr><th>Палата</th></tr>";

foreach ($wards as $ward) {
    echo "<tr><td>" . $ward["ward_name"] . "</td></tr>";
}

echo "</table>";
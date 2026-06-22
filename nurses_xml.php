<?php

include "db.php";

$department = $_GET["department"] ?? "";

header("Content-Type: text/xml; charset=utf-8");

$sql = "
SELECT name, date, shift
FROM nurse
WHERE department = ?
";

$stmt = $pdo->prepare($sql);
$stmt->execute([$department]);

$nurses = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>";
echo "<nurses>";

foreach ($nurses as $nurse) {
    echo "<nurse>";
    echo "<name>" . htmlspecialchars($nurse["name"]) . "</name>";
    echo "<date>" . htmlspecialchars($nurse["date"]) . "</date>";
    echo "<shift>" . htmlspecialchars($nurse["shift"]) . "</shift>";
    echo "</nurse>";
}

echo "</nurses>";
<?php
require_once "db.php";

echo "<h2>Railway DB connection OK</h2>";

$result = $conn->query("SHOW TABLES");
if (!$result) {
    echo "<p>Error running SHOW TABLES: " . htmlspecialchars($conn->error) . "</p>";
    exit;
}

echo "<p>Tables in this database:</p><ul>";
while ($row = $result->fetch_row()) {
    echo "<li>" . htmlspecialchars($row[0]) . "</li>";
}
echo "</ul>";
?>

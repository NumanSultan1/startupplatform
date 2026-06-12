<?php
require_once 'config/db.php';

echo "<h2>Collaborator - Final User Audit</h2>";

$res = mysqli_query($conn, "DESCRIBE users");
echo "<h3>Columns in 'users' Table:</h3>";
echo "<table border='1' style='width:100%; text-align:left; border-collapse:collapse;'>";
echo "<tr><th>Field</th><th>Type</th></tr>";
while($r = mysqli_fetch_assoc($res)) {
    echo "<tr><td>" . $r['Field'] . "</td><td>" . $r['Type'] . "</td></tr>";
}
echo "</table>";

echo "<hr><p><a href='pages/dashboard.php'>Go to Dashboard</a></p>";
?>

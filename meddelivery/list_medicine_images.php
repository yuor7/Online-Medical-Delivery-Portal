<?php
require_once 'db.php';
$conn = getDBConnection();
$query = "SELECT name, image_url FROM medicines";
$result = $conn->query($query);
echo "<h2>Medicine Images List</h2>";
echo "<table border='1' cellpadding='8'><tr><th>Medicine Name</th><th>Expected Image Filename</th></tr>";
while ($row = $result->fetch_assoc()) {
    echo "<tr><td>" . htmlspecialchars($row['name']) . "</td><td>" . htmlspecialchars($row['image_url']) . "</td></tr>";
}
echo "</table>";
closeDBConnection($conn);
?> 
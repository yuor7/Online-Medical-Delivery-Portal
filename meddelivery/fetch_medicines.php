<?php
include('db.php'); // Include database connection

$sql = "SELECT * FROM medicines";
$result = $conn->query($sql);

$medicines = [];
while ($row = $result->fetch_assoc()) {
    $medicines[] = $row;
}

echo json_encode($medicines);
$conn->close();
?>

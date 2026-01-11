<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "mizustickers";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM items";
$result = $conn->query($sql);

$items = array();
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Add each item to the $items array
        $items[] = $row;
    }
}

$conn->close();

// Output items as JSON
header('Content-Type: application/json');
echo json_encode($items);
?>
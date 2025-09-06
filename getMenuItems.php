<?php
// Database connection details
$servername = "localhost";
$username = "root"; // Replace with your DB username
$password = "";     // Replace with your DB password
$dbname = "food_ordering_system"; // Replace with your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// SQL query to fetch menu items
$sql = "SELECT name, description, price, image_url FROM menu_items"; // Adjust table & column names
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $menuItems = [];
    while($row = $result->fetch_assoc()) {
        $menuItems[] = $row;
    }
    echo json_encode($menuItems);
} else {
    echo json_encode([]);
}

$conn->close();
?>

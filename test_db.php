<?php
$servername = "localhost";
$username   = "root";
$password   = "";  // default is empty
$dbname     = "hotel_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
echo "DB connection OK ✅";
?>

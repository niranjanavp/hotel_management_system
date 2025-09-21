<?php
session_start();
include 'db.php'; // database connection

// Fetch only available rooms
$sql = "SELECT * FROM rooms WHERE status='available'";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Available Rooms</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f3f3;
            padding: 20px;
        }
        h2 {
            text-align: center;
        }
        table {
            width: 70%;
            margin: auto;
            border-collapse: collapse;
            background: white;
        }
        th, td {
            padding: 12px;
            border: 1px solid #ccc;
            text-align: center;
        }
        th {
            background: #007BFF;
            color: white;
        }
        tr:nth-child(even) {
            background: #f9f9f9;
        }
        a {
            text-decoration: none;
            color: #007BFF;
            font-weight: bold;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <h2>Available Rooms</h2>

    <table>
        <tr>
            <th>Room ID</th>
            <th>Room Number</th>
            <th>Type</th>
            <th>Price (₹)</th>
            <th>Action</th>
        </tr>
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>".$row['room_id']."</td>
                        <td>".$row['room_number']."</td>
                        <td>".$row['room_type']."</td>
                        <td>".$row['price']."</td>
                        <td><a href='book_room.php?room_id=".$row['room_id']."'>Book Now</a></td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='5'>No rooms available</td></tr>";
        }
        ?>
    </table>
</body>
</html>

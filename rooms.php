<?php
session_start();
include 'db.php';


// fetch rooms from database
$sql = "SELECT * FROM rooms";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Our Rooms - Hotel Management</title>
  <link rel="stylesheet" href="rooms.css">
</head>
<body>
 <header>
    <div class="logo">Hotel Management</div>
    <nav>
  <ul>
    <li><a href="index.php" >Home</a></li>
    <li><a href="rooms.php" class="active">Rooms</a></li>
    <li><a href="dashboard.php">Booking</a></li>
    <li><a href="contact.php">Contact</a></li>
    <li>
      <?php if(isset($_SESSION['user_id'])) { ?>
        <a href="logout.php">Logout</a>
      <?php } else { ?>
        <a href="signin.php">Sign In</a>
      <?php } ?>
    </li>
  </ul>
</nav>

  </header>

  <section class="rooms-section">
    <h2>Our Rooms</h2>
    <div class="rooms-container">
      <?php
      if ($result->num_rows > 0) {
        while ($room = $result->fetch_assoc()) {
          echo "
            <div class='room-card'>
              <img src='images/{$room['image']}' alt='{$room['room_type']}'>
              <h3>{$room['room_type']}</h3>
              <p>{$room['description']}</p>
              <span class='price'>₹{$room['price']} / Night</span>
              <a href='book_room.php?room_id={$room['room_id']}' class='btn'>Book Now</a>
            </div>
          ";
        }
      } else {
        echo "<p>No rooms available right now.</p>";
      }
      ?>
    </div>
  </section>

  <footer>
    <p>© 2025 Hotel Management System | All Rights Reserved</p>
  </footer>
</body>
</html>

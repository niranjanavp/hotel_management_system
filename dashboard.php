<?php
session_start();
include 'db.php';

// Only logged-in users
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: signin.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user bookings
$stmt = $conn->prepare("SELECT b.id, r.room_number, b.checkin_date, b.checkout_date, b.created_at
                        FROM bookings b 
                        JOIN rooms r ON b.room_id = r.room_id
                        WHERE b.user_id = ? 
                        ORDER BY b.created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard - Hotel Management</title>
<link rel="stylesheet" href="dashboard.css">
</head>
<body>
<header>
    <div class="logo">Hotel Management</div>
    <nav>
  <ul>
    <li><a href="index.php" >Home</a></li>
    <li><a href="rooms.php">Rooms</a></li>
    <li><a href="dashboard.php" class="active">Booking</a></li>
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

<section>
<h2>Your Bookings</h2>
<table>
<tr>
  <th>ID</th>
  <th>Room Number</th>
  <th>Check-in</th>
  <th>Check-out</th>
  <th>Booked On</th>
</tr>
<?php if ($result->num_rows > 0): ?>
  <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
      <td><?= $row['id'] ?></td>
      <td><?= $row['room_number'] ?></td>
      <td><?= $row['checkin_date'] ?></td>
      <td><?= $row['checkout_date'] ?></td>
      <td><?= $row['created_at'] ?></td>
    </tr>
  <?php endwhile; ?>
<?php else: ?>
  <tr><td colspan="5">No bookings yet</td></tr>
<?php endif; ?>
</table>
<a href="rooms.php" class="btn">Book a Room</a>
</section>

<footer>
<p>© 2025 Hotel Management System</p>
</footer>
</body>
</html>

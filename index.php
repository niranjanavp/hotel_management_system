<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hotel Management - Home</title>
  <link rel="stylesheet" href="index.css">
</head>
<body>
  <!-- Header -->
  <header>
    <div class="logo">Hotel Management</div>
    <nav>
  <ul>
    <li><a href="index.php" class="active">Home</a></li>
    <li><a href="rooms.php">Rooms</a></li>
    <li><a href="dashboard.php">Booking</a></li>
    <li><a href="contact.php">Contact</a></li>
    <li>
      <?php if(isset($_SESSION['user_id'])) { ?>
        <a href="dashboard.php">Dashboard</a>
        <a href="logout.php">Logout</a>
      <?php } else { ?>
        <a href="signin.php">Sign In</a>
      <?php } ?>
    </li>
  </ul>
</nav>

  </header>

  <!-- Hero Section -->
  <section class="hero">
    <h1>Welcome to Our Hotel</h1>
    <p>Enjoy luxury and comfort with our world-class hospitality.</p>
    <div class="btn-container">
  <a href="rooms.php" class="btn">Explore Rooms</a>
  <a href="book_room.php" class="btn">Book Now</a>
</div>

  </section>

  <!-- Features Section -->
  <section class="features">
    <div class="feature-card">
      <h2>✨ Luxury Rooms</h2>
      <p>Well-furnished, air-conditioned rooms with modern facilities for your comfort.</p>
    </div>
    <div class="feature-card">
      <h2>🍽️ Restaurant</h2>
      <p>Delicious cuisines prepared by our top chefs, available all day.</p>
    </div>
    <div class="feature-card">
      <h2>🛎️ 24/7 Service</h2>
      <p>Friendly staff always available to ensure your stay is pleasant.</p>
    </div>
  </section>

  <!-- Booking Highlight Section -->
  <section class="booking-highlight">
    <h2>📅 Ready to Book Your Stay?</h2>
    <p>Choose your favorite room and secure your reservation in just a few clicks.</p>
    <a href="dashboard.php" class="btn-booking">Go to Booking Page</a>

  </section>

  <!-- Footer -->
  <footer>
    <p>&copy; 2025 Hotel Management System. All Rights Reserved.</p>
  </footer>
</body>
</html>

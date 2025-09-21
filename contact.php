<?php
include 'db.php';

// Initialize messages for success or error
$success = "";
$error = "";

// Check for form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize user inputs to prevent XSS
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $message = htmlspecialchars($_POST['message']);

    // CRITICAL: Use prepared statements to prevent SQL injection
    $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)");

    if ($stmt === false) {
        $error = "❌ Database error: " . $conn->error;
    } else {
        $stmt->bind_param("sss", $name, $email, $message);

        if ($stmt->execute()) {
            $success = "✅ Your message has been sent!";
        } else {
            $error = "❌ Error: " . $stmt->error;
        }

        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us - Hotel Management</title>
  <link rel="stylesheet" href="contact.css">
</head>
<body>
  <header>
    <div class="logo">Hotel Management</div>
    <nav>
      <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="rooms.php">Rooms</a></li>
        <li><a href="dashboard.php">Booking</a></li>
        <li><a href="contact.php" class="active">Contact</a></li>
        <li><a href="signin.php">Sign In</a></li>
      </ul>
    </nav>
  </header>

  <main class="contact-page">
    <div class="contact-card">
      <h2>📩 Contact Us</h2>
      <?php if (!empty($success) || !empty($error)) { ?>
          <p class="msg <?= !empty($success) ? 'success' : 'error' ?>">
              <?= !empty($success) ? $success : $error ?>
          </p>
      <?php } ?>
      <form method="POST" class="contact-form">
        <div class="input-group">
          <label for="name">Full Name</label>
          <input type="text" name="name" id="name" placeholder="Enter your full name" required>
        </div>

        <div class="input-group">
          <label for="email">Email</label>
          <input type="email" name="email" id="email" placeholder="Enter your email address" required>
        </div>

        <div class="input-group">
          <label for="message">Message</label>
          <textarea name="message" id="message" placeholder="Write your message here..." required></textarea>
        </div>

        <button type="submit" class="btn">Send Message</button>
      </form>
    </div>
  </main>

  <footer>
    <p>&copy; 2025 Hotel Management System. All Rights Reserved.</p>
  </footer>
</body>
</html>
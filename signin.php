<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign In - Hotel Management</title>
  <link rel="stylesheet" href="signin.css">
</head>
<body>
  <div class="login-container">
    <h1>Hotel Management System</h1>
    <h2>Sign In</h2>

    <?php
    if (!empty($_SESSION['login_error'])) {
        echo "<p style='color:red; margin-bottom:15px;'>{$_SESSION['login_error']}</p>";
        unset($_SESSION['login_error']);
    }
    ?>

    <form action="login.php" method="POST">
      <div class="input-group">
        <label for="email">Email</label>
        <input type="email" name="email" required>
      </div>
      <div class="input-group">
        <label for="password">Password</label>
        <input type="password" name="password" required>
      </div>
      <button type="submit" class="btn">Sign In</button>
    </form>

    <p class="signup-text">
      Don’t have an account? <a href="register.php">Create one</a>
    </p>
  </div>
</body>
</html>

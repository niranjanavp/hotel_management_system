<?php
session_start();
include 'db.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    // Validate inputs
    if (empty($name) || empty($email) || empty($password)) {
        $error = "All fields are required!";
    } else {
        // Hash the password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Insert user securely
        $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'user')");
        $stmt->bind_param("sss", $name, $email, $hashedPassword);

        if ($stmt->execute()) {
            $_SESSION['user_id'] = $conn->insert_id;
            $_SESSION['name']    = $name;
            $_SESSION['role']    = "user";
            header("Location: index.php");
            exit();
        } else {
            if ($conn->errno === 1062) {
                $error = "❌ Email already exists!";
            } else {
                $error = "❌ Error: " . $conn->error;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register - Hotel Management</title>
<link rel="stylesheet" href="register.css">
</head>
<body>
<div class="register-container">
<h1>Create Account</h1>
<h2>Join Hotel Management</h2>

<?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>

<form method="POST" action="register.php">
    <div class="input-group">
        <label for="name">Full Name</label>
        <input type="text" name="name" required>
    </div>
    <div class="input-group">
        <label for="email">Email</label>
        <input type="email" name="email" required>
    </div>
    <div class="input-group">
        <label for="password">Password</label>
        <input type="password" name="password" required>
    </div>
    <button type="submit" class="btn">Register</button>
</form>

<p class="signin-text">
Already have an account? <a href="signin.php">Sign In</a>
</p>
</div>
</body>
</html>

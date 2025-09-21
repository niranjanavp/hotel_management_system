<?php
session_start();
include 'db.php'; // database connection

// Initialize variables
$success = "";
$error = "";
$room_id = null;
$room_details = null;

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// --- PART 1: Handle FORM SUBMISSION to book the room ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    //
    // --- FIX 1: Get user's name from SESSION, not the form ---
    //
    $user_name = $_SESSION['name']; // This is the correct way to get the user's name

    $room_id = filter_var($_POST['room_id'], FILTER_SANITIZE_NUMBER_INT);
    $checkin = $_POST['checkin'];
    $checkout = $_POST['checkout'];
    $user_id = $_SESSION['user_id'];

    // Validate that checkout date is after checkin date
    if ($checkout <= $checkin) {
        $error = "🚫 Check-out date must be after the check-in date.";
    } else {
        // Check for room availability
        $stmt_check = $conn->prepare("SELECT COUNT(*) FROM bookings WHERE room_id = ? AND (checkin_date < ? AND checkout_date > ?)");
        $stmt_check->bind_param("iss", $room_id, $checkout, $checkin);
        $stmt_check->execute();
        $stmt_check->bind_result($count);
        $stmt_check->fetch();
        $stmt_check->close();

        if ($count > 0) {
            $error = "🚫 This room is already booked for the selected dates.";
        } else {
            // If available, insert the new booking
            $stmt_insert = $conn->prepare("INSERT INTO bookings (user_id, room_id, user_name, checkin_date, checkout_date) VALUES (?, ?, ?, ?, ?)");
            $stmt_insert->bind_param("iisss", $user_id, $room_id, $user_name, $checkin, $checkout);
            
            if ($stmt_insert->execute()) {
                $success = "✅ Booking Successful! You can view it in your dashboard.";
            } else {
                $error = "Error: " . $stmt_insert->error;
            }
            $stmt_insert->close();
        }
    }
}

// --- PART 2: Display the form and fetch room details ---
if (isset($_GET['room_id'])) {
    $room_id = filter_var($_GET['room_id'], FILTER_SANITIZE_NUMBER_INT);

    // --- IMPROVEMENT: Fetch room details to display to the user ---
    $stmt_room = $conn->prepare("SELECT room_number, room_type, price FROM rooms WHERE room_id = ?");
    $stmt_room->bind_param("i", $room_id);
    $stmt_room->execute();
    $result = $stmt_room->get_result();
    if ($result->num_rows > 0) {
        $room_details = $result->fetch_assoc();
    } else {
        $error = "Invalid room selected.";
        $room_id = null; // Invalidate room_id if not found
    }
    $stmt_room->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Room - Hotel Management</title>
    <link rel="stylesheet" href="book_room.css">
</head>
<body>
    <header>
        <div class="logo">Hotel Management</div>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="rooms.php">Rooms</a></li>
                <li><a href="dashboard.php" class="active">Booking</a></li>
                <li><a href="contact.php">Contact</a></li>
                <?php if(isset($_SESSION['user_id'])) { ?>
                    <li><a href="logout.php">Logout</a></li>
                <?php } else { ?>
                    <li><a href="signin.php">Sign In</a></li>
                <?php } ?>
            </ul>
        </nav>
    </header>

    <div class="container">
        <h2>Book a Room</h2>
        <?php if (!empty($success)) { echo "<p class='msg success'>$success</p>"; } ?>
        <?php if (!empty($error)) { echo "<p class='msg error'>$error</p>"; } ?>
        
        <?php if ($room_id !== null && $room_details !== null && empty($success)): ?>
            <div class="booking-details">
                <h3>You are booking:</h3>
                <p><strong>Room Number:</strong> <?= htmlspecialchars($room_details['room_number']) ?></p>
                <p><strong>Type:</strong> <?= htmlspecialchars($room_details['room_type']) ?></p>
                <p><strong>Price:</strong> ₹<?= htmlspecialchars($room_details['price']) ?> / night</p>
            </div>
            
            <form method="post" action="book_room.php?room_id=<?= htmlspecialchars($room_id) ?>">
                <input type="hidden" name="room_id" value="<?= htmlspecialchars($room_id); ?>">
                
                <label for="checkin">Check-in Date:</label>
                <input type="date" id="checkin" name="checkin" required min="<?= date('Y-m-d') ?>">
                
                <label for="checkout">Check-out Date:</label>
                <input type="date" id="checkout" name="checkout" required>
                
                <button type="submit">Confirm Booking</button>
            </form>
        <?php elseif (empty($success)): ?>
            <p>Please select a room from the <a href="rooms.php">Rooms</a> page first.</p>
        <?php endif; ?>
        <br>
        <a href="dashboard.php">⬅ Back to Dashboard</a>
    </div>

</body>
</html>
<?php
session_start();
include 'db.php';

// Only admins allowed
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo "❌ Access Denied! Admins only.";
    exit();
}

// Fetch users
$result = $conn->query("SELECT id, name, email, role, created_at FROM users ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="admin.css">
</head>
<body>
<header>
    <div class="logo">🏨 Hotel Management</div>
    <nav>
        <a href="admin.php">Admin Dashboard</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<section class="dashboard">
    <h1>👥 Manage Users</h1>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Created At</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= ucfirst($row['role']) ?></td>
                <td><?= $row['created_at'] ?></td>
                <td>
                    <?php if ($row['role'] === 'user'): ?>
                        <a class="btn make-admin" href="manage_users.php?action=make_admin&id=<?= $row['id'] ?>">Make Admin</a>
                    <?php else: ?>
                        <a class="btn make-user" href="manage_users.php?action=make_user&id=<?= $row['id'] ?>">Make User</a>
                    <?php endif; ?>
                    <a class="btn delete" href="manage_users.php?action=delete&id=<?= $row['id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</section>

<footer>
    <p>&copy; 2025 Hotel Management System. Admin Panel.</p>
</footer>
</body>
</html>

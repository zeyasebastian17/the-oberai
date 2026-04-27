<?php
session_start();
require 'connection.php';

// Proteksi halaman admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Ambil statistik
$user_count = 0;
$order_count = 0;

$result_users = $conn->query("SELECT COUNT(id) as total FROM users WHERE role = 'user'");
if ($row = $result_users->fetch_assoc()) {
    $user_count = $row['total'];
}

$result_orders = $conn->query("SELECT COUNT(id) as total FROM orders");
if ($row = $result_orders->fetch_assoc()) {
    $order_count = $row['total'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - The Oberai Hotel</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar">
        <div class="logo">
            <i class="fa-solid fas fa-city"></i> Admin Dashboard
        </div>
        <div class="hamburger" id="hamburger">
            <span></span>
            <span></span>
            <span></span>
        </div>
        <ul class="nav-links" id="nav-links">
            <li><a href="admin.php" class="active">Dashboard</a></li>
            <li><a href="admin_users.php">Data Users</a></li>
            <li><a href="admin_orders.php">Data Pesanan</a></li>
            <li><a href="logout.php" class="btn-danger"><i class="fa-solid fa-right-from-bracket"></i> Logout (Admin)</a></li>
        </ul>
    </nav>

    <!-- Main Content -->
    <div class="container">
        <div class="page-header">
            <h2>Selamat Datang, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
            <p>Ini adalah halaman utama admin The Oberai Hotel.</p>
        </div>

        <div class="stats-grid">
            <div class="glass-container stat-card">
                <i class="fa-solid fa-users"></i>
                <h3>Total Users</h3>
                <div class="number"><?php echo $user_count; ?></div>
            </div>
            <div class="glass-container stat-card">
                <i class="fa-solid fa-calendar-check"></i>
                <h3>Total Pesanan</h3>
                <div class="number"><?php echo $order_count; ?></div>
            </div>
        </div>
    </div>

    <script>
        // Hamburger Menu Toggle
        const hamburger = document.getElementById('hamburger');
        const navLinks = document.getElementById('nav-links');

        hamburger.addEventListener('click', () => {
            hamburger.classList.toggle('active');
            navLinks.classList.toggle('active');
        });

        // Close menu when clicking links
        document.querySelectorAll('.nav-links a').forEach(link => {
            link.addEventListener('click', () => {
                hamburger.classList.remove('active');
                navLinks.classList.remove('active');
            });
        });
    </script>
</body>
</html>

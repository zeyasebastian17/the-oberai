<?php
session_start();
require 'connection.php';

// Proteksi halaman admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Ambil semua data order beserta info usernya
$orders = [];
$query = "
    SELECT orders.*, users.username as order_username 
    FROM orders 
    LEFT JOIN users ON orders.user_id = users.id 
    ORDER BY orders.created_at DESC
";
$result = $conn->query($query);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pesanan - Admin The Oberai</title>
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
            <li><a href="admin.php">Dashboard</a></li>
            <li><a href="admin_users.php">Data Users</a></li>
            <li><a href="admin_orders.php" class="active">Data Pesanan</a></li>
            <li><a href="logout.php" class="btn-danger"><i class="fa-solid fa-right-from-bracket"></i> Logout (Admin)</a></li>
        </ul>
    </nav>

    <!-- Main Content -->
    <div class="container">
        <div class="page-header">
            <h2>Keseluruhan Data Pesanan</h2>
            <p>Daftar semua pesanan kamar dari seluruh user di The Oberai Hotel.</p>
        </div>

        <div class="glass-container table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID Pesanan</th>
                        <th>Akun Pemesan</th>
                        <th>Nama Tamu</th>
                        <th>Tipe Kamar</th>
                        <th>Pelanggan</th>
                        <th>Check-in</th>
                        <th>Check-out</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($orders) > 0): ?>
                        <?php foreach ($orders as $o): ?>
                            <tr>
                                <td>#<?php echo $o['id']; ?></td>
                                <td><strong><?php echo htmlspecialchars($o['order_username'] ?? 'User Terhapus'); ?></strong></td>
                                <td><?php echo htmlspecialchars($o['customer_name']); ?></td>
                                <td><span class="badge badge-admin"><?php echo htmlspecialchars($o['room_type']); ?></span></td>
                                <td>
                                    <span style="font-size: 0.8rem; color: var(--text-secondary);">
                                        <?php echo $o['adults']; ?>D, <?php echo $o['children']; ?>A
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($o['checkin_date']); ?></td>
                                <td><?php echo htmlspecialchars($o['checkout_date']); ?></td>
                                <td>
                                    <?php 
                                        $statusClass = 'badge-user';
                                        if ($o['status'] === 'Approved') $statusClass = 'badge-success';
                                        elseif ($o['status'] === 'Rejected') $statusClass = 'badge-danger';
                                    ?>
                                    <span class="badge <?php echo $statusClass; ?>">
                                        <?php echo $o['status']; ?>
                                    </span>
                                </td>
                                <td>
                                    <div style="display: flex; gap: 5px;">
                                        <a href="proses_update_order.php?id=<?php echo $o['id']; ?>&status=Approved" class="btn-gold" style="padding: 0.4rem 0.8rem; font-size: 0.8rem;"><i class="fa-solid fa-check"></i> Setuju</a>
                                        <a href="proses_update_order.php?id=<?php echo $o['id']; ?>&status=Rejected" class="btn-danger" style="padding: 0.4rem 0.8rem; font-size: 0.8rem;"><i class="fa-solid fa-xmark"></i> Tolak</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="9" style="text-align: center;">Belum ada data pesanan kamar.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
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

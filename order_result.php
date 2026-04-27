<?php
session_start();
require 'connection.php';

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Jika ada form submit (POST request) dari index.php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_name = $_POST['customer_name'];
    $checkin_date = $_POST['checkin_date'];
    $checkout_date = $_POST['checkout_date'];
    $room_type = $_POST['room_type'];
    $total_room = $_POST['total_room'];
    $adults = $_POST['adults'];
    $children = $_POST['children'];

    // Validasi sederhana
    if (empty($customer_name) || empty($checkin_date) || empty($checkout_date) || empty($room_type)) {
        $_SESSION['error'] = "Semua field harus diisi!";
        header("Location: index.php");
        exit;
    }

    if (strtotime($checkout_date) <= strtotime($checkin_date)) {
        $_SESSION['error'] = "Tanggal check-out harus lebih besar dari tanggal check-in!";
        header("Location: index.php");
        exit;
    }

    // Simpan ke database
    $stmt = $conn->prepare("INSERT INTO orders (user_id, customer_name, room_type, adults, children, checkin_date, checkout_date, total_room) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssissi", $user_id, $customer_name, $room_type, $adults, $children, $checkin_date, $checkout_date, $total_room);

    if ($stmt->execute()) {
        $_SESSION['success_msg'] = "Pemesanan berhasil disimpan!";
    } else {
        $_SESSION['error'] = "Gagal menyimpan pemesanan.";
    }
    $stmt->close();

    // Redirect untuk menghindari re-submission
    header("Location: order_result.php");
    exit;
}

// Mengambil data hasil pesanan milik user ini saja
$orders = [];
$stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $orders[] = $row;
}
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Pesanan - The Oberai Hotel</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar">
        <div class="logo">
            <i class="fa-solid fas fa-city"></i> The Oberai Hotel
        </div>
        <div class="hamburger" id="hamburger">
            <span></span>
            <span></span>
            <span></span>
        </div>
        <ul class="nav-links" id="nav-links">
            <li><a href="index.php">Booking</a></li>
            <li><a href="order_result.php" class="active">Hasil Pesanan</a></li>
            <li><a href="logout.php" class="btn-danger"><i class="fa-solid fa-right-from-bracket"></i> Logout (<?php echo htmlspecialchars($_SESSION['username']); ?>)</a></li>
        </ul>
    </nav>

    <!-- Main Content -->
    <div class="container">
        <div class="page-header">
            <h2>Riwayat Pesanan Anda</h2>
            <p>Daftar semua kamar yang telah Anda pesan di The Oberai Hotel.</p>
        </div>

        <?php if (isset($_SESSION['success_msg'])): ?>
            <div class="alert alert-success" style="display: flex; align-items: center; justify-content: center; gap: 15px; animation: fadeIn 0.5s ease;">
                <i class="fa-solid fa-circle-check" style="font-size: 1.5rem;"></i>
                <div>
                    <strong>Berhasil!</strong><br>
                    <?php 
                        echo $_SESSION['success_msg']; 
                        unset($_SESSION['success_msg']);
                    ?>
                </div>
            </div>
        <?php endif; ?>

        <div style="display: flex; justify-content: flex-end; margin-bottom: 1rem;">
            <button onclick="window.print()" class="btn-gold" style="display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-print"></i> Cetak Bukti Pemesanan
            </button>
        </div>

        <div class="glass-container table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tipe Kamar</th>
                        <th>Pelanggan</th>
                        <th>Check-in</th>
                        <th>Check-out</th>
                        <th>Status</th>
                        <th>Total Harga</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($orders) > 0): ?>
                        <?php $no = 1; foreach ($orders as $order): ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><span class="badge badge-admin"><?php echo htmlspecialchars($order['room_type']); ?></span></td>
                                <td>
                                    <div style="font-size: 0.8rem; color: var(--text-secondary);">
                                        <i class="fa-solid fa-person"></i> <?php echo $order['adults']; ?> Dewasa<br>
                                        <i class="fa-solid fa-child"></i> <?php echo $order['children']; ?> Anak
                                    </div>
                                </td>
                                <td><?php echo htmlspecialchars($order['checkin_date']); ?></td>
                                <td><?php echo htmlspecialchars($order['checkout_date']); ?></td>
                                <td>
                                    <?php 
                                        $statusClass = 'badge-user';
                                        $statusText = $order['status'];
                                        if ($order['status'] === 'Approved') {
                                            $statusClass = 'badge-success';
                                            $statusText = 'Dikonfirmasi';
                                        } elseif ($order['status'] === 'Rejected') {
                                            $statusClass = 'badge-danger';
                                            $statusText = 'Kamar Penuh';
                                        } else {
                                            $statusText = 'Menunggu';
                                        }
                                    ?>
                                    <span class="badge <?php echo $statusClass; ?>">
                                        <?php echo $statusText; ?>
                                    </span>
                                </td>
                                <?php 
                                    $checkin = new DateTime($order['checkin_date']);
                                    $checkout = new DateTime($order['checkout_date']);
                                    $interval = $checkin->diff($checkout);
                                    $days = $interval->days > 0 ? $interval->days : 1;

                                    $price_per_night = 0;
                                    if ($order['room_type'] == 'Standard') $price_per_night = 500000;
                                    elseif ($order['room_type'] == 'Deluxe') $price_per_night = 1000000;
                                    elseif ($order['room_type'] == 'Executive') $price_per_night = 1500000;

                                    $total_price = $days * $order['total_room'] * $price_per_night;
                                ?>
                                <td><strong>Rp. <?php echo number_format($total_price, 0, ',', '.'); ?></strong></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" style="text-align: center; color: var(--text-secondary);">Belum ada riwayat pemesanan.</td>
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
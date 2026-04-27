<?php
session_start();
require 'connection.php';

// Proteksi halaman admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login_admin.php");
    exit;
}

if (isset($_GET['id']) && isset($_GET['status'])) {
    $id = $_GET['id'];
    $status = $_GET['status'];

    // Validasi status
    $allowed_status = ['Approved', 'Rejected', 'Pending'];
    if (!in_array($status, $allowed_status)) {
        header("Location: admin_orders.php");
        exit;
    }

    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $id);

    if ($stmt->execute()) {
        $_SESSION['success_msg'] = "Status pesanan #$id berhasil diupdate menjadi $status.";
    } else {
        $_SESSION['error'] = "Gagal mengupdate status pesanan.";
    }
    $stmt->close();
}

header("Location: admin_orders.php");
exit;
?>

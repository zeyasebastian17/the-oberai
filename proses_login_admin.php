<?php
session_start();
require 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        $_SESSION['error'] = "Field tidak boleh kosong!";
        header("Location: login_admin.php");
        exit;
    }

    $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        // Verifikasi role harus admin
        if ($user['role'] !== 'admin') {
            $_SESSION['error'] = "Akses Ditolak! Akun ini bukan akun Admin.";
            header("Location: login_admin.php");
            exit;
        }

        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            header("Location: admin.php");
            exit;
        } else {
            $_SESSION['error'] = "Password Admin salah!";
            header("Location: login_admin.php");
        }
    } else {
        $_SESSION['error'] = "Akun Admin tidak ditemukan!";
        header("Location: login_admin.php");
    }
    
    $stmt->close();
    $conn->close();
} else {
    header("Location: login_admin.php");
}
?>

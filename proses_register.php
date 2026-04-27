<?php
session_start();
require 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        $_SESSION['error'] = "Username dan Password tidak boleh kosong!";
        header("Location: register.php");
        exit;
    }

    // Cek apakah username sudah ada
    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $_SESSION['error'] = "Username sudah digunakan, silakan pilih yang lain.";
        header("Location: register.php");
    } else {
        // Hash password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $role = 'user'; // default role

        $insert_stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
        $insert_stmt->bind_param("sss", $username, $hashed_password, $role);
        
        if ($insert_stmt->execute()) {
            $_SESSION['success'] = "Pendaftaran berhasil! Silakan login.";
            header("Location: login.php");
        } else {
            $_SESSION['error'] = "Terjadi kesalahan sistem.";
            header("Location: register.php");
        }
        $insert_stmt->close();
    }
    
    $stmt->close();
    $conn->close();
} else {
    header("Location: register.php");
}
?>
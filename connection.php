<?php
// Konfigurasi koneksi ke database
$servername = "localhost";
$username = "root"; 
$password = ""; 
$dbname = "theoberai_db"; 

// Membuat koneksi
$conn = new mysqli($servername, $username, $password, $dbname);

// Mengecek koneksi
if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}
?>
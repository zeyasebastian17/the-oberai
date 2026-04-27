<?php
session_start();
if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'admin') {
    header("Location: admin.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - The Oberai Hotel</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>

    <div class="auth-wrapper">
        <div class="glass-container auth-box" style="border-top: 5px solid var(--gold);">
            <div class="logo" style="justify-content: center; margin-bottom: 1rem;">
                <i class="fa-solid fas fa-user-shield" style="color: var(--gold); font-size: 2.5rem;"></i>
            </div>
            <h2 style="margin-bottom: 0.5rem;">Admin Access</h2>
            <p style="color: var(--text-secondary); margin-bottom: 2rem; font-size: 0.9rem;">Sistem Pengelolaan Terpusat</p>
            
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger">
                    <?php 
                        echo $_SESSION['error']; 
                        unset($_SESSION['error']);
                    ?>
                </div>
            <?php endif; ?>

            <form action="proses_login_admin.php" method="POST">
                <div class="form-group">
                    <label for="username"><i class="fa-solid fa-id-badge"></i> Admin Username</label>
                    <input type="text" id="username" name="username" class="form-control" required placeholder="Masukkan username admin">
                </div>
                <div class="form-group">
                    <label for="password"><i class="fa-solid fa-key"></i> Security Password</label>
                    <input type="password" id="password" name="password" class="form-control" required placeholder="Masukkan password admin">
                </div>
                <button type="submit" class="btn-gold" style="width: 100%; margin-top: 1rem;">Otorisasi Masuk</button>
            </form>

            <div class="auth-links">
                Bukan Admin? <a href="login.php">Login sebagai Pelanggan</a>
            </div>
        </div>
    </div>

</body>
</html>

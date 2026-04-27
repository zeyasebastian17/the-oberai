<?php
session_start();
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: admin.php");
    } else {
        header("Location: index.php");
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - The Oberai Hotel</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>

    <div class="auth-wrapper">
        <div class="glass-container auth-box">
            <div class="logo" style="justify-content: center; margin-bottom: 1rem;">
                <i class="fa-solid fas fa-city" style="color: var(--gold); font-size: 2rem;"></i>
            </div>
            <h2>Register</h2>
            
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger">
                    <?php 
                        echo $_SESSION['error']; 
                        unset($_SESSION['error']);
                    ?>
                </div>
            <?php endif; ?>

            <form action="proses_register.php" method="POST">
                <div class="form-group">
                    <label for="username"><i class="fa-solid fa-user"></i> Username</label>
                    <input type="text" id="username" name="username" class="form-control" required placeholder="Masukkan username">
                </div>
                <div class="form-group">
                    <label for="password"><i class="fa-solid fa-lock"></i> Password</label>
                    <input type="password" id="password" name="password" class="form-control" required placeholder="Buat password">
                </div>
                <button type="submit" class="btn-gold">Daftar Sekarang</button>
            </form>

            <div class="auth-links">
                Sudah punya akun? <a href="login.php">Login di sini</a>
            </div>
        </div>
    </div>

</body>
</html>
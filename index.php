<?php
session_start();
// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Kamar - The Oberai Hotel</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <!-- Flatpickr for Premium Calendar -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/dark.css">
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
            <li><a href="index.php" class="active">Booking</a></li>
            <li><a href="order_result.php">Hasil Pesanan</a></li>
            <li><a href="logout.php" class="btn-danger"><i class="fa-solid fa-right-from-bracket"></i> Logout (<?php echo htmlspecialchars($_SESSION['username']); ?>)</a></li>
        </ul>
    </nav>

    <!-- Main Content -->
    <div class="container">
        <div class="page-header">
            <h2>Pemesanan Kamar</h2>
            <p>Silakan isi form di bawah ini untuk memesan kamar di The Oberai Hotel.</p>
        </div>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success">
                <?php 
                    echo $_SESSION['success']; 
                    unset($_SESSION['success']);
                ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger">
                <?php 
                    echo $_SESSION['error']; 
                    unset($_SESSION['error']);
                ?>
            </div>
        <?php endif; ?>

        <div class="booking-grid">
            <!-- Form Booking -->
            <div class="glass-container">
                <h3>Form Booking</h3>
                <br>
                <form action="order_result.php" method="POST">
                    <div class="form-group">
                        <label for="customer_name">Nama Pelanggan</label>
                        <input type="text" id="customer_name" name="customer_name" class="form-control" required placeholder="Masukkan nama lengkap">
                    </div>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-bottom: 1.5rem;">
                        <div class="form-group" style="margin-bottom: 0;">
                            <label for="checkin_date"><i class="fa-solid fa-calendar-import"></i> Tanggal Check-in</label>
                            <input type="date" id="checkin_date" name="checkin_date" class="form-control date-input" required>
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <label for="checkout_date"><i class="fa-solid fa-calendar-export"></i> Tanggal Check-out</label>
                            <input type="date" id="checkout_date" name="checkout_date" class="form-control date-input" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="room_type">Tipe Kamar</label>
                        <select id="room_type" name="room_type" class="form-control" required style="background: rgba(25, 27, 33, 0.9);">
                            <option value="Standard">Standard - Rp. 500.000 / Malam</option>
                            <option value="Deluxe">Deluxe - Rp. 1.000.000 / Malam</option>
                            <option value="Executive">Executive - Rp. 1.500.000 / Malam</option>
                        </select>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div class="form-group">
                            <label for="adults">Jumlah Dewasa</label>
                            <input type="number" id="adults" name="adults" class="form-control" min="1" value="1" required>
                        </div>
                        <div class="form-group">
                            <label for="children">Jumlah Anak-anak</label>
                            <input type="number" id="children" name="children" class="form-control" min="0" value="0" required>
                        </div>
                    </div>
                    <input type="hidden" id="total_room" name="total_room" value="1">
                    <div class="form-group">
                        <label for="total_price">Total Harga</label>
                        <input type="text" id="total_price" name="total_price" class="form-control" readonly placeholder="Rp. 0">
                    </div>
                    <button type="submit" class="btn-gold" style="width: 100%; margin-top: 1rem;">Pesan Sekarang</button>
                </form>
            </div>

            <!-- Informasi Kamar -->
            <div class="room-showcase">
                <div class="glass-container room-card">
                    <div class="room-info">
                        <h3>Standard Room</h3>
                        <p><i class="fa-solid fa-wifi"></i> Free Wifi & <i class="fa-solid fa-dumbbell"></i> Gym</p>
                        <div class="price">Rp. 500.000 / Malam</div>
                    </div>
                </div>
                <div class="glass-container room-card">
                    <div class="room-info">
                        <h3>Deluxe Room</h3>
                        <p><i class="fa-solid fa-wifi"></i> Free Wifi, <i class="fa-solid fa-dumbbell"></i> Gym & <i class="fa-solid fa-water-ladder"></i> Pool</p>
                        <div class="price">Rp. 1.000.000 / Malam</div>
                    </div>
                </div>
                <div class="glass-container room-card">
                    <div class="room-info">
                        <h3>Executive Room</h3>
                        <p><i class="fa-solid fa-wifi"></i> Free Wifi, <i class="fa-solid fa-water-ladder"></i> Pool, <i class="fa-solid fa-martini-glass"></i> Bar & Lounge</p>
                        <div class="price">Rp. 1.500.000 / Malam</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Attraction Section -->
        <div class="glass-container" style="margin-top: 4rem;">
            <div style="text-align: center; margin-bottom: 2rem;">
                <h3 style="font-size: 2rem;">Mengapa Memilih The Oberai?</h3>
                <p style="color: var(--text-secondary);">Kenyamanan dan Kemewahan Terbaik di Pusat Kota</p>
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem; text-align: center;">
                <div>
                    <i class="fa-solid fa-bed" style="font-size: 2.5rem; color: var(--gold); margin-bottom: 1rem;"></i>
                    <h4>Kamar Premium</h4>
                    <p style="font-size: 0.85rem; color: var(--text-secondary);">Kasur king-size dengan pemandangan kota yang menakjubkan.</p>
                </div>
                <div>
                    <i class="fa-solid fa-utensils" style="font-size: 2.5rem; color: var(--gold); margin-bottom: 1rem;"></i>
                    <h4>Restoran Bintang 5</h4>
                    <p style="font-size: 0.85rem; color: var(--text-secondary);">Hidangan lokal dan internasional dari chef terbaik kami.</p>
                </div>
                <div>
                    <i class="fa-solid fa-spa" style="font-size: 2.5rem; color: var(--gold); margin-bottom: 1rem;"></i>
                    <h4>Spa & Relaksasi</h4>
                    <p style="font-size: 0.85rem; color: var(--text-secondary);">Segarkan tubuh dan pikiran Anda dengan layanan spa eksklusif.</p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        // Initialize Flatpickr
        flatpickr(".date-input", {
            altInput: true,
            altFormat: "F j, Y",
            dateFormat: "Y-m-d",
            minDate: "today",
            theme: "dark",
            onChange: function() {
                calculateTotal();
            }
        });

        function calculateTotal() {
            const checkinDate = document.getElementById('checkin_date').value;
            const checkoutDate = document.getElementById('checkout_date').value;
            const roomType = document.getElementById('room_type').value;
            const totalRoom = parseInt(document.getElementById('total_room').value);
            const totalPriceInput = document.getElementById('total_price');

            if (checkinDate && checkoutDate && roomType && totalRoom > 0) {
                const date1 = new Date(checkinDate);
                const date2 = new Date(checkoutDate);
                
                // Set hours to 0 to properly compare dates
                date1.setHours(0, 0, 0, 0);
                date2.setHours(0, 0, 0, 0);

                const timeDiff = date2.getTime() - date1.getTime();
                const daysDiff = Math.ceil(timeDiff / (1000 * 3600 * 24));

                if (daysDiff > 0) {
                    let pricePerNight = 0;
                    if (roomType === 'Standard') pricePerNight = 500000;
                    else if (roomType === 'Deluxe') pricePerNight = 1000000;
                    else if (roomType === 'Executive') pricePerNight = 1500000;

                    const total = daysDiff * totalRoom * pricePerNight;
                    totalPriceInput.value = 'Rp. ' + total.toLocaleString('id-ID');
                } else {
                    totalPriceInput.value = 'Rp. 0 (Tanggal tidak valid)';
                }
            } else {
                totalPriceInput.value = 'Rp. 0';
            }
        }

        document.getElementById('checkin_date').addEventListener('change', calculateTotal);
        document.getElementById('checkout_date').addEventListener('change', calculateTotal);
        document.getElementById('room_type').addEventListener('change', calculateTotal);
        document.getElementById('total_room').addEventListener('input', calculateTotal);
        document.getElementById('total_room').addEventListener('change', calculateTotal);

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
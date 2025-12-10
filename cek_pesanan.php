<?php
session_start();
include 'config/koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Pesanan - Toko Citarasa Mie Kuning</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #fdf9f3;
        }
        .navbar {
            background-color: #ffc107;
        }
        .form-container {
            max-width: 600px;
            margin: 5rem auto;
            padding: 2rem;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .footer {
            background-color: #343a40;
            color: white;
            padding: 2rem 0;
            margin-top: 4rem;
        }
    </style>
</head>
<body>

    <!-- Header -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <img src="assets/img/logomie1.png" alt="Mie Kuning Logo" style="height: 60px;">
            </a>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php#menu">Menu</a></li>
                    <li class="nav-item"><a class="nav-link" href="kontak.php">Kontak</a></li>
                    <li class="nav-item"><a class="nav-link active" href="cek_pesanan.php">Cek Pesanan</a></li>
                    <li class="nav-item">
                        <a class="nav-link" href="keranjang.php">
                            <i class="bi bi-cart fs-5"></i>
                        </a>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="login.php">Admin Login</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Form Section -->
    <div class="container">
        <div class="form-container">
            <h2 class="text-center mb-4 fw-bold">Cek Riwayat Pesanan Anda</h2>
            <p class="text-center text-muted mb-4">Masukkan nomor HP yang Anda gunakan saat memesan untuk melihat riwayat pesanan.</p>
            
            <form action="riwayat_pesanan.php" method="POST">
                <div class="mb-3">
                    <label for="no_hp" class="form-label">Nomor HP</label>
                    <input type="tel" class="form-control" id="no_hp" name="no_hp" placeholder="Contoh: 081234567890" required>
                </div>
                <div class="d-grid mt-4">
                    <button type="submit" class="btn btn-warning fw-bold">Cari Pesanan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer fixed-bottom">
        <div class="container text-center">
            <p>&copy; 2025 Toko Citarasa Mie Kuning. All Rights Reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

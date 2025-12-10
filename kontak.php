<?php
session_start();
include 'config/koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak - Toko Citarasa Mie Kuning</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts (Poppins) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #fdf9f3;
        }
        .navbar {
            background-color: #ffc107;
        }
        .footer {
            background-color: #343a40;
            color: white;
            padding: 2rem 0;
        }
        .contact-section {
            padding: 4rem 0;
        }
        .form-control:focus {
            border-color: #ffc107;
            box-shadow: 0 0 0 0.25rem rgba(255, 193, 7, 0.5);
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
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#menu">Menu</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="kontak.php">Kontak</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="cek_pesanan.php">Cek Pesanan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="keranjang.php">
                            <i class="bi bi-cart fs-5"></i>
                            <?php 
                            $jumlah_item = 0;
                            if (isset($_SESSION['cart'])) {
                                $jumlah_item = count($_SESSION['cart']);
                            }
                            if ($jumlah_item > 0) {
                                echo '<span class="badge bg-danger ms-1">' . $jumlah_item . '</span>';
                            }
                            ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">Admin Login</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Contact Section -->
    <main class="contact-section">
        <div class="container">
            <h2 class="text-center mb-5 fw-bold">Hubungi Kami</h2>
            <div class="row">
                <div class="col-md-5 mb-4">
                    <h4 class="fw-bold">Informasi Kontak</h4>
                    <p>Jika Anda memiliki pertanyaan, jangan ragu untuk menghubungi kami melalui detail di bawah ini.</p>
                    <ul class="list-unstyled">
                        <li class="mb-3">
                            <strong>Alamat:</strong><br>
                            Jl. Sejati No. 1, Kota Bahagia
                        </li>
                        <li class="mb-3">
                            <strong>Email:</strong><br>
                            kontak@miekuning.com
                        </li>
                        <li class="mb-3">
                            <strong>Telepon:</strong><br>
                            0878-4141-5588
                        </li>
                    </ul>
                </div>
                <div class="col-md-7">
                    <h4 class="fw-bold">Kirim Pesan</h4>
                    <form action="#" method="POST">
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" id="nama" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Alamat Email</label>
                            <input type="email" class="form-control" id="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="subjek" class="form-label">Subjek</label>
                            <input type="text" class="form-control" id="subjek" required>
                        </div>
                        <div class="mb-3">
                            <label for="pesan" class="form-label">Pesan</label>
                            <textarea class="form-control" id="pesan" rows="5" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-warning fw-bold">Kirim Pesan</button>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container text-center">
            <p>&copy; 2025 Toko Citarasa Mie Kuning. All Rights Reserved.</p>
            <p>Jl. Sejati No. 1, Kota Bahagia</p>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
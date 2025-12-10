<?php
session_start();
include 'config/koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Citarasa Mie Kuning</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Fonts (Poppins) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #fdf9f3; /* Light yellow background */
        }
        .navbar {
            background-color: #ffc107; /* Main yellow color */
        }
        .hero-section {
            background-image: linear-gradient(rgba(0, 0, 0, 0.1), rgba(0, 0, 0, 0.1)), url('assets/img/mie1.jpg');
            background-size: cover;
            background-position: center;
            color: white;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.7);
            padding: 10rem 0;
            text-align: center;
        }
        .hero-section h1 {
            font-weight: 700;
            font-size: 3.5rem;
        }
        .menu-section {
            padding: 4rem 0;
        }
        .card {
            border: none;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            transition: transform 0.2s;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .menu-section .card-img-top {
            height: 200px;
            object-fit: cover;
        }
        .card-title {
            font-weight: 700;
            color: #d9534f; /* Red accent */
        }
        .card-price {
            font-weight: 500;
            color: #28a745; /* Green accent */
        }
        .footer {
            background-color: #343a40;
            color: white;
            padding: 2rem 0;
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
                        <a class="nav-link active" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#menu">Menu</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="kontak.php">Kontak</a>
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

    <!-- Hero Section -->
    <header class="hero-section">
        <div class="container">
            <h1>Lezatnya Citarasa Mie Kuning!</h1>
            <p class="lead">Pesan sekarang dan rasakan kenikmatan mie kuning spesial.</p>
        </div>
    </header>

    <!-- Menu Section -->
    <main id="menu" class="menu-section">
        <div class="container">
            <h2 class="text-center mb-5 fw-bold">Menu Tersedia</h2>
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
                <?php
                $query = "SELECT * FROM menu ORDER BY id ASC";
                $result = mysqli_query($koneksi, $query);
                if(mysqli_num_rows($result) > 0):
                    while($row = mysqli_fetch_assoc($result)):
                ?>
                <div class="col">
                    <div class="card h-100">
                        <img src="assets/img/<?php echo htmlspecialchars($row['gambar']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($row['nama']); ?>">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title text-center"><?php echo htmlspecialchars($row['nama']); ?></h5>
                            <p class="card-text text-center">Rasa: <span class="badge bg-<?php echo ($row['rasa'] == 'Pedas') ? 'danger' : 'success'; ?>"><?php echo htmlspecialchars($row['rasa']); ?></span></p>
                            <p class="card-price fs-5 text-center">Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></p>
                            <form action="keranjang_aksi.php" method="POST" class="d-grid mt-auto">
                                <input type="hidden" name="menu_id" value="<?php echo $row['id']; ?>">
                                <input type="hidden" name="action" value="add">
                                <button type="submit" class="btn btn-success fw-bold">Masukkan Keranjang</button>
                            </form>
                        </div>
                    </div>
                </div>
                <?php
                    endwhile;
                else:
                ?>
                <div class="col-12">
                    <p class="text-center">Menu belum tersedia.</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container text-center">
            <p>&copy; 2025 Toko Citarasa Mie Kuning.</p>
            <p>Jl. Sejati No. 1, Kota Bahagia</p>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

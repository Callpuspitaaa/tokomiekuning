<?php
session_start();
include 'config/koneksi.php';

// Pastikan ada data POST dan no_hp tidak kosong
if ($_SERVER['REQUEST_METHOD'] != 'POST' || empty(trim($_POST['no_hp']))) {
    header('Location: cek_pesanan.php');
    exit();
}

$no_hp = htmlspecialchars(trim($_POST['no_hp']));

// Ambil data pesanan dari database
// Menggunakan JOIN untuk mendapatkan nama menu dari tabel menu
$stmt = $koneksi->prepare(
    "SELECT p.nama_pemesan, p.jumlah, p.total_harga, p.tanggal_pesan, m.nama AS nama_menu 
     FROM pesanan p 
     JOIN menu m ON p.menu_id = m.id 
     WHERE p.no_hp = ? 
     ORDER BY p.tanggal_pesan DESC"
);
$stmt->bind_param("s", $no_hp);
$stmt->execute();
$result = $stmt->get_result();

$pesanan = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $pesanan[] = $row;
    }
}

$stmt->close();
$koneksi->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pesanan - Toko Citarasa Mie Kuning</title>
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
        .history-container {
            max-width: 900px;
            margin: 4rem auto;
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
                    <li class="nav-item"><a class="nav-link" href="keranjang.php"><i class="bi bi-cart fs-5"></i></a></li>
                    <li class="nav-item"><a class="nav-link" href="login.php">Admin Login</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- History Section -->
    <div class="container">
        <div class="history-container">
            <h2 class="text-center mb-4 fw-bold">Riwayat Pesanan Anda</h2>
            <p class="text-center text-muted">Menampilkan riwayat pesanan untuk nomor HP: <strong><?php echo $no_hp; ?></strong></p>

            <?php if (!empty($pesanan)): ?>
            <div class="table-responsive mt-4">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th scope="col">Tanggal Pesan</th>
                            <th scope="col">Nama Pemesan</th>
                            <th scope="col">Menu</th>
                            <th scope="col" class="text-center">Jumlah</th>
                            <th scope="col" class="text-end">Total Harga</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pesanan as $item): ?>
                        <tr>
                            <td><?php echo date('d M Y, H:i', strtotime($item['tanggal_pesan'])); ?></td>
                            <td><?php echo htmlspecialchars($item['nama_pemesan']); ?></td>
                            <td><?php echo htmlspecialchars($item['nama_menu']); ?></td>
                            <td class="text-center"><?php echo $item['jumlah']; ?></td>
                            <td class="text-end">Rp <?php echo number_format($item['total_harga'], 0, ',', '.'); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="alert alert-warning text-center mt-4">
                Tidak ada riwayat pesanan yang ditemukan untuk nomor HP ini.
            </div>
            <?php endif; ?>

            <div class="text-center mt-4">
                <a href="cek_pesanan.php" class="btn btn-secondary">Cari Nomor Lain</a>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container text-center">
            <p>&copy; 2025 Toko Citarasa Mie Kuning. All Rights Reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

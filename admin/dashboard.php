<?php
session_start();
include '../config/koneksi.php';

// Cek jika admin belum login
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit();
}

// Ambil data untuk ringkasan
// Jumlah menu
$total_menu_query = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM menu");
$total_menu = mysqli_fetch_assoc($total_menu_query)['total'];

// Jumlah pesanan
$total_pesanan_query = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pesanan");
$total_pesanan = mysqli_fetch_assoc($total_pesanan_query)['total'];

// Pesanan terbaru
$pesanan_terbaru = mysqli_query($koneksi, "SELECT * FROM pesanan ORDER BY tanggal_pesan DESC LIMIT 5");

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Toko Citarasa Mie Kuning</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../assets/css/admin_style.css" rel="stylesheet">
</head>
<body>
    <div class="d-flex" id="wrapper">
        <!-- Sidebar -->
        <div class="bg-dark border-right" id="sidebar-wrapper">
            <div class="sidebar-heading text-white">Admin Panel</div>
            <div class="list-group list-group-flush">
                <a href="dashboard.php" class="list-group-item list-group-item-action bg-dark text-white active"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
                <a href="menu.php" class="list-group-item list-group-item-action bg-dark text-white"><i class="bi bi-card-list me-2"></i> Kelola Menu</a>
                <a href="pesanan.php" class="list-group-item list-group-item-action bg-dark text-white"><i class="bi bi-cart-check me-2"></i> Lihat Pesanan</a>
                <a href="../logout.php" class="list-group-item list-group-item-action bg-dark text-white"><i class="bi bi-box-arrow-right me-2"></i> Logout</a>
            </div>
        </div>
        <!-- /#sidebar-wrapper -->

        <!-- Page Content -->
        <div id="page-content-wrapper">
            <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom">
                <div class="container-fluid">
                    <button class="btn btn-primary" id="menu-toggle"><i class="bi bi-list"></i></button>
                    <h4 class="ms-3 mb-0">Dashboard</h4>
                </div>
            </nav>

            <div class="container-fluid p-4">
                <div class="row">
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card text-white bg-primary h-100">
                            <div class="card-body">
                                <h5 class="card-title"><i class="bi bi-card-list me-2"></i> Total Menu</h5>
                                <p class="card-text fs-4 fw-bold"><?php echo $total_menu; ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card text-white bg-success h-100">
                            <div class="card-body">
                                <h5 class="card-title"><i class="bi bi-cart-check me-2"></i> Total Pesanan</h5>
                                <p class="card-text fs-4 fw-bold"><?php echo $total_pesanan; ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="mb-0">Pesanan Terbaru</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Nama Pemesan</th>
                                        <th>Tanggal</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($pesanan = mysqli_fetch_assoc($pesanan_terbaru)): ?>
                                    <tr>
                                        <td><?php echo $pesanan['id']; ?></td>
                                        <td><?php echo htmlspecialchars($pesanan['nama_pemesan']); ?></td>
                                        <td><?php echo date('d M Y, H:i', strtotime($pesanan['tanggal_pesan'])); ?></td>
                                        <td>Rp <?php echo number_format($pesanan['total_harga'], 0, ',', '.'); ?></td>
                                        <td><span class="badge bg-info"><?php echo htmlspecialchars($pesanan['status']); ?></span></td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /#page-content-wrapper -->
    </div>
    <!-- /#wrapper -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById("menu-toggle").addEventListener("click", function() {
            document.getElementById("wrapper").classList.toggle("toggled");
        });
    </script>
</body>
</html>
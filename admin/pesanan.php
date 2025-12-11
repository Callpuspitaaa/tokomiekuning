<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit();
}

// Proses update status pesanan
if (isset($_POST['update_status'])) {
    $pesanan_id = (int)$_POST['pesanan_id'];
    $status = htmlspecialchars($_POST['status']);

    $stmt = $koneksi->prepare("UPDATE pesanan SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $pesanan_id);
    if ($stmt->execute()) {
        $_SESSION['pesan'] = "Status pesanan berhasil diperbarui.";
        $_SESSION['pesan_level'] = "success";
    } else {
        $_SESSION['pesan'] = "Gagal memperbarui status.";
        $_SESSION['pesan_level'] = "danger";
    }
    $stmt->close();
    header("Location: pesanan.php");
    exit();
}

$query = "SELECT p.*, m.nama as nama_menu FROM pesanan p LEFT JOIN menu m ON p.menu_id = m.id ORDER BY p.tanggal_pesan DESC";
$pesanan_items = mysqli_query($koneksi, $query);

if (!$pesanan_items) {
    die("SQL Error: " . mysqli_error($koneksi));
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lihat Pesanan - Admin</title>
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
                <a href="dashboard.php" class="list-group-item list-group-item-action bg-dark text-white"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
                <a href="menu.php" class="list-group-item list-group-item-action bg-dark text-white"><i class="bi bi-card-list me-2"></i> Kelola Menu</a>
                <a href="pesanan.php" class="list-group-item list-group-item-action bg-dark text-white active"><i class="bi bi-cart-check me-2"></i> Lihat Pesanan</a>
                <a href="../logout.php" class="list-group-item list-group-item-action bg-dark text-white"><i class="bi bi-box-arrow-right me-2"></i> Logout</a>
            </div>
        </div>
        <!-- /#sidebar-wrapper -->

        <!-- Page Content -->
        <div id="page-content-wrapper">
            <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom">
                <div class="container-fluid">
                    <button class="btn btn-primary" id="menu-toggle"><i class="bi bi-list"></i></button>
                    <h4 class="ms-3 mb-0">Lihat Pesanan</h4>
                </div>
            </nav>

            <div class="container-fluid p-4">
                <?php if (isset($_SESSION['pesan'])) : ?>
                <div class="alert alert-<?php echo $_SESSION['pesan_level']; ?> alert-dismissible fade show" role="alert">
                    <?php echo $_SESSION['pesan']; unset($_SESSION['pesan']); unset($_SESSION['pesan_level']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php endif; ?>

                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Daftar Pesanan Masuk</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ID</th>
                                        <th>Nama Pemesan</th>
                                        <th>Alamat</th>
                                        <th>No. HP</th>
                                        <th>Menu</th>
                                        <th>Jumlah</th>
                                        <th>Total Harga</th>
                                        <th>Metode Bayar</th>
                                        <th>Tanggal</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($item = mysqli_fetch_assoc($pesanan_items)):
                                        $status_class = 'bg-secondary';
                                        if ($item['status'] == 'Diproses') $status_class = 'bg-warning';
                                        if ($item['status'] == 'Dikirim') $status_class = 'bg-info';
                                        if ($item['status'] == 'Selesai') $status_class = 'bg-success';
                                        if ($item['status'] == 'Dibatalkan') $status_class = 'bg-danger';
                                    ?>
                                    <tr>
                                        <td><?php echo $item['id']; ?></td>
                                        <td><?php echo htmlspecialchars($item['nama_pemesan']); ?></td>
                                        <td><?php echo htmlspecialchars($item['alamat']); ?></td>
                                        <td><?php echo htmlspecialchars($item['no_hp']); ?></td>
                                        <td><?php echo htmlspecialchars($item['nama_menu']); ?></td>
                                        <td><?php echo $item['jumlah']; ?></td>
                                        <td>Rp <?php echo number_format($item['total_harga'], 0, ',', '.'); ?></td>
                                        <td><?php echo htmlspecialchars($item['metode_pembayaran']); ?></td>
                                        <td><?php echo date('d M Y, H:i', strtotime($item['tanggal_pesan'])); ?></td>
                                        <td><span class="badge <?php echo $status_class; ?>"><?php echo htmlspecialchars($item['status']); ?></span></td>
                                        <td>
                                            <form action="pesanan.php" method="POST" class="d-flex">
                                                <input type="hidden" name="pesanan_id" value="<?php echo $item['id']; ?>">
                                                <select name="status" class="form-select form-select-sm me-2">
                                                    <option value="Baru" <?php echo ($item['status'] == 'Baru') ? 'selected' : ''; ?>>Baru</option>
                                                    <option value="Diproses" <?php echo ($item['status'] == 'Diproses') ? 'selected' : ''; ?>>Diproses</option>
                                                    <option value="Dikirim" <?php echo ($item['status'] == 'Dikirim') ? 'selected' : ''; ?>>Dikirim</option>
                                                    <option value="Selesai" <?php echo ($item['status'] == 'Selesai') ? 'selected' : ''; ?>>Selesai</option>
                                                    <option value="Dibatalkan" <?php echo ($item['status'] == 'Dibatalkan') ? 'selected' : ''; ?>>Dibatalkan</option>
                                                </select>
                                                <button type="submit" name="update_status" class="btn btn-sm btn-primary">Update</button>
                                            </form>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById("menu-toggle").addEventListener("click", function() {
            document.getElementById("wrapper").classList.toggle("toggled");
        });
    </script>
</body>
</html>
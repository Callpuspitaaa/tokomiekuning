<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit();
}

// Proses hapus menu
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    // Hapus gambar terkait dulu
    $stmt = $koneksi->prepare("SELECT gambar FROM menu WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $gambar_path = '../assets/img/' . $row['gambar'];
        if (file_exists($gambar_path) && is_writable($gambar_path)) {
            unlink($gambar_path);
        }
    }
    $stmt->close();

    // Hapus data dari database
    $delete_stmt = $koneksi->prepare("DELETE FROM menu WHERE id = ?");
    $delete_stmt->bind_param("i", $id);
    if ($delete_stmt->execute()) {
        $_SESSION['pesan'] = "Menu berhasil dihapus.";
        $_SESSION['pesan_level'] = "success";
    } else {
        $_SESSION['pesan'] = "Gagal menghapus menu.";
        $_SESSION['pesan_level'] = "danger";
    }
    $delete_stmt->close();
    header("Location: menu.php");
    exit();
}

$menu_items = mysqli_query($koneksi, "SELECT * FROM menu ORDER BY id ASC");

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Menu - Admin</title>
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
                <a href="menu.php" class="list-group-item list-group-item-action bg-dark text-white active"><i class="bi bi-card-list me-2"></i> Kelola Menu</a>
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
                    <h4 class="ms-3 mb-0">Kelola Menu</h4>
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
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Daftar Menu</h5>
                        <a href="tambah_menu.php" class="btn btn-success"><i class="bi bi-plus-circle me-2"></i> Tambah Menu</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ID</th>
                                        <th>Gambar</th>
                                        <th>Nama Menu</th>
                                        <th>Rasa</th>
                                        <th>Harga</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($item = mysqli_fetch_assoc($menu_items)): ?>
                                    <tr>
                                        <td><?php echo $item['id']; ?></td>
                                        <td><img src="../assets/img/<?php echo htmlspecialchars($item['gambar']); ?>" alt="" width="100"></td>
                                        <td><?php echo htmlspecialchars($item['nama']); ?></td>
                                        <td><span class="badge bg-<?php echo ($item['rasa'] == 'Pedas') ? 'danger' : 'info'; ?>"><?php echo htmlspecialchars($item['rasa']); ?></span></td>
                                        <td>Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?></td>
                                        <td>
                                            <a href="edit_menu.php?id=<?php echo $item['id']; ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil-square"></i> Edit</a>
                                            <a href="menu.php?action=delete&id=<?php echo $item['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus menu ini?');"><i class="bi bi-trash"></i> Hapus</a>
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
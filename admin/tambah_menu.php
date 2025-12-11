<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = htmlspecialchars(trim($_POST['nama']));
    $rasa = htmlspecialchars(trim($_POST['rasa']));
    $harga = (int)$_POST['harga'];
    $gambar = '';

    // Proses upload gambar
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $target_dir = "../assets/img/";
        $gambar = basename($_FILES["gambar"]["name"]);
        $target_file = $target_dir . $gambar;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Validasi
        $check = getimagesize($_FILES["gambar"]["tmp_name"]);
        if ($check !== false && in_array($imageFileType, ['jpg', 'png', 'jpeg', 'gif'])) {
            if (!move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file)) {
                $_SESSION['pesan'] = "Gagal mengupload gambar.";
                $_SESSION['pesan_level'] = "danger";
                $gambar = ''; // Reset nama gambar jika gagal
            }
        } else {
            $_SESSION['pesan'] = "File bukan gambar atau format tidak didukung.";
            $_SESSION['pesan_level'] = "warning";
            $gambar = '';
        }
    }

    if (!empty($nama) && !empty($rasa) && $harga > 0 && !empty($gambar)) {
        $stmt = $koneksi->prepare("INSERT INTO menu (nama, rasa, harga, gambar) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssis", $nama, $rasa, $harga, $gambar);
        if ($stmt->execute()) {
            $_SESSION['pesan'] = "Menu baru berhasil ditambahkan.";
            $_SESSION['pesan_level'] = "success";
            header("Location: menu.php");
            exit();
        } else {
            $_SESSION['pesan'] = "Gagal menyimpan menu.";
            $_SESSION['pesan_level'] = "danger";
        }
        $stmt->close();
    } else {
        if (empty($gambar) && !isset($_SESSION['pesan'])) {
             $_SESSION['pesan'] = "Harap lengkapi semua kolom dan upload gambar.";
             $_SESSION['pesan_level'] = "warning";
        }
    }
    header("Location: tambah_menu.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Menu - Admin</title>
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
                    <h4 class="ms-3 mb-0">Tambah Menu</h4>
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
                        <h5 class="mb-0">Form Tambah Menu</h5>
                    </div>
                    <div class="card-body">
                        <form action="tambah_menu.php" method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama Menu</label>
                                <input type="text" class="form-control" id="nama" name="nama" required>
                            </div>
                            <div class="mb-3">
                                <label for="rasa" class="form-label">Rasa</label>
                                <select class="form-select" id="rasa" name="rasa" required>
                                    <option value="Pedas">Pedas</option>
                                    <option value="Asin">Asin</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="harga" class="form-label">Harga</label>
                                <input type="number" class="form-control" id="harga" name="harga" min="0" required>
                            </div>
                            <div class="mb-3">
                                <label for="gambar" class="form-label">Gambar</label>
                                <input class="form-control" type="file" id="gambar" name="gambar" accept="image/*" required>
                            </div>
                            <button type="submit" class="btn btn-success">Simpan Menu</button>
                            <a href="menu.php" class="btn btn-secondary">Batal</a>
                        </form>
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
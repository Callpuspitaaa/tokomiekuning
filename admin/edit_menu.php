<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit();
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$menu = null;

if ($id > 0) {
    $stmt = $koneksi->prepare("SELECT * FROM menu WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $menu = $result->fetch_assoc();
    } else {
        die("Menu tidak ditemukan!");
    }
    $stmt->close();
} else {
    die("ID menu tidak valid.");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = htmlspecialchars(trim($_POST['nama']));
    $rasa = htmlspecialchars(trim($_POST['rasa']));
    $harga = (int)$_POST['harga'];
    $gambar_lama = $_POST['gambar_lama'];
    $gambar_baru = $_FILES['gambar']['name'];

    $gambar = $gambar_lama;
    // Proses upload gambar baru jika ada
    if (!empty($gambar_baru)) {
        $target_dir = "../assets/img/";
        $gambar = basename($gambar_baru);
        $target_file = $target_dir . $gambar;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        $check = getimagesize($_FILES["gambar"]["tmp_name"]);
        if ($check !== false && in_array($imageFileType, ['jpg', 'png', 'jpeg', 'gif'])) {
            if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file)) {
                // Hapus gambar lama jika berhasil upload baru
                if ($gambar_lama && file_exists($target_dir . $gambar_lama)) {
                    unlink($target_dir . $gambar_lama);
                }
            } else {
                $_SESSION['pesan'] = "Gagal mengupload gambar baru.";
                $_SESSION['pesan_level'] = "danger";
                $gambar = $gambar_lama; // Kembalikan ke gambar lama jika gagal
            }
        } else {
            $_SESSION['pesan'] = "File bukan gambar atau format tidak didukung.";
            $_SESSION['pesan_level'] = "warning";
            $gambar = $gambar_lama;
        }
    }

    if (!empty($nama) && !empty($rasa) && $harga > 0) {
        $stmt = $koneksi->prepare("UPDATE menu SET nama = ?, rasa = ?, harga = ?, gambar = ? WHERE id = ?");
        $stmt->bind_param("ssisi", $nama, $rasa, $harga, $gambar, $id);
        if ($stmt->execute()) {
            $_SESSION['pesan'] = "Menu berhasil diperbarui.";
            $_SESSION['pesan_level'] = "success";
            header("Location: menu.php");
            exit();
        } else {
            $_SESSION['pesan'] = "Gagal memperbarui menu.";
            $_SESSION['pesan_level'] = "danger";
        }
        $stmt->close();
    } else {
        $_SESSION['pesan'] = "Harap lengkapi semua kolom.";
        $_SESSION['pesan_level'] = "warning";
    }
    header("Location: edit_menu.php?id=" . $id);
    exit();
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Menu - Admin</title>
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
                    <h4 class="ms-3 mb-0">Edit Menu</h4>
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
                        <h5 class="mb-0">Form Edit Menu</h5>
                    </div>
                    <div class="card-body">
                        <form action="edit_menu.php?id=<?php echo $id; ?>" method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="gambar_lama" value="<?php echo htmlspecialchars($menu['gambar']); ?>">
                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama Menu</label>
                                <input type="text" class="form-control" id="nama" name="nama" value="<?php echo htmlspecialchars($menu['nama']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="rasa" class="form-label">Rasa</label>
                                <select class="form-select" id="rasa" name="rasa" required>
                                    <option value="Pedas" <?php echo ($menu['rasa'] == 'Pedas') ? 'selected' : ''; ?>>Pedas</option>
                                    <option value="Asin" <?php echo ($menu['rasa'] == 'Asin') ? 'selected' : ''; ?>>Asin</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="harga" class="form-label">Harga</label>
                                <input type="number" class="form-control" id="harga" name="harga" value="<?php echo $menu['harga']; ?>" min="0" required>
                            </div>
                            <div class="mb-3">
                                <label for="gambar" class="form-label">Gambar</label>
                                <input class="form-control" type="file" id="gambar" name="gambar" accept="image/*">
                                <small class="form-text text-muted">Kosongkan jika tidak ingin mengubah gambar.</small>
                                <div class="mt-2">
                                    <img src="../assets/img/<?php echo htmlspecialchars($menu['gambar']); ?>" alt="" width="150">
                                </div>
                            </div>
                            <button type="submit" class="btn btn-success">Simpan Perubahan</button>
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
<?php
session_start();
include '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = (int)$_POST['id'];
    $nama = htmlspecialchars(trim($_POST['nama']));
    $rasa = htmlspecialchars(trim($_POST['rasa']));
    $harga = (int)$_POST['harga'];
    $gambar_lama = htmlspecialchars($_POST['gambar_lama']);
    $gambar_nama = $gambar_lama;

    // Cek apakah ada gambar baru yang diunggah
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
        $gambar = $_FILES['gambar'];
        $target_dir = "../assets/img/";
        $gambar_nama_baru = time() . '-' . basename($gambar["name"]);
        $target_file = $target_dir . $gambar_nama_baru;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        $check = getimagesize($gambar["tmp_name"]);
        if ($check !== false) {
            if ($imageFileType == "jpg" || $imageFileType == "png" || $imageFileType == "jpeg") {
                if (move_uploaded_file($gambar["tmp_name"], $target_file)) {
                    // Hapus gambar lama jika ada
                    if (!empty($gambar_lama) && file_exists($target_dir . $gambar_lama)) {
                        unlink($target_dir . $gambar_lama);
                    }
                    $gambar_nama = $gambar_nama_baru;
                } else {
                     $_SESSION['pesan'] = "Gagal mengunggah gambar baru.";
                     $_SESSION['pesan_level'] = "danger";
                     header("Location: menu.php");
                     exit();
                }
            } else {
                $_SESSION['pesan'] = "Hanya format JPG, JPEG, PNG yang diizinkan.";
                $_SESSION['pesan_level'] = "danger";
                header("Location: menu.php");
                exit();
            }
        }
    }

    // Update database
    $stmt = $koneksi->prepare("UPDATE menu SET nama = ?, rasa = ?, harga = ?, gambar = ? WHERE id = ?");
    $stmt->bind_param("ssisi", $nama, $rasa, $harga, $gambar_nama, $id);

    if ($stmt->execute()) {
        $_SESSION['pesan'] = "Menu berhasil diperbarui.";
        $_SESSION['pesan_level'] = "success";
    } else {
        $_SESSION['pesan'] = "Gagal memperbarui menu.";
        $_SESSION['pesan_level'] = "danger";
    }
    $stmt->close();
    header("Location: menu.php");
    exit();

} else {
    header("Location: menu.php");
    exit();
}
?>
<?php
session_start();
include '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = htmlspecialchars(trim($_POST['nama']));
    $rasa = htmlspecialchars(trim($_POST['rasa']));
    $harga = (int)$_POST['harga'];

    // Proses upload gambar
    $gambar = $_FILES['gambar'];
    $gambar_nama = '';
    if ($gambar['error'] === UPLOAD_ERR_OK) {
        $target_dir = "../assets/img/";
        // Buat nama file unik untuk menghindari tumpang tindih
        $gambar_nama = time() . '-' . basename($gambar["name"]);
        $target_file = $target_dir . $gambar_nama;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Cek apakah file adalah gambar asli
        $check = getimagesize($gambar["tmp_name"]);
        if ($check !== false) {
            // Batasi tipe file
            if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg") {
                $_SESSION['pesan'] = "Maaf, hanya file JPG, JPEG, & PNG yang diizinkan.";
                $_SESSION['pesan_level'] = "danger";
                header("Location: tambah_menu.php");
                exit();
            }

            // Pindahkan file
            if (!move_uploaded_file($gambar["tmp_name"], $target_file)) {
                $_SESSION['pesan'] = "Maaf, terjadi kesalahan saat mengunggah file Anda.";
                $_SESSION['pesan_level'] = "danger";
                header("Location: tambah_menu.php");
                exit();
            }
        } else {
            $_SESSION['pesan'] = "File yang diunggah bukan gambar.";
            $_SESSION['pesan_level'] = "danger";
            header("Location: tambah_menu.php");
            exit();
        }
    } else {
        $_SESSION['pesan'] = "Tidak ada file gambar yang diunggah atau terjadi error.";
        $_SESSION['pesan_level'] = "danger";
        header("Location: tambah_menu.php");
        exit();
    }

    // Simpan ke database
    if (!empty($gambar_nama)) {
        $stmt = $koneksi->prepare("INSERT INTO menu (nama, rasa, harga, gambar) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssis", $nama, $rasa, $harga, $gambar_nama);

        if ($stmt->execute()) {
            $_SESSION['pesan'] = "Menu baru berhasil ditambahkan.";
            $_SESSION['pesan_level'] = "success";
        } else {
            $_SESSION['pesan'] = "Gagal menambahkan menu baru.";
            $_SESSION['pesan_level'] = "danger";
        }
        $stmt->close();
    }

    header("Location: menu.php");
    exit();

} else {
    header("Location: tambah_menu.php");
    exit();
}
?>
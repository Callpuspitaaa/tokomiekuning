<?php
session_start();
include '../config/koneksi.php';

// Pastikan admin sudah login
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit();
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    // Ambil nama file gambar sebelum menghapus data dari DB
    $stmt = $koneksi->prepare("SELECT gambar FROM menu WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 1) {
        $menu = $result->fetch_assoc();
        $gambar_file = $menu['gambar'];

        // Hapus data dari database
        $delete_stmt = $koneksi->prepare("DELETE FROM menu WHERE id = ?");
        $delete_stmt->bind_param("i", $id);
        if ($delete_stmt->execute()) {
            // Jika berhasil hapus dari DB, hapus file gambarnya
            $file_path = '../assets/img/' . $gambar_file;
            if (file_exists($file_path)) {
                unlink($file_path);
            }
            $_SESSION['pesan'] = "Menu berhasil dihapus.";
            $_SESSION['pesan_level'] = "success";
        } else {
            $_SESSION['pesan'] = "Gagal menghapus menu.";
            $_SESSION['pesan_level'] = "danger";
        }
        $delete_stmt->close();
    } else {
        $_SESSION['pesan'] = "Menu tidak ditemukan.";
        $_SESSION['pesan_level'] = "danger";
    }
    $stmt->close();
} else {
    $_SESSION['pesan'] = "ID menu tidak valid.";
    $_SESSION['pesan_level'] = "danger";
}

header("Location: menu.php");
exit();
?>
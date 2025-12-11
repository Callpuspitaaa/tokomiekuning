<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit();
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $stmt = $koneksi->prepare("UPDATE pesanan SET status = 'Selesai' WHERE id = ? AND status = 'Baru'");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            $_SESSION['pesan'] = "Status pesanan berhasil diubah menjadi Selesai.";
            $_SESSION['pesan_level'] = "success";
        } else {
            $_SESSION['pesan'] = "Status pesanan sudah Selesai atau pesanan tidak ditemukan.";
            $_SESSION['pesan_level'] = "warning";
        }
    } else {
        $_SESSION['pesan'] = "Gagal mengubah status pesanan.";
        $_SESSION['pesan_level'] = "danger";
    }
    $stmt->close();
} else {
    $_SESSION['pesan'] = "ID pesanan tidak valid.";
    $_SESSION['pesan_level'] = "danger";
}

header("Location: pesanan.php");
exit();
?>
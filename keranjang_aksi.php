<?php
session_start();
include 'config/koneksi.php';

// Inisialisasi keranjang jika belum ada
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$action = isset($_POST['action']) ? $_POST['action'] : (isset($_GET['action']) ? $_GET['action'] : '');
$menu_id = isset($_POST['menu_id']) ? (int)$_POST['menu_id'] : (isset($_GET['menu_id']) ? (int)$_GET['menu_id'] : 0);

// Fungsi untuk menambahkan item ke keranjang
if ($action == 'add' && $menu_id > 0) {
    $jumlah = isset($_POST['jumlah']) ? (int)$_POST['jumlah'] : 1;

    // Cek apakah produk sudah ada di keranjang
    if (isset($_SESSION['cart'][$menu_id])) {
        // Jika sudah ada, tambahkan jumlahnya
        $_SESSION['cart'][$menu_id]['jumlah'] += $jumlah;
    } else {
        // Jika belum ada, ambil data produk dari DB
        $stmt = $koneksi->prepare("SELECT nama, harga, gambar FROM menu WHERE id = ?");
        $stmt->bind_param("i", $menu_id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($menu = $result->fetch_assoc()) {
            $_SESSION['cart'][$menu_id] = [
                "nama" => $menu['nama'],
                "harga" => $menu['harga'],
                "jumlah" => $jumlah,
                "gambar" => $menu['gambar']
            ];
        }
        $stmt->close();
    }
    $_SESSION['pesan'] = "Item berhasil ditambahkan ke keranjang!";
    $_SESSION['pesan_level'] = "success";
    header('Location: index.php#menu');
    exit();
}

// Fungsi untuk mengupdate jumlah item
if ($action == 'update' && $menu_id > 0) {
    $jumlah = isset($_POST['jumlah']) ? (int)$_POST['jumlah'] : (isset($_GET['jumlah']) ? (int)$_GET['jumlah'] : 0);
    if ($jumlah > 0) {
        if (isset($_SESSION['cart'][$menu_id])) {
            $_SESSION['cart'][$menu_id]['jumlah'] = $jumlah;
        }
    } else {
        // Jika jumlah 0 atau kurang, hapus item
        unset($_SESSION['cart'][$menu_id]);
    }
    header('Location: keranjang.php');
    exit();
}

// Fungsi untuk menghapus item dari keranjang
if ($action == 'remove' && $menu_id > 0) {
    if (isset($_SESSION['cart'][$menu_id])) {
        unset($_SESSION['cart'][$menu_id]);
        $_SESSION['pesan_keranjang'] = "Item berhasil dihapus.";
        $_SESSION['pesan_level_keranjang'] = "warning";
    }
    header('Location: keranjang.php');
    exit();
}

// Fungsi untuk mengosongkan keranjang
if ($action == 'clear') {
    unset($_SESSION['cart']);
    $_SESSION['pesan_keranjang'] = "Keranjang berhasil dikosongkan.";
    $_SESSION['pesan_level_keranjang'] = "info";
    header('Location: keranjang.php');
    exit();
}

// Jika tidak ada aksi yang cocok, kembali ke index
header('Location: index.php');
exit();
?>
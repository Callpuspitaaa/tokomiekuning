<?php
session_start();
include 'config/koneksi.php';

// Pastikan metode request adalah POST dan keranjang checkout tidak kosong
if ($_SERVER['REQUEST_METHOD'] != 'POST' || empty($_SESSION['checkout_cart'])) {
    header('Location: index.php');
    exit();
}

// Ambil dan bersihkan data dari form
$nama_pemesan = isset($_POST['nama_pemesan']) ? htmlspecialchars(trim($_POST['nama_pemesan'])) : '';
$alamat = isset($_POST['alamat']) ? htmlspecialchars(trim($_POST['alamat'])) : '';
$no_hp = isset($_POST['no_hp']) ? htmlspecialchars(trim($_POST['no_hp'])) : '';
$metode_pembayaran = isset($_POST['metode_pembayaran']) ? htmlspecialchars(trim($_POST['metode_pembayaran'])) : '';

// Validasi dasar
if (empty($nama_pemesan) || empty($alamat) || empty($no_hp) || empty($metode_pembayaran)) {
    $_SESSION['pesan'] = "Harap lengkapi semua kolom data pengiriman.";
    $_SESSION['pesan_level'] = "warning";
    header('Location: pemesanan.php');
    exit();
}

// Gunakan keranjang checkout untuk proses ini
$cart = $_SESSION['checkout_cart'];

// Memulai transaksi database
$koneksi->begin_transaction();

try {
    // Siapkan statement INSERT untuk tabel pesanan (sesuai skema denormalized)
    $stmt = $koneksi->prepare(
        "INSERT INTO pesanan (nama_pemesan, alamat, no_hp, metode_pembayaran, menu_id, jumlah, total_harga) VALUES (?, ?, ?, ?, ?, ?, ?)"
    );

    // Loop melalui setiap item di keranjang dan simpan sebagai pesanan terpisah
    foreach ($cart as $menu_id => $item) {
        $jumlah = $item['jumlah'];
        $total_harga_item = $item['harga'] * $jumlah; // Hitung total harga untuk item ini

        // Bind parameter ke statement
        $stmt->bind_param(
            "ssssiid",
            $nama_pemesan,
            $alamat,
            $no_hp,
            $metode_pembayaran,
            $menu_id,
            $jumlah,
            $total_harga_item
        );
        
        // Eksekusi statement untuk setiap item
        $stmt->execute();
    }

    // Jika semua query berhasil, commit transaksi
    $koneksi->commit();

    // Hapus item yang sudah di-checkout dari keranjang utama
    if (isset($_SESSION['cart'])) {
        foreach ($cart as $menu_id => $item) {
            unset($_SESSION['cart'][$menu_id]);
        }
    }

    // Kosongkan keranjang checkout dan redirect ke halaman sukses
    unset($_SESSION['checkout_cart']);
    $_SESSION['pesan'] = "Pesanan Anda telah berhasil dikirim! Terima kasih.";
    $_SESSION['pesan_level'] = "success";
    header("Location: sukses_pesan.php");
    exit();

} catch (mysqli_sql_exception $exception) {
    // Jika terjadi error, rollback transaksi
    $koneksi->rollback();

    // Set pesan error dan redirect kembali
    // Tampilkan error yang lebih detail untuk debugging
    $_SESSION['pesan'] = "Terjadi kesalahan saat menyimpan pesanan: " . $exception->getMessage();
    $_SESSION['pesan_level'] = "danger";
    header('Location: pemesanan.php');
    exit();
} finally {
    if (isset($stmt)) $stmt->close();
    $koneksi->close();
}
?>

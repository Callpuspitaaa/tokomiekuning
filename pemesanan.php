<?php
session_start();
include 'config/koneksi.php';

// Logika baru untuk menangani item yang dipilih dari keranjang
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['selected_items'])) {
    $selected_ids = $_POST['selected_items'];
    $cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
    $checkout_cart = [];

    foreach ($selected_ids as $id) {
        if (isset($cart[$id])) {
            $checkout_cart[$id] = $cart[$id];
        }
    }
    $_SESSION['checkout_cart'] = $checkout_cart;
} elseif (!isset($_SESSION['checkout_cart']) || empty($_SESSION['checkout_cart'])) {
    // Jika tidak ada item di checkout (mis. refresh halaman), kembali ke keranjang
    $_SESSION['pesan_keranjang'] = "Silakan pilih item yang ingin Anda beli terlebih dahulu.";
    $_SESSION['pesan_level_keranjang'] = "warning";
    header('Location: keranjang.php');
    exit();
}

// Gunakan checkout_cart untuk halaman ini
$cart = $_SESSION['checkout_cart'];

// Jika keranjang checkout kosong, redirect
if (empty($cart)) {
    $_SESSION['pesan_keranjang'] = "Tidak ada item yang dipilih untuk checkout.";
    $_SESSION['pesan_level_keranjang'] = "warning";
    header('Location: keranjang.php');
    exit();
}

$total_keseluruhan = 0;
foreach ($cart as $item) {
    $total_keseluruhan += $item['harga'] * $item['jumlah'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Toko Citarasa Mie Kuning</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #fdf9f3;
        }
        .navbar {
            background-color: #ffc107;
        }
        .form-container {
            max-width: 700px;
            margin: 4rem auto;
            padding: 2rem;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .footer {
            background-color: #343a40;
            color: white;
            padding: 2rem 0;
            margin-top: 4rem;
        }
        .payment-details {
            display: none; /* Sembunyikan detail pembayaran secara default */
            padding: 1rem;
            margin-top: 1rem;
            background-color: #f8f9fa;
            border-radius: 5px;
        }
    </style>
</head>
<body>

    <!-- Header -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">Mie Kuning</a>
        </div>
    </nav>

    <!-- Form Section -->
    <div class="container">
        <div class="form-container">
            <h2 class="text-center mb-4 fw-bold">Checkout Pemesanan</h2>
            
            <div class="alert alert-info">
                <h5>Ringkasan Pesanan</h5>
                <ul class="list-group list-group-flush">
                    <?php foreach($cart as $item): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <?php echo htmlspecialchars($item['nama']); ?> (x<?php echo $item['jumlah']; ?>)
                        <span>Rp <?php echo number_format($item['harga'] * $item['jumlah'], 0, ',', '.'); ?></span>
                    </li>
                    <?php endforeach; ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center fw-bold">
                        Total
                        <span>Rp <?php echo number_format($total_keseluruhan, 0, ',', '.'); ?></span>
                    </li>
                </ul>
            </div>

            <form action="proses_pesanan.php" method="POST">
                <h5 class="mt-4">Data Pengiriman</h5>
                <div class="mb-3">
                    <label for="nama_pemesan" class="form-label">Nama Anda</label>
                    <input type="text" class="form-control" id="nama_pemesan" name="nama_pemesan" required>
                </div>
                <div class="mb-3">
                    <label for="alamat" class="form-label">Alamat Lengkap</label>
                    <textarea class="form-control" id="alamat" name="alamat" rows="3" required></textarea>
                </div>
                <div class="mb-3">
                    <label for="no_hp" class="form-label">Nomor HP</label>
                    <input type="tel" class="form-control" id="no_hp" name="no_hp" required>
                </div>

                <div class="mb-3 mt-4">
                    <label class="form-label fw-bold">Metode Pembayaran</label>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="metode_pembayaran" id="cod" value="COD" checked required>
                        <label class="form-check-label" for="cod">Cash on Delivery (COD)</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="metode_pembayaran" id="transfer" value="Transfer Bank">
                        <label class="form-check-label" for="transfer">Transfer Bank</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="metode_pembayaran" id="gopay" value="GoPay">
                        <label class="form-check-label" for="gopay">GoPay</label>
                    </div>
                </div>

                <!-- Detail untuk setiap metode pembayaran -->
                <div id="cod-details" class="payment-details">
                    <p>Silakan siapkan uang tunai sesuai total pesanan untuk diserahkan kepada kurir saat pengiriman.</p>
                </div>
                <div id="transfer-details" class="payment-details">
                    <p>Silakan transfer ke rekening berikut:</p>
                    <p><strong>Bank ABC:</strong> 123-456-7890<br>
                    <strong>Atas Nama:</strong> Toko Mie Kuning</p>
                    <p>Mohon konfirmasi setelah melakukan transfer.</p>
                </div>
                <div id="gopay-details" class="payment-details">
                    <p>Silakan lakukan pembayaran ke nomor GoPay berikut:</p>
                    <p><strong>Nomor HP:</strong> 0812-3456-7890<br>
                    <strong>Atas Nama:</strong> Toko Mie Kuning</p>
                </div>


                <div class="d-grid mt-4">
                    <button type="submit" class="btn btn-warning btn-lg fw-bold">Kirim Pesanan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container text-center">
            <p>&copy; 2025 Toko Citarasa Mie Kuning. All Rights Reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const paymentRadios = document.querySelectorAll('input[name="metode_pembayaran"]');
            const paymentDetails = {
                'cod': document.getElementById('cod-details'),
                'transfer': document.getElementById('transfer-details'),
                'gopay': document.getElementById('gopay-details')
            };

            function showPaymentDetails() {
                for (let key in paymentDetails) {
                    if (paymentDetails[key]) {
                        paymentDetails[key].style.display = 'none';
                    }
                }
                const selectedPayment = document.querySelector('input[name="metode_pembayaran"]:checked');
                if (selectedPayment) {
                    const selectedId = selectedPayment.id;
                    if (paymentDetails[selectedId]) {
                        paymentDetails[selectedId].style.display = 'block';
                    }
                }
            }
            showPaymentDetails();
            paymentRadios.forEach(radio => {
                radio.addEventListener('change', showPaymentDetails);
            });
        });
    </script>
</body>
</html>
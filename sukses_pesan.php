<?php
session_start();

// Cek apakah ada pesan sukses di session. Jika tidak, redirect.
if (!isset($_SESSION['pesan']) || $_SESSION['pesan_level'] != 'success') {
    header('Location: index.php');
    exit();
}

// Ambil pesan dari session
$pesan = $_SESSION['pesan'];
$pesan_level = $_SESSION['pesan_level'];

// Hapus pesan dari session agar tidak muncul lagi
unset($_SESSION['pesan']);
unset($_SESSION['pesan_level']);

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Berhasil - Toko Citarasa Mie Kuning</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #fdf9f3;
        }
        .success-container {
            max-width: 600px;
            margin: 4rem auto;
            padding: 2rem;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            text-align: center;
        }
        .footer {
            background-color: #343a40;
            color: white;
            padding: 2rem 0;
            margin-top: 4rem;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="success-container">
            <h1 class="text-success mb-3">✓</h1>
            <h2 class="fw-bold">Terima Kasih!</h2>
            <div class="alert alert-<?php echo htmlspecialchars($pesan_level); ?> mt-3">
                <?php echo htmlspecialchars($pesan); ?>
            </div>
            <p>Kami akan segera memproses pesanan Anda. Mohon tunggu konfirmasi dari kami melalui WhatsApp.</p>
            <div class="mt-4">
                <a href="index.php" class="btn btn-warning">Kembali ke Halaman Utama</a>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container text-center">
            <p>&copy; 2025 Toko Citarasa Mie Kuning. All Rights Reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
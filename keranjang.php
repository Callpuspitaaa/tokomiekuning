<?php
session_start();
include 'config/koneksi.php';

// Ambil data keranjang dari session
$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];

// Pesan notifikasi
$pesan = isset($_SESSION['pesan_keranjang']) ? $_SESSION['pesan_keranjang'] : '';
$pesan_level = isset($_SESSION['pesan_level_keranjang']) ? $_SESSION['pesan_level_keranjang'] : 'info';
unset($_SESSION['pesan_keranjang']);
unset($_SESSION['pesan_level_keranjang']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja - Toko Citarasa Mie Kuning</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #fdf9f3;
        }
        .navbar {
            background-color: #ffc107;
        }
        .cart-container {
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
        .img-thumbnail {
            width: 80px;
            height: 80px;
            object-fit: cover;
        }
    </style>
</head>
<body>

    <!-- Header -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <img src="assets/img/logomie1.png" alt="Mie Kuning Logo" style="height: 60px;">
            </a>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php#menu">Menu</a></li>
                    <li class="nav-item"><a class="nav-link" href="kontak.php">Kontak</a></li>
                    <li class="nav-item"><a class="nav-link" href="cek_pesanan.php">Cek Pesanan</a></li>
                    <li class="nav-item">
                        <a class="nav-link active" href="keranjang.php">
                            <i class="bi bi-cart fs-5"></i>
                            <?php 
                            $jumlah_item = count($cart);
                            if ($jumlah_item > 0) {
                                echo '<span class="badge bg-danger ms-1">' . $jumlah_item . '</span>';
                            }
                            ?>
                        </a>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="login.php">Admin Login</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Cart Section -->
    <div class="container">
        <div class="cart-container">
            <h2 class="text-center mb-4 fw-bold">Keranjang Belanja Anda</h2>

            <?php if (!empty($pesan)): ?>
                <div class="alert alert-<?php echo $pesan_level; ?>"><?php echo $pesan; ?></div>
            <?php endif; ?>

            <?php if (!empty($cart)): ?>
            <form action="pemesanan.php" method="POST" id="cartForm">
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th scope="col" class="text-center">
                                    <input class="form-check-input" type="checkbox" id="selectAll">
                                </th>
                                <th scope="col">Produk</th>
                                <th scope="col"></th>
                                <th scope="col" class="text-center">Harga</th>
                                <th scope="col" class="text-center">Jumlah</th>
                                <th scope="col" class="text-end">Subtotal</th>
                                <th scope="col" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cart as $menu_id => $item): ?>
                            <tr data-price="<?php echo $item['harga'] * $item['jumlah']; ?>">
                                <td class="text-center">
                                    <input class="form-check-input item-checkbox" type="checkbox" name="selected_items[]" value="<?php echo $menu_id; ?>">
                                </td>
                                <td>
                                    <img src="assets/img/<?php echo htmlspecialchars($item['gambar']); ?>" alt="<?php echo htmlspecialchars($item['nama']); ?>" class="img-thumbnail">
                                </td>
                                <td><?php echo htmlspecialchars($item['nama']); ?></td>
                                <td class="text-center">Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?></td>
                                <td class="text-center">
                                        <input type="number" name="jumlah" value="<?php echo $item['jumlah']; ?>" class="form-control form-control-sm mx-auto" style="width: 70px;" min="1" onchange="window.location.href = 'keranjang_aksi.php?action=update&menu_id=<?php echo $menu_id; ?>&jumlah=' + this.value">
                                </td>
                                <td class="text-end">Rp <?php echo number_format($item['harga'] * $item['jumlah'], 0, ',', '.'); ?></td>
                                <td class="text-center">
                                    <a href="keranjang_aksi.php?action=remove&menu_id=<?php echo $menu_id; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus item ini?')">Hapus</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="5" class="text-end fw-bold fs-5">Total Dipilih</td>
                                <td id="selected-total" class="text-end fw-bold fs-5">Rp 0</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                <div class="d-flex justify-content-between mt-4">
                    <a href="keranjang_aksi.php?action=clear" class="btn btn-outline-danger" onclick="return confirm('Yakin ingin mengosongkan keranjang?')">Kosongkan Keranjang</a>
                    <button type="submit" id="checkout-btn" class="btn btn-warning btn-lg fw-bold" disabled>Lanjut ke Pembayaran</button>
                </div>
            </form>
            <?php else: ?>
            <div class="alert alert-info text-center">
                Keranjang belanja Anda masih kosong. Yuk, lihat <a href="index.php#menu">menu kami</a>!
            </div>
            <?php endif; ?>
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
            const selectAll = document.getElementById('selectAll');
            const itemCheckboxes = document.querySelectorAll('.item-checkbox');
            const selectedTotalEl = document.getElementById('selected-total');
            const checkoutBtn = document.getElementById('checkout-btn');

            function formatRupiah(angka) {
                return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(angka);
            }

            function updateSelectedTotal() {
                let total = 0;
                let itemsSelected = 0;
                itemCheckboxes.forEach(checkbox => {
                    if (checkbox.checked) {
                        total += parseFloat(checkbox.closest('tr').dataset.price);
                        itemsSelected++;
                    }
                });
                selectedTotalEl.textContent = formatRupiah(total);
                checkoutBtn.disabled = itemsSelected === 0;
            }

            selectAll.addEventListener('change', function() {
                itemCheckboxes.forEach(checkbox => {
                    checkbox.checked = selectAll.checked;
                });
                updateSelectedTotal();
            });

            itemCheckboxes.forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    if (!this.checked) {
                        selectAll.checked = false;
                    }
                    updateSelectedTotal();
                });
            });

            // Initial calculation
            updateSelectedTotal();
        });
    </script>
</body>
</html>
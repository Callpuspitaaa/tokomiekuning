-- PERHATIAN: Jalankan file SQL ini di database 'dbmiekuning' Anda melalui phpMyAdmin
-- untuk memperbarui struktur tabel agar sesuai dengan sistem keranjang.

-- 1. Mengubah nama dan struktur tabel `pesanan` yang lama.
-- Kita rename tabel lama agar datanya tidak hilang, jika diperlukan.
ALTER TABLE `pesanan` RENAME TO `pesanan_lama`;

-- 2. Membuat tabel `pesanan` baru yang sesuai dengan skema keranjang.
CREATE TABLE `pesanan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_pemesan` varchar(100) NOT NULL,
  `alamat` text NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `total_keseluruhan` int(11) NOT NULL,
  `metode_pembayaran` varchar(50) NOT NULL,
  `tanggal_pesan` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(50) NOT NULL DEFAULT 'Baru',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Membuat tabel `detail_pesanan` untuk menyimpan item-item dalam satu pesanan.
CREATE TABLE `detail_pesanan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `pesanan_id` int(11) NOT NULL,
  `menu_id` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `harga_saat_pesan` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `pesanan_id` (`pesanan_id`),
  KEY `menu_id` (`menu_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. Menambahkan foreign key constraints untuk menjaga integritas data.
ALTER TABLE `detail_pesanan`
  ADD CONSTRAINT `fk_detail_pesanan_pesanan` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_detail_pesanan_menu` FOREIGN KEY (`menu_id`) REFERENCES `menu` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

-- Pesan: Struktur database telah diperbarui. Anda sekarang dapat menggunakan sistem keranjang belanja.
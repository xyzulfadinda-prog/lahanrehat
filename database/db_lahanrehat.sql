-- phpMyAdmin SQL Dump
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 14 Des 2026 pada 06.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_lahanrehat`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `lahan`
--

CREATE TABLE `lahan` (
  `id_lahan` int NOT NULL,
  `kode_lahan` varchar(20) NOT NULL,
  `id_pemilik` int NOT NULL,
  `lokasi` varchar(150) NOT NULL,
  `koordinat` varchar(100) DEFAULT NULL,
  `luas_lahan` int NOT NULL,
  `deskripsi` text,
  `kondisi_tanah` varchar(100) NOT NULL,
  `sumber_air` varchar(100) NOT NULL,
  `akses_jalan` varchar(100) NOT NULL,
  `foto_lahan` varchar(255) DEFAULT NULL,
  `harga_6_bulan` int NOT NULL,
  `harga_1_tahun` int NOT NULL,
  `status_lahan` enum('tersedia','dipesan','disewa','tidak_tersedia') NOT NULL DEFAULT 'tersedia',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `lahan`
--

INSERT INTO `lahan` (`id_lahan`, `kode_lahan`, `id_pemilik`, `lokasi`, `koordinat`, `luas_lahan`, `deskripsi`, `kondisi_tanah`, `sumber_air`, `akses_jalan`, `foto_lahan`, `harga_6_bulan`, `harga_1_tahun`, `status_lahan`) VALUES
(1, 'LHN-001', 1, 'Dusun Krajan Blok A', '-7.795580, 110.369490', 500, 'Lahan pekarangan datar cocok untuk sayur kangkung, bayam, dan cabai.', 'Subur dan Gembur', 'Sumur Bor', 'Jalan Paving', NULL, 1500000, 2800000, 'tersedia'),
(2, 'LHN-002', 2, 'Dusun Sawah Baru Blok C', '-7.797068, 110.370529', 800, 'Lahan bekas kebun jagung, dekat saluran irigasi desa.', 'Tanah Lempung Subur', 'Irigasi Desa', 'Jalan Aspal Desa', NULL, 1750000, 3000000, 'disewa'),
(3, 'LHN-003', 3, 'Dusun Timur RT 01', '-7.798500, 110.372100', 350, 'Lahan kosong di pinggir kampung, cocok untuk tanaman hortikultura.', 'Gembur', 'Sumur Timba', 'Jalan Tanah Padat', NULL, 1000000, 1800000, 'dipesan'),
(4, 'LHN-004', 1, 'Dusun Barat Dekat Balai Desa', '-7.794200, 110.367800', 600, 'Lahan terbuka terkena sinar matahari penuh, cocok untuk singkong dan kacang.', 'Cukup Subur', 'Tadah Hujan', 'Jalan Aspal Desa', NULL, 1250000, 2200000, 'tersedia');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id_pembayaran` int NOT NULL,
  `id_pengajuan` int NOT NULL,
  `jenis_pembayaran` enum('dp','lunas','pelunasan') NOT NULL,
  `metode_pembayaran` enum('tunai','transfer') NOT NULL,
  `jumlah_bayar` int NOT NULL,
  `tanggal_bayar` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `bukti_transfer` varchar(255) DEFAULT NULL,
  `status_verifikasi` enum('menunggu','terverifikasi','ditolak') NOT NULL DEFAULT 'menunggu',
  `id_verifikator` int DEFAULT NULL,
  `tanggal_verifikasi` datetime DEFAULT NULL,
  `catatan_verifikasi` varchar(255) DEFAULT NULL,
  `status_penyerahan` enum('belum_diserahkan','sudah_diserahkan') NOT NULL DEFAULT 'belum_diserahkan',
  `tanggal_penyerahan` date DEFAULT NULL,
  `catatan_penyerahan` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pembayaran`
--

INSERT INTO `pembayaran` (`id_pembayaran`, `id_pengajuan`, `jenis_pembayaran`, `metode_pembayaran`, `jumlah_bayar`, `bukti_transfer`, `status_verifikasi`, `id_verifikator`, `tanggal_verifikasi`, `catatan_verifikasi`, `status_penyerahan`, `tanggal_penyerahan`, `catatan_penyerahan`) VALUES
(1, 1, 'dp', 'transfer', 1500000, NULL, 'terverifikasi', 1, '2026-10-29 09:30:00', 'Dana DP masuk ke rekening penampungan desa.', 'sudah_diserahkan', '2026-10-30', 'Diserahkan tunai ke Bu Ratna Dewi di kantor desa.'),
(2, 1, 'pelunasan', 'tunai', 1500000, NULL, 'terverifikasi', 1, '2026-11-01 14:00:00', 'Pelunasan tunai diterima di kantor desa.', 'belum_diserahkan', NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `pemilik_lahan`
--

CREATE TABLE `pemilik_lahan` (
  `id_pemilik` int NOT NULL,
  `nama_pemilik` varchar(100) NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `alamat` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pemilik_lahan`
--

INSERT INTO `pemilik_lahan` (`id_pemilik`, `nama_pemilik`, `no_hp`, `alamat`) VALUES
(1, 'Pak Ahmad Fauzi', '081311112222', 'Dusun Krajan RT 02/RW 01'),
(2, 'Bu Ratna Dewi', '081322223333', 'Dusun Sawah Baru RT 04/RW 02'),
(3, 'Pak Hendra Wijaya', '081333334444', 'Dusun Timur RT 01/RW 03');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengajuan_sewa`
--

CREATE TABLE `pengajuan_sewa` (
  `id_pengajuan` int NOT NULL,
  `id_user` int NOT NULL,
  `id_lahan` int NOT NULL,
  `durasi_sewa` enum('6_bulan','1_tahun') NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `rencana_penggunaan` text NOT NULL,
  `total_biaya` int NOT NULL,
  `tanggal_pengajuan` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status_pengajuan` enum('menunggu_persetujuan','disetujui','ditolak','selesai') NOT NULL DEFAULT 'menunggu_persetujuan',
  `catatan_admin` text,
  `tanggal_persetujuan` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengajuan_sewa`
--

INSERT INTO `pengajuan_sewa` (`id_pengajuan`, `id_user`, `id_lahan`, `durasi_sewa`, `tanggal_mulai`, `rencana_penggunaan`, `total_biaya`, `status_pengajuan`, `catatan_admin`, `tanggal_persetujuan`) VALUES
(1, 2, 2, '1_tahun', '2026-11-01', 'Budidaya jagung manis dan kacang panjang.', 3000000, 'disetujui', 'Pemilik menyetujui melalui telepon pada 28 Okt 2026.', '2026-10-28 10:00:00'),
(2, 3, 3, '6_bulan', '2026-12-15', 'Menanam cabai rawit dan tomat.', 1000000, 'menunggu_persetujuan', NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `penyewaan`
--

CREATE TABLE `penyewaan` (
  `id_penyewaan` int NOT NULL,
  `id_pengajuan` int NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date NOT NULL,
  `total_biaya` int NOT NULL,
  `status_penyewaan` enum('aktif','selesai') NOT NULL DEFAULT 'aktif',
  `keputusan_akhir_lahan` enum('belum_ditentukan','tersedia','tidak_tersedia') NOT NULL DEFAULT 'belum_ditentukan',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `penyewaan`
--

INSERT INTO `penyewaan` (`id_penyewaan`, `id_pengajuan`, `tanggal_mulai`, `tanggal_selesai`, `total_biaya`, `status_penyewaan`, `keputusan_akhir_lahan`) VALUES
(1, 1, '2026-11-01', '2027-11-01', 3000000, 'aktif', 'belum_ditentukan');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id_user` int NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `alamat` text,
  `role` enum('admin','penggarap') NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id_user`, `nama_lengkap`, `username`, `password`, `no_hp`, `alamat`, `role`) VALUES
(1, 'Admin Desa Sukamaju', 'admin', '0192023a7bbd73250516f069df18b500', '081200000001', 'Kantor Desa Sukamaju', 'admin'),
(2, 'Budi Santoso', 'budi', '9c5fa085ce256c7c598f6710584ab25d', '081234567801', 'Dusun Krajan RT 01/RW 02', 'penggarap'),
(3, 'Siti Aminah', 'siti', '5c2e4a2563f9f4427955422fe1402762', '081234567802', 'Dusun Timur RT 03/RW 01', 'penggarap');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `lahan`
--
ALTER TABLE `lahan`
  ADD PRIMARY KEY (`id_lahan`),
  ADD UNIQUE KEY `uq_kode_lahan` (`kode_lahan`),
  ADD KEY `idx_lahan_pemilik` (`id_pemilik`);

--
-- Indeks untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id_pembayaran`),
  ADD KEY `idx_pembayaran_pengajuan` (`id_pengajuan`),
  ADD KEY `idx_pembayaran_verifikator` (`id_verifikator`);

--
-- Indeks untuk tabel `pemilik_lahan`
--
ALTER TABLE `pemilik_lahan`
  ADD PRIMARY KEY (`id_pemilik`);

--
-- Indeks untuk tabel `pengajuan_sewa`
--
ALTER TABLE `pengajuan_sewa`
  ADD PRIMARY KEY (`id_pengajuan`),
  ADD KEY `idx_pengajuan_user` (`id_user`),
  ADD KEY `idx_pengajuan_lahan` (`id_lahan`);

--
-- Indeks untuk tabel `penyewaan`
--
ALTER TABLE `penyewaan`
  ADD PRIMARY KEY (`id_penyewaan`),
  ADD UNIQUE KEY `uq_penyewaan_pengajuan` (`id_pengajuan`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `uq_username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `lahan`
--
ALTER TABLE `lahan`
  MODIFY `id_lahan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id_pembayaran` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `pemilik_lahan`
--
ALTER TABLE `pemilik_lahan`
  MODIFY `id_pemilik` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `pengajuan_sewa`
--
ALTER TABLE `pengajuan_sewa`
  MODIFY `id_pengajuan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `penyewaan`
--
ALTER TABLE `penyewaan`
  MODIFY `id_penyewaan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Ketidakleluasaan untuk tabel `lahan`
--
ALTER TABLE `lahan`
  ADD CONSTRAINT `fk_lahan_pemilik` FOREIGN KEY (`id_pemilik`) REFERENCES `pemilik_lahan` (`id_pemilik`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `fk_pembayaran_pengajuan` FOREIGN KEY (`id_pengajuan`) REFERENCES `pengajuan_sewa` (`id_pengajuan`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pembayaran_verifikator` FOREIGN KEY (`id_verifikator`) REFERENCES `users` (`id_user`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pengajuan_sewa`
--
ALTER TABLE `pengajuan_sewa`
  ADD CONSTRAINT `fk_pengajuan_lahan` FOREIGN KEY (`id_lahan`) REFERENCES `lahan` (`id_lahan`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pengajuan_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `penyewaan`
--
ALTER TABLE `penyewaan`
  ADD CONSTRAINT `fk_penyewaan_pengajuan` FOREIGN KEY (`id_pengajuan`) REFERENCES `pengajuan_sewa` (`id_pengajuan`) ON DELETE RESTRICT ON UPDATE CASCADE;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

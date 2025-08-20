-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Waktu pembuatan: 30 Jul 2025 pada 16.03
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `listrikprabayar`
--

DELIMITER $$
--
-- Prosedur
--
CREATE DEFINER=`root`@`localhost` PROCEDURE `cek_pelanggan_daya` ()   BEGIN
	SELECT
		p.nama_pelanggan,
		t.daya
	FROM pelanggan p
	JOIN tarif t ON p.id_tarif = t.id_tarif
	WHERE t.daya = 900;
	END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `pelanggan_daya` (IN `daya_input` INT)   BEGIN
SELECT
p.nama_pelanggan,
t.daya
FROM 
pelanggan p
JOIN tarif t ON p.id_tarif = t.id_tarif
WHERE t.daya = daya_input;
END$$

--
-- Fungsi
--
CREATE DEFINER=`root`@`localhost` FUNCTION `total_penggunaan_perbulan` (`bulan_input` VARCHAR(20), `tahun_input` YEAR) RETURNS INT(11) DETERMINISTIC BEGIN
 DECLARE total INT;
 SELECT SUM(meter_akhir - meter_awal)
 INTO total
 FROM penggunaan
 WHERE bulan = bulan_input AND tahun = tahun_input;
 RETURN total;
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Struktur dari tabel `leveladmin`
--

CREATE TABLE `leveladmin` (
  `id_level` int(11) NOT NULL,
  `nama_level` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `leveladmin`
--

INSERT INTO `leveladmin` (`id_level`, `nama_level`) VALUES
(1, 'pelanggan'),
(2, 'petugas');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pelanggan`
--

CREATE TABLE `pelanggan` (
  `id_pelanggan` int(11) NOT NULL,
  `nomor_kwh` varchar(50) NOT NULL,
  `nama_pelanggan` varchar(50) NOT NULL,
  `alamat` varchar(75) NOT NULL,
  `email` varchar(75) NOT NULL,
  `id_tarif` int(11) DEFAULT NULL,
  `id_user` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pelanggan`
--

INSERT INTO `pelanggan` (`id_pelanggan`, `nomor_kwh`, `nama_pelanggan`, `alamat`, `email`, `id_tarif`, `id_user`) VALUES
(5, '123456789', 'sandhu bakhtiarto', 'jl.rahman', 'rahmangaming@gmail.com', 3, 1),
(6, '987654321', 'abdul rahman', 'jl.sandhu', 'sandhu@gmail.com', 4, 2),
(13, '998877665544', 'Adit', 'Jakarta', 'adit@gmail.com', 4, 9),
(15, '123321123321', 'Dicky', 'Bandung', 'dicky@gmail.com', 6, 12);

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id_pembayaran` int(11) NOT NULL,
  `bank` varchar(35) NOT NULL,
  `nama_pengirim` varchar(35) NOT NULL,
  `bulan` varchar(20) NOT NULL,
  `id_pelanggan` int(11) NOT NULL,
  `id_tagihan` int(11) NOT NULL,
  `gambar` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pembayaran`
--

INSERT INTO `pembayaran` (`id_pembayaran`, `bank`, `nama_pengirim`, `bulan`, `id_pelanggan`, `id_tagihan`, `gambar`) VALUES
(2, 'BCA', 'Dicky', 'Jul', 14, 18, '949a581bd3cec7e8b3b799533d680abb.png');

-- --------------------------------------------------------

--
-- Struktur dari tabel `penggunaan`
--

CREATE TABLE `penggunaan` (
  `id_penggunaan` int(11) NOT NULL,
  `id_pelanggan` int(11) DEFAULT NULL,
  `bulan` varchar(20) NOT NULL,
  `tahun` year(4) NOT NULL,
  `meter_awal` int(11) DEFAULT NULL,
  `meter_akhir` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `penggunaan`
--

INSERT INTO `penggunaan` (`id_penggunaan`, `id_pelanggan`, `bulan`, `tahun`, `meter_awal`, `meter_akhir`) VALUES
(17, 5, 'Jul', '2025', 1222, 1900),
(19, 13, 'Jul', '2025', 1222, 1900);

--
-- Trigger `penggunaan`
--
DELIMITER $$
CREATE TRIGGER `simpan_data_tagihan` AFTER INSERT ON `penggunaan` FOR EACH ROW BEGIN
    DECLARE tarif_perkwh INT;
    DECLARE jumlah_meter INT;
    DECLARE total DECIMAL(15,2);

    -- Ambil tarif perkwh dari pelanggan → tarif
    SELECT t.tarif_perkwh
    INTO tarif_perkwh
    FROM pelanggan p
    JOIN tarif t ON p.id_tarif = t.id_tarif
    WHERE p.id_pelanggan = NEW.id_pelanggan;

    -- Hitung jumlah pemakaian kWh
    SET jumlah_meter = NEW.meter_akhir - NEW.meter_awal;

    -- Hitung total = jumlah_meter × tarif + biaya_admin (2500)
    SET total = (jumlah_meter * tarif_perkwh) + 2500;

    -- Masukkan data ke tabel tagihan
    INSERT INTO tagihan (
        id_penggunaan,
        id_pelanggan,
        bulan,
        tahun,
        jumlah_meter,
        status,
        biaya_admin,
        total_tagihan
    ) VALUES (
        NEW.id_penggunaan,
        NEW.id_pelanggan,
        NEW.bulan,
        NEW.tahun,
        jumlah_meter,
        'Belum Dibayar',
        2500.00,
        total
    );
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tagihan`
--

CREATE TABLE `tagihan` (
  `id_tagihan` int(11) NOT NULL,
  `id_penggunaan` int(11) DEFAULT NULL,
  `id_pelanggan` int(11) DEFAULT NULL,
  `bulan` varchar(20) NOT NULL,
  `tahun` year(4) NOT NULL,
  `jumlah_meter` int(11) DEFAULT NULL,
  `status` enum('Belum Dibayar','Sudah Dibayar') DEFAULT NULL,
  `biaya_admin` decimal(10,2) DEFAULT 2500.00,
  `total_tagihan` decimal(15,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tagihan`
--

INSERT INTO `tagihan` (`id_tagihan`, `id_penggunaan`, `id_pelanggan`, `bulan`, `tahun`, `jumlah_meter`, `status`, `biaya_admin`, `total_tagihan`) VALUES
(13, 17, 5, 'Jul', '2025', 678, 'Belum Dibayar', 2500.00, 917800.00),
(15, 19, 13, 'Jul', '2025', 678, 'Belum Dibayar', 2500.00, 997126.00);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tarif`
--

CREATE TABLE `tarif` (
  `id_tarif` int(11) NOT NULL,
  `daya` int(11) NOT NULL,
  `tarif_perkwh` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tarif`
--

INSERT INTO `tarif` (`id_tarif`, `daya`, `tarif_perkwh`) VALUES
(3, 900, 1350.00),
(4, 1300, 1467.00),
(6, 1600, 1700.00);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(110) DEFAULT NULL,
  `id_level` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id_user`, `username`, `password`, `id_level`) VALUES
(1, 'sandhu', '$2y$10$u81S/32dIjQaAXl9CGr/zuIM4Em1nFetqDIFGeQhCFi29mHK.rWiy', 1),
(2, 'rahman', '$2y$10$u81S/32dIjQaAXl9CGr/zuIM4Em1nFetqDIFGeQhCFi29mHK.rWiy', 1),
(9, 'aditgaming', '$2y$10$u81S/32dIjQaAXl9CGr/zuIM4Em1nFetqDIFGeQhCFi29mHK.rWiy', 1),
(10, 'admin', '$2y$10$u81S/32dIjQaAXl9CGr/zuIM4Em1nFetqDIFGeQhCFi29mHK.rWiy', 2),
(11, 'dicky', '$2y$10$RMl0dYJXGbtbqwuG6uJYDupbKrCuYWAVPs.u1Q5LR1zGm/pPs44li', 1),
(12, 'dicky', '$2y$10$ngVM7Ckkcmlw6bf4BVmgvO9jUznP1Zc42wcMKfvQ0ukVCy0IgI7wO', 1);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `v_informasi_penggunaan`
-- (Lihat di bawah untuk tampilan aktual)
--
CREATE TABLE `v_informasi_penggunaan` (
`nama_pelanggan` varchar(50)
,`bulan` varchar(20)
,`tahun` year(4)
,`meter_awal` int(11)
,`meter_akhir` int(11)
,`jumlah_meter` bigint(12)
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `v_tagihan_pelanggan`
-- (Lihat di bawah untuk tampilan aktual)
--
CREATE TABLE `v_tagihan_pelanggan` (
`nama_pelanggan` varchar(50)
,`bulan` varchar(20)
,`tahun` year(4)
,`jumlah_meter` int(11)
,`status` enum('Belum Dibayar','Sudah Dibayar')
);

-- --------------------------------------------------------

--
-- Struktur untuk view `v_informasi_penggunaan`
--
DROP TABLE IF EXISTS `v_informasi_penggunaan`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_informasi_penggunaan`  AS SELECT `p`.`nama_pelanggan` AS `nama_pelanggan`, `u`.`bulan` AS `bulan`, `u`.`tahun` AS `tahun`, `u`.`meter_awal` AS `meter_awal`, `u`.`meter_akhir` AS `meter_akhir`, `u`.`meter_akhir`- `u`.`meter_awal` AS `jumlah_meter` FROM (`pelanggan` `p` join `penggunaan` `u` on(`p`.`id_pelanggan` = `u`.`id_pelanggan`)) ;

-- --------------------------------------------------------

--
-- Struktur untuk view `v_tagihan_pelanggan`
--
DROP TABLE IF EXISTS `v_tagihan_pelanggan`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_tagihan_pelanggan`  AS SELECT `p`.`nama_pelanggan` AS `nama_pelanggan`, `t`.`bulan` AS `bulan`, `t`.`tahun` AS `tahun`, `t`.`jumlah_meter` AS `jumlah_meter`, `t`.`status` AS `status` FROM (`pelanggan` `p` join `tagihan` `t` on(`p`.`id_pelanggan` = `t`.`id_pelanggan`)) ;

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `leveladmin`
--
ALTER TABLE `leveladmin`
  ADD PRIMARY KEY (`id_level`);

--
-- Indeks untuk tabel `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id_pelanggan`),
  ADD KEY `id_tarif` (`id_tarif`),
  ADD KEY `idx_nama_pelanggan` (`nama_pelanggan`),
  ADD KEY `fk_pelanggan_user` (`id_user`);

--
-- Indeks untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id_pembayaran`);

--
-- Indeks untuk tabel `penggunaan`
--
ALTER TABLE `penggunaan`
  ADD PRIMARY KEY (`id_penggunaan`),
  ADD KEY `idx_penggunaan_bulan` (`bulan`,`tahun`),
  ADD KEY `penggunaan_ibfk_1` (`id_pelanggan`);

--
-- Indeks untuk tabel `tagihan`
--
ALTER TABLE `tagihan`
  ADD PRIMARY KEY (`id_tagihan`),
  ADD KEY `idx_status_tagihan` (`status`),
  ADD KEY `tagihan_ibfk_1` (`id_penggunaan`),
  ADD KEY `tagihan_ibfk_2` (`id_pelanggan`);

--
-- Indeks untuk tabel `tarif`
--
ALTER TABLE `tarif`
  ADD PRIMARY KEY (`id_tarif`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD KEY `id_level` (`id_level`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `leveladmin`
--
ALTER TABLE `leveladmin`
  MODIFY `id_level` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `id_pelanggan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id_pembayaran` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `penggunaan`
--
ALTER TABLE `penggunaan`
  MODIFY `id_penggunaan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT untuk tabel `tagihan`
--
ALTER TABLE `tagihan`
  MODIFY `id_tagihan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT untuk tabel `tarif`
--
ALTER TABLE `tarif`
  MODIFY `id_tarif` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD CONSTRAINT `fk_pelanggan_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE,
  ADD CONSTRAINT `pelanggan_ibfk_1` FOREIGN KEY (`id_tarif`) REFERENCES `tarif` (`id_tarif`);

--
-- Ketidakleluasaan untuk tabel `penggunaan`
--
ALTER TABLE `penggunaan`
  ADD CONSTRAINT `penggunaan_ibfk_1` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `tagihan`
--
ALTER TABLE `tagihan`
  ADD CONSTRAINT `tagihan_ibfk_1` FOREIGN KEY (`id_penggunaan`) REFERENCES `penggunaan` (`id_penggunaan`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tagihan_ibfk_2` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`id_level`) REFERENCES `leveladmin` (`id_level`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

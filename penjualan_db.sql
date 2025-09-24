-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 24 Sep 2025 pada 08.44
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
-- Database: `penjualan_db`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `admins`
--

INSERT INTO `admins` (`id`, `nama`, `email`, `password_hash`, `created_at`) VALUES
(1, 'Admin Utama', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2025-09-24 06:30:52');

-- --------------------------------------------------------

--
-- Struktur dari tabel `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `slug` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `categories`
--

INSERT INTO `categories` (`id`, `nama`, `slug`) VALUES
(1, 'Elektronik', 'elektronik'),
(2, 'Pakaian', 'pakaian'),
(3, 'Makanan', 'makanan'),
(4, 'Minuman', 'minuman'),
(5, 'Alat Tulis', 'alat-tulis');

-- --------------------------------------------------------

--
-- Struktur dari tabel `customers`
--

CREATE TABLE `customers` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `customers`
--

INSERT INTO `customers` (`id`, `nama`, `email`, `telepon`, `alamat`, `created_at`) VALUES
(1, 'Budi Santoso', 'budi@example.com', '081234567890', 'Jl. Merdeka No. 10, Jakarta', '2025-09-24 06:30:52'),
(2, 'Siti Aminah', 'siti@example.com', '082345678901', 'Jl. Sudirman No. 20, Bandung', '2025-09-24 06:30:52'),
(3, 'Ahmad Fauzi', 'ahmad@example.com', '083456789012', 'Jl. Thamrin No. 30, Surabaya', '2025-09-24 06:30:52');

-- --------------------------------------------------------

--
-- Struktur dari tabel `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `sku` varchar(20) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `category_id` int(11) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `harga_jual` decimal(10,2) NOT NULL,
  `harga_beli` decimal(10,2) DEFAULT NULL,
  `stok` int(11) NOT NULL DEFAULT 0,
  `gambar_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `products`
--

INSERT INTO `products` (`id`, `sku`, `nama`, `category_id`, `deskripsi`, `harga_jual`, `harga_beli`, `stok`, `gambar_path`, `created_at`, `updated_at`) VALUES
(1, 'ELK001', 'Laptop ASUS X441BA', 1, 'Laptop dengan prosesor AMD A4', 5499000.00, 4800000.00, 10, NULL, '2025-09-24 06:30:52', '2025-09-24 06:30:52'),
(2, 'ELK002', 'Smartphone Samsung A12', 1, 'Smartphone dengan RAM 4GB', 2499000.00, 2100000.00, 15, NULL, '2025-09-24 06:30:52', '2025-09-24 06:30:52'),
(3, 'PAK001', 'Kemeja Batik Pria', 2, 'Kemeja batik modern', 150000.00, 100000.00, 30, NULL, '2025-09-24 06:30:52', '2025-09-24 06:30:52'),
(4, 'PAK002', 'Dress Wanita', 2, 'Dress casual untuk wanita', 200000.00, 150000.00, 20, NULL, '2025-09-24 06:30:52', '2025-09-24 06:30:52'),
(5, 'MAK001', 'Keripik Singkong', 3, 'Keripik singkong pedas', 15000.00, 10000.00, 50, NULL, '2025-09-24 06:30:52', '2025-09-24 06:30:52'),
(6, 'MAK002', 'Coklat Silverqueen', 3, 'Coklat batangan premium', 25000.00, 18000.00, 40, NULL, '2025-09-24 06:30:52', '2025-09-24 06:30:52'),
(7, 'MIN001', 'Coca Cola 1L', 4, 'Minuman soda segar', 10000.00, 7000.00, 60, NULL, '2025-09-24 06:30:52', '2025-09-24 06:30:52'),
(8, 'MIN002', 'Teh Botol Sosro', 4, 'Teh botol siap minum', 5000.00, 3500.00, 80, NULL, '2025-09-24 06:30:52', '2025-09-24 06:30:52'),
(9, 'ATL001', 'Pulpen Gel Joyko', 5, 'Pulpen gel hitam', 5000.00, 3500.00, 100, NULL, '2025-09-24 06:30:52', '2025-09-24 06:30:52'),
(10, 'ATL002', 'Buku Tulis Sidu', 5, 'Buku tulis 80 lembar', 8000.00, 6000.00, 75, NULL, '2025-09-24 06:30:52', '2025-09-24 06:30:52');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sales`
--

CREATE TABLE `sales` (
  `id` int(11) NOT NULL,
  `invoice_no` varchar(20) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `total_items` int(11) NOT NULL,
  `pembayaran_method` varchar(20) NOT NULL DEFAULT 'Tunai',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `sales`
--

INSERT INTO `sales` (`id`, `invoice_no`, `customer_id`, `total_amount`, `total_items`, `pembayaran_method`, `created_at`) VALUES
(1, 'INV/20231101/0001', 1, 5499000.00, 1, 'Transfer', '2025-09-24 06:30:52'),
(2, 'INV/20231101/0002', 2, 255000.00, 2, 'Tunai', '2025-09-24 06:30:52'),
(3, 'INV/20231102/0003', NULL, 15000.00, 1, 'Tunai', '2025-09-24 06:30:52'),
(4, 'INV/20231102/0004', 3, 25000.00, 1, 'Kartu Kredit', '2025-09-24 06:30:52');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sale_items`
--

CREATE TABLE `sale_items` (
  `id` int(11) NOT NULL,
  `sale_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `qty` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `sale_items`
--

INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `qty`, `price`, `subtotal`) VALUES
(1, 1, 1, 1, 5499000.00, 5499000.00),
(2, 2, 3, 1, 150000.00, 150000.00),
(3, 2, 4, 1, 105000.00, 105000.00),
(4, 3, 5, 1, 15000.00, 15000.00),
(5, 4, 6, 1, 25000.00, 25000.00);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indeks untuk tabel `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indeks untuk tabel `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indeks untuk tabel `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sku` (`sku`),
  ADD KEY `category_id` (`category_id`);

--
-- Indeks untuk tabel `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `invoice_no` (`invoice_no`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Indeks untuk tabel `sale_items`
--
ALTER TABLE `sale_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sale_id` (`sale_id`),
  ADD KEY `product_id` (`product_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `sales`
--
ALTER TABLE `sales`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `sale_items`
--
ALTER TABLE `sale_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `sales`
--
ALTER TABLE `sales`
  ADD CONSTRAINT `sales_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `sale_items`
--
ALTER TABLE `sale_items`
  ADD CONSTRAINT `sale_items_ibfk_1` FOREIGN KEY (`sale_id`) REFERENCES `sales` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `sale_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

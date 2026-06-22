-- phpMyAdmin SQL Dump
-- version 5.1.2
-- https://www.phpmyadmin.net/
--
-- Anamakine: localhost:8889
-- Üretim Zamanı: 02 Haz 2026, 18:06:13
-- Sunucu sürümü: 5.7.24
-- PHP Sürümü: 8.3.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Veritabanı: `bunnypet`
--

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `kullanicilar`
--

CREATE TABLE `kullanicilar` (
  `id` int(11) NOT NULL,
  `kullanici_adi` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sifre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kayit_tarihi` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `son_giris` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `kullanicilar`
--

INSERT INTO `kullanicilar` (`id`, `kullanici_adi`, `sifre`, `kayit_tarihi`, `son_giris`) VALUES
(1, 'batuhan', '$2y$10$3QLvn9o./mD6mHmaFqhqNevMEztdA5LzA.ANyP/mu0ycX/1im/TEK', '2026-06-02 14:30:59', '2026-06-02 21:01:01'),
(2, 'batutu', '$2y$10$fPUMWCA.cCyBCz.snBvKrevk2FD2fdrB6IffEYAOAMELbZB.QM.m.', '2026-06-02 20:58:05', NULL),
(3, 'serena', '$2y$10$rgIgvTdTo7sJlmzTv4sWPOfsOZ1hjaNo2eJHl.bFX3IdAfu1QpC5O', '2026-06-02 21:02:25', NULL);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `petler`
--

CREATE TABLE `petler` (
  `id` int(11) NOT NULL,
  `kullanici_id` int(11) NOT NULL,
  `ad` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Usagi',
  `kilo` decimal(5,2) NOT NULL DEFAULT '1.00',
  `aclik` int(11) NOT NULL DEFAULT '50',
  `olusturma_tar` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `son_etkilesim` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `petler`
--

INSERT INTO `petler` (`id`, `kullanici_id`, `ad`, `kilo`, `aclik`, `olusturma_tar`, `son_etkilesim`) VALUES
(1, 1, 'Bunny', '3.90', 100, '2026-06-02 14:30:59', '2026-06-03 14:41:05'),
(2, 2, 'Usagi', '1.30', 100, '2026-06-02 20:58:05', '2026-06-02 20:59:04'),
(3, 3, 'Kiryu', '1.30', 100, '2026-06-02 21:02:25', '2026-06-02 21:02:45');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `tavsankayit`
--

CREATE TABLE `tavsankayit` (
  `id` int(11) NOT NULL,
  `pet_id` int(11) NOT NULL,
  `tarih` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `kilo` decimal(5,2) NOT NULL,
  `aclik` int(11) NOT NULL,
  `yas_gun` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `tavsankayit`
--

INSERT INTO `tavsankayit` (`id`, `pet_id`, `tarih`, `kilo`, `aclik`, `yas_gun`) VALUES
(1, 1, '2026-06-02 14:30:59', '1.00', 50, 0),
(2, 1, '2026-06-02 14:35:55', '1.10', 80, 0),
(3, 1, '2026-06-02 14:36:00', '1.20', 100, 0),
(4, 1, '2026-06-02 14:36:05', '1.30', 100, 0),
(5, 1, '2026-06-02 14:36:06', '1.40', 100, 0),
(6, 1, '2026-06-02 14:36:06', '1.50', 100, 0),
(7, 1, '2026-06-02 14:36:17', '1.60', 100, 0),
(8, 1, '2026-06-02 14:36:17', '1.70', 100, 0),
(9, 1, '2026-06-02 14:36:18', '1.80', 100, 0),
(10, 1, '2026-06-02 14:36:19', '1.90', 100, 0),
(11, 1, '2026-06-02 14:36:19', '2.00', 100, 0),
(12, 1, '2026-06-02 14:36:20', '2.10', 100, 0),
(13, 1, '2026-06-02 14:36:21', '2.20', 100, 0),
(14, 1, '2026-06-02 14:36:21', '2.30', 100, 0),
(15, 1, '2026-06-02 14:36:22', '2.40', 100, 0),
(16, 1, '2026-06-02 14:36:42', '2.50', 100, 0),
(17, 1, '2026-06-02 14:36:43', '2.60', 100, 0),
(18, 1, '2026-06-02 14:37:41', '2.70', 100, 0),
(19, 1, '2026-06-02 14:37:49', '2.80', 100, 0),
(20, 1, '2026-06-02 14:37:53', '2.90', 100, 0),
(21, 1, '2026-06-02 14:37:54', '3.00', 100, 0),
(22, 1, '2026-06-03 14:40:44', '3.10', 30, 0),
(23, 1, '2026-06-03 14:41:00', '3.20', 60, 0),
(24, 1, '2026-06-03 14:41:01', '3.30', 90, 0),
(25, 1, '2026-06-03 14:41:02', '3.40', 100, 0),
(26, 1, '2026-06-03 14:41:03', '3.50', 100, 0),
(27, 1, '2026-06-03 14:41:03', '3.60', 100, 0),
(28, 1, '2026-06-03 14:41:04', '3.70', 100, 0),
(29, 1, '2026-06-03 14:41:05', '3.80', 100, 0),
(30, 1, '2026-06-03 14:41:05', '3.90', 100, 0),
(31, 2, '2026-06-02 20:58:05', '1.00', 50, 0),
(32, 2, '2026-06-02 20:59:02', '1.10', 80, 0),
(33, 2, '2026-06-02 20:59:03', '1.20', 100, 0),
(34, 2, '2026-06-02 20:59:04', '1.30', 100, 0),
(35, 3, '2026-06-02 21:02:25', '1.00', 50, 0),
(36, 3, '2026-06-02 21:02:31', '1.10', 80, 0),
(37, 3, '2026-06-02 21:02:40', '1.20', 100, 0),
(38, 3, '2026-06-02 21:02:45', '1.30', 100, 0);

--
-- Dökümü yapılmış tablolar için indeksler
--

--
-- Tablo için indeksler `kullanicilar`
--
ALTER TABLE `kullanicilar`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kullanici_adi` (`kullanici_adi`);

--
-- Tablo için indeksler `petler`
--
ALTER TABLE `petler`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kullanici_id` (`kullanici_id`);

--
-- Tablo için indeksler `tavsankayit`
--
ALTER TABLE `tavsankayit`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pet_id` (`pet_id`);

--
-- Dökümü yapılmış tablolar için AUTO_INCREMENT değeri
--

--
-- Tablo için AUTO_INCREMENT değeri `kullanicilar`
--
ALTER TABLE `kullanicilar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Tablo için AUTO_INCREMENT değeri `petler`
--
ALTER TABLE `petler`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Tablo için AUTO_INCREMENT değeri `tavsankayit`
--
ALTER TABLE `tavsankayit`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- Dökümü yapılmış tablolar için kısıtlamalar
--

--
-- Tablo kısıtlamaları `petler`
--
ALTER TABLE `petler`
  ADD CONSTRAINT `petler_ibfk_1` FOREIGN KEY (`kullanici_id`) REFERENCES `kullanicilar` (`id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `tavsankayit`
--
ALTER TABLE `tavsankayit`
  ADD CONSTRAINT `tavsankayit_ibfk_1` FOREIGN KEY (`pet_id`) REFERENCES `petler` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

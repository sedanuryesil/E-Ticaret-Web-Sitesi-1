-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Anamakine: 127.0.0.1
-- Üretim Zamanı: 19 Ağu 2026, 22:55:27
-- Sunucu sürümü: 10.4.32-MariaDB
-- PHP Sürümü: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Veritabanı: `satissite`
--

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `favoriler`
--

CREATE TABLE `favoriler` (
  `id` int(11) NOT NULL,
  `kullanici_mail` varchar(255) DEFAULT NULL,
  `urun_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `favoriler`
--

INSERT INTO `favoriler` (`id`, `kullanici_mail`, `urun_id`) VALUES
(14, 'yeni_kullanici', 113),
(15, 'yeni_kullanici', 12),
(16, 'yeni_kullanici', 1);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `kullanicilar`
--

CREATE TABLE `kullanicilar` (
  `id` int(11) NOT NULL COMMENT 'AUTO_INCREMENT',
  `adi` varchar(100) DEFAULT NULL,
  `soyad` varchar(100) DEFAULT NULL,
  `mail` varchar(255) DEFAULT NULL,
  `sifre` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `kullanicilar`
--

INSERT INTO `kullanicilar` (`id`, `adi`, `soyad`, `mail`, `sifre`) VALUES
(2, '', '', 'yeni_kullanici', 'sedazeygül');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `siparisler`
--

CREATE TABLE `siparisler` (
  `id` int(11) NOT NULL,
  `adres` text NOT NULL,
  `kart_no` varchar(50) NOT NULL,
  `skt` varchar(10) NOT NULL,
  `cvc` varchar(10) NOT NULL,
  `toplam_tutar` int(11) NOT NULL,
  `tarih` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `siparisler`
--

INSERT INTO `siparisler` (`id`, `adres`, `kart_no`, `skt`, `cvc`, `toplam_tutar`, `tarih`) VALUES
(4, 'dfzbfg', 'fbzdbfd', 'dfvbfdb', 'bffdb', 150, '2025-12-08 02:45:05'),
(5, 'huhıhjı', 'jımkln', 'hjnnjhl', 'kmllm', 150, '2025-12-08 08:27:02'),
(6, 'sinop', 'ddddddddddd', '448852', 'jnk', 250, '2025-12-15 10:10:51'),
(7, 'hjbfejb', 'ddddddddddd', '448852', 'frhrh', 1250, '2026-02-17 05:52:48');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `urunler`
--

CREATE TABLE `urunler` (
  `id` int(11) NOT NULL COMMENT 'AUTO_INCREMENT',
  `urun_adi` varchar(255) NOT NULL,
  `aciklama` text NOT NULL,
  `fiyat` decimal(10,2) NOT NULL,
  `stok` int(11) NOT NULL,
  `kategori` varchar(100) NOT NULL,
  `resim` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `urunler`
--

INSERT INTO `urunler` (`id`, `urun_adi`, `aciklama`, `fiyat`, `stok`, `kategori`, `resim`) VALUES
(1, 'Gözlük standı', 'Ahşap gözlük standı', 150.00, 44, 'Salon', 'salon (4).jpg'),
(2, 'Perde tutucu', 'Kumaş perde tutucu', 150.00, 44, 'salon', 'salon (3).jpg'),
(3, 'Kokulu mum', 'Model A', 300.00, 49, 'salon', 'salon (16).jpg'),
(4, 'Kokulu mum', 'Model B', 300.00, 50, 'salon', 'salon (17).jpg'),
(5, 'Anahtarlık', 'Model B', 250.00, 70, 'salon', 'salon (15).jpg'),
(6, 'Anahtarlık', 'Model A', 250.00, 70, 'salon', 'salon (21).jpg'),
(7, 'Perde tutucu', 'Çelik perde tutucu', 150.00, 45, 'salon', 'salon28.jpeg.jpg'),
(8, 'Kırlent takımı', 'Model A', 650.00, 25, 'Salon', 'salon (5).jpg'),
(9, 'Kırlent takımı', 'Model B', 650.00, 25, 'Salon', 'salon (18).jpg'),
(10, 'Avize', 'Model B', 1000.00, 15, 'Salon', 'salon (20).jpg'),
(11, 'Avize', 'Model A', 1000.00, 15, 'Salon', 'salon (7).jpg'),
(12, 'Avize', 'Model C', 1000.00, 15, 'Salon', 'salon (25).jpg'),
(13, 'Ayna', 'Model A', 2500.00, 30, 'Salon', 'salon (19).jpg'),
(14, 'Ayna', 'Model B', 2500.00, 30, 'Salon', 'salon (12).jpg'),
(15, 'Duvar saati', 'Model B', 900.00, 60, 'Salon', 'salon (27).jpg'),
(16, 'Duvar saati', 'Model A', 900.00, 60, 'Salon', 'salon (26).jpg'),
(17, 'Biblo', 'Model A', 350.00, 10, 'Salon', 'salon (14).jpg'),
(18, 'Biblo', 'Model B', 350.00, 10, 'Salon', 'salon (13).jpg'),
(19, 'Oda kokusu', 'Vanilyalı oda kokusu', 100.00, 25, 'Salon', 'salon (22).jpg'),
(21, 'Kapı stoperi', ' Model A', 100.00, 40, 'Salon', 'salon (23).jpg'),
(22, 'Kapı stoperi', ' Model B', 100.00, 40, 'Salon', 'salon (9).jpg'),
(23, 'Led aydınlatma', ' Model B', 250.00, 100, 'Salon', 'salon (10).jpg'),
(24, 'Led aydınlatma', ' Model A', 250.00, 100, 'Salon', 'salon (24).jpg'),
(25, 'Radyo', 'Nostajlik radyo', 650.00, 50, 'Salon', 'salon (11).jpg'),
(27, 'Gramafon', 'Nostajlik gramafon', 1050.00, 50, 'Salon', 'salon (2).jpg'),
(28, 'Ayaklı lambader', 'Model A', 1200.00, 90, 'Salon', 'salon (8).jpg'),
(29, 'Ayaklı lambader', 'Model B', 1200.00, 90, 'Salon', 'salon (1).jpg'),
(30, 'Ayaklı lambader', 'Model C', 1200.00, 90, 'Salon', 'salon (29).jpg'),
(31, 'Bitki', 'Model A', 800.00, 30, 'Salon', 'salon (30).jpg'),
(32, 'Bitki', 'Model B', 800.00, 30, 'Salon', 'salon (6).jpg'),
(33, 'Dekoratif çerçeve', 'Model B', 750.00, 25, 'Salon', 'salon (34).jpg'),
(34, 'Dekoratif çerçeve', 'Model A', 750.00, 25, 'Salon', 'salon (35).jpg'),
(35, 'Kırlent takımı', 'Model C', 650.00, 25, 'Salon', 'salon (33).jpg'),
(36, 'Duvar saati', 'Model C', 900.00, 60, 'Salon', 'salon (32).jpg'),
(37, 'Plak', 'Modern plak', 1450.00, 49, 'Salon', 'salon (31).jpg'),
(39, 'Dekoratif raf', 'Model A', 850.00, 34, 'Salon', 'salon (36).jpg'),
(40, 'Dekoratif raf', 'Model B', 850.00, 35, 'Salon', 'salon (37).jpg'),
(42, 'TAKILIK', 'Model A', 500.00, 50, 'Yatak odası', 'yatakodası (1).jpeg'),
(43, 'TAKILIK', 'Model B', 500.00, 50, 'yatak odası', 'yatakodası (4).jpeg'),
(44, 'TAKILIK', 'Model C', 500.00, 50, 'yatak odası', 'yatakodası (16).jpeg'),
(45, 'AYNA', 'Model A', 600.00, 50, 'yatak odası', 'yatakodası (9).jpeg'),
(46, 'AYNA', 'Model B', 600.00, 50, 'yatak odası', 'yatakodası (14).jpeg'),
(47, 'AYNA', 'Model C', 600.00, 50, 'yatak odası', 'yatakodası (18).jpeg'),
(48, 'TABLO', 'Model A', 700.00, 50, 'yatak odası', 'yatakodası (3).jpeg'),
(49, 'TABLO', 'Model B', 700.00, 50, 'yatak odası', 'yatakodası (17).jpeg'),
(50, 'TABLO', 'Model C', 700.00, 50, 'yatak odası', 'yatakodası (12).jpeg'),
(51, 'ASKILIK', 'Model A', 300.00, 50, 'yatak odası', 'yatakodası (6).jpeg'),
(52, 'ASKILIK', 'Model B', 300.00, 50, 'yatak odası', 'yatakodası (8).jpeg'),
(53, 'ASKILIK', 'Model C', 300.00, 50, 'yatak odası', 'yatakodası (15).jpeg'),
(54, 'PUF', 'Model A', 800.00, 50, 'yatak odası', 'yatakodası (7).jpeg'),
(55, 'PUF', 'Model B', 800.00, 50, 'yatak odası', 'yatakodası (13).jpeg'),
(56, 'PUF', 'Model C', 800.00, 50, 'yatak odası', 'yatakodası (14).jpeg'),
(57, 'ORGANİZER', 'Model A', 200.00, 50, 'yatak odası', 'yatakodası (2).jpeg'),
(58, 'ORGANİZER', 'Model B', 200.00, 50, 'yatak odası', 'yatakodası (11).jpeg'),
(59, 'TABLO', 'Model A', 100.00, 50, 'Çocuk odası', 'cocukodası (1).jpeg'),
(60, 'TABLO', 'Model B', 100.00, 50, 'cocuk odası', 'cocukodası (15).jpeg'),
(61, 'TABLO', 'Model C', 100.00, 50, 'cocuk odası', 'cocukodası (10).jpeg'),
(62, 'KİRLİ SEPET', 'Model A', 200.00, 30, 'cocuk odası', 'cocukodası (2).jpeg'),
(63, 'KİRLİ SEPET', 'Model B', 200.00, 30, 'cocuk odası', 'cocukodası (6).jpeg'),
(64, 'KİRLİ SEPET', 'Model C', 200.00, 30, 'cocuk odası', 'cocukodası (13).jpeg'),
(65, 'ÇOCUK MASASI', 'Model A', 300.00, 30, 'cocuk odası', 'cocukodası (4).jpeg'),
(66, 'ÇOCUK MASASI', 'Model B', 300.00, 30, 'cocuk odası', 'cocukodası (7).jpeg'),
(67, 'ÇOCUK MASASI', 'Model C', 300.00, 30, 'cocuk odası', 'cocukodası (8).jpeg'),
(68, 'ABAJUR', 'Model A', 400.00, 30, 'cocuk odası', 'cocukodası (9).jpeg'),
(69, 'ABAJUR', 'Model B', 400.00, 30, 'cocuk odası', 'cocukodası (17).jpeg'),
(70, 'AVİZE', 'figürlü avize', 400.00, 30, 'cocuk odası', 'cocukodası (11).jpeg'),
(71, 'PASPAS', 'Model A', 500.00, 20, 'cocuk odası', 'cocukodası (18).jpeg'),
(72, 'PASPAS', 'Model B', 500.00, 20, 'cocuk odası', 'cocukodası (16).jpeg'),
(73, 'PASPAS', 'Model C', 500.00, 19, 'cocuk odası', 'cocukodası (5).jpeg'),
(74, 'KOLTUK', 'koyun görünümlü', 1000.00, 20, 'cocuk odası', 'cocukodası (14).jpeg'),
(75, 'Bulaşıklık', 'model a', 600.00, 20, 'Mutfak', 'mutfak (3).jpg'),
(76, 'Bulaşıklık', 'model b', 600.00, 20, 'Mutfak', 'mutfak (30).jpg'),
(77, 'Bulaşıklık', 'model c', 600.00, 20, 'Mutfak', 'mutfak (4).jpg'),
(79, 'Ekmeklik', 'model b', 550.00, 15, 'Mutfak', 'mutfak (14).jpg'),
(80, 'Ekmeklik', 'model a', 550.00, 15, 'Mutfak', 'mutfak (13).jpg'),
(81, 'Ekmeklik', 'model c', 550.00, 15, 'Mutfak', 'mutfak (7).jpg'),
(82, 'Baharatlık takımı', 'model c', 750.00, 25, 'Mutfak', 'mutfak (15).jpg'),
(83, 'Baharatlık takımı', 'model b', 750.00, 25, 'Mutfak', 'mutfak (16).jpg'),
(84, 'Baharatlık takımı', 'model a', 750.00, 25, 'Mutfak', 'mutfak (28).jpg'),
(85, 'Bıçak seti', 'model a', 500.00, 35, 'Mutfak', 'mutfak (6).jpg'),
(86, 'Bıçak seti', 'model b', 500.00, 35, 'Mutfak', 'mutfak (23).jpg'),
(87, 'Bıçak seti', 'model c', 500.00, 35, 'Mutfak', 'mutfak (29).jpg'),
(88, 'Mutfak gereçleri', 'model c', 450.00, 20, 'Mutfak', 'mutfak (2).jpg'),
(89, 'Mutfak gereçleri', 'model b', 450.00, 20, 'Mutfak', 'mutfak (5).jpg'),
(90, 'Mutfak gereçleri', 'model a', 450.00, 20, 'Mutfak', 'mutfak (9).jpg'),
(91, 'Yağdanlık takımı', 'model a', 400.00, 10, 'Mutfak', 'mutfak (10).jpg'),
(92, 'Yağdanlık takımı', 'model b', 400.00, 10, 'Mutfak', 'mutfak (11).jpg'),
(93, 'Yağdanlık takımı', 'model b', 400.00, 10, 'Mutfak', 'mutfak (12).jpg'),
(94, 'Buzdolabı magneti', 'model a', 100.00, 50, 'Mutfak', 'mutfak (32).jpg'),
(95, 'Buzdolabı magneti', 'model b', 100.00, 50, 'Mutfak', 'mutfak (25).jpg'),
(96, 'Buzdolabı magneti', 'model c', 100.00, 50, 'Mutfak', 'mutfak24.jpg'),
(98, 'Kahve köşesi', 'model b', 900.00, 25, 'Mutfak', 'mutfak (21).jpg'),
(99, 'Kahve köşesi', 'model a', 900.00, 25, 'Mutfak', 'mutfak (20).jpg'),
(100, 'Kahve köşesi', 'model c', 900.00, 25, 'Mutfak', 'mutfak (31).jpg'),
(101, 'Deterjanlık takımı', 'model c', 150.00, 43, 'Mutfak', 'mutfak (17).jpg'),
(102, 'Deterjanlık takımı', 'model b', 150.00, 38, 'Mutfak', 'mutfak (18).jpg'),
(103, 'Deterjanlık takımı', 'model a', 150.00, 45, 'Mutfak', 'mutfak (19).jpg'),
(104, 'Paspas', 'model a', 150.00, 55, 'Banyo', 'banyo (2).jpg'),
(105, 'Paspas', 'model b', 150.00, 55, 'Banyo', 'banyo (3).jpg'),
(108, 'Kaşıklık', 'model a', 150.00, 65, 'Mutfak', 'mutfak (1).jpg'),
(109, 'Kaşıklık', 'model b', 150.00, 65, 'Mutfak', 'mutfak (26).jpg'),
(110, 'Kaşıklık', 'model c', 150.00, 65, 'Mutfak', 'mutfak (27).jpg'),
(111, 'Paketleme standı', 'model a', 350.00, 90, 'Mutfak', 'mutfak (8).jpg'),
(112, 'Paketleme standı', 'model b', 350.00, 90, 'Mutfak', 'mutfak (22).jpg'),
(113, 'Paspas', 'model c', 150.00, 55, 'Banyo', 'banyo (5).jpg'),
(114, 'Havluluk', 'model a', 250.00, 45, 'Banyo', 'banyo (1).jpg'),
(115, 'Havluluk', 'model b', 250.00, 45, 'Banyo', 'banyo (11).jpg'),
(116, 'Havluluk', 'model c', 250.00, 45, 'Banyo', 'banyo (12).jpg'),
(117, 'Organizer askı', 'model a', 450.00, 35, 'Banyo', 'banyo (4).jpg'),
(118, 'Organizer askı', 'model b', 450.00, 35, 'Banyo', 'banyo (13).jpg'),
(119, 'Organizer askı', 'model c', 450.00, 35, 'Banyo', 'banyo (14).jpg'),
(120, 'Pamuk-sabun-kulak çubuğu organizer', 'model c', 250.00, 80, 'Banyo', 'banyo (6).jpg'),
(121, 'Pamuk-sabun-kulak çubuğu organizer', 'model b', 250.00, 80, 'Banyo', 'banyo (7).jpg'),
(122, 'Pamuk-sabun-kulak çubuğu organizer', 'model c', 250.00, 80, 'Banyo', 'banyo (21).jpg'),
(123, 'Tuvalet kağıdı stand', 'model c', 450.00, 75, 'Banyo', 'banyo (15).jpg'),
(124, 'Tuvalet kağıdı stand', 'model b', 450.00, 75, 'Banyo', 'banyo (16).jpg'),
(125, 'Tuvalet kağıdı stand', 'model a', 450.00, 75, 'Banyo', 'banyo (17).jpg'),
(126, 'Sabunluk-diş fırçalık', 'model a', 300.00, 75, 'Banyo', 'banyo (18).jpg'),
(127, 'Sabunluk-diş fırçalık', 'model b', 300.00, 75, 'Banyo', 'banyo (19).jpg'),
(128, 'Sabunluk-diş fırçalık', 'model c', 300.00, 75, 'Banyo', 'banyo (20).jpg'),
(129, 'Makine üstü raf', 'model a', 800.00, 20, 'Banyo', 'banyo (8).jpg'),
(130, 'Makine üstü raf', 'model b', 800.00, 20, 'Banyo', 'banyo (9).jpg'),
(131, 'Makine üstü raf', 'model c', 800.00, 20, 'Banyo', 'banyo (10).jpg');

--
-- Dökümü yapılmış tablolar için indeksler
--

--
-- Tablo için indeksler `favoriler`
--
ALTER TABLE `favoriler`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `kullanicilar`
--
ALTER TABLE `kullanicilar`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `siparisler`
--
ALTER TABLE `siparisler`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `urunler`
--
ALTER TABLE `urunler`
  ADD PRIMARY KEY (`id`);

--
-- Dökümü yapılmış tablolar için AUTO_INCREMENT değeri
--

--
-- Tablo için AUTO_INCREMENT değeri `favoriler`
--
ALTER TABLE `favoriler`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Tablo için AUTO_INCREMENT değeri `kullanicilar`
--
ALTER TABLE `kullanicilar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'AUTO_INCREMENT', AUTO_INCREMENT=7;

--
-- Tablo için AUTO_INCREMENT değeri `siparisler`
--
ALTER TABLE `siparisler`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Tablo için AUTO_INCREMENT değeri `urunler`
--
ALTER TABLE `urunler`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'AUTO_INCREMENT', AUTO_INCREMENT=133;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

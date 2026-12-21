-- =====================================================================
-- Cankuş ile Kankuş - Kişisel Blog Sitesi
-- Veritabanı kurulum dosyası (MySQL / MariaDB)
-- İçe aktarma: phpMyAdmin > İçe Aktar > bu dosyayı seç
-- =====================================================================

CREATE DATABASE IF NOT EXISTS cankus_blog
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE cankus_blog;

-- ---------------------------------------------------------------------
-- Tablo: Kullanicilar
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS Yazilar;
DROP TABLE IF EXISTS Kullanicilar;
DROP TABLE IF EXISTS Kategoriler;

CREATE TABLE Kullanicilar (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  ad           VARCHAR(80)  NOT NULL,
  email        VARCHAR(160) NOT NULL UNIQUE,
  sifre        VARCHAR(255) NOT NULL,             -- password_hash() ile saklanır
  rol          ENUM('uye','admin') NOT NULL DEFAULT 'uye',
  kayit_tarihi DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Tablo: Kategoriler
-- ---------------------------------------------------------------------
CREATE TABLE Kategoriler (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  kategori_adi VARCHAR(80) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Tablo: Yazilar
-- ---------------------------------------------------------------------
CREATE TABLE Yazilar (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  baslik       VARCHAR(180) NOT NULL,
  icerik       TEXT NOT NULL,
  kullanici_id INT NOT NULL,
  kategori_id  INT NOT NULL,
  tarih        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_yazi_kullanici FOREIGN KEY (kullanici_id) REFERENCES Kullanicilar(id) ON DELETE CASCADE,
  CONSTRAINT fk_yazi_kategori  FOREIGN KEY (kategori_id)  REFERENCES Kategoriler(id)  ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE INDEX idx_yazi_tarih    ON Yazilar (tarih);
CREATE INDEX idx_yazi_kategori ON Yazilar (kategori_id);

-- ---------------------------------------------------------------------
-- Örnek veriler
-- Şifreler:
--   admin@cankus.local  -> admin123
--   damla@cankus.local  -> damla123
--   ece@cankus.local    -> ece123
-- ---------------------------------------------------------------------
INSERT INTO Kategoriler (kategori_adi) VALUES
  ('Teknoloji'),
  ('Yazılım'),
  ('Tasarım'),
  ('Kariyer'),
  ('Günlük Yaşam');

INSERT INTO Kullanicilar (ad, email, sifre, rol) VALUES
  ('Sistem Yöneticisi', 'admin@cankus.local',  '$2y$10$uWucTfdyKLo4YrhDfj8iWu2eKG3bG26cKFZWJ5jMxaMehRf2ndlLa', 'admin'),
  ('Damla Şimşek',      'damla@cankus.local',  '$2y$10$oLFMROT90/HdKTJbWeElQeikR/hT1mx7sG5trFhCgYZH5mnFvee0G', 'uye'),
  ('Ece Kurucu',        'ece@cankus.local',    '$2y$10$rK11Xc9hpw5yMSfnNd7eGuIo/A3PdjdwloF48sf2/LabdF1Qr5UiO', 'uye');

INSERT INTO Yazilar (baslik, icerik, kullanici_id, kategori_id) VALUES
  ('Blog Sitemizi Neden Yaptık?',
   'İçerik paylaşım platformlarının çoğu reklam dolu ve karmaşık. Biz de bu projede kullanıcının kendi yazısını oluşturup düzenleyebildiği, sade ve hızlı bir blog sistemi kurmayı hedefledik. Böylece içerik üretmek kolaylaşıyor, kullanıcı kontrolü artıyor ve yazılar kategori kategori düzenli kalıyor.',
   2, 5),
  ('PHP ile PDO Kullanmanın Önemi',
   'Veritabanı sorgularını doğrudan birleştirmek SQL Injection açıklarının en yaygın nedenidir. PDO ile hazırlıklı sorgu (prepared statement) kullandığımızda kullanıcıdan gelen veri her zaman veri olarak kalır, sorgu parçasına dönüşemez. Bu projede tüm sorgular PDO ile hazırlanmış ve bağlamalı (bind) olarak çalıştırılmıştır.',
   1, 2),
  ('Semantik HTML5 Etiketleri ile Erişilebilir Sayfa Yapısı',
   'Bir sayfayı div yığını yerine header, nav, main, section, article, figure ve footer etiketleriyle kurmak hem arama motorlarına hem ekran okuyuculara sayfanın yapısını anlatır. Görsellerde alt metni eksiksiz doldurmak da erişilebilirlik açısından zorunlu.',
   3, 1),
  ('Figma Wireframe Çizerken Nelere Dikkat Ettik',
   'Kodlamaya başlamadan önce masaüstü ve mobil görünümü ayrı ayrı çizdik. Önce ızgara (grid), sonra tipografi, en son renkler geldi. Böylece Bootstrap tarafına geçtiğimizde hangi bölümün kaç kolon olacağı çoktan belliydi.',
   3, 3),
  ('Staj Başvurusu İçin Portföy Nasıl Hazırlanır?',
   'Başvuru yapan adayların çoğu yalnızca CV gönderiyor. Oysa çalışan bir canlı link, düzenli commit geçmişi olan bir GitHub deposu ve okunabilir bir README, CV’den çok daha fazlasını anlatıyor. En az iki üç gerçek proje yeterli; önemli olan bitirmiş olmak.',
   2, 4),
  ('Basit Bir Karakter Sayacı JavaScript ile Nasıl Yazılır?',
   'Metin alanına bir input olayı bağlayıp value.uzunluk değerini bir DOM elemanına yazmak yeterli. Kalan karakter sayısını göstermek için sınır değerinden çıkarmak, sınır aşıldığında ise alanın rengini değiştirmek kullanıcıya anında geri bildirim verir.',
   1, 2);

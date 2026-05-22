-- ============================================================
-- kitap_satis.sql
-- phpMyAdmin > Import > Bu dosyayı seç ve aktar
-- ============================================================

CREATE DATABASE IF NOT EXISTS kitap_satis CHARACTER SET utf8mb4 COLLATE utf8mb4_turkish_ci;
USE kitap_satis;

-- -----------------------------------------------------------
-- TABLO: kitaplar
-- -----------------------------------------------------------
CREATE TABLE IF NOT EXISTS kitaplar (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    baslik     VARCHAR(255) NOT NULL,
    yazar      VARCHAR(255) NOT NULL,
    fiyat      DECIMAL(10,2) NOT NULL,
    stok       INT NOT NULL DEFAULT 0,
    resim      VARCHAR(255) DEFAULT 'default.jpg',
    kategori   VARCHAR(100),
    aciklama   TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------------------
-- TABLO: kullanicilar
-- -----------------------------------------------------------
CREATE TABLE IF NOT EXISTS kullanicilar (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    kullanici_adi  VARCHAR(100) NOT NULL UNIQUE,
    sifre          VARCHAR(255) NOT NULL,
    email          VARCHAR(255),
    rol            ENUM('admin','musteri') DEFAULT 'musteri',
    created_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------------------
-- TABLO: siparisler
-- -----------------------------------------------------------
CREATE TABLE IF NOT EXISTS siparisler (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    kullanici_id INT NOT NULL,
    kitap_id     INT NOT NULL,
    adet         INT NOT NULL DEFAULT 1,
    toplam_fiyat DECIMAL(10,2) NOT NULL,
    tarih        TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (kullanici_id) REFERENCES kullanicilar(id) ON DELETE CASCADE,
    FOREIGN KEY (kitap_id)     REFERENCES kitaplar(id)     ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------------------
-- ÖRNEK VERİLER: kitaplar
-- -----------------------------------------------------------
INSERT INTO kitaplar (baslik, yazar, fiyat, stok, resim, kategori, aciklama) VALUES
('Tutunamayanlar',      'Oguz Atay',           85.00, 50, 'tutunamayanlar.jpg',   'Roman',    'Türk edebiyatının başyapıtlarından biri.'),
('Kürk Mantolu Madonna','Sabahattin Ali',       65.00, 40, 'kurk_mantolu.jpg',    'Roman',    'Aşk ve yalnızlık üzerine dokunaklı bir roman.'),
('İnce Memed',         'Yaşar Kemal',          75.00, 35, 'ince_memed.jpg',      'Roman',    'Anadolu halkının direniş destanı.'),
('Sinekli Bakkal',     'Halide Edib Adıvar',   70.00, 25, 'sinekli_bakkal.jpg',  'Tarihi',   'İstanbul\'un eski bir mahallesinde geçen güçlü bir hikaye.'),
('Şeker Portakalı',    'Jose Mauro de Vasconcelos', 55.00, 60, 'seker_portakali.jpg', 'Çocuk', 'Dünyayı sorgulayan küçük Zeze\'nin büyüleyici hikayesi.');

-- -----------------------------------------------------------
-- ÖRNEK VERİ: admin kullanıcı (sifre: admin123)
-- -----------------------------------------------------------
INSERT INTO kullanicilar (kullanici_adi, sifre, email, rol) VALUES
('admin', MD5('admin123'), 'admin@kitapsatis.com', 'admin');

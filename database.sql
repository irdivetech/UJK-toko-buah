CREATE DATABASE IF NOT EXISTS katalog_buah
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE katalog_buah;

CREATE TABLE IF NOT EXISTS produk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_buah VARCHAR(100) NOT NULL,
    harga DECIMAL(12,2) NOT NULL,
    deskripsi TEXT NOT NULL,
    gambar VARCHAR(255) NOT NULL
);

-- Contoh data awal (boleh dihapus jika ingin katalog kosong).
INSERT INTO produk (nama_buah, harga, deskripsi, gambar) VALUES
('Apel Merah', 25000, 'Apel segar dengan rasa manis dan tekstur renyah.', ''),
('Pisang', 18000, 'Pisang matang yang cocok untuk camilan sehari-hari.', '');

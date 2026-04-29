CREATE DATABASE IF NOT EXISTS toko_antik;
USE toko_antik;

CREATE TABLE IF NOT EXISTS produk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(255) NOT NULL,
    deskripsi TEXT,
    harga DECIMAL(15,2) NOT NULL,
    stok INT DEFAULT 1,
    gambar VARCHAR(255),
    kategori VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO produk (nama, deskripsi, harga, stok, kategori) VALUES
('Kursi Kayu Jati Antik', 'Kursi kayu jati ukiran tangan dari era kolonial Belanda, kondisi sangat baik.', 3500000, 2, 'Furnitur'),
('Vas Keramik Cina', 'Vas keramik motif naga dari dinasti Qing, warna biru putih, tinggi 30cm.', 7500000, 1, 'Keramik'),
('Jam Dinding Belanda', 'Jam dinding mekanik antik buatan Belanda tahun 1920an, masih berfungsi.', 4200000, 1, 'Jam'),
('Lukisan Pemandangan', 'Lukisan cat minyak pemandangan alam pedesaan Jawa, ukuran 60x80cm.', 2800000, 3, 'Lukisan'),
('Koin Perak Kuno', 'Koin perak VOC abad ke-18, kondisi terawat dengan ukiran yang masih jelas.', 1500000, 5, 'Koin'),
('Lemari Kayu Antik', 'Lemari kayu mahoni bergaya Eropa dengan ukiran bunga, era 1900an.', 8500000, 1, 'Furnitur');

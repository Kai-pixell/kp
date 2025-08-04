-- Database Rental Mobil
CREATE DATABASE IF NOT EXISTS rental_mobil;
USE rental_mobil;

-- Tabel Users
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    no_hp VARCHAR(15),
    alamat TEXT,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabel Mobil
CREATE TABLE mobil (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    merk VARCHAR(50) NOT NULL,
    model VARCHAR(50) NOT NULL,
    tahun INT NOT NULL,
    plat_nomor VARCHAR(20) UNIQUE NOT NULL,
    warna VARCHAR(30) NOT NULL,
    kapasitas INT NOT NULL,
    transmisi ENUM('Manual', 'Automatic') NOT NULL,
    bahan_bakar ENUM('Bensin', 'Diesel', 'Hybrid', 'Electric') NOT NULL,
    harga_per_hari DECIMAL(10,2) NOT NULL,
    deskripsi TEXT,
    gambar VARCHAR(255),
    status ENUM('tersedia', 'disewa', 'maintenance') DEFAULT 'tersedia',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabel Sewa
CREATE TABLE sewa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_sewa VARCHAR(20) UNIQUE NOT NULL,
    user_id INT NOT NULL,
    mobil_id INT NOT NULL,
    tanggal_sewa DATE NOT NULL,
    tanggal_kembali DATE NOT NULL,
    lama_sewa INT NOT NULL,
    total_harga DECIMAL(10,2) NOT NULL,
    status ENUM('pending', 'confirmed', 'ongoing', 'completed', 'cancelled') DEFAULT 'pending',
    catatan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (mobil_id) REFERENCES mobil(id) ON DELETE CASCADE
);

-- Tabel Pembayaran
CREATE TABLE pembayaran (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_pembayaran VARCHAR(20) UNIQUE NOT NULL,
    sewa_id INT NOT NULL,
    metode_pembayaran ENUM('transfer_bank', 'cash', 'e-wallet', 'credit_card') NOT NULL,
    jumlah_bayar DECIMAL(10,2) NOT NULL,
    status ENUM('pending', 'success', 'failed') DEFAULT 'pending',
    bukti_pembayaran VARCHAR(255),
    alasan_penolakan TEXT,
    tanggal_pembayaran TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (sewa_id) REFERENCES sewa(id) ON DELETE CASCADE
);

-- Tabel Struk
CREATE TABLE struk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pembayaran_id INT NOT NULL,
    nomor_struk VARCHAR(20) UNIQUE NOT NULL,
    file_struk VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (pembayaran_id) REFERENCES pembayaran(id) ON DELETE CASCADE
);

-- Insert data awal untuk admin
INSERT INTO users (username, password, nama, email, role) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin@rentalmobil.com', 'admin');

-- Insert data mobil contoh
INSERT INTO mobil (nama, merk, model, tahun, plat_nomor, warna, kapasitas, transmisi, bahan_bakar, harga_per_hari, deskripsi, gambar, status) VALUES 
('Toyota Fortuner', 'Toyota', 'Fortuner', 2022, 'B 1234 ABC', 'Putih', 7, 'Automatic', 'Diesel', 600000, 'SUV tangguh untuk petualangan keluarga Anda.', 'fortuner.jpeg', 'tersedia'),
('Honda Brio', 'Honda', 'Brio', 2021, 'B 5678 DEF', 'Merah', 5, 'Manual', 'Bensin', 250000, 'Mobil city car yang lincah dan hemat bahan bakar.', 'brio.jpeg', 'tersedia'),
('Mitsubishi Pajero', 'Mitsubishi', 'Pajero Sport', 2023, 'B 9012 GHI', 'Hitam', 7, 'Automatic', 'Diesel', 650000, 'SUV mewah dengan performa dan kenyamanan tinggi.', 'pajero.jpeg', 'tersedia'),
('Porsche 911', 'Porsche', '911 Carrera', 2022, 'B 3456 JKL', 'Kuning', 4, 'Automatic', 'Bensin', 3500000, 'Mobil sport legendaris dengan kecepatan maksimal.', 'porce.jpeg', 'tersedia'),
('Porsche Boxster', 'Porsche', '718 Boxster', 2021, 'B 7890 MNO', 'Biru', 2, 'Automatic', 'Bensin', 2800000, 'Rasakan kebebasan dengan atap terbuka mobil sport ini.', 'porsche.jpeg', 'tersedia'),
('Porsche Cayman', 'Porsche', '718 Cayman', 2023, 'B 2345 PQR', 'Merah', 2, 'Automatic', 'Bensin', 3000000, 'Pengalaman berkendara yang sporty dan presisi.', 'caymann.jpeg', 'tersedia'),
('Mitsubishi Xpander', 'Mitsubishi', 'Xpander', 2022, 'B 1122 CDE', 'Silver', 7, 'Automatic', 'Bensin', 350000, 'MPV modern dengan kabin luas dan desain futuristik.', 'pajero.jpeg', 'tersedia'),
('Toyota Alphard', 'Toyota', 'Alphard', 2023, 'B 3344 EFG', 'Hitam', 6, 'Automatic', 'Bensin', 1500000, 'Kenyamanan dan kemewahan premium untuk perjalanan bisnis atau keluarga.', 'fortuner.jpeg', 'tersedia'),
('Daihatsu Terios', 'Daihatsu', 'Terios', 2022, 'B 4455 HIJ', 'Silver', 7, 'Automatic', 'Bensin', 320000, 'SUV kompak dengan desain petualang.', 'fortuner.jpeg', 'tersedia'),
('Suzuki Ertiga', 'Suzuki', 'Ertiga', 2023, 'B 5566 KLM', 'Abu-abu', 7, 'Manual', 'Bensin', 300000, 'Mobil keluarga yang efisien dan nyaman.', 'pajero.jpeg', 'tersedia'),
('Honda HR-V', 'Honda', 'HR-V', 2023, 'B 6677 NOP', 'Merah', 5, 'Automatic', 'Bensin', 450000, 'Crossover stylish dengan fitur-fitur canggih.', 'brio.jpeg', 'tersedia'),
('Toyota Yaris', 'Toyota', 'Yaris', 2022, 'B 7788 QRS', 'Kuning', 5, 'Automatic', 'Bensin', 330000, 'Hatchback sporty yang asik untuk perkotaan.', 'brio.jpeg', 'tersedia'),
('Mazda CX-5', 'Mazda', 'CX-5', 2022, 'B 8899 TUV', 'Putih', 5, 'Automatic', 'Bensin', 700000, 'SUV premium dengan kenyamanan dan fitur modern.', 'fortuner.jpeg', 'tersedia'),
('Hyundai Stargazer', 'Hyundai', 'Stargazer', 2023, 'B 9900 WXY', 'Silver', 7, 'Automatic', 'Bensin', 350000, 'MPV modern dengan desain futuristik dan kabin luas.', 'pajero.jpeg', 'tersedia'),
('Wuling Confero', 'Wuling', 'Confero', 2022, 'B 1011 ZAB', 'Abu-abu', 8, 'Manual', 'Bensin', 250000, 'MPV keluarga dengan harga terjangkau dan fitur lengkap.', 'brio.jpeg', 'tersedia'),
('Nissan Livina', 'Nissan', 'Livina', 2021, 'B 1213 CDE', 'Hitam', 7, 'Automatic', 'Bensin', 320000, 'MPV stylish dan nyaman untuk keluarga.', 'fortuner.jpeg', 'tersedia'),
('Honda Jazz', 'Honda', 'Jazz', 2020, 'B 1415 FGH', 'Merah', 5, 'Automatic', 'Bensin', 300000, 'Hatchback sporty dan irit untuk anak muda.', 'brio.jpeg', 'tersedia'),
('Toyota Innova', 'Toyota', 'Innova', 2022, 'B 1617 IJK', 'Putih', 7, 'Automatic', 'Diesel', 500000, 'MPV keluarga legendaris dengan kenyamanan maksimal.', 'fortuner.jpeg', 'tersedia');

DELETE FROM mobil; 
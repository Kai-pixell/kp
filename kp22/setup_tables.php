<?php
require_once 'config/database.php';

echo "<h2>Setup Tabel Database</h2>";

// Buat tabel users
$sql_users = "CREATE TABLE IF NOT EXISTS users (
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
)";

if (mysqli_query($conn, $sql_users)) {
    echo "<p style='color: green;'>✓ Tabel 'users' berhasil dibuat</p>";
} else {
    echo "<p style='color: red;'>✗ Error membuat tabel users: " . mysqli_error($conn) . "</p>";
}

// Buat tabel mobil
$sql_mobil = "CREATE TABLE IF NOT EXISTS mobil (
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
)";

if (mysqli_query($conn, $sql_mobil)) {
    echo "<p style='color: green;'>✓ Tabel 'mobil' berhasil dibuat</p>";
} else {
    echo "<p style='color: red;'>✗ Error membuat tabel mobil: " . mysqli_error($conn) . "</p>";
}

// Buat tabel sewa
$sql_sewa = "CREATE TABLE IF NOT EXISTS sewa (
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
)";

if (mysqli_query($conn, $sql_sewa)) {
    echo "<p style='color: green;'>✓ Tabel 'sewa' berhasil dibuat</p>";
} else {
    echo "<p style='color: red;'>✗ Error membuat tabel sewa: " . mysqli_error($conn) . "</p>";
}

// Buat tabel pembayaran
$sql_pembayaran = "CREATE TABLE IF NOT EXISTS pembayaran (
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
)";

if (mysqli_query($conn, $sql_pembayaran)) {
    echo "<p style='color: green;'>✓ Tabel 'pembayaran' berhasil dibuat</p>";
} else {
    echo "<p style='color: red;'>✗ Error membuat tabel pembayaran: " . mysqli_error($conn) . "</p>";
}

// Buat tabel struk
$sql_struk = "CREATE TABLE IF NOT EXISTS struk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pembayaran_id INT NOT NULL,
    nomor_struk VARCHAR(20) UNIQUE NOT NULL,
    file_struk VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (pembayaran_id) REFERENCES pembayaran(id) ON DELETE CASCADE
)";

if (mysqli_query($conn, $sql_struk)) {
    echo "<p style='color: green;'>✓ Tabel 'struk' berhasil dibuat</p>";
} else {
    echo "<p style='color: red;'>✗ Error membuat tabel struk: " . mysqli_error($conn) . "</p>";
}

// Insert data admin jika belum ada
$check_admin = mysqli_query($conn, "SELECT id FROM users WHERE username = 'admin'");
if (mysqli_num_rows($check_admin) == 0) {
    $admin_password = password_hash('password', PASSWORD_DEFAULT);
    $sql_admin = "INSERT INTO users (username, password, nama, email, role) VALUES 
                 ('admin', '$admin_password', 'Administrator', 'admin@rentalmobil.com', 'admin')";
    
    if (mysqli_query($conn, $sql_admin)) {
        echo "<p style='color: green;'>✓ Data admin berhasil ditambahkan</p>";
        echo "<p><strong>Username:</strong> admin</p>";
        echo "<p><strong>Password:</strong> password</p>";
    } else {
        echo "<p style='color: red;'>✗ Error menambahkan admin: " . mysqli_error($conn) . "</p>";
    }
} else {
    echo "<p style='color: blue;'>ℹ Data admin sudah ada</p>";
}

// Insert data mobil contoh jika belum ada
$check_mobil = mysqli_query($conn, "SELECT id FROM mobil LIMIT 1");
if (mysqli_num_rows($check_mobil) == 0) {
    $sql_mobil_data = "INSERT INTO mobil (nama, merk, model, tahun, plat_nomor, warna, kapasitas, transmisi, bahan_bakar, harga_per_hari, deskripsi, status) VALUES 
    ('Avanza', 'Toyota', 'Avanza', 2022, 'B 1234 ABC', 'Putih', 7, 'Automatic', 'Bensin', 300000, 'Mobil keluarga yang nyaman dan irit bahan bakar', 'tersedia'),
    ('Brio', 'Honda', 'Brio', 2021, 'B 5678 DEF', 'Merah', 5, 'Manual', 'Bensin', 250000, 'Mobil city car yang lincah dan mudah dikendarai', 'tersedia'),
    ('Innova', 'Toyota', 'Innova', 2023, 'B 9012 GHI', 'Hitam', 8, 'Automatic', 'Diesel', 400000, 'Mobil MPV premium dengan performa tinggi', 'tersedia'),
    ('Ertiga', 'Suzuki', 'Ertiga', 2022, 'B 3456 JKL', 'Abu-abu', 7, 'Automatic', 'Bensin', 280000, 'Mobil keluarga dengan desain modern', 'tersedia'),
    ('Xenia', 'Daihatsu', 'Xenia', 2021, 'B 7890 MNO', 'Biru', 7, 'Manual', 'Bensin', 220000, 'Mobil MPV yang ekonomis dan praktis', 'tersedia'),
    ('Rush', 'Toyota', 'Rush', 2023, 'B 2345 PQR', 'Putih', 7, 'Automatic', 'Bensin', 350000, 'SUV kompak yang tangguh di berbagai medan', 'tersedia')";
    
    if (mysqli_query($conn, $sql_mobil_data)) {
        echo "<p style='color: green;'>✓ Data mobil contoh berhasil ditambahkan</p>";
    } else {
        echo "<p style='color: red;'>✗ Error menambahkan data mobil: " . mysqli_error($conn) . "</p>";
    }
} else {
    echo "<p style='color: blue;'>ℹ Data mobil sudah ada</p>";
}

// Buat folder uploads jika belum ada
$uploads_dir = 'uploads';
$bukti_dir = 'uploads/bukti_pembayaran';

if (!file_exists($uploads_dir)) {
    mkdir($uploads_dir, 0777, true);
    echo "<p style='color: green;'>✓ Folder 'uploads' berhasil dibuat</p>";
}

if (!file_exists($bukti_dir)) {
    mkdir($bukti_dir, 0777, true);
    echo "<p style='color: green;'>✓ Folder 'uploads/bukti_pembayaran' berhasil dibuat</p>";
}

echo "<hr>";
echo "<h3>Setup Tabel Selesai!</h3>";
echo "<p>Semua tabel telah berhasil dibuat. Anda sekarang dapat:</p>";
echo "<ul>";
echo "<li><a href='index.php'>Mengakses halaman utama</a></li>";
echo "<li><a href='login.php'>Login sebagai admin</a> (username: admin, password: password)</li>";
echo "<li><a href='register.php'>Mendaftar sebagai user baru</a></li>";
echo "</ul>";
?> 
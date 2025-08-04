<?php
// File untuk setup database secara otomatis
$host = 'localhost';
$username = 'root';
$password = '';

try {
    // Koneksi ke MySQL tanpa memilih database
    $conn = mysqli_connect($host, $username, $password);
    
    if (!$conn) {
        die("Koneksi gagal: " . mysqli_connect_error());
    }
    
    echo "<h2>Setup Database Rental Mobil</h2>";
    
    // Buat database jika belum ada
    $sql_create_db = "CREATE DATABASE IF NOT EXISTS rental_mobil";
    if (mysqli_query($conn, $sql_create_db)) {
        echo "<p style='color: green;'>✓ Database 'rental_mobil' berhasil dibuat</p>";
    } else {
        echo "<p style='color: red;'>✗ Error membuat database: " . mysqli_error($conn) . "</p>";
    }
    
    // Pilih database
    mysqli_select_db($conn, 'rental_mobil');
    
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
    
    // Hapus data di tabel anak dulu, baru tabel mobil
    mysqli_query($conn, "DELETE FROM struk;");
    mysqli_query($conn, "DELETE FROM pembayaran;");
    mysqli_query($conn, "DELETE FROM sewa;");
    mysqli_query($conn, "DELETE FROM mobil;");

    $sql_mobil_data = "INSERT INTO mobil (nama, merk, model, tahun, plat_nomor, warna, kapasitas, transmisi, bahan_bakar, harga_per_hari, deskripsi, gambar, status) VALUES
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
    ";

    if (mysqli_query($conn, $sql_mobil_data)) {
        echo "<p style='color: green;'>✓ Data mobil berhasil di-reset dan ditambahkan ulang</p>";
    } else {
        echo "<p style='color: red;'>✗ Error menambahkan data mobil: " . mysqli_error($conn) . "</p>";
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
    echo "<h3>Setup Database Selesai!</h3>";
    echo "<p>Database dan tabel telah berhasil dibuat. Anda sekarang dapat:</p>";
    echo "<ul>";
    echo "<li><a href='index.php'>Mengakses halaman utama</a></li>";
    echo "<li><a href='login.php'>Login sebagai admin</a> (username: admin, password: password)</li>";
    echo "<li><a href='register.php'>Mendaftar sebagai user baru</a></li>";
    echo "</ul>";
    
    mysqli_close($conn);
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
?> 
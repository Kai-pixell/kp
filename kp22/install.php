<?php
// File instalasi otomatis untuk aplikasi rental mobil
$host = 'localhost';
$username = 'root';
$password = '';

echo "<!DOCTYPE html>
<html lang='id'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Instalasi Aplikasi Rental Mobil</title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>
    <link href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css' rel='stylesheet'>
    <style>
        body { background: #f8f9fa; }
        .install-container { max-width: 800px; margin: 0 auto; }
        .step { margin-bottom: 30px; }
        .step-number { width: 40px; height: 40px; border-radius: 50%; background: #007bff; color: white; display: flex; align-items: center; justify-content: center; font-weight: bold; }
    </style>
</head>
<body>
    <div class='container py-5'>
        <div class='install-container'>
            <div class='text-center mb-5'>
                <i class='fas fa-car fa-3x text-primary mb-3'></i>
                <h2>Instalasi Aplikasi Rental Mobil</h2>
                <p class='text-muted'>Setup database dan aplikasi secara otomatis</p>
            </div>";

try {
    // Step 1: Koneksi ke MySQL
    echo "<div class='step'>
            <div class='d-flex align-items-center mb-3'>
                <div class='step-number me-3'>1</div>
                <h5 class='mb-0'>Koneksi Database</h5>
            </div>";
    
    $conn = mysqli_connect($host, $username, $password);
    if (!$conn) {
        throw new Exception("Koneksi ke MySQL gagal: " . mysqli_connect_error());
    }
    echo "<div class='alert alert-success'><i class='fas fa-check'></i> Koneksi ke MySQL berhasil</div>";

    // Step 2: Buat database
    echo "<div class='step'>
            <div class='d-flex align-items-center mb-3'>
                <div class='step-number me-3'>2</div>
                <h5 class='mb-0'>Membuat Database</h5>
            </div>";
    
    $database = 'rental_mobil';
    $create_db = mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS $database");
    if (!$create_db) {
        throw new Exception("Error membuat database: " . mysqli_error($conn));
    }
    echo "<div class='alert alert-success'><i class='fas fa-check'></i> Database '$database' berhasil dibuat</div>";

    // Step 3: Pilih database
    if (!mysqli_select_db($conn, $database)) {
        throw new Exception("Error memilih database: " . mysqli_error($conn));
    }
    echo "<div class='alert alert-success'><i class='fas fa-check'></i> Database berhasil dipilih</div>";

    // Step 4: Buat tabel
    echo "<div class='step'>
            <div class='d-flex align-items-center mb-3'>
                <div class='step-number me-3'>3</div>
                <h5 class='mb-0'>Membuat Tabel</h5>
            </div>";

    // Tabel users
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
        echo "<div class='alert alert-success'><i class='fas fa-check'></i> Tabel 'users' berhasil dibuat</div>";
    } else {
        throw new Exception("Error membuat tabel users: " . mysqli_error($conn));
    }

    // Tabel mobil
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
        echo "<div class='alert alert-success'><i class='fas fa-check'></i> Tabel 'mobil' berhasil dibuat</div>";
    } else {
        throw new Exception("Error membuat tabel mobil: " . mysqli_error($conn));
    }

    // Tabel sewa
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
        echo "<div class='alert alert-success'><i class='fas fa-check'></i> Tabel 'sewa' berhasil dibuat</div>";
    } else {
        throw new Exception("Error membuat tabel sewa: " . mysqli_error($conn));
    }

    // Tabel pembayaran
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
        echo "<div class='alert alert-success'><i class='fas fa-check'></i> Tabel 'pembayaran' berhasil dibuat</div>";
    } else {
        throw new Exception("Error membuat tabel pembayaran: " . mysqli_error($conn));
    }

    // Tabel struk
    $sql_struk = "CREATE TABLE IF NOT EXISTS struk (
        id INT AUTO_INCREMENT PRIMARY KEY,
        pembayaran_id INT NOT NULL,
        nomor_struk VARCHAR(20) UNIQUE NOT NULL,
        file_struk VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (pembayaran_id) REFERENCES pembayaran(id) ON DELETE CASCADE
    )";
    
    if (mysqli_query($conn, $sql_struk)) {
        echo "<div class='alert alert-success'><i class='fas fa-check'></i> Tabel 'struk' berhasil dibuat</div>";
    } else {
        throw new Exception("Error membuat tabel struk: " . mysqli_error($conn));
    }

    // Step 5: Insert data awal
    echo "<div class='step'>
            <div class='d-flex align-items-center mb-3'>
                <div class='step-number me-3'>4</div>
                <h5 class='mb-0'>Data Awal</h5>
            </div>";

    // Insert admin
    $check_admin = mysqli_query($conn, "SELECT id FROM users WHERE username = 'admin'");
    if (mysqli_num_rows($check_admin) == 0) {
        $admin_password = password_hash('password', PASSWORD_DEFAULT);
        $sql_admin = "INSERT INTO users (username, password, nama, email, role) VALUES 
                     ('admin', '$admin_password', 'Administrator', 'admin@rentalmobil.com', 'admin')";
        
        if (mysqli_query($conn, $sql_admin)) {
            echo "<div class='alert alert-success'><i class='fas fa-check'></i> Data admin berhasil ditambahkan</div>";
            echo "<div class='alert alert-info'>
                    <strong>Login Admin:</strong><br>
                    Username: admin<br>
                    Password: password
                  </div>";
        } else {
            throw new Exception("Error menambahkan admin: " . mysqli_error($conn));
        }
    } else {
        echo "<div class='alert alert-info'><i class='fas fa-info'></i> Data admin sudah ada</div>";
    }

    // Insert mobil contoh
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
            echo "<div class='alert alert-success'><i class='fas fa-check'></i> Data mobil contoh berhasil ditambahkan</div>";
        } else {
            throw new Exception("Error menambahkan data mobil: " . mysqli_error($conn));
        }
    } else {
        echo "<div class='alert alert-info'><i class='fas fa-info'></i> Data mobil sudah ada</div>";
    }

    // Step 6: Buat folder
    echo "<div class='step'>
            <div class='d-flex align-items-center mb-3'>
                <div class='step-number me-3'>5</div>
                <h5 class='mb-0'>Folder Upload</h5>
            </div>";

    $uploads_dir = 'uploads';
    $bukti_dir = 'uploads/bukti_pembayaran';

    if (!file_exists($uploads_dir)) {
        if (mkdir($uploads_dir, 0777, true)) {
            echo "<div class='alert alert-success'><i class='fas fa-check'></i> Folder 'uploads' berhasil dibuat</div>";
        } else {
            echo "<div class='alert alert-warning'><i class='fas fa-exclamation-triangle'></i> Gagal membuat folder 'uploads'</div>";
        }
    } else {
        echo "<div class='alert alert-info'><i class='fas fa-info'></i> Folder 'uploads' sudah ada</div>";
    }

    if (!file_exists($bukti_dir)) {
        if (mkdir($bukti_dir, 0777, true)) {
            echo "<div class='alert alert-success'><i class='fas fa-check'></i> Folder 'uploads/bukti_pembayaran' berhasil dibuat</div>";
        } else {
            echo "<div class='alert alert-warning'><i class='fas fa-exclamation-triangle'></i> Gagal membuat folder 'uploads/bukti_pembayaran'</div>";
        }
    } else {
        echo "<div class='alert alert-info'><i class='fas fa-info'></i> Folder 'uploads/bukti_pembayaran' sudah ada</div>";
    }

    // Step 7: Selesai
    echo "<div class='step'>
            <div class='d-flex align-items-center mb-3'>
                <div class='step-number me-3'>6</div>
                <h5 class='mb-0'>Instalasi Selesai</h5>
            </div>
            <div class='alert alert-success'>
                <h4><i class='fas fa-check-circle'></i> Instalasi Berhasil!</h4>
                <p>Aplikasi rental mobil telah berhasil diinstal. Anda sekarang dapat:</p>
                <ul>
                    <li><a href='index.php' class='btn btn-primary'><i class='fas fa-home'></i> Akses Halaman Utama</a></li>
                    <li><a href='login.php' class='btn btn-success'><i class='fas fa-sign-in-alt'></i> Login sebagai Admin</a></li>
                    <li><a href='register.php' class='btn btn-info'><i class='fas fa-user-plus'></i> Daftar sebagai User</a></li>
                </ul>
                <hr>
                <p><strong>Informasi Login Admin:</strong></p>
                <ul>
                    <li><strong>Username:</strong> admin</li>
                    <li><strong>Password:</strong> password</li>
                </ul>
                <p class='mb-0'><strong>Penting:</strong> Hapus file install.php setelah instalasi selesai untuk keamanan.</p>
            </div>";

    mysqli_close($conn);

} catch (Exception $e) {
    echo "<div class='alert alert-danger'>
            <h4><i class='fas fa-exclamation-triangle'></i> Error Instalasi</h4>
            <p>" . $e->getMessage() . "</p>
            <p>Pastikan:</p>
            <ul>
                <li>MySQL server berjalan</li>
                <li>Username dan password database benar</li>
                <li>User MySQL memiliki hak akses untuk membuat database</li>
            </ul>
          </div>";
}

echo "</div>
    </div>
    <script src='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js'></script>
</body>
</html>";
?> 
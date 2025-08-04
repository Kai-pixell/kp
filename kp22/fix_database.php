<?php
// Konfigurasi Database
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'rental_mobil';

// Membuat koneksi
$conn = mysqli_connect($host, $username, $password, $database);

// Cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Cek apakah kolom alasan_penolakan sudah ada
$check_column = mysqli_query($conn, "SHOW COLUMNS FROM pembayaran LIKE 'alasan_penolakan'");
if (mysqli_num_rows($check_column) == 0) {
    // Tambahkan kolom alasan_penolakan
    $sql = "ALTER TABLE pembayaran ADD COLUMN alasan_penolakan TEXT AFTER bukti_pembayaran";
    if (mysqli_query($conn, $sql)) {
        echo "<p style='color: green;'>✓ Kolom 'alasan_penolakan' berhasil ditambahkan ke tabel pembayaran</p>";
    } else {
        echo "<p style='color: red;'>✗ Error menambahkan kolom alasan_penolakan: " . mysqli_error($conn) . "</p>";
    }
} else {
    echo "<p style='color: blue;'>ℹ Kolom 'alasan_penolakan' sudah ada</p>";
}

mysqli_close($conn);
echo "<p><a href='admin/sewa.php'>Kembali ke Kelola Sewa</a></p>";
?> 
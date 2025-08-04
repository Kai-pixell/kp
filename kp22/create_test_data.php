<?php
require_once 'config/database.php';

echo "<h2>Membuat Data Testing Pembayaran Ditolak</h2>";

// Cek apakah ada user
$check_users = mysqli_query($conn, "SELECT id, username, nama FROM users WHERE role = 'user' LIMIT 1");
if (mysqli_num_rows($check_users) == 0) {
    echo "❌ Tidak ada user. Silakan register user terlebih dahulu.<br>";
    echo "<a href='register.php'>Register User</a><br>";
    exit;
}

$user = mysqli_fetch_assoc($check_users);
$user_id = $user['id'];

echo "✅ User: " . $user['nama'] . " (ID: $user_id)<br>";

// Cek apakah ada mobil
$check_mobil = mysqli_query($conn, "SELECT id, nama FROM mobil WHERE status = 'tersedia' LIMIT 1");
if (mysqli_num_rows($check_mobil) == 0) {
    echo "❌ Tidak ada mobil tersedia.<br>";
    exit;
}

$mobil = mysqli_fetch_assoc($check_mobil);
$mobil_id = $mobil['id'];

echo "✅ Mobil: " . $mobil['nama'] . " (ID: $mobil_id)<br>";

// Buat sewa
$kode_sewa = 'SEW' . date('Ymd') . rand(1000, 9999);
$tanggal_sewa = date('Y-m-d');
$tanggal_kembali = date('Y-m-d', strtotime('+3 days'));
$lama_sewa = 3;
$total_harga = 900000; // 3 hari x 300000

$insert_sewa = mysqli_query($conn, "INSERT INTO sewa (kode_sewa, user_id, mobil_id, tanggal_sewa, tanggal_kembali, lama_sewa, total_harga, status) 
                                   VALUES ('$kode_sewa', $user_id, $mobil_id, '$tanggal_sewa', '$tanggal_kembali', $lama_sewa, $total_harga, 'pending')");

if ($insert_sewa) {
    $sewa_id = mysqli_insert_id($conn);
    echo "✅ Sewa berhasil dibuat: $kode_sewa (ID: $sewa_id)<br>";
    
    // Buat pembayaran yang ditolak
    $kode_pembayaran = 'PAY' . date('Ymd') . rand(1000, 9999);
    $alasan_penolakan = 'Bukti pembayaran tidak jelas dan tidak sesuai dengan nominal yang dibayarkan. Mohon upload ulang bukti pembayaran yang lebih jelas.';
    
    $insert_pembayaran = mysqli_query($conn, "INSERT INTO pembayaran (kode_pembayaran, sewa_id, metode_pembayaran, jumlah_bayar, status, alasan_penolakan, tanggal_pembayaran) 
                                             VALUES ('$kode_pembayaran', $sewa_id, 'transfer_bank', $total_harga, 'failed', '$alasan_penolakan', NOW())");
    
    if ($insert_pembayaran) {
        $pembayaran_id = mysqli_insert_id($conn);
        echo "✅ Pembayaran ditolak berhasil dibuat: $kode_pembayaran (ID: $pembayaran_id)<br>";
        echo "✅ Alasan penolakan: $alasan_penolakan<br>";
        
        // Update status mobil
        mysqli_query($conn, "UPDATE mobil SET status = 'tersedia' WHERE id = $mobil_id");
        
        echo "<br>🎉 Data testing berhasil dibuat!<br>";
        echo "Sekarang login sebagai user <strong>" . $user['username'] . "</strong> untuk melihat notifikasi.<br>";
        echo "<br><a href='login.php'>Login</a> | <a href='index.php'>Halaman Utama</a>";
        
    } else {
        echo "❌ Error membuat pembayaran: " . mysqli_error($conn) . "<br>";
    }
} else {
    echo "❌ Error membuat sewa: " . mysqli_error($conn) . "<br>";
}
?> 
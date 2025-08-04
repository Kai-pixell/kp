<?php
session_start();
require_once 'config/database.php';

echo "<h2>Debug Notifikasi Pembayaran Ditolak</h2>";

// Cek session
echo "<h3>1. Status Session:</h3>";
if (isset($_SESSION['user_id'])) {
    echo "✅ User ID: " . $_SESSION['user_id'] . "<br>";
    echo "✅ Role: " . $_SESSION['role'] . "<br>";
} else {
    echo "❌ User belum login<br>";
    exit;
}

$user_id = $_SESSION['user_id'];

// Cek tabel pembayaran
echo "<h3>2. Cek Tabel Pembayaran:</h3>";
$check_table = mysqli_query($conn, "SHOW TABLES LIKE 'pembayaran'");
if (mysqli_num_rows($check_table) > 0) {
    echo "✅ Tabel pembayaran ada<br>";
} else {
    echo "❌ Tabel pembayaran tidak ada<br>";
    exit;
}

// Cek struktur tabel pembayaran
echo "<h3>3. Struktur Tabel Pembayaran:</h3>";
$result = mysqli_query($conn, "DESCRIBE pembayaran");
echo "<table border='1'>";
echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>" . $row['Field'] . "</td>";
    echo "<td>" . $row['Type'] . "</td>";
    echo "<td>" . $row['Null'] . "</td>";
    echo "<td>" . $row['Key'] . "</td>";
    echo "<td>" . $row['Default'] . "</td>";
    echo "<td>" . $row['Extra'] . "</td>";
    echo "</tr>";
}
echo "</table>";

// Cek data pembayaran untuk user ini
echo "<h3>4. Data Pembayaran User:</h3>";
$check_payments = mysqli_query($conn, "SELECT p.*, s.kode_sewa, m.nama as nama_mobil 
                                      FROM pembayaran p 
                                      JOIN sewa s ON p.sewa_id = s.id 
                                      JOIN mobil m ON s.mobil_id = m.id 
                                      WHERE s.user_id = $user_id");
if ($check_payments && mysqli_num_rows($check_payments) > 0) {
    echo "✅ Ada " . mysqli_num_rows($check_payments) . " pembayaran untuk user ini<br>";
    echo "<table border='1'>";
    echo "<tr><th>ID</th><th>Kode</th><th>Status</th><th>Alasan</th><th>Mobil</th></tr>";
    while ($payment = mysqli_fetch_assoc($check_payments)) {
        echo "<tr>";
        echo "<td>" . $payment['id'] . "</td>";
        echo "<td>" . $payment['kode_pembayaran'] . "</td>";
        echo "<td>" . $payment['status'] . "</td>";
        echo "<td>" . ($payment['alasan_penolakan'] ?: '-') . "</td>";
        echo "<td>" . $payment['nama_mobil'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "❌ Tidak ada pembayaran untuk user ini<br>";
}

// Cek pembayaran yang ditolak
echo "<h3>5. Pembayaran yang Ditolak:</h3>";
$check_rejected = mysqli_query($conn, "SELECT p.*, s.kode_sewa, m.nama as nama_mobil 
                                      FROM pembayaran p 
                                      JOIN sewa s ON p.sewa_id = s.id 
                                      JOIN mobil m ON s.mobil_id = m.id 
                                      WHERE s.user_id = $user_id AND p.status = 'failed'");
if ($check_rejected && mysqli_num_rows($check_rejected) > 0) {
    echo "✅ Ada " . mysqli_num_rows($check_rejected) . " pembayaran ditolak<br>";
    echo "<table border='1'>";
    echo "<tr><th>ID</th><th>Kode</th><th>Alasan</th><th>Mobil</th></tr>";
    while ($rejected = mysqli_fetch_assoc($check_rejected)) {
        echo "<tr>";
        echo "<td>" . $rejected['id'] . "</td>";
        echo "<td>" . $rejected['kode_pembayaran'] . "</td>";
        echo "<td>" . ($rejected['alasan_penolakan'] ?: 'Tidak ada alasan') . "</td>";
        echo "<td>" . $rejected['nama_mobil'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "❌ Tidak ada pembayaran ditolak untuk user ini<br>";
}

// Cek pembayaran dengan alasan penolakan
echo "<h3>6. Pembayaran dengan Alasan Penolakan:</h3>";
$check_with_reason = mysqli_query($conn, "SELECT p.*, s.kode_sewa, m.nama as nama_mobil 
                                         FROM pembayaran p 
                                         JOIN sewa s ON p.sewa_id = s.id 
                                         JOIN mobil m ON s.mobil_id = m.id 
                                         WHERE s.user_id = $user_id AND p.status = 'failed' 
                                         AND p.alasan_penolakan IS NOT NULL AND p.alasan_penolakan != ''");
if ($check_with_reason && mysqli_num_rows($check_with_reason) > 0) {
    echo "✅ Ada " . mysqli_num_rows($check_with_reason) . " pembayaran ditolak dengan alasan<br>";
    echo "<table border='1'>";
    echo "<tr><th>ID</th><th>Kode</th><th>Alasan</th><th>Mobil</th></tr>";
    while ($rejected = mysqli_fetch_assoc($check_with_reason)) {
        echo "<tr>";
        echo "<td>" . $rejected['id'] . "</td>";
        echo "<td>" . $rejected['kode_pembayaran'] . "</td>";
        echo "<td>" . $rejected['alasan_penolakan'] . "</td>";
        echo "<td>" . $rejected['nama_mobil'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "❌ Tidak ada pembayaran ditolak dengan alasan untuk user ini<br>";
}

echo "<br><a href='index.php'>Kembali ke Halaman Utama</a>";
?> 
<?php
// Konfigurasi Database
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'rental_mobil';

// Membuat koneksi
$conn = mysqli_connect($host, $username, $password);

// Cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Cek apakah database ada, jika tidak buat database
$check_db = mysqli_query($conn, "SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = '$database'");
if (mysqli_num_rows($check_db) == 0) {
    // Database belum ada, buat database
    $create_db = mysqli_query($conn, "CREATE DATABASE $database");
    if (!$create_db) {
        die("Error membuat database: " . mysqli_error($conn));
    }
}

// Pilih database
if (!mysqli_select_db($conn, $database)) {
    die("Error memilih database: " . mysqli_error($conn));
}

// Set charset ke utf8
mysqli_set_charset($conn, "utf8");

// Fungsi untuk membersihkan input
function clean_input($data) {
    global $conn;
    // Cek apakah data null atau kosong
    if ($data === null || $data === '') {
        return '';
    }
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    $data = mysqli_real_escape_string($conn, $data);
    return $data;
}

// Fungsi untuk generate ID unik
function generate_id($prefix, $table, $column) {
    global $conn;
    $query = "SELECT MAX(CAST(SUBSTRING($column, " . (strlen($prefix) + 1) . ") AS UNSIGNED)) as max_id FROM $table WHERE $column LIKE '$prefix%'";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    $next_id = ($row['max_id'] ?? 0) + 1;
    return $prefix . str_pad($next_id, 4, '0', STR_PAD_LEFT);
}
?> 
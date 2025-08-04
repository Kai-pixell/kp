<?php
// Fungsi untuk cek login
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

// Fungsi untuk cek role admin
function is_admin() {
    return isset($_SESSION['role']) && $_SESSION['role'] == 'admin';
}

// Fungsi untuk mendapatkan nama user dari session
function get_user_name() {
    if (isset($_SESSION['nama'])) {
        return $_SESSION['nama'];
    } elseif (isset($_SESSION['user_id'])) {
        global $conn;
        $query = "SELECT nama FROM users WHERE id = " . $_SESSION['user_id'];
        $result = mysqli_query($conn, $query);
        if ($row = mysqli_fetch_assoc($result)) {
            $_SESSION['nama'] = $row['nama'];
            return $row['nama'];
        }
    }
    return $_SESSION['role'] == 'admin' ? 'Administrator' : 'User';
}

// Fungsi untuk redirect
function redirect($url) {
    header("Location: $url");
    exit();
}

// Fungsi untuk format rupiah
function format_rupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}

// Fungsi untuk format tanggal
function format_tanggal($tanggal) {
    return date('d/m/Y', strtotime($tanggal));
}

// Fungsi untuk generate kode sewa
function generate_kode_sewa() {
    return 'SW' . date('Ymd') . rand(1000, 9999);
}

// Fungsi untuk generate kode pembayaran
function generate_kode_pembayaran() {
    return 'PAY' . date('Ymd') . rand(1000, 9999);
}

// Fungsi untuk generate nomor struk
function generate_nomor_struk() {
    return 'STR' . date('Ymd') . rand(1000, 9999);
}

// Fungsi untuk upload file
function upload_file($file, $folder) {
    $target_dir = $folder . "/";
    $file_extension = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
    $new_filename = uniqid() . '.' . $file_extension;
    $target_file = $target_dir . $new_filename;
    
    // Cek apakah file adalah gambar
    $allowed_types = array('jpg', 'jpeg', 'png', 'gif');
    if (!in_array($file_extension, $allowed_types)) {
        return false;
    }
    
    // Cek ukuran file (max 5MB)
    if ($file["size"] > 5000000) {
        return false;
    }
    
    if (move_uploaded_file($file["tmp_name"], $target_file)) {
        return $new_filename;
    } else {
        return false;
    }
}

// Fungsi untuk menghitung total hari
function hitung_hari($tanggal_mulai, $tanggal_selesai) {
    $start = new DateTime($tanggal_mulai);
    $end = new DateTime($tanggal_selesai);
    $interval = $start->diff($end);
    return $interval->days + 1;
}

// Fungsi untuk cek ketersediaan mobil
function cek_ketersediaan_mobil($mobil_id, $tanggal_sewa, $tanggal_kembali) {
    global $conn;
    
    $query = "SELECT COUNT(*) as total FROM sewa 
              WHERE mobil_id = $mobil_id 
              AND status IN ('confirmed', 'ongoing')
              AND (
                  (tanggal_sewa BETWEEN '$tanggal_sewa' AND '$tanggal_kembali')
                  OR (tanggal_kembali BETWEEN '$tanggal_sewa' AND '$tanggal_kembali')
                  OR ('$tanggal_sewa' BETWEEN tanggal_sewa AND tanggal_kembali)
              )";
    
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    
    return $row['total'] == 0;
}

// Fungsi untuk mendapatkan data user
function get_user_data($user_id) {
    global $conn;
    $query = "SELECT * FROM users WHERE id = $user_id";
    $result = mysqli_query($conn, $query);
    return mysqli_fetch_assoc($result);
}

// Fungsi untuk mendapatkan data mobil
function get_mobil_data($mobil_id) {
    global $conn;
    $query = "SELECT * FROM mobil WHERE id = $mobil_id";
    $result = mysqli_query($conn, $query);
    return mysqli_fetch_assoc($result);
}

// Fungsi untuk mendapatkan data sewa
function get_sewa_data($sewa_id) {
    global $conn;
    $query = "SELECT s.*, u.nama as nama_user, m.nama as nama_mobil, m.plat_nomor, m.gambar 
              FROM sewa s 
              JOIN users u ON s.user_id = u.id 
              JOIN mobil m ON s.mobil_id = m.id 
              WHERE s.id = $sewa_id";
    $result = mysqli_query($conn, $query);
    return mysqli_fetch_assoc($result);
}

// Fungsi untuk mendapatkan data pembayaran
function get_pembayaran_data($pembayaran_id) {
    global $conn;
    $query = "SELECT p.*, s.kode_sewa, s.total_harga, u.nama as nama_user, m.nama as nama_mobil 
              FROM pembayaran p 
              JOIN sewa s ON p.sewa_id = s.id 
              JOIN users u ON s.user_id = u.id 
              JOIN mobil m ON s.mobil_id = m.id 
              WHERE p.id = $pembayaran_id";
    $result = mysqli_query($conn, $query);
    return mysqli_fetch_assoc($result);
}

// Fungsi untuk menampilkan pesan alert
function show_alert($message, $type = 'info') {
    return "<div class='alert alert-$type alert-dismissible fade show' role='alert'>
                $message
                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
            </div>";
}

// Fungsi untuk validasi email
function is_valid_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Fungsi untuk validasi nomor HP
function is_valid_phone($phone) {
    return preg_match('/^[0-9]{10,15}$/', $phone);
}
?> 
<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Cek login
if (!is_logged_in()) {
    redirect('login.php');
}

$error = '';
$success = '';

// Ambil ID pembayaran dari URL
$pembayaran_id = isset($_GET['pembayaran_id']) ? (int)$_GET['pembayaran_id'] : 0;

if ($pembayaran_id == 0) {
    redirect('riwayat.php');
}

// Ambil data pembayaran
$pembayaran = get_pembayaran_data($pembayaran_id);
if (!$pembayaran || $pembayaran['user_id'] != $_SESSION['user_id']) {
    redirect('riwayat.php');
}

// Proses upload bukti pembayaran
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $debug_upload = '';
    if (isset($_FILES['bukti_pembayaran'])) {
        $debug_upload .= 'UPLOAD ERROR CODE: ' . $_FILES['bukti_pembayaran']['error'] . '<br>';
        $debug_upload .= 'UPLOAD FILE NAME: ' . $_FILES['bukti_pembayaran']['name'] . '<br>';
        $debug_upload .= 'UPLOAD FILE SIZE: ' . $_FILES['bukti_pembayaran']['size'] . '<br>';
        $debug_upload .= 'UPLOAD FILE TYPE: ' . $_FILES['bukti_pembayaran']['type'] . '<br>';
        $debug_upload .= 'TMP FILE: ' . $_FILES['bukti_pembayaran']['tmp_name'] . '<br>';
    }
    if (isset($_FILES['bukti_pembayaran']) && $_FILES['bukti_pembayaran']['error'] == 0) {
        $upload_result = upload_file($_FILES['bukti_pembayaran'], 'uploads/bukti_pembayaran');
        
        if ($upload_result) {
            // Update pembayaran dengan bukti
            $query = "UPDATE pembayaran SET bukti_pembayaran = '$upload_result', status = 'pending' WHERE id = $pembayaran_id";
            
            if (mysqli_query($conn, $query)) {
                $success = 'Bukti pembayaran berhasil diupload! Admin akan memverifikasi pembayaran Anda.';
                if ($upload_result && !empty($pembayaran['bukti_pembayaran'])) {
                    $old_file = 'uploads/bukti_pembayaran/' . $pembayaran['bukti_pembayaran'];
                    if (file_exists($old_file)) {
                        unlink($old_file);
                    }
                }
            } else {
                $error = 'Terjadi kesalahan! Silakan coba lagi.';
            }
        } else {
            $error = 'Gagal upload file! Pastikan file adalah gambar (JPG, PNG, GIF) dan ukuran maksimal 5MB.';
        }
    } else {
        $error = 'Pilih file bukti pembayaran!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Bukti Pembayaran - Rental Mobil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-car"></i> Rental Mobil
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="mobil.php">Mobil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="riwayat.php">Riwayat Sewa</a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user"></i> <?php echo get_user_name(); ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="profile.php">Profil</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php">Keluar</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h4><i class="fas fa-upload"></i> Upload Bukti Pembayaran</h4>
                    </div>
                    <div class="card-body">
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        
                        <?php if ($success): ?>
                            <div class="alert alert-success">
                                <?php echo $success; ?>
                                <br>
                                <a href="riwayat.php" class="btn btn-primary btn-sm mt-2">Lihat Riwayat</a>
                            </div>
                        <?php endif; ?>
                        
                        <?php 
                        // DEBUG: tampilkan isi variabel success dan error
                        echo '<div class="alert alert-info">DEBUG: success=' . htmlspecialchars($success) . ', error=' . htmlspecialchars($error) . '</div>';
                        ?>
                        
                        <!-- Detail Pembayaran -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h6>Detail Pembayaran</h6>
                                <table class="table table-sm">
                                    <tr>
                                        <td>Kode Pembayaran</td>
                                        <td>: <?php echo $pembayaran['kode_pembayaran']; ?></td>
                                    </tr>
                                    <tr>
                                        <td>Kode Sewa</td>
                                        <td>: <?php echo $pembayaran['kode_sewa']; ?></td>
                                    </tr>
                                    <tr>
                                        <td>Metode Pembayaran</td>
                                        <td>: <?php echo ucfirst(str_replace('_', ' ', $pembayaran['metode_pembayaran'])); ?></td>
                                    </tr>
                                    <tr>
                                        <td>Jumlah Bayar</td>
                                        <td>: <?php echo format_rupiah($pembayaran['jumlah_bayar']); ?></td>
                                    </tr>
                                    <tr>
                                        <td>Status</td>
                                        <td>: <span class="badge bg-warning">Pending</span></td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <h6>Instruksi Pembayaran</h6>
                                <div class="alert alert-info">
                                    <?php if ($pembayaran['metode_pembayaran'] == 'transfer_bank'): ?>
                                        <strong>Transfer Bank:</strong><br>
                                        Bank: BCA<br>
                                        No. Rekening: 1234567890<br>
                                        Atas Nama: Rental Mobil<br>
                                        Jumlah: <?php echo format_rupiah($pembayaran['jumlah_bayar']); ?>
                                    <?php elseif ($pembayaran['metode_pembayaran'] == 'e-wallet'): ?>
                                        <strong>E-Wallet:</strong><br>
                                        Scan QR Code atau transfer ke nomor:<br>
                                        081234567890<br>
                                        Jumlah: <?php echo format_rupiah($pembayaran['jumlah_bayar']); ?>
                                    <?php elseif ($pembayaran['metode_pembayaran'] == 'credit_card'): ?>
                                        <strong>Credit Card:</strong><br>
                                        Pembayaran akan diproses melalui payment gateway yang aman.
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Form Upload -->
                        <?php
                        if (!empty($pembayaran['bukti_pembayaran'])) {
                            echo '<div class="mb-3"><label class="form-label">Bukti Pembayaran Saat Ini:</label><br>';
                            echo '<img src="uploads/bukti_pembayaran/' . htmlspecialchars($pembayaran['bukti_pembayaran']) . '" class="img-fluid rounded" style="max-width:300px;">';
                            echo '</div>';
                        }
                        ?>
                        
                        <form method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="bukti_pembayaran" class="form-label">Upload Bukti Pembayaran *</label>
                                <input type="file" class="form-control" id="bukti_pembayaran" name="bukti_pembayaran" 
                                       accept="image/*" required>
                                <div class="form-text">
                                    Format: JPG, PNG, GIF. Maksimal 5MB.
                                </div>
                            </div>
                            
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-upload"></i> Upload Bukti Pembayaran
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Informasi -->
                <div class="card mt-3">
                    <div class="card-header">
                        <h6><i class="fas fa-info-circle"></i> Informasi</h6>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled mb-0">
                            <li><i class="fas fa-clock text-warning"></i> Pembayaran akan diverifikasi dalam 1-2 jam kerja</li>
                            <li><i class="fas fa-check text-success"></i> Setelah verifikasi, status sewa akan berubah menjadi "Confirmed"</li>
                            <li><i class="fas fa-phone text-primary"></i> Hubungi kami jika ada pertanyaan: +62 856 8001 493</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 
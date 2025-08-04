<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Cek login
if (!is_logged_in()) {
    redirect('login.php');
}

$error = '';
$success = '';

// Ambil ID sewa dari URL
$sewa_id = isset($_GET['sewa_id']) ? (int)$_GET['sewa_id'] : 0;

if ($sewa_id == 0) {
    redirect('riwayat.php');
}

// Ambil data sewa
$sewa = get_sewa_data($sewa_id);
if (!$sewa || $sewa['user_id'] != $_SESSION['user_id']) {
    redirect('riwayat.php');
}

// Cek apakah sudah ada pembayaran
$check_payment = mysqli_query($conn, "SELECT * FROM pembayaran WHERE sewa_id = $sewa_id");
if (mysqli_num_rows($check_payment) > 0) {
    redirect('riwayat.php');
}

// Proses form pembayaran
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $metode_pembayaran = isset($_POST['metode_pembayaran']) ? clean_input($_POST['metode_pembayaran']) : '';
    
    if (empty($metode_pembayaran)) {
        $error = 'Pilih metode pembayaran!';
    } else {
        // Generate kode pembayaran
        $kode_pembayaran = generate_kode_pembayaran();
        
        // Insert data pembayaran
        $query = "INSERT INTO pembayaran (kode_pembayaran, sewa_id, metode_pembayaran, jumlah_bayar, status) 
                 VALUES ('$kode_pembayaran', $sewa_id, '$metode_pembayaran', {$sewa['total_harga']}, 'pending')";
        
        if (mysqli_query($conn, $query)) {
            $pembayaran_id = mysqli_insert_id($conn);
            
            if ($metode_pembayaran == 'cash') {
                // Untuk pembayaran cash, langsung success
                mysqli_query($conn, "UPDATE pembayaran SET status = 'success', tanggal_pembayaran = NOW() WHERE id = $pembayaran_id");
                mysqli_query($conn, "UPDATE sewa SET status = 'diterima' WHERE id = $sewa_id");
                redirect("struk.php?pembayaran_id=$pembayaran_id");
            } else {
                // Untuk pembayaran online, redirect ke halaman upload bukti
                redirect("upload_bukti.php?pembayaran_id=$pembayaran_id");
            }
        } else {
            $error = 'Terjadi kesalahan! Silakan coba lagi.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - Rental Mobil</title>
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
                        <h4><i class="fas fa-credit-card"></i> Pembayaran</h4>
                    </div>
                    <div class="card-body">
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        
                        <!-- Detail Sewa -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h6>Detail Sewa</h6>
                                <table class="table table-sm">
                                    <tr>
                                        <td>Kode Sewa</td>
                                        <td>: <?php echo $sewa['kode_sewa']; ?></td>
                                    </tr>
                                    <tr>
                                        <td>Mobil</td>
                                        <td>: <?php echo $sewa['nama_mobil']; ?></td>
                                    </tr>
                                    <tr>
                                        <td>Tanggal Sewa</td>
                                        <td>: <?php echo format_tanggal($sewa['tanggal_sewa']); ?></td>
                                    </tr>
                                    <tr>
                                        <td>Tanggal Kembali</td>
                                        <td>: <?php echo format_tanggal($sewa['tanggal_kembali']); ?></td>
                                    </tr>
                                    <tr>
                                        <td>Lama Sewa</td>
                                        <td>: <?php echo $sewa['lama_sewa']; ?> hari</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <h6>Total Pembayaran</h6>
                                <div class="text-center p-3 bg-light rounded">
                                    <h3 class="text-primary mb-0"><?php echo format_rupiah($sewa['total_harga']); ?></h3>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Metode Pembayaran -->
                        <form method="POST">
                            <h6>Pilih Metode Pembayaran</h6>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="metode_pembayaran" id="cash" value="cash">
                                        <label class="form-check-label" for="cash">
                                            <i class="fas fa-money-bill-wave text-success"></i> Cash
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="metode_pembayaran" id="transfer_bank" value="transfer_bank">
                                        <label class="form-check-label" for="transfer_bank">
                                            <i class="fas fa-university text-primary"></i> Transfer Bank
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="metode_pembayaran" id="e_wallet" value="e-wallet">
                                        <label class="form-check-label" for="e_wallet">
                                            <i class="fas fa-wallet text-warning"></i> E-Wallet
                                        </label>
                                    </div>
                                    <div id="pilihan-ewallet" style="display:none; margin-top:10px;">
                                        <select class="form-select" name="jenis_e_wallet">
                                            <option value="">Pilih E-Wallet</option>
                                            <option value="DANA">DANA</option>
                                            <option value="GoPay">GoPay</option>
                                            <option value="OVO">OVO</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-arrow-right"></i> Lanjutkan Pembayaran
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Informasi Pembayaran -->
                <div class="card mt-3">
                    <div class="card-header">
                        <h6><i class="fas fa-info-circle"></i> Informasi Pembayaran</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6>Cash</h6>
                                <p class="small text-muted">Bayar langsung di kantor kami saat pengambilan mobil</p>
                            </div>
                            <div class="col-md-6">
                                <h6>Transfer Bank</h6>
                                <p class="small text-muted">Transfer ke rekening BCA: 1234567890</p>
                            </div>
                            <div class="col-md-6">
                                <h6>E-Wallet</h6>
                                <p class="small text-muted">DANA, OVO, GoPay, atau LinkAja</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Tampilkan dropdown jika E-Wallet dipilih
        document.addEventListener('DOMContentLoaded', function() {
            var ewalletRadio = document.getElementById('e_wallet');
            var pilihanEwallet = document.getElementById('pilihan-ewallet');
            var allRadios = document.querySelectorAll('input[name="metode_pembayaran"]');
            allRadios.forEach(function(radio) {
                radio.addEventListener('change', function() {
                    if (ewalletRadio.checked) {
                        pilihanEwallet.style.display = 'block';
                    } else {
                        pilihanEwallet.style.display = 'none';
                    }
                });
            });
        });
    </script>
</body>
</html> 
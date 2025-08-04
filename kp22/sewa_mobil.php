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

// Ambil ID mobil dari URL
$mobil_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($mobil_id == 0) {
    redirect('mobil.php');
}

// Ambil data mobil
$mobil = get_mobil_data($mobil_id);
if (!$mobil) {
    redirect('mobil.php');
}

// Proses form sewa
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tanggal_sewa = isset($_POST['tanggal_sewa']) ? clean_input($_POST['tanggal_sewa']) : '';
    $tanggal_kembali = isset($_POST['tanggal_kembali']) ? clean_input($_POST['tanggal_kembali']) : '';
    $catatan = isset($_POST['catatan']) ? clean_input($_POST['catatan']) : '';
    
    // Validasi input
    if (empty($tanggal_sewa) || empty($tanggal_kembali)) {
        $error = 'Tanggal sewa dan tanggal kembali harus diisi!';
    } elseif (strtotime($tanggal_sewa) < strtotime(date('Y-m-d'))) {
        $error = 'Tanggal sewa tidak boleh kurang dari hari ini!';
    } elseif (strtotime($tanggal_kembali) <= strtotime($tanggal_sewa)) {
        $error = 'Tanggal kembali harus lebih dari tanggal sewa!';
    } else {
        // Cek ketersediaan mobil
        if (!cek_ketersediaan_mobil($mobil_id, $tanggal_sewa, $tanggal_kembali)) {
            $error = 'Mobil tidak tersedia pada tanggal yang dipilih!';
        } else {
            // Hitung total hari dan harga
            $lama_sewa = hitung_hari($tanggal_sewa, $tanggal_kembali);
            $total_harga = $lama_sewa * $mobil['harga_per_hari'];
            
            // Generate kode sewa
            $kode_sewa = generate_kode_sewa();
            
            // Insert data sewa
            $user_id = $_SESSION['user_id'];
            $query = "INSERT INTO sewa (kode_sewa, user_id, mobil_id, tanggal_sewa, tanggal_kembali, lama_sewa, total_harga, catatan, status) 
                     VALUES ('$kode_sewa', $user_id, $mobil_id, '$tanggal_sewa', '$tanggal_kembali', $lama_sewa, $total_harga, '$catatan', 'pending')";
            
            if (mysqli_query($conn, $query)) {
                $sewa_id = mysqli_insert_id($conn);
                $success = "Pemesanan berhasil! Kode sewa: $kode_sewa";
                
                // Redirect ke halaman pembayaran
                redirect("pembayaran.php?sewa_id=$sewa_id");
            } else {
                $error = 'Terjadi kesalahan! Silakan coba lagi.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sewa Mobil - Rental Mobil</title>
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
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h4><i class="fas fa-calendar-plus"></i> Form Pemesanan</h4>
                    </div>
                    <div class="card-body">
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        
                        <?php if ($success): ?>
                            <div class="alert alert-success"><?php echo $success; ?></div>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="tanggal_sewa" class="form-label">Tanggal Sewa *</label>
                                        <input type="date" class="form-control" id="tanggal_sewa" name="tanggal_sewa" 
                                               min="<?php echo date('Y-m-d'); ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="tanggal_kembali" class="form-label">Tanggal Kembali *</label>
                                        <input type="date" class="form-control" id="tanggal_kembali" name="tanggal_kembali" required>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="catatan" class="form-label">Catatan (Opsional)</label>
                                <textarea class="form-control" id="catatan" name="catatan" rows="3" 
                                          placeholder="Tambahkan catatan khusus jika ada..."></textarea>
                            </div>
                            
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-check"></i> Konfirmasi Pemesanan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-car"></i> Detail Mobil</h5>
                    </div>
                    <div class="card-body">
                        <img src="uploads/<?php echo $mobil['gambar'] ?: 'default-car.jpg'; ?>" 
                             class="img-fluid rounded mb-3" alt="<?php echo $mobil['nama']; ?>">
                        
                        <h6><?php echo $mobil['nama']; ?></h6>
                        <p class="text-muted"><?php echo $mobil['deskripsi']; ?></p>
                        
                        <div class="row mb-2">
                            <div class="col-6">
                                <small class="text-muted">Merk</small><br>
                                <strong><?php echo $mobil['merk']; ?></strong>
                            </div>
                            <div class="col-6">
                                <small class="text-muted">Tahun</small><br>
                                <strong><?php echo $mobil['tahun']; ?></strong>
                            </div>
                        </div>
                        
                        <div class="row mb-2">
                            <div class="col-6">
                                <small class="text-muted">Transmisi</small><br>
                                <strong><?php echo $mobil['transmisi']; ?></strong>
                            </div>
                            <div class="col-6">
                                <small class="text-muted">Kapasitas</small><br>
                                <strong><?php echo $mobil['kapasitas']; ?> Orang</strong>
                            </div>
                        </div>
                        
                        <div class="row mb-2">
                            <div class="col-6">
                                <small class="text-muted">Warna</small><br>
                                <strong><?php echo $mobil['warna']; ?></strong>
                            </div>
                            <div class="col-6">
                                <small class="text-muted">Bahan Bakar</small><br>
                                <strong><?php echo $mobil['bahan_bakar']; ?></strong>
                            </div>
                        </div>
                        
                        <hr>
                        <div class="text-center">
                            <h5 class="text-primary"><?php echo format_rupiah($mobil['harga_per_hari']); ?></h5>
                            <small class="text-muted">per hari</small>
                        </div>
                    </div>
                </div>
                
                <div class="card mt-3">
                    <div class="card-header">
                        <h6><i class="fas fa-info-circle"></i> Informasi</h6>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled mb-0">
                            <li><i class="fas fa-check text-success"></i> Mobil dalam kondisi prima</li>
                            <li><i class="fas fa-check text-success"></i> Asuransi sudah termasuk</li>
                            <li><i class="fas fa-check text-success"></i> Bensin penuh saat pengambilan</li>
                            <li><i class="fas fa-check text-success"></i> Dukungan 24/7</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Set minimum date for tanggal kembali
        document.getElementById('tanggal_sewa').addEventListener('change', function() {
            document.getElementById('tanggal_kembali').min = this.value;
        });
    </script>
</body>
</html> 
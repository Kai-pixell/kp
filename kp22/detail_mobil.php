<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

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

// Cek ketersediaan mobil untuk tanggal tertentu
$available = true;
$message = '';
if (isset($_GET['tanggal_sewa']) && isset($_GET['tanggal_kembali'])) {
    $tanggal_sewa = $_GET['tanggal_sewa'];
    $tanggal_kembali = $_GET['tanggal_kembali'];
    
    if (!empty($tanggal_sewa) && !empty($tanggal_kembali)) {
        $available = cek_ketersediaan_mobil($mobil_id, $tanggal_sewa, $tanggal_kembali);
        if (!$available) {
            $message = 'Mobil tidak tersedia pada tanggal yang dipilih!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $mobil['nama']; ?> - Rental Mobil</title>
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
                    <?php if (is_logged_in()): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="riwayat.php">Riwayat Sewa</a>
                        </li>
                        <?php if (is_admin()): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="admin/dashboard.php">Dashboard Admin</a>
                            </li>
                        <?php endif; ?>
                    <?php endif; ?>
                </ul>
                <ul class="navbar-nav">
                    <?php if (is_logged_in()): ?>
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
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="login.php">Masuk</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="register.php">Daftar</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <div class="container py-5">
        <div class="row">
            <div class="col-lg-8">
                <!-- Gambar Mobil -->
                <!-- <div class="card mb-4">
                    <img src="assets/image/<?php echo $mobil['gambar'] ?: 'default-car.jpg'; ?>" 
                         class="card-img-top" alt="<?php echo $mobil['nama']; ?>"
                         style="height: 400px; object-fit: cover;">
                </div> -->

                <!-- Detail Mobil -->
                <div class="card">
                    <div class="card-header">
                        <h4><?php echo $mobil['nama']; ?></h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-sm">
                                    <tr>
                                        <td><strong>Merk</strong></td>
                                        <td>: <?php echo $mobil['merk']; ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Model</strong></td>
                                        <td>: <?php echo $mobil['model']; ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Tahun</strong></td>
                                        <td>: <?php echo $mobil['tahun']; ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Plat Nomor</strong></td>
                                        <td>: <?php echo $mobil['plat_nomor']; ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Warna</strong></td>
                                        <td>: <?php echo $mobil['warna']; ?></td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-sm">
                                    <tr>
                                        <td><strong>Kapasitas</strong></td>
                                        <td>: <?php echo $mobil['kapasitas']; ?> Orang</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Transmisi</strong></td>
                                        <td>: <?php echo $mobil['transmisi']; ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Bahan Bakar</strong></td>
                                        <td>: <?php echo $mobil['bahan_bakar']; ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Status</strong></td>
                                        <td>: 
                                            <span class="badge bg-<?php echo $mobil['status'] == 'tersedia' ? 'success' : ($mobil['status'] == 'disewa' ? 'warning' : 'danger'); ?>">
                                                <?php echo ucfirst($mobil['status']); ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Harga per Hari</strong></td>
                                        <td>: <strong class="text-primary"><?php echo format_rupiah($mobil['harga_per_hari']); ?></strong></td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        <hr>

                        <h5>Deskripsi</h5>
                        <p><?php echo $mobil['deskripsi']; ?></p>

                        <hr>

                        <h5>Fitur & Spesifikasi</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <ul class="list-unstyled">
                                    <li><i class="fas fa-check text-success"></i> AC</li>
                                    <li><i class="fas fa-check text-success"></i> Audio System</li>
                                    <li><i class="fas fa-check text-success"></i> Power Steering</li>
                                    <li><i class="fas fa-check text-success"></i> Power Window</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <ul class="list-unstyled">
                                    <li><i class="fas fa-check text-success"></i> Safety Belt</li>
                                    <li><i class="fas fa-check text-success"></i> Spare Tire</li>
                                    <li><i class="fas fa-check text-success"></i> First Aid Kit</li>
                                    <li><i class="fas fa-check text-success"></i> Insurance</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <!-- Cek Ketersediaan -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5><i class="fas fa-calendar-check"></i> Cek Ketersediaan</h5>
                    </div>
                    <div class="card-body">
                        <form method="GET">
                            <input type="hidden" name="id" value="<?php echo $mobil_id; ?>">
                            <div class="mb-3">
                                <label for="tanggal_sewa" class="form-label">Tanggal Sewa</label>
                                <input type="date" class="form-control" id="tanggal_sewa" name="tanggal_sewa" 
                                       min="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="tanggal_kembali" class="form-label">Tanggal Kembali</label>
                                <input type="date" class="form-control" id="tanggal_kembali" name="tanggal_kembali" required>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search"></i> Cek Ketersediaan
                                </button>
                            </div>
                        </form>

                        <?php if (isset($_GET['tanggal_sewa']) && isset($_GET['tanggal_kembali'])): ?>
                            <hr>
                            <?php if ($available): ?>
                                <div class="alert alert-success">
                                    <i class="fas fa-check-circle"></i> Mobil tersedia pada tanggal yang dipilih!
                                </div>
                                <?php if (is_logged_in()): ?>
                                    <a href="sewa_mobil.php?id=<?php echo $mobil_id; ?>&tanggal_sewa=<?php echo $_GET['tanggal_sewa']; ?>&tanggal_kembali=<?php echo $_GET['tanggal_kembali']; ?>" 
                                       class="btn btn-success w-100">
                                        <i class="fas fa-calendar-plus"></i> Sewa Sekarang
                                    </a>
                                <?php else: ?>
                                    <a href="login.php" class="btn btn-warning w-100">
                                        <i class="fas fa-sign-in-alt"></i> Login untuk Menyewa
                                    </a>
                                <?php endif; ?>
                            <?php else: ?>
                                <div class="alert alert-danger">
                                    <i class="fas fa-times-circle"></i> <?php echo $message; ?>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Harga -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5><i class="fas fa-tag"></i> Harga</h5>
                    </div>
                    <div class="card-body text-center">
                        <h3 class="text-primary mb-0"><?php echo format_rupiah($mobil['harga_per_hari']); ?></h3>
                        <p class="text-muted">per hari</p>
                        <hr>
                        <small class="text-muted">
                            <i class="fas fa-info-circle"></i> Harga sudah termasuk asuransi dan bensin penuh
                        </small>
                    </div>
                </div>

                <!-- Informasi Tambahan -->
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-info-circle"></i> Informasi</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled mb-0">
                            <li><i class="fas fa-check text-success"></i> Mobil dalam kondisi prima</li>
                            <li><i class="fas fa-check text-success"></i> Asuransi sudah termasuk</li>
                            <li><i class="fas fa-check text-success"></i> Bensin penuh saat pengambilan</li>
                            <li><i class="fas fa-check text-success"></i> Dukungan 24/7</li>
                            <li><i class="fas fa-check text-success"></i> Gratis antar jemput (area tertentu)</li>
                        </ul>
                    </div>
                </div>

                <!-- Mobil Serupa -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h5><i class="fas fa-car"></i> Mobil Serupa</h5>
                    </div>
                    <div class="card-body">
                        <?php
                        $similar_query = "SELECT * FROM mobil WHERE merk = '{$mobil['merk']}' AND id != $mobil_id AND status = 'tersedia' LIMIT 3";
                        $similar_result = mysqli_query($conn, $similar_query);
                        
                        if (mysqli_num_rows($similar_result) > 0):
                            while ($similar = mysqli_fetch_assoc($similar_result)):
                        ?>
                            <div class="d-flex mb-3">
                                <!-- <img src="assets/image/<?php echo $similar['gambar'] ?: 'default-car.jpg'; ?>" 
                                     alt="<?php echo $similar['nama']; ?>" 
                                     style="width: 60px; height: 60px; object-fit: cover; border-radius: 5px;"> -->
                                <div class="ms-3">
                                    <h6 class="mb-1"><?php echo $similar['nama']; ?></h6>
                                    <p class="text-muted mb-1"><?php echo format_rupiah($similar['harga_per_hari']); ?>/hari</p>
                                    <a href="detail_mobil.php?id=<?php echo $similar['id']; ?>" class="btn btn-sm btn-outline-primary">
                                        Lihat Detail
                                    </a>
                                </div>
                            </div>
                        <?php 
                            endwhile;
                        else:
                        ?>
                            <p class="text-muted">Tidak ada mobil serupa yang tersedia</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5>Rental Mobil</h5>
                    <p>Layanan sewa mobil terpercaya dengan harga terjangkau</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <h5>Kontak</h5>
                    <p>
                        <i class="fas fa-phone"></i> +62 856 8001 493<br>
                        <i class="fas fa-envelope"></i> rentalcemil@gmail.com
                    </p>
                </div>
            </div>
            <hr>
            <div class="text-center">
                <p>&copy; 2024 Rental Mobil. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Set minimum date for tanggal kembali
        document.getElementById('tanggal_sewa').addEventListener('change', function() {
            document.getElementById('tanggal_kembali').min = this.value;
        });
    </script>
</body>
</html> 
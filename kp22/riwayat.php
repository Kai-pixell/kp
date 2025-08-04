<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Cek login
if (!is_logged_in()) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];

// Cek apakah kolom alasan_penolakan ada
$check_column = mysqli_query($conn, "SHOW COLUMNS FROM pembayaran LIKE 'alasan_penolakan'");
$has_alasan_penolakan = mysqli_num_rows($check_column) > 0;

// Ambil riwayat sewa user
if ($has_alasan_penolakan) {
    $query = "SELECT s.*, m.nama as nama_mobil, m.plat_nomor, m.gambar,
              p.id as pembayaran_id, p.kode_pembayaran, p.status as status_pembayaran, p.metode_pembayaran, p.alasan_penolakan
              FROM sewa s 
              JOIN mobil m ON s.mobil_id = m.id 
              LEFT JOIN pembayaran p ON s.id = p.sewa_id 
              WHERE s.user_id = $user_id 
              ORDER BY s.created_at DESC";
} else {
    $query = "SELECT s.*, m.nama as nama_mobil, m.plat_nomor, m.gambar,
              p.id as pembayaran_id, p.kode_pembayaran, p.status as status_pembayaran, p.metode_pembayaran
              FROM sewa s 
              JOIN mobil m ON s.mobil_id = m.id 
              LEFT JOIN pembayaran p ON s.id = p.sewa_id 
              WHERE s.user_id = $user_id 
              ORDER BY s.created_at DESC";
}
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Sewa - Rental Mobil</title>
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
                        <a class="nav-link active" href="riwayat.php">Riwayat Sewa</a>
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
            <div class="col-12">
                <h2 class="mb-4"><i class="fas fa-history"></i> Riwayat Sewa</h2>
            </div>
        </div>

        <?php if (mysqli_num_rows($result) > 0): ?>
            <div class="row">
                <?php while ($sewa = mysqli_fetch_assoc($result)): ?>
                <div class="col-lg-6 mb-4">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h6 class="mb-0"><?php echo $sewa['kode_sewa']; ?></h6>
                            <?php
                            $status_class = '';
                            switch ($sewa['status']) {
                                case 'pending':
                                    $status_class = 'bg-warning';
                                    break;
                                case 'confirmed':
                                    $status_class = 'bg-info';
                                    break;
                                case 'ongoing':
                                    $status_class = 'bg-primary';
                                    break;
                                case 'completed':
                                    $status_class = 'bg-success';
                                    break;
                                case 'cancelled':
                                    $status_class = 'bg-danger';
                                    break;
                            }
                            ?>
                            <span class="badge <?php echo $status_class; ?>">
                                <?php echo ucfirst($sewa['status']); ?>
                            </span>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <img src="assets/image/<?php echo $sewa['gambar'] ?: 'default-car.jpg'; ?>" 
                                         class="img-fluid rounded" alt="<?php echo $sewa['nama_mobil']; ?>">
                                </div>
                                <div class="col-md-8">
                                    <h6><?php echo $sewa['nama_mobil']; ?></h6>
                                    <p class="text-muted small mb-2"><?php echo $sewa['plat_nomor']; ?></p>
                                    
                                    <div class="row mb-2">
                                        <div class="col-6">
                                            <small class="text-muted">Tanggal Sewa</small><br>
                                            <strong><?php echo format_tanggal($sewa['tanggal_sewa']); ?></strong>
                                        </div>
                                        <div class="col-6">
                                            <small class="text-muted">Tanggal Kembali</small><br>
                                            <strong><?php echo format_tanggal($sewa['tanggal_kembali']); ?></strong>
                                        </div>
                                    </div>
                                    
                                    <div class="row mb-2">
                                        <div class="col-6">
                                            <small class="text-muted">Lama Sewa</small><br>
                                            <strong><?php echo $sewa['lama_sewa']; ?> hari</strong>
                                        </div>
                                        <div class="col-6">
                                            <small class="text-muted">Total Harga</small><br>
                                            <strong class="text-primary"><?php echo format_rupiah($sewa['total_harga']); ?></strong>
                                        </div>
                                    </div>
                                    
                                    <?php if ($sewa['kode_pembayaran']): ?>
                                    <div class="mb-2">
                                        <small class="text-muted">Pembayaran</small><br>
                                        <strong><?php echo $sewa['kode_pembayaran']; ?></strong>
                                        <span class="badge bg-<?php echo $sewa['status_pembayaran'] == 'success' ? 'success' : ($sewa['status_pembayaran'] == 'failed' ? 'danger' : 'warning'); ?> ms-2">
                                            <?php echo ucfirst($sewa['status_pembayaran']); ?>
                                        </span>
                                    </div>
                                    
                                    <!-- Alasan Penolakan -->
                                    <?php if ($sewa['status_pembayaran'] == 'failed' && $has_alasan_penolakan && isset($sewa['alasan_penolakan']) && !empty($sewa['alasan_penolakan'])): ?>
                                    <div class="mb-3">
                                        <div class="alert alert-danger border-danger">
                                            <div class="d-flex align-items-start">
                                                <i class="fas fa-exclamation-triangle me-3 mt-1 text-danger" style="font-size: 1.2rem;"></i>
                                                <div class="flex-grow-1">
                                                    <h6 class="alert-heading text-danger mb-2">
                                                        <i class="fas fa-times-circle me-1"></i>
                                                        Pembayaran Ditolak
                                                    </h6>
                                                    <div class="bg-white p-2 rounded border">
                                                        <small class="text-muted d-block mb-1">Alasan Penolakan:</small>
                                                        <p class="mb-0 text-dark"><?php echo nl2br(htmlspecialchars($sewa['alasan_penolakan'])); ?></p>
                                                    </div>
                                                    <small class="text-muted mt-2 d-block">
                                                        <i class="fas fa-clock me-1"></i>
                                                        Ditolak pada: <?php echo isset($sewa['tanggal_pembayaran']) ? date('d/m/Y H:i', strtotime($sewa['tanggal_pembayaran'])) : '-'; ?>
                                                    </small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endif; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <div class="mt-3">
                                <?php if ($sewa['status'] == 'pending' && !$sewa['kode_pembayaran']): ?>
                                    <a href="pembayaran.php?sewa_id=<?php echo $sewa['id']; ?>" class="btn btn-primary btn-sm">
                                        <i class="fas fa-credit-card"></i> Bayar Sekarang
                                    </a>
                                <?php elseif ($sewa['status'] == 'pending' && $sewa['kode_pembayaran'] && $sewa['status_pembayaran'] == 'pending'): ?>
                                    <?php echo '<!-- pembayaran_id: ' . $sewa['pembayaran_id'] . ' -->'; ?>
                                <?php elseif ($sewa['status_pembayaran'] == 'success'): ?>
                                    <!-- Tombol Cetak Struk dihapus sesuai permintaan -->
                                <?php endif; ?>
                                
                                <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal" 
                                        data-bs-target="#detailModal<?php echo $sewa['id']; ?>">
                                    <i class="fas fa-eye"></i> Detail
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Modal Detail -->
                <div class="modal fade" id="detailModal<?php echo $sewa['id']; ?>" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Detail Sewa - <?php echo $sewa['kode_sewa']; ?></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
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
                                        <td>Plat Nomor</td>
                                        <td>: <?php echo $sewa['plat_nomor']; ?></td>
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
                                    <tr>
                                        <td>Total Harga</td>
                                        <td>: <?php echo format_rupiah($sewa['total_harga']); ?></td>
                                    </tr>
                                    <tr>
                                        <td>Status</td>
                                        <td>: <?php echo ucfirst($sewa['status']); ?></td>
                                    </tr>
                                    <?php if ($sewa['catatan']): ?>
                                    <tr>
                                        <td>Catatan</td>
                                        <td>: <?php echo $sewa['catatan']; ?></td>
                                    </tr>
                                    <?php endif; ?>
                                    <?php if ($sewa['kode_pembayaran']): ?>
                                    <tr>
                                        <td>Kode Pembayaran</td>
                                        <td>: <?php echo $sewa['kode_pembayaran']; ?></td>
                                    </tr>
                                    <tr>
                                        <td>Metode Pembayaran</td>
                                        <td>: <?php echo ucfirst(str_replace('_', ' ', $sewa['metode_pembayaran'])); ?></td>
                                    </tr>
                                    <tr>
                                        <td>Status Pembayaran</td>
                                        <td>: <?php echo ucfirst($sewa['status_pembayaran']); ?></td>
                                    </tr>
                                    <?php if ($sewa['status_pembayaran'] == 'failed' && $has_alasan_penolakan && isset($sewa['alasan_penolakan']) && !empty($sewa['alasan_penolakan'])): ?>
                                    <tr>
                                        <td>Alasan Penolakan</td>
                                        <td>: <span class="text-danger"><?php echo nl2br(htmlspecialchars($sewa['alasan_penolakan'])); ?></span></td>
                                    </tr>
                                    <?php endif; ?>
                                    <?php endif; ?>
                                </table>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="fas fa-history fa-3x text-muted mb-3"></i>
                <h4>Belum ada riwayat sewa</h4>
                <p class="text-muted">Mulai sewa mobil pertama Anda sekarang!</p>
                <a href="mobil.php" class="btn btn-primary">
                    <i class="fas fa-car"></i> Sewa Mobil
                </a>
            </div>
        <?php endif; ?>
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
                <p>&copy; 2025 Rental Mobil. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 
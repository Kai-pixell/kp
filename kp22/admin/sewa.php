<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

// Cek login dan role admin
if (!is_logged_in() || !is_admin()) {
    redirect('../login.php');
}

$success = '';
$error = '';

// Cek apakah kolom alasan_penolakan ada
$check_column = mysqli_query($conn, "SHOW COLUMNS FROM pembayaran LIKE 'alasan_penolakan'");
$has_alasan_penolakan = mysqli_num_rows($check_column) > 0;

// Filter status
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';
$where_clause = "1=1";
if ($status_filter) {
    $where_clause .= " AND s.status = '$status_filter'";
}

// Proses update status sewa
if (isset($_POST['update_status'])) {
    $sewa_id = (int)$_POST['sewa_id'];
            $new_status = isset($_POST['new_status']) ? clean_input($_POST['new_status']) : '';
        $alasan_penolakan = isset($_POST['alasan_penolakan']) ? clean_input($_POST['alasan_penolakan']) : '';
    
    error_log('DEBUG: new_status=' . $new_status);
    
    $query = "UPDATE sewa SET status = '$new_status' WHERE id = $sewa_id";
    if (mysqli_query($conn, $query)) {
        // Update status mobil jika perlu
        if ($new_status == 'diterima') {
            $mobil_query = "UPDATE mobil m JOIN sewa s ON m.id = s.mobil_id SET m.status = 'disewa' WHERE s.id = $sewa_id";
            mysqli_query($conn, $mobil_query);
        } elseif ($new_status == 'ditolak') {
            $mobil_query = "UPDATE mobil m JOIN sewa s ON m.id = s.mobil_id SET m.status = 'tersedia' WHERE s.id = $sewa_id";
            mysqli_query($conn, $mobil_query);
            
            // Update status pembayaran menjadi failed jika ada
            if ($has_alasan_penolakan && !empty($alasan_penolakan)) {
                $update_pembayaran = "UPDATE pembayaran SET status = 'failed', alasan_penolakan = '$alasan_penolakan' WHERE sewa_id = $sewa_id";
            } else {
                $update_pembayaran = "UPDATE pembayaran SET status = 'failed' WHERE sewa_id = $sewa_id";
            }
            mysqli_query($conn, $update_pembayaran);
        }
        
        $success = 'Status sewa berhasil diupdate!';
    } else {
        $error = 'Error mengupdate status sewa!';
    }
}

// Ambil data sewa

if ($has_alasan_penolakan) {
    $query = "SELECT s.*, u.nama as nama_user, u.email, u.no_hp, m.nama as nama_mobil, m.plat_nomor,
              p.kode_pembayaran, p.status as status_pembayaran, p.metode_pembayaran, p.alasan_penolakan
              FROM sewa s 
              JOIN users u ON s.user_id = u.id 
              JOIN mobil m ON s.mobil_id = m.id 
              LEFT JOIN pembayaran p ON s.id = p.sewa_id 
              WHERE $where_clause 
              ORDER BY s.created_at DESC";
} else {
    $query = "SELECT s.*, u.nama as nama_user, u.email, u.no_hp, m.nama as nama_mobil, m.plat_nomor,
              p.kode_pembayaran, p.status as status_pembayaran, p.metode_pembayaran
              FROM sewa s 
              JOIN users u ON s.user_id = u.id 
              JOIN mobil m ON s.mobil_id = m.id 
              LEFT JOIN pembayaran p ON s.id = p.sewa_id 
              WHERE $where_clause 
              ORDER BY s.created_at DESC";
}
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Sewa - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .sidebar {
            min-height: 100vh;
            background: #343a40;
        }
        .sidebar .nav-link {
            color: #adb5bd;
        }
        .sidebar .nav-link:hover {
            color: #fff;
        }
        .sidebar .nav-link.active {
            color: #fff;
            background: #495057;
        }
        
        /* Card styling */
        .card {
            border: 1px solid #e9ecef;
            border-radius: 0.75rem;
            transition: all 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
        }
        
        .card-header {
            background-color: #fff;
            border-bottom: 1px solid #e9ecef;
            padding: 1rem 1.25rem;
            border-radius: 0.75rem 0.75rem 0 0;
        }
        
        .card-body {
            padding: 1.25rem;
        }
        
        .card-footer {
            background-color: #fff;
            border-top: 1px solid #e9ecef;
            padding: 1rem 1.25rem;
            border-radius: 0 0 0.75rem 0.75rem;
        }
        
        .badge {
            font-size: 0.75rem;
            padding: 0.35em 0.65em;
        }
        
        .btn-sm {
            font-size: 0.8rem;
            padding: 0.375rem 0.75rem;
            border-radius: 0.375rem;
        }
        
        .bg-gradient-primary {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
        }
        
        .btn-group .btn {
            border-radius: 0.375rem;
        }
        
        .btn-group .btn:first-child {
            border-top-right-radius: 0;
            border-bottom-right-radius: 0;
        }
        
        .btn-group .btn:last-child {
            border-top-left-radius: 0;
            border-bottom-left-radius: 0;
        }
        
        .btn-group .btn:not(:first-child):not(:last-child) {
            border-radius: 0;
        }
        
        /* Section headers */
        .card-body h6 {
            color: #495057;
            font-size: 0.9rem;
            margin-bottom: 0.75rem;
        }
        
        .card-body .ps-3 {
            padding-left: 1rem !important;
        }
        
        /* Responsive design */
        @media (max-width: 768px) {
            .card-body {
                padding: 1rem;
            }
            
            .btn-sm {
                font-size: 0.7rem;
                padding: 0.25rem 0.5rem;
            }
            
            .badge {
                font-size: 0.7rem;
            }
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse">
                <div class="position-sticky pt-3">
                    <div class="text-center mb-4">
                        <h5 class="text-white">ADMIN PANEL</h5>
                    </div>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link" href="dashboard.php">
                                <i class="fas fa-tachometer-alt"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="mobil.php">
                                <i class="fas fa-car"></i> Kelola Mobil
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="users.php">
                                <i class="fas fa-users"></i> Kelola Users
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="sewa.php">
                                <i class="fas fa-calendar-check"></i> Kelola Sewa
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="pembayaran.php">
                                <i class="fas fa-credit-card"></i> Kelola Pembayaran
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="laporan.php">
                                <i class="fas fa-chart-bar"></i> Laporan
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../logout.php">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4">
                    <div>
                        <h1 class="h2 mb-1">
                            <i class="fas fa-calendar-check text-primary me-2"></i>
                            Kelola Sewa
                        </h1>
                        <p class="text-muted mb-0">Manajemen data sewa mobil dan status pembayaran</p>
                    </div>
                    <div class="text-end">
                        <div class="badge bg-light text-dark fs-6">
                            <i class="fas fa-clock me-1"></i>
                            <?php echo date('d/m/Y H:i'); ?>
                        </div>
                    </div>
                </div>

                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>

                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>

                <!-- Filter dan Statistik -->
                <div class="row mb-4">
                    <div class="col-md-8">
                        <div class="card shadow-sm">
                            <div class="card-body py-3">
                                <div class="d-flex align-items-center">
                                    <span class="me-3 fw-bold text-muted">Filter Status:</span>
                                    <div class="btn-group" role="group">
                                        <a href="sewa.php" class="btn btn-outline-primary <?php echo !$status_filter ? 'active' : ''; ?>">
                                            <i class="fas fa-list me-1"></i>Semua
                                        </a>
                                        <a href="sewa.php?status=verifikasi" class="btn btn-outline-info <?php echo $status_filter == 'verifikasi' ? 'active' : ''; ?>">
                                            <i class="fas fa-clock me-1"></i>Verifikasi
                                        </a>
                                        <a href="sewa.php?status=ditolak" class="btn btn-outline-danger <?php echo $status_filter == 'ditolak' ? 'active' : ''; ?>">
                                            <i class="fas fa-times-circle me-1"></i>Ditolak
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card shadow-sm bg-gradient-primary text-white">
                            <div class="card-body py-3 text-center">
                                <i class="fas fa-calendar-check me-2"></i>
                                <strong>Total: <?php echo mysqli_num_rows($result); ?> sewa</strong>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Daftar Sewa -->
                <div class="row">
                    <?php while ($sewa = mysqli_fetch_assoc($result)): ?>
                    <div class="col-lg-6 col-xl-4 mb-4">
                        <div class="card shadow-sm h-100">
                            <div class="card-header bg-white border-bottom">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <span class="badge bg-secondary me-2">#<?php echo $sewa['id']; ?></span>
                                        <span class="fw-bold text-primary"><?php echo $sewa['kode_sewa']; ?></span>
                                    </div>
                                    <?php
                                    $status_colors = [
                                        'pending' => 'warning',
                                        'confirmed' => 'info',
                                        'ongoing' => 'primary',
                                        'completed' => 'success',
                                        'cancelled' => 'danger'
                                    ];
                                    $color = $status_colors[$sewa['status']] ?? 'secondary';
                                    ?>
                                    <span class="badge bg-<?php echo $color; ?>">
                                        <?php echo ucfirst($sewa['status']); ?>
                                    </span>
                                </div>
                            </div>
                            <div class="card-body">
                                <!-- User Info -->
                                <div class="mb-3">
                                    <h6 class="fw-bold mb-2">
                                        <i class="fas fa-user me-2"></i>Informasi User
                                    </h6>
                                    <div class="ps-3">
                                        <div class="fw-bold"><?php echo $sewa['nama_user']; ?></div>
                                        <div class="text-muted small">
                                            <i class="fas fa-envelope me-1"></i><?php echo $sewa['email']; ?>
                                        </div>
                                        <div class="text-muted small">
                                            <i class="fas fa-phone me-1"></i><?php echo $sewa['no_hp']; ?>
                                        </div>
                                    </div>
                                </div>

                                <!-- Mobil Info -->
                                <div class="mb-3">
                                    <h6 class="fw-bold mb-2">
                                        <i class="fas fa-car me-2"></i>Informasi Mobil
                                    </h6>
                                    <div class="ps-3">
                                        <div class="fw-bold"><?php echo $sewa['nama_mobil']; ?></div>
                                        <div class="text-muted small">
                                            <i class="fas fa-car me-1"></i><?php echo $sewa['plat_nomor']; ?>
                                        </div>
                                    </div>
                                </div>

                                <!-- Periode Sewa -->
                                <div class="mb-3">
                                    <h6 class="fw-bold mb-2">
                                        <i class="fas fa-calendar me-2"></i>Periode Sewa
                                    </h6>
                                    <div class="ps-3">
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="small text-muted">Mulai</div>
                                                <div class="fw-bold"><?php echo format_tanggal($sewa['tanggal_sewa']); ?></div>
                                            </div>
                                            <div class="col-6">
                                                <div class="small text-muted">Selesai</div>
                                                <div class="fw-bold"><?php echo format_tanggal($sewa['tanggal_kembali']); ?></div>
                                            </div>
                                        </div>
                                        <div class="mt-2">
                                            <span class="badge bg-info"><?php echo $sewa['lama_sewa']; ?> hari</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Total Harga -->
                                <div class="mb-3">
                                    <h6 class="fw-bold mb-2">
                                        <i class="fas fa-money-bill me-2"></i>Total Harga
                                    </h6>
                                    <div class="ps-3">
                                        <div class="fw-bold text-success fs-5"><?php echo format_rupiah($sewa['total_harga']); ?></div>
                                    </div>
                                </div>

                                <!-- Status Pembayaran -->
                                <div class="mb-3">
                                    <h6 class="fw-bold mb-2">
                                        <i class="fas fa-credit-card me-2"></i>Status Pembayaran
                                    </h6>
                                    <div class="ps-3">
                                        <?php if ($sewa['kode_pembayaran']): ?>
                                            <div class="small text-muted mb-1">
                                                <i class="fas fa-credit-card me-1"></i><?php echo $sewa['kode_pembayaran']; ?>
                                            </div>
                                            <?php
                                            $payment_colors = [
                                                'pending' => 'warning',
                                                'success' => 'success',
                                                'failed' => 'danger'
                                            ];
                                            $payment_color = $payment_colors[$sewa['status_pembayaran']] ?? 'secondary';
                                            ?>
                                            <span class="badge bg-<?php echo $payment_color; ?>">
                                                <?php echo ucfirst($sewa['status_pembayaran']); ?>
                                            </span>
                                            <?php if ($sewa['status_pembayaran'] == 'failed' && $has_alasan_penolakan && isset($sewa['alasan_penolakan']) && !empty($sewa['alasan_penolakan'])): ?>
                                            <div class="small text-danger mt-1">
                                                <i class="fas fa-exclamation-circle me-1"></i>
                                                <?php echo htmlspecialchars(substr($sewa['alasan_penolakan'], 0, 30)); ?>
                                                <?php if (strlen($sewa['alasan_penolakan']) > 30): ?>...<?php endif; ?>
                                            </div>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Belum Bayar</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer bg-white border-top">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="btn-group" role="group">
                                        <button type="button" class="btn btn-sm btn-outline-info" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#detailModal<?php echo $sewa['id']; ?>"
                                                title="Detail">
                                            <i class="fas fa-eye me-1"></i>Detail
                                        </button>
                                        <?php if ($sewa['status'] == 'pending'): ?>
                                        <button type="button" class="btn btn-sm btn-outline-warning" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#statusModal<?php echo $sewa['id']; ?>"
                                                title="Update Status">
                                            <i class="fas fa-edit me-1"></i>Update
                                        </button>
                                        <?php endif; ?>
                                    </div>
                                    <?php if ($sewa['kode_pembayaran'] && ($sewa['status'] == 'verifikasi' || $sewa['status'] == 'diterima' || $sewa['status_pembayaran'] == 'success')): ?>
                                    <a href="../struk.php?pembayaran_id=<?php echo $sewa['id']; ?>" 
                                       class="btn btn-sm btn-outline-primary" title="Cetak Struk" target="_blank">
                                        <i class="fas fa-print me-1"></i>Struk
                                    </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                            <!-- Modal Detail -->
                            <div class="modal fade" id="detailModal<?php echo $sewa['id']; ?>" tabindex="-1">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Detail Sewa - <?php echo $sewa['kode_sewa']; ?></h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <h6>Informasi User</h6>
                                                    <table class="table table-sm">
                                                        <tr><td>Nama</td><td>: <?php echo $sewa['nama_user']; ?></td></tr>
                                                        <tr><td>Email</td><td>: <?php echo $sewa['email']; ?></td></tr>
                                                        <tr><td>No. HP</td><td>: <?php echo $sewa['no_hp']; ?></td></tr>
                                                    </table>
                                                </div>
                                                <div class="col-md-6">
                                                    <h6>Informasi Mobil</h6>
                                                    <table class="table table-sm">
                                                        <tr><td>Nama</td><td>: <?php echo $sewa['nama_mobil']; ?></td></tr>
                                                        <tr><td>Plat Nomor</td><td>: <?php echo $sewa['plat_nomor']; ?></td></tr>
                                                    </table>
                                                </div>
                                            </div>
                                            <hr>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <h6>Informasi Sewa</h6>
                                                    <table class="table table-sm">
                                                        <tr><td>Tanggal Sewa</td><td>: <?php echo format_tanggal($sewa['tanggal_sewa']); ?></td></tr>
                                                        <tr><td>Tanggal Kembali</td><td>: <?php echo format_tanggal($sewa['tanggal_kembali']); ?></td></tr>
                                                        <tr><td>Lama Sewa</td><td>: <?php echo $sewa['lama_sewa']; ?> hari</td></tr>
                                                        <tr><td>Total Harga</td><td>: <?php echo format_rupiah($sewa['total_harga']); ?></td></tr>
                                                        <tr><td>Status</td><td>: <?php echo ucfirst($sewa['status']); ?></td></tr>
                                                    </table>
                                                </div>
                                                <div class="col-md-6">
                                                    <h6>Informasi Pembayaran</h6>
                                                    <?php if ($sewa['kode_pembayaran']): ?>
                                                        <table class="table table-sm">
                                                            <tr><td>Kode Pembayaran</td><td>: <?php echo $sewa['kode_pembayaran']; ?></td></tr>
                                                            <tr><td>Metode</td><td>: <?php echo ucfirst(str_replace('_', ' ', $sewa['metode_pembayaran'])); ?></td></tr>
                                                            <tr><td>Status</td><td>: <?php echo ucfirst($sewa['status_pembayaran']); ?></td></tr>
                                                        </table>
                                                    <?php else: ?>
                                                        <p class="text-muted">Belum ada pembayaran</p>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                            <?php if ($sewa['catatan']): ?>
                                                <hr>
                                                <h6>Catatan</h6>
                                                <p><?php echo $sewa['catatan']; ?></p>
                                            <?php endif; ?>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Modal Update Status -->
                            <div class="modal fade" id="statusModal<?php echo $sewa['id']; ?>" tabindex="-1">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Update Status Sewa</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form method="POST">
                                            <div class="modal-body">
                                                <input type="hidden" name="sewa_id" value="<?php echo $sewa['id']; ?>">
                                                
                                                <!-- Informasi Sewa -->
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <h6 class="fw-bold text-primary">Informasi Sewa</h6>
                                                        <table class="table table-sm">
                                                            <tr><td>Kode Sewa</td><td>: <?php echo $sewa['kode_sewa']; ?></td></tr>
                                                            <tr><td>User</td><td>: <?php echo $sewa['nama_user']; ?></td></tr>
                                                            <tr><td>Mobil</td><td>: <?php echo $sewa['nama_mobil']; ?></td></tr>
                                                            <tr><td>Total Harga</td><td>: <?php echo format_rupiah($sewa['total_harga']); ?></td></tr>
                                                        </table>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <h6 class="fw-bold text-primary">Status Saat Ini</h6>
                                                        <div class="d-flex align-items-center">
                                                            <span class="badge bg-<?php echo $color; ?> fs-6 me-2">
                                                                <?php echo ucfirst($sewa['status']); ?>
                                                            </span>
                                                            <small class="text-muted">Status saat ini</small>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <hr>
                                                
                                                <!-- Form Update Status -->
                                                <div class="mb-3">
                                                    <label for="new_status" class="form-label fw-bold">Status Baru</label>
                                                    <select class="form-select" name="new_status" id="new_status_<?php echo $sewa['id']; ?>" required>
                                                        <option value="">Pilih Status</option>
                                                        <option value="pending" <?php echo $sewa['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                                        <option value="verifikasi" <?php echo $sewa['status'] == 'verifikasi' ? 'selected' : ''; ?>>Verifikasi</option>
                                                        <option value="diterima" <?php echo $sewa['status'] == 'diterima' ? 'selected' : ''; ?>>Diterima</option>
                                                        <option value="ditolak" <?php echo $sewa['status'] == 'ditolak' ? 'selected' : ''; ?>>Ditolak</option>
                                                    </select>
                                                </div>
                                                
                                                <!-- Alasan Penolakan (hanya muncul jika status = ditolak) -->
                                                <div class="mb-3" id="alasan_penolakan_div_<?php echo $sewa['id']; ?>" style="display: none;">
                                                    <label for="alasan_penolakan" class="form-label fw-bold text-danger">
                                                        <i class="fas fa-exclamation-triangle me-1"></i>Alasan Penolakan
                                                    </label>
                                                    <textarea class="form-control" name="alasan_penolakan" id="alasan_penolakan_<?php echo $sewa['id']; ?>" 
                                                              rows="3" placeholder="Masukkan alasan penolakan..." 
                                                              style="border-color: #dc3545;"></textarea>
                                                    <div class="form-text text-danger">
                                                        <i class="fas fa-info-circle me-1"></i>Alasan penolakan akan ditampilkan kepada user
                                                    </div>
                                                </div>
                                                
                                                <!-- Preview Status Baru -->
                                                <div class="mb-3" id="status_preview_<?php echo $sewa['id']; ?>" style="display: none;">
                                                    <h6 class="fw-bold text-primary">Preview Status Baru</h6>
                                                    <div class="alert alert-info">
                                                        <i class="fas fa-eye me-2"></i>
                                                        <span id="preview_text_<?php echo $sewa['id']; ?>"></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" name="update_status" class="btn btn-primary">
                                                    <i class="fas fa-save me-1"></i>Update Status
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Script untuk modal -->
                            <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                const statusSelect = document.getElementById('new_status_<?php echo $sewa['id']; ?>');
                                const alasanDiv = document.getElementById('alasan_penolakan_div_<?php echo $sewa['id']; ?>');
                                const alasanTextarea = document.getElementById('alasan_penolakan_<?php echo $sewa['id']; ?>');
                                const previewDiv = document.getElementById('status_preview_<?php echo $sewa['id']; ?>');
                                const previewText = document.getElementById('preview_text_<?php echo $sewa['id']; ?>');
                                
                                statusSelect.addEventListener('change', function() {
                                    const selectedStatus = this.value;
                                    
                                    // Sembunyikan semua div terlebih dahulu
                                    alasanDiv.style.display = 'none';
                                    previewDiv.style.display = 'none';
                                    
                                    if (selectedStatus === 'ditolak') {
                                        alasanDiv.style.display = 'block';
                                        previewDiv.style.display = 'block';
                                        previewText.innerHTML = '<span class="badge bg-danger">Ditolak</span> - Sewa akan ditolak dan mobil dikembalikan ke status tersedia';
                                    } else if (selectedStatus === 'diterima') {
                                        previewDiv.style.display = 'block';
                                        previewText.innerHTML = '<span class="badge bg-success">Diterima</span> - Sewa akan diterima dan mobil akan disewa';
                                    } else if (selectedStatus === 'verifikasi') {
                                        previewDiv.style.display = 'block';
                                        previewText.innerHTML = '<span class="badge bg-info">Verifikasi</span> - Sewa sedang dalam proses verifikasi';
                                    } else if (selectedStatus === 'pending') {
                                        previewDiv.style.display = 'block';
                                        previewText.innerHTML = '<span class="badge bg-warning">Pending</span> - Sewa dalam status menunggu';
                                    }
                                });
                                
                                // Validasi form
                                const form = statusSelect.closest('form');
                                form.addEventListener('submit', function(e) {
                                    const selectedStatus = statusSelect.value;
                                    const alasanValue = alasanTextarea.value.trim();
                                    
                                    if (selectedStatus === 'ditolak' && alasanValue === '') {
                                        e.preventDefault();
                                        alert('Alasan penolakan harus diisi ketika status ditolak!');
                                        alasanTextarea.focus();
                                        return false;
                                    }
                                });
                            });
                            </script>
                    <?php endwhile; ?>
                </div>

                <?php if (mysqli_num_rows($result) == 0): ?>
                    <div class="card">
                        <div class="card-body text-center py-5">
                            <i class="fas fa-calendar-check fa-3x text-muted mb-3"></i>
                            <h4>Tidak ada data sewa</h4>
                            <p class="text-muted">Belum ada sewa yang tercatat.</p>
                        </div>
                    </div>
                <?php endif; ?>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 
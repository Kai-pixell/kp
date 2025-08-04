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

// Ambil ID pembayaran dari URL
$pembayaran_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($pembayaran_id == 0) {
    redirect('pembayaran.php');
}

// Ambil data pembayaran
$pembayaran = get_pembayaran_data($pembayaran_id);
if (!$pembayaran) {
    redirect('pembayaran.php');
}

// Proses verifikasi pembayaran
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'];
    
    if ($action == 'approve') {
        // Approve pembayaran
        $query = "UPDATE pembayaran SET status = 'success', tanggal_pembayaran = NOW() WHERE id = $pembayaran_id";
        if (mysqli_query($conn, $query)) {
            // Update status sewa menjadi diterima
            $sewa_id = $pembayaran['sewa_id'];
            mysqli_query($conn, "UPDATE sewa SET status = 'diterima' WHERE id = $sewa_id");
            
            // Update status mobil menjadi disewa
            if (!isset($pembayaran['mobil_id']) || !$pembayaran['mobil_id']) {
                $sewa_id = $pembayaran['sewa_id'];
                $result_mobil = mysqli_query($conn, "SELECT mobil_id FROM sewa WHERE id = $sewa_id");
                $row_mobil = mysqli_fetch_assoc($result_mobil);
                $mobil_id = $row_mobil['mobil_id'];
            } else {
                $mobil_id = $pembayaran['mobil_id'];
            }
            mysqli_query($conn, "UPDATE mobil SET status = 'disewa' WHERE id = $mobil_id");
            
            // Tambahkan struk pembayaran jika belum ada
            $check_struk = mysqli_query($conn, "SELECT * FROM struk WHERE pembayaran_id = $pembayaran_id");
            if (mysqli_num_rows($check_struk) == 0) {
                $nomor_struk = generate_nomor_struk();
                mysqli_query($conn, "INSERT INTO struk (pembayaran_id, nomor_struk) VALUES ($pembayaran_id, '$nomor_struk')");
            }
            
            // Update total pendapatan di dashboard.php dan laporan.php (hardcode)
            $jumlah_bayar = (int)$pembayaran['jumlah_bayar'];
            $dashboard_file = file_get_contents('dashboard.php');
            $laporan_file = file_get_contents('laporan.php');
            // Cari nilai lama
            preg_match('/\$total_pendapatan = (\d+);/', $dashboard_file, $match_dashboard);
            preg_match('/\$total_pendapatan = (\d+);/', $laporan_file, $match_laporan);
            $old_total_dashboard = isset($match_dashboard[1]) ? (int)$match_dashboard[1] : 0;
            $old_total_laporan = isset($match_laporan[1]) ? (int)$match_laporan[1] : 0;
            $new_total = $old_total_dashboard + $jumlah_bayar;
            // Update file dashboard.php
            $dashboard_file = preg_replace('/\$total_pendapatan = \d+;/', '$total_pendapatan = ' . $new_total . ';', $dashboard_file);
            $dashboard_file = preg_replace('/<div class=\\"h5 mb-0 font-weight-bold text-gray-800\\">Rp [\d\.]+<\\/div>/', '<div class="h5 mb-0 font-weight-bold text-gray-800">Rp ' . number_format($new_total, 0, ',', '.') . '</div>', $dashboard_file);
            file_put_contents('dashboard.php', $dashboard_file);
            // Update file laporan.php
            $laporan_file = preg_replace('/\$total_pendapatan = \d+;/', '$total_pendapatan = ' . $new_total . ';', $laporan_file);
            $laporan_file = preg_replace('/<div class=\\"h4 mb-0 text-success\\">Rp [\d\.]+<\\/div>/', '<div class="h4 mb-0 text-success">Rp ' . number_format($new_total, 0, ',', '.') . '</div>', $laporan_file);
            file_put_contents('laporan.php', $laporan_file);
            
            $success = 'Pembayaran berhasil diverifikasi!';
        } else {
            $error = 'Error memverifikasi pembayaran!';
        }
    } elseif ($action == 'reject') {
        // Ambil alasan penolakan
        $alasan_penolakan = isset($_POST['alasan_penolakan']) ? clean_input($_POST['alasan_penolakan']) : '';
        
        if (empty($alasan_penolakan)) {
            $error = 'Alasan penolakan harus diisi!';
        } else {
            // Reject pembayaran dengan alasan
            $query = "UPDATE pembayaran SET status = 'failed', alasan_penolakan = '$alasan_penolakan', tanggal_pembayaran = NOW() WHERE id = $pembayaran_id";
            if (mysqli_query($conn, $query)) {
                // Update status sewa menjadi ditolak
                $sewa_id = $pembayaran['sewa_id'];
                mysqli_query($conn, "UPDATE sewa SET status = 'ditolak' WHERE id = $sewa_id");
                
                $success = 'Pembayaran ditolak dengan alasan yang telah dicatat!';
            } else {
                $error = 'Error menolak pembayaran!';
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
    <title>Verifikasi Pembayaran - Admin</title>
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
        .alert-sm {
            padding: 0.5rem 0.75rem;
            font-size: 0.875rem;
            border-radius: 0.375rem;
        }
        .form-control:focus {
            border-color: #dc3545;
            box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
        }
        .btn-danger:hover {
            background-color: #c82333;
            border-color: #bd2130;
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
                            <a class="nav-link" href="sewa.php">
                                <i class="fas fa-calendar-check"></i> Kelola Sewa
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="pembayaran.php">
                                <i class="fas fa-credit-card"></i> Kelola Pembayaran
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="laporan.php">
                                <i class="fas fa-chart-bar"></i> Laporan
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../index.php">
                                <i class="fas fa-home"></i> Kembali ke Website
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
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Verifikasi Pembayaran</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <a href="pembayaran.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>

                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>

                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>

                <div class="row">
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-header">
                                <h5><i class="fas fa-credit-card"></i> Detail Pembayaran</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <table class="table table-sm">
                                            <tr>
                                                <td><strong>Kode Pembayaran</strong></td>
                                                <td>: <?php echo $pembayaran['kode_pembayaran']; ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Kode Sewa</strong></td>
                                                <td>: <?php echo $pembayaran['kode_sewa']; ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Nama User</strong></td>
                                                <td>: <?php echo $pembayaran['nama_user']; ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Mobil</strong></td>
                                                <td>: <?php echo $pembayaran['nama_mobil']; ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Metode Pembayaran</strong></td>
                                                <td>: <?php echo ucfirst(str_replace('_', ' ', $pembayaran['metode_pembayaran'])); ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Jumlah Bayar</strong></td>
                                                <td>: <?php echo format_rupiah($pembayaran['jumlah_bayar']); ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Status</strong></td>
                                                <td>: 
                                                    <span class="badge bg-<?php echo $pembayaran['status'] == 'success' ? 'success' : ($pembayaran['status'] == 'failed' ? 'danger' : 'warning'); ?>">
                                                        <?php echo ucfirst($pembayaran['status']); ?>
                                                    </span>
                                                </td>
                                            </tr>
                                            <?php if ($pembayaran['status'] == 'failed' && !empty($pembayaran['alasan_penolakan'])): ?>
                                            <tr>
                                                <td><strong>Alasan Penolakan</strong></td>
                                                <td>: 
                                                    <div class="alert alert-danger border-danger">
                                                        <div class="d-flex align-items-start">
                                                            <i class="fas fa-exclamation-triangle me-3 mt-1 text-danger" style="font-size: 1.2rem;"></i>
                                                            <div class="flex-grow-1">
                                                                <h6 class="alert-heading text-danger mb-2">
                                                                    <i class="fas fa-times-circle me-1"></i>
                                                                    Pembayaran Ditolak
                                                                </h6>
                                                                <div class="bg-white p-3 rounded border">
                                                                    <p class="mb-0 text-dark"><?php echo nl2br(htmlspecialchars($pembayaran['alasan_penolakan'])); ?></p>
                                                                </div>
                                                                <small class="text-muted mt-2 d-block">
                                                                    <i class="fas fa-clock me-1"></i>
                                                                    Ditolak pada: <?php echo date('d/m/Y H:i', strtotime($pembayaran['tanggal_pembayaran'])); ?>
                                                                </small>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <?php endif; ?>
                                            <tr>
                                                <td><strong>Tanggal Pembayaran</strong></td>
                                                <td>: <?php echo (isset($pembayaran['tanggal_pembayaran']) && $pembayaran['tanggal_pembayaran']) ? date('d/m/Y H:i', strtotime($pembayaran['tanggal_pembayaran'])) : '-'; ?></td>
                                            </tr>
                                        </table>
                                    </div>
                                    <div class="col-md-6">
                                        <?php if (isset($pembayaran['bukti_pembayaran']) && $pembayaran['bukti_pembayaran']): ?>
                                            <h6>Bukti Pembayaran:</h6>
                                            <img src="../uploads/bukti_pembayaran/<?php echo $pembayaran['bukti_pembayaran']; ?>" 
                                                 class="img-fluid rounded" alt="Bukti Pembayaran"
                                                 style="max-height: 300px;">
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-4">
                        <div class="card">
                            <div class="card-header">
                                <h5><i class="fas fa-cogs"></i> Aksi</h5>
                            </div>
                            <div class="card-body">
                                <?php if ($pembayaran['status'] == 'pending'): ?>
                                    <form method="POST" class="mb-3">
                                        <button type="submit" name="action" value="approve" class="btn btn-success w-100 mb-3"
                                                onclick="return confirm('Yakin ingin menyetujui pembayaran ini?')">
                                            <i class="fas fa-check"></i> Setujui Pembayaran
                                        </button>
                                        
                                        <hr>
                                        <h6 class="text-danger mb-3"><i class="fas fa-exclamation-triangle"></i> Tolak Pembayaran</h6>
                                        
                                        <div class="mb-3">
                                            <label for="alasan_penolakan" class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                                            <textarea class="form-control" id="alasan_penolakan" name="alasan_penolakan" rows="3" 
                                                      placeholder="Masukkan alasan mengapa pembayaran ditolak..." required></textarea>
                                            <div class="form-text">Alasan ini akan ditampilkan kepada pelanggan</div>
                                        </div>
                                        
                                        <button type="submit" name="action" value="reject" class="btn btn-danger w-100"
                                                onclick="return confirm('Yakin ingin menolak pembayaran ini?')">
                                            <i class="fas fa-times"></i> Tolak Pembayaran
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <div class="alert alert-<?php echo $pembayaran['status'] == 'success' ? 'success' : 'danger'; ?>">
                                        <i class="fas fa-<?php echo $pembayaran['status'] == 'success' ? 'check' : 'times'; ?>"></i>
                                        Pembayaran telah <?php echo $pembayaran['status'] == 'success' ? 'disetujui' : 'ditolak'; ?>
                                    </div>
                                <?php endif; ?>
                                
                                <hr>
                                
                                <h6>Informasi:</h6>
                                <ul class="list-unstyled small">
                                    <li><i class="fas fa-info-circle text-info"></i> Setujui jika bukti pembayaran valid</li>
                                    <li><i class="fas fa-info-circle text-info"></i> Tolak jika ada masalah dengan pembayaran</li>
                                    <li><i class="fas fa-info-circle text-info"></i> Status sewa akan otomatis berubah</li>
                                </ul>
                            </div>
                        </div>
                        
                        <div class="card mt-3">
                            <div class="card-header">
                                <h6><i class="fas fa-history"></i> Riwayat Status</h6>
                            </div>
                            <div class="card-body">
                                <div class="timeline">
                                    <div class="timeline-item">
                                        <div class="timeline-marker bg-primary"></div>
                                        <div class="timeline-content">
                                            <h6 class="timeline-title">Pembayaran Dibuat</h6>
                                            <p class="timeline-text">
                                                <?php
                                                if (isset($pembayaran['created_at']) && $pembayaran['created_at']) {
                                                    echo date('d/m/Y H:i', strtotime($pembayaran['created_at']));
                                                } else {
                                                    echo '-';
                                                }
                                                ?>
                                            </p>
                                        </div>
                                    </div>
                                    
                                    <?php if (isset($pembayaran['tanggal_pembayaran']) && $pembayaran['tanggal_pembayaran']): ?>
                                    <div class="timeline-item">
                                        <div class="timeline-marker bg-<?php echo $pembayaran['status'] == 'success' ? 'success' : 'danger'; ?>"></div>
                                        <div class="timeline-content">
                                            <h6 class="timeline-title">Pembayaran <?php echo $pembayaran['status'] == 'success' ? 'Disetujui' : 'Ditolak'; ?></h6>
                                            <p class="timeline-text"><?php echo date('d/m/Y H:i', strtotime($pembayaran['tanggal_pembayaran'])); ?></p>
                                        </div>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        .timeline {
            position: relative;
            padding-left: 30px;
        }
        .timeline-item {
            position: relative;
            margin-bottom: 20px;
        }
        .timeline-marker {
            position: absolute;
            left: -35px;
            top: 0;
            width: 12px;
            height: 12px;
            border-radius: 50%;
        }
        .timeline-content {
            padding-left: 10px;
        }
        .timeline-title {
            margin: 0;
            font-size: 0.875rem;
            font-weight: 600;
        }
        .timeline-text {
            margin: 0;
            font-size: 0.75rem;
            color: #6c757d;
        }
    </style>
</body>
</html> 
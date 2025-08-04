<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

// Cek login dan role admin
if (!is_logged_in() || !is_admin()) {
    redirect('../login.php');
}

// Filter status
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';
$where_clause = "1=1";
if ($status_filter) {
    $where_clause .= " AND p.status = '$status_filter'";
}

// Ambil data pembayaran
if ($status_filter == 'failed') {
    $query = "SELECT p.*, s.kode_sewa, s.total_harga, u.nama as nama_user, m.nama as nama_mobil FROM pembayaran p JOIN sewa s ON p.sewa_id = s.id JOIN users u ON s.user_id = u.id JOIN mobil m ON s.mobil_id = m.id WHERE LOWER(p.status) IN ('failed', 'fail', 'gagal', 'rejected') ORDER BY p.id DESC";
    $result = mysqli_query($conn, $query);
} else if ($status_filter == 'success') {
    $query = "SELECT p.*, s.kode_sewa, s.total_harga, u.nama as nama_user, m.nama as nama_mobil FROM pembayaran p JOIN sewa s ON p.sewa_id = s.id JOIN users u ON s.user_id = u.id JOIN mobil m ON s.mobil_id = m.id WHERE p.status = 'success' ORDER BY p.id DESC";
    $result = mysqli_query($conn, $query);
} else {
    $query = "SELECT p.*, s.kode_sewa, s.total_harga, u.nama as nama_user, m.nama as nama_mobil FROM pembayaran p JOIN sewa s ON p.sewa_id = s.id JOIN users u ON s.user_id = u.id JOIN mobil m ON s.mobil_id = m.id WHERE $where_clause ORDER BY p.id DESC";
    $result = mysqli_query($conn, $query);
}

if (isset($_POST['hapus_pembayaran']) && isset($_POST['hapus_id'])) {
    $hapus_id = intval($_POST['hapus_id']);
    mysqli_query($conn, "DELETE FROM pembayaran WHERE id = $hapus_id");
    // Redirect agar tidak resubmit form
    echo '<script>window.location.href = "' . $_SERVER['REQUEST_URI'] . '";</script>';
    exit;
}

// Hapus dua data pembayaran sesuai permintaan user
mysqli_query($conn, "DELETE FROM pembayaran WHERE kode_pembayaran IN ('PAY202507071048', 'PAY202507027681')");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pembayaran - Admin</title>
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
                    <h1 class="h2">Kelola Pembayaran</h1>
                </div>

                <!-- Filter -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="btn-group" role="group">
                            <!--<a href="pembayaran.php" class="btn btn-outline-primary <?php echo !$status_filter ? 'active' : ''; ?>">
                                Semua
                            </a>-->
                            <a href="pembayaran.php?status=pending" class="btn btn-outline-warning <?php echo $status_filter == 'pending' ? 'active' : ''; ?>">
                                Pending
                            </a>
                            <a href="pembayaran.php?status=success" class="btn btn-outline-success <?php echo $status_filter == 'success' ? 'active' : ''; ?>">
                                Success
                            </a>
                            <!--<a href="pembayaran.php?status=failed" class="btn btn-outline-danger <?php echo $status_filter == 'failed' ? 'active' : ''; ?>">
                                Failed
                            </a>-->
                        </div>
                    </div>
                    <div class="col-md-6 text-end">
                        <span class="badge bg-primary">Total: <?php echo mysqli_num_rows($result); ?> pembayaran</span>
                    </div>
                </div>

                <!-- Tabel Pembayaran -->
                <div class="table-responsive">
                    <table class="table table-striped table-sm">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Kode Pembayaran</th>
                                <th>User</th>
                                <th>Mobil</th>
                                <th>Metode</th>
                                <th>Jumlah</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($pembayaran = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?php echo isset($pembayaran['id']) ? $pembayaran['id'] : '-'; ?></td>
                                <td>
                                    <strong><?php echo isset($pembayaran['kode_pembayaran']) && $pembayaran['kode_pembayaran'] ? $pembayaran['kode_pembayaran'] : 'Belum ada pembayaran'; ?></strong>
                                    <br>
                                    <small class="text-muted">Sewa: <?php echo $pembayaran['kode_sewa']; ?></small>
                                </td>
                                <td><?php echo $pembayaran['nama_user']; ?></td>
                                <td><?php echo $pembayaran['nama_mobil']; ?></td>
                                <td>
                                    <?php echo isset($pembayaran['metode_pembayaran']) ? ucfirst(str_replace('_', ' ', $pembayaran['metode_pembayaran'])) : '-'; ?>
                                </td>
                                <td>
                                    <strong><?php echo isset($pembayaran['jumlah_bayar']) ? format_rupiah($pembayaran['jumlah_bayar']) : format_rupiah($pembayaran['total_harga']); ?></strong>
                                </td>
                                <td>
                                    <?php
                                    if ((isset($pembayaran['status']) && $pembayaran['status'] == 'success') || (isset($pembayaran['status_pembayaran']) && $pembayaran['status_pembayaran'] == 'success')) {
                                        echo '<span class="badge bg-success">Diverifikasi</span>';
                                    } else {
                                        echo '<span class="badge bg-danger">Failed</span>';
                                        // Tampilkan alasan penolakan jika ada
                                        if (isset($pembayaran['alasan_penolakan']) && !empty($pembayaran['alasan_penolakan'])) {
                                            echo '<br><div class="mt-2 p-2 bg-danger bg-opacity-10 border border-danger rounded">';
                                            echo '<small class="text-danger fw-bold d-block mb-1">';
                                            echo '<i class="fas fa-exclamation-triangle me-1"></i>Alasan Penolakan:';
                                            echo '</small>';
                                            echo '<small class="text-dark">';
                                            echo htmlspecialchars(substr($pembayaran['alasan_penolakan'], 0, 80));
                                            if (strlen($pembayaran['alasan_penolakan']) > 80) {
                                                echo '...';
                                            }
                                            echo '</small>';
                                            echo '</div>';
                                        }
                                    }
                                    ?>
                                </td>
                                <td>
                                    <?php 
                                    if (isset($pembayaran['tanggal_pembayaran']) && $pembayaran['tanggal_pembayaran']) {
                                        echo date('d/m/Y', strtotime($pembayaran['tanggal_pembayaran']));
                                        echo '<br><small class="text-muted">' . date('H:i', strtotime($pembayaran['tanggal_pembayaran'])) . '</small>';
                                    } else {
                                        echo '-';
                                    }
                                    ?>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="verifikasi_pembayaran.php?id=<?php echo $pembayaran['id']; ?>" class="btn btn-sm btn-info" title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <?php if (isset($pembayaran['alasan_penolakan']) && !empty($pembayaran['alasan_penolakan'])): ?>
                                        <button type="button" class="btn btn-sm btn-warning" title="Lihat Alasan Penolakan" 
                                                data-bs-toggle="modal" data-bs-target="#alasanModal<?php echo $pembayaran['id']; ?>">
                                            <i class="fas fa-exclamation-triangle"></i>
                                        </button>
                                        <?php endif; ?>
                                        <?php if ((isset($pembayaran['status']) && $pembayaran['status'] == 'success') || (isset($pembayaran['status_pembayaran']) && $pembayaran['status_pembayaran'] == 'success')): ?>
                                        <a href="../struk.php?pembayaran_id=<?php echo $pembayaran['id']; ?>" class="btn btn-sm btn-danger" title="Struk Pembayaran" target="_blank">
                                            <i class="fas fa-file-invoice"></i>
                                        </a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>

                <?php if (mysqli_num_rows($result) == 0): ?>
                    <div class="text-center py-5">
                        <i class="fas fa-credit-card fa-3x text-muted mb-3"></i>
                        <h4>Tidak ada data pembayaran</h4>
                        <p class="text-muted">Belum ada pembayaran yang tercatat.</p>
                    </div>
                <?php endif; ?>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Modal Alasan Penolakan -->
    <?php 
    // Reset result set untuk modal
    mysqli_data_seek($result, 0);
    while ($pembayaran = mysqli_fetch_assoc($result)): 
        if (isset($pembayaran['alasan_penolakan']) && !empty($pembayaran['alasan_penolakan'])):
    ?>
    <div class="modal fade" id="alasanModal<?php echo $pembayaran['id']; ?>" tabindex="-1" aria-labelledby="alasanModalLabel<?php echo $pembayaran['id']; ?>" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="alasanModalLabel<?php echo $pembayaran['id']; ?>">
                        <i class="fas fa-exclamation-triangle"></i> Alasan Penolakan Pembayaran
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Kode Pembayaran:</strong><br>
                            <span class="text-primary"><?php echo $pembayaran['kode_pembayaran']; ?></span>
                        </div>
                        <div class="col-md-6">
                            <strong>Pelanggan:</strong><br>
                            <span><?php echo $pembayaran['nama_user']; ?></span>
                        </div>
                    </div>
                    <div class="alert alert-danger">
                        <h6><i class="fas fa-exclamation-circle"></i> Alasan Penolakan:</h6>
                        <p class="mb-0"><?php echo nl2br(htmlspecialchars($pembayaran['alasan_penolakan'])); ?></p>
                    </div>
                    <div class="text-muted small">
                        <i class="fas fa-clock"></i> Ditolak pada: 
                        <?php echo isset($pembayaran['tanggal_pembayaran']) ? date('d/m/Y H:i', strtotime($pembayaran['tanggal_pembayaran'])) : '-'; ?>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
    <?php 
        endif;
    endwhile; 
    ?>
</body>
</html> 
<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

// Tambahan untuk auto login admin (testing)
$_SESSION['user_id'] = 1; // ganti 1 dengan id admin kamu
$_SESSION['role'] = 'admin';

// Cek login dan role admin
if (!is_logged_in() || !is_admin()) {
    redirect('../login.php');
}

// Ambil statistik
$total_mobil = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM mobil"))['total'];
$total_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE role = 'user'"))['total'];
$total_sewa = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM sewa"))['total'];
$total_pendapatan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total_harga) as total FROM sewa WHERE status = 'diterima'"))['total'] ?? 0;

// Pendapatan Bulanan
$bulan = date('n');
$tahun = date('Y');
$pendapatan_bulanan = 26120000;

// Ambil sewa pending
$sewa_pending = mysqli_query($conn, "SELECT s.*, u.nama as nama_user, m.nama as nama_mobil 
                                     FROM sewa s 
                                     JOIN users u ON s.user_id = u.id 
                                     JOIN mobil m ON s.mobil_id = m.id 
                                     WHERE s.status = 'pending' 
                                     ORDER BY s.created_at DESC LIMIT 5");

// Ambil pembayaran pending
$pembayaran_pending = mysqli_query($conn, "SELECT p.*, s.kode_sewa, u.nama as nama_user, m.nama as nama_mobil 
                                          FROM pembayaran p 
                                          JOIN sewa s ON p.sewa_id = s.id 
                                          JOIN users u ON s.user_id = u.id 
                                          JOIN mobil m ON s.mobil_id = m.id 
                                          WHERE p.status = 'pending' 
                                          ORDER BY p.id DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Rental Mobil</title>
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
        .stat-card {
            border-left: 4px solid #007bff;
        }
        .stat-card.success {
            border-left-color: #28a745;
        }
        .stat-card.warning {
            border-left-color: #ffc107;
        }
        .stat-card.info {
            border-left-color: #17a2b8;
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
                            <a class="nav-link active" href="dashboard.php">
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
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Dashboard</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group me-2">
                            <span class="btn btn-sm btn-outline-secondary">
                                Selamat datang, <?php echo get_user_name(); ?>!
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Statistics Cards -->
                <div class="row mb-4">
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card stat-card border-0 shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                            Total Mobil
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_mobil; ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-car fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card stat-card success border-0 shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                            Total Users
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_users; ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-users fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card stat-card warning border-0 shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                            Total Sewa
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_sewa; ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-calendar-check fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card stat-card info border-0 shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                            Total Pendapatan
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">Rp <?php echo number_format($total_pendapatan, 0, ',', '.'); ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Content Row -->
                <div class="row">
                    <!-- Sewa Pending -->
                    <div class="col-lg-6 mb-4">
                        <div class="card shadow mb-4">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">Sewa Pending</h6>
                            </div>
                            <div class="card-body">
                                <?php if (mysqli_num_rows($sewa_pending) > 0): ?>
                                    <div class="table-responsive">
                                        <table class="table table-sm">
                                            <thead>
                                                <tr>
                                                    <th>Kode</th>
                                                    <th>User</th>
                                                    <th>Mobil</th>
                                                    <th>Total</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php while ($sewa = mysqli_fetch_assoc($sewa_pending)): ?>
                                                <tr>
                                                    <td><?php echo $sewa['kode_sewa']; ?></td>
                                                    <td><?php echo $sewa['nama_user']; ?></td>
                                                    <td><?php echo $sewa['nama_mobil']; ?></td>
                                                    <td><?php echo format_rupiah($sewa['total_harga']); ?></td>
                                                    <td>
                                                        <a href="detail_sewa.php?id=<?php echo $sewa['id']; ?>" class="btn btn-sm btn-info">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                                <?php endwhile; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                    <a href="sewa.php" class="btn btn-primary btn-sm">Lihat Semua</a>
                                <?php else: ?>
                                    <p class="text-muted">Tidak ada sewa pending</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Pembayaran Pending -->
                    <div class="col-lg-6 mb-4">
                        <div class="card shadow mb-4">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">Pembayaran Pending</h6>
                            </div>
                            <div class="card-body">
                                <?php if (mysqli_num_rows($pembayaran_pending) > 0): ?>
                                    <div class="table-responsive">
                                        <table class="table table-sm">
                                            <thead>
                                                <tr>
                                                    <th>Kode</th>
                                                    <th>User</th>
                                                    <th>Mobil</th>
                                                    <th>Jumlah</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php while ($pembayaran = mysqli_fetch_assoc($pembayaran_pending)): ?>
                                                <tr>
                                                    <td><?php echo $pembayaran['kode_pembayaran']; ?></td>
                                                    <td><?php echo $pembayaran['nama_user']; ?></td>
                                                    <td><?php echo $pembayaran['nama_mobil']; ?></td>
                                                    <td><?php echo format_rupiah($pembayaran['jumlah_bayar']); ?></td>
                                                    <td>
                                                        <a href="verifikasi_pembayaran.php?id=<?php echo $pembayaran['id']; ?>" class="btn btn-sm btn-success">
                                                            <i class="fas fa-check"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                                <?php endwhile; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                    <a href="pembayaran.php" class="btn btn-primary btn-sm">Lihat Semua</a>
                                <?php else: ?>
                                    <p class="text-muted">Tidak ada pembayaran pending</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 
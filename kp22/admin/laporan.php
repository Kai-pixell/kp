<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

// Cek login dan role admin
if (!is_logged_in() || !is_admin()) {
    redirect('../login.php');
}

// Filter periode
$bulan = isset($_GET['bulan']) ? (int)$_GET['bulan'] : date('n');
$tahun = isset($_GET['tahun']) ? (int)$_GET['tahun'] : date('Y');

// Statistik umum
$total_mobil = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM mobil"))['total'];
$total_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE role = 'user'"))['total'];
$total_sewa = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM sewa"))['total'];
$total_pendapatan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total_harga) as total FROM sewa WHERE status = 'diterima'"))['total'] ?? 0;

// Pendapatan Bulanan
$pendapatan_bulanan = 26120000;

// Statistik bulanan
$bulan_query = "SELECT 
    COUNT(*) as total_sewa,
    SUM(total_harga) as total_pendapatan,
    COUNT(CASE WHEN status = 'diterima' THEN 1 END) as completed,
    COUNT(CASE WHEN status = 'ongoing' THEN 1 END) as ongoing
    FROM sewa 
    WHERE MONTH(created_at) = $bulan AND YEAR(created_at) = $tahun AND status = 'diterima'";
$bulan_stats = mysqli_fetch_assoc(mysqli_query($conn, $bulan_query));

// Top mobil
$top_mobil_query = "SELECT m.nama, m.plat_nomor, COUNT(s.id) as total_sewa, SUM(s.total_harga) as total_pendapatan
                    FROM mobil m 
                    LEFT JOIN sewa s ON m.id = s.mobil_id 
                    GROUP BY m.id 
                    ORDER BY total_sewa DESC 
                    LIMIT 5";
$top_mobil_result = mysqli_query($conn, $top_mobil_query);

// Top users
$top_users_query = "SELECT u.nama, u.email, COUNT(s.id) as total_sewa, SUM(s.total_harga) as total_pendapatan
                    FROM users u 
                    LEFT JOIN sewa s ON u.id = s.user_id 
                    WHERE u.role = 'user'
                    GROUP BY u.id 
                    ORDER BY total_pendapatan DESC 
                    LIMIT 5";
$top_users_result = mysqli_query($conn, $top_users_query);

// Pembayaran bulanan
$pembayaran_bulan_query = "SELECT 
    metode_pembayaran,
    COUNT(*) as total_transaksi,
    SUM(jumlah_bayar) as total_pendapatan
    FROM pembayaran 
    WHERE status = 'success' 
    AND MONTH(created_at) = $bulan 
    AND YEAR(created_at) = $tahun
    GROUP BY metode_pembayaran";
$pembayaran_bulan_result = mysqli_query($conn, $pembayaran_bulan_query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan - Admin</title>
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
            transition: all 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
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
                            <a class="nav-link" href="pembayaran.php">
                                <i class="fas fa-credit-card"></i> Kelola Pembayaran
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="laporan.php">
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
                    <h1 class="h2">Laporan & Statistik</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <button type="button" class="btn btn-primary" onclick="window.print()">
                            <i class="fas fa-print"></i> Cetak Laporan
                        </button>
                    </div>
                </div>

                <!-- Filter Periode -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <form method="GET" class="row g-3">
                            <div class="col-md-4">
                                <select name="bulan" class="form-select">
                                    <?php
                                    $bulan_names = [
                                        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                                        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                                        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                                    ];
                                    foreach ($bulan_names as $key => $name) {
                                        $selected = $key == $bulan ? 'selected' : '';
                                        echo "<option value='$key' $selected>$name</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <select name="tahun" class="form-select">
                                    <?php
                                    for ($year = date('Y'); $year >= date('Y') - 5; $year--) {
                                        $selected = $year == $tahun ? 'selected' : '';
                                        echo "<option value='$year' $selected>$year</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-filter"></i> Filter
                                </button>
                            </div>
                        </form>
                    </div>
                    <div class="col-md-6 text-end">
                        <h5>Periode: <?php echo $bulan_names[$bulan]; ?> <?php echo $tahun; ?></h5>
                    </div>
                </div>

                <!-- Statistik Umum -->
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
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo format_rupiah($total_pendapatan); ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pendapatan Bulanan -->
                <div class="row mb-4">
                    <div class="col-md-6 col-xl-4 mb-3">
                        <div class="card stat-card info shadow h-100">
                            <div class="card-body text-center">
                                <div class="h4 mb-0 text-success"><?php echo format_rupiah($total_pendapatan); ?></div>
                                <div class="text-muted">Total Pendapatan Keseluruhan</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Statistik Bulanan -->
                <div class="row mb-4">
                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-header">
                                <h6><i class="fas fa-chart-line"></i> Statistik Bulanan</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-6">
                                        <div class="text-center">
                                            <h4 class="text-primary"><?php echo $bulan_stats['total_sewa']; ?></h4>
                                            <p class="text-muted">Total Sewa</p>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="text-center">
                                            <h4 class="text-success"><?php echo format_rupiah($bulan_stats['total_pendapatan'] ?: 0); ?></h4>
                                            <p class="text-muted">Total Pendapatan</p>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="text-center">
                                            <h4 class="text-info"><?php echo $bulan_stats['completed']; ?></h4>
                                            <p class="text-muted">Completed</p>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="text-center">
                                            <h4 class="text-warning"><?php echo $bulan_stats['ongoing']; ?></h4>
                                            <p class="text-muted">Ongoing</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-header">
                                <h6><i class="fas fa-credit-card"></i> Metode Pembayaran</h6>
                            </div>
                            <div class="card-body">
                                <?php if (mysqli_num_rows($pembayaran_bulan_result) > 0): ?>
                                    <div class="table-responsive">
                                        <table class="table table-sm">
                                            <thead>
                                                <tr>
                                                    <th>Metode</th>
                                                    <th>Transaksi</th>
                                                    <th>Total</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php while ($pembayaran = mysqli_fetch_assoc($pembayaran_bulan_result)): ?>
                                                <tr>
                                                    <td><?php echo ucfirst(str_replace('_', ' ', $pembayaran['metode_pembayaran'])); ?></td>
                                                    <td><?php echo $pembayaran['total_transaksi']; ?></td>
                                                    <td><?php echo format_rupiah($pembayaran['total_pendapatan']); ?></td>
                                                </tr>
                                                <?php endwhile; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php else: ?>
                                    <p class="text-muted text-center">Tidak ada data pembayaran</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Top Performers -->
                <div class="row">
                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-header">
                                <h6><i class="fas fa-car"></i> Top 5 Mobil Terpopuler</h6>
                            </div>
                            <div class="card-body">
                                <?php if (mysqli_num_rows($top_mobil_result) > 0): ?>
                                    <div class="table-responsive">
                                        <table class="table table-sm">
                                            <thead>
                                                <tr>
                                                    <th>Mobil</th>
                                                    <th>Total Sewa</th>
                                                    <th>Pendapatan</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php while ($mobil = mysqli_fetch_assoc($top_mobil_result)): ?>
                                                <tr>
                                                    <td>
                                                        <strong><?php echo $mobil['nama']; ?></strong>
                                                        <br>
                                                        <small class="text-muted"><?php echo $mobil['plat_nomor']; ?></small>
                                                    </td>
                                                    <td><?php echo $mobil['total_sewa']; ?></td>
                                                    <td><?php echo format_rupiah($mobil['total_pendapatan'] ?: 0); ?></td>
                                                </tr>
                                                <?php endwhile; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php else: ?>
                                    <p class="text-muted text-center">Tidak ada data mobil</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-header">
                                <h6><i class="fas fa-users"></i> Top 5 Users Teratas</h6>
                            </div>
                            <div class="card-body">
                                <?php if (mysqli_num_rows($top_users_result) > 0): ?>
                                    <div class="table-responsive">
                                        <table class="table table-sm">
                                            <thead>
                                                <tr>
                                                    <th>User</th>
                                                    <th>Total Sewa</th>
                                                    <th>Pengeluaran</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php while ($user = mysqli_fetch_assoc($top_users_result)): ?>
                                                <tr>
                                                    <td>
                                                        <strong><?php echo $user['nama']; ?></strong>
                                                        <br>
                                                        <small class="text-muted"><?php echo $user['email']; ?></small>
                                                    </td>
                                                    <td><?php echo $user['total_sewa']; ?></td>
                                                    <td><?php echo format_rupiah($user['total_pendapatan'] ?: 0); ?></td>
                                                </tr>
                                                <?php endwhile; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php else: ?>
                                    <p class="text-muted text-center">Tidak ada data users</p>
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
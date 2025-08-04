<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Cek login
if (!is_logged_in()) {
    redirect('login.php');
}

// Ambil ID pembayaran dari URL
$pembayaran_id = isset($_GET['pembayaran_id']) ? (int)$_GET['pembayaran_id'] : 0;

if ($pembayaran_id == 0) {
    redirect('riwayat.php');
}

// Ambil data pembayaran
$pembayaran = get_pembayaran_data($pembayaran_id);
if (!$pembayaran || (!is_admin() && $pembayaran['user_id'] != $_SESSION['user_id'])) {
    redirect('riwayat.php');
}

// Cek status pembayaran, hanya boleh cetak struk jika status 'success'
if ($pembayaran['status'] !== 'success') {
    redirect('riwayat.php');
}

// Ambil data sewa
$sewa = get_sewa_data($pembayaran['sewa_id']);

// Generate nomor struk jika belum ada
$check_struk = mysqli_query($conn, "SELECT * FROM struk WHERE pembayaran_id = $pembayaran_id");
if (mysqli_num_rows($check_struk) == 0) {
    $nomor_struk = generate_nomor_struk();
    mysqli_query($conn, "INSERT INTO struk (pembayaran_id, nomor_struk) VALUES ($pembayaran_id, '$nomor_struk')");
} else {
    $struk_data = mysqli_fetch_assoc($check_struk);
    $nomor_struk = $struk_data['nomor_struk'];
}

$gambar_mobil = isset($sewa['gambar']) && $sewa['gambar'] ? $sewa['gambar'] : 'default-car.jpg';
$gambar_path = __DIR__ . '/assets/image/' . $gambar_mobil;
$gambar_url = 'assets/image/' . $gambar_mobil;
if (!file_exists($gambar_path) || !$sewa['gambar']) {
    $gambar_url = 'assets/image/default-car.jpg';
}
echo "<!-- Path gambar: $gambar_path -->"; // debug, bisa dihapus nanti
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pembayaran - Rental Mobil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print {
                display: none !important;
            }
            .print-only {
                display: block !important;
            }
        }
        .print-only {
            display: none;
        }
        .struk-container {
            max-width: 400px;
            margin: 0 auto;
        }
    </style>
</head>
<body>
    <!-- Navigation (Hidden when print) -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary no-print">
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
                <!-- Print Button -->
                <div class="text-center mb-4 no-print">
                    <button onclick="window.print()" class="btn btn-primary">
                        <i class="fas fa-print"></i> Cetak Struk
                    </button>
                    <!-- <a href="riwayat.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a> -->
                </div>
                
                <!-- Struk -->
                <div class="card struk-container">
                    <div class="card-body p-4">
                        <!-- Header -->
                        <div class="text-center mb-4">
                            <h4 class="mb-1"><i class="fas fa-car"></i> RENTAL MOBIL</h4>
                            <p class="mb-1">Jl. Contoh No. 123, Jakarta</p>
                            <p class="mb-1">Telp: +62 856 8001 493</p>
                            <p class="mb-0">Email: rentalcemil@gmail.com</p>
                        </div>
                        
                        <hr>
                        
                        <!-- Nomor Struk -->
                        <div class="row mb-3">
                            <div class="col-6">
                                <strong>No. Struk:</strong><br>
                                <?php echo $nomor_struk; ?>
                            </div>
                            <div class="col-6 text-end">
                                <strong>Tanggal:</strong><br>
                                <?php echo date('d/m/Y H:i'); ?>
                            </div>
                        </div>
                        
                        <!-- Detail Sewa -->
                        <div class="mb-3">
                            <strong>Detail Sewa:</strong>
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <td colspan="2" class="text-center">
                                        <img src="<?php echo $gambar_url; ?>" alt="<?php echo $sewa['nama_mobil']; ?>" style="max-width:100px; max-height:70px; object-fit:cover; margin-bottom:8px;">
                                    </td>
                                </tr>
                                <tr>
                                    <td>Kode Sewa</td>
                                    <td>: <?php echo $sewa['kode_sewa']; ?></td>
                                </tr>
                                <tr>
                                    <td>Nama</td>
                                    <td>: <?php echo $sewa['nama_user']; ?></td>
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
                            </table>
                        </div>
                        
                        <!-- Detail Pembayaran -->
                        <div class="mb-3">
                            <strong>Detail Pembayaran:</strong>
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <td>Kode Pembayaran</td>
                                    <td>: <?php echo $pembayaran['kode_pembayaran']; ?></td>
                                </tr>
                                <tr>
                                    <td>Metode Pembayaran</td>
                                    <td>: <?php echo ucfirst(str_replace('_', ' ', $pembayaran['metode_pembayaran'])); ?></td>
                                </tr>
                                <tr>
                                    <td>Status</td>
                                    <td>: <span class="badge bg-<?php echo $pembayaran['status'] == 'success' ? 'success' : 'danger'; ?>">
                                        <?php echo $pembayaran['status'] == 'success' ? 'Lunas' : ucfirst($pembayaran['status']); ?>
                                    </span></td>
                                </tr>
                            </table>
                        </div>
                        
                        <hr>
                        
                        <!-- Total -->
                        <div class="text-end mb-3">
                            <h5>Total: <?php echo format_rupiah($pembayaran['jumlah_bayar']); ?></h5>
                        </div>
                        
                        <hr>
                        
                        <!-- Footer -->
                        <div class="text-center">
                            <p class="mb-1"><strong>Terima Kasih Telah Mempercayai Kami</strong></p>
                            <p class="small text-muted mb-0">
                                Simpan struk ini sebagai bukti pembayaran<br>
                                Mobil dapat diambil sesuai tanggal yang telah disepakati
                            </p>
                        </div>
                        
                        <!-- Tanda Tangan -->
                        <div class="row mt-4">
                            <div class="col-6 text-center">
                                <p class="mb-0">Customer</p>
                                <br><br><br>
                                <p class="mb-0">(<?php echo $sewa['nama_user']; ?>)</p>
                            </div>
                            <div class="col-6 text-center">
                                <p class="mb-0">Admin</p>
                                <br><br><br>
                                <p class="mb-0">(_________________)</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Informasi Tambahan -->
                <div class="card mt-3 no-print">
                    <div class="card-header">
                        <h6><i class="fas fa-info-circle"></i> Informasi</h6>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled mb-0">
                            <li><i class="fas fa-check text-success"></i> Pembayaran telah berhasil</li>
                            <li><i class="fas fa-calendar text-primary"></i> Ambil mobil sesuai tanggal sewa</li>
                            <li><i class="fas fa-id-card text-warning"></i> Bawa KTP dan SIM saat pengambilan</li>
                            <li><i class="fas fa-phone text-info"></i> Hubungi kami jika ada pertanyaan</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Setelah print, redirect ke dashboard admin jika admin
        window.onafterprint = function() {
            <?php if (is_admin()): ?>
            window.location.href = 'admin/dashboard.php';
            <?php endif; ?>
        };
    </script>
</body>
</html> 
<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}
require_once '../config/database.php';

if (!isset($_GET['id'])) {
    echo '<div class="alert alert-danger">ID sewa tidak ditemukan.</div>';
    exit;
}
$id = intval($_GET['id']);
$query = "SELECT s.*, u.nama AS nama_user, u.email, u.no_hp, m.nama AS nama_mobil, m.plat_nomor, 
          p.kode_pembayaran, p.status as status_pembayaran, p.alasan_penolakan 
          FROM sewa s 
          JOIN users u ON s.user_id = u.id 
          JOIN mobil m ON s.mobil_id = m.id 
          LEFT JOIN pembayaran p ON s.id = p.sewa_id 
          WHERE s.id = $id";
$result = mysqli_query($conn, $query);
$sewa = mysqli_fetch_assoc($result);
if (!$sewa) {
    echo '<div class="alert alert-danger">Data sewa tidak ditemukan.</div>';
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Sewa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-body">
                        <h2 class="mb-4 text-center"><i class="fas fa-file-invoice"></i> Detail Sewa</h2>
                        <table class="table table-bordered">
                            <tr><th>Kode Sewa</th><td><?php echo $sewa['kode_sewa']; ?></td></tr>
                            <tr><th>Nama User</th><td><?php echo $sewa['nama_user']; ?></td></tr>
                            <tr><th>Email</th><td><?php echo $sewa['email']; ?></td></tr>
                            <tr><th>No HP</th><td><?php echo $sewa['no_hp']; ?></td></tr>
                            <tr><th>Mobil</th><td><?php echo $sewa['nama_mobil']; ?></td></tr>
                            <tr><th>Plat Nomor</th><td><?php echo $sewa['plat_nomor']; ?></td></tr>
                            <tr><th>Tanggal Sewa</th><td><?php echo $sewa['tanggal_sewa']; ?></td></tr>
                            <tr><th>Tanggal Kembali</th><td><?php echo $sewa['tanggal_kembali']; ?></td></tr>
                            <tr><th>Lama Sewa</th><td><?php echo $sewa['lama_sewa']; ?> hari</td></tr>
                            <tr><th>Total Harga</th><td><?php echo number_format($sewa['total_harga']); ?></td></tr>
                            <tr><th>Status</th><td><?php echo ucfirst($sewa['status']); ?></td></tr>
                            <tr><th>Status Pembayaran</th><td><?php echo isset($sewa['status_pembayaran']) && $sewa['status_pembayaran'] ? ucfirst($sewa['status_pembayaran']) : '-'; ?></td></tr>
                            <tr><th>Kode Pembayaran</th><td><?php echo isset($sewa['kode_pembayaran']) && $sewa['kode_pembayaran'] ? $sewa['kode_pembayaran'] : '-'; ?></td></tr>
                            <?php if (isset($sewa['alasan_penolakan']) && !empty($sewa['alasan_penolakan'])): ?>
                            <tr>
                                <th>Alasan Penolakan</th>
                                <td>
                                    <div class="alert alert-danger border-danger">
                                        <div class="d-flex align-items-start">
                                            <i class="fas fa-exclamation-triangle me-2 mt-1 text-danger"></i>
                                            <div>
                                                <strong class="text-danger">Pembayaran Ditolak:</strong><br>
                                                <?php echo nl2br(htmlspecialchars($sewa['alasan_penolakan'])); ?>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <?php endif; ?>
                        </table>
                        <div class="text-center mt-4">
                            <a href="sewa.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html> 
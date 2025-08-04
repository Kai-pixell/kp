<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-body">
                        <h2 class="mb-4 text-center"><i class="fas fa-user-shield"></i> Selamat Datang, Admin!</h2>
                        <p class="text-center">Gunakan menu di samping atau di bawah ini untuk mengelola data aplikasi rental mobil.</p>
                        <div class="row g-3 mt-4">
                            <div class="col-6 col-md-4">
                                <a href="dashboard.php" class="btn btn-primary w-100"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                            </div>
                            <div class="col-6 col-md-4">
                                <a href="mobil.php" class="btn btn-success w-100"><i class="fas fa-car"></i> Kelola Mobil</a>
                            </div>
                            <div class="col-6 col-md-4">
                                <a href="users.php" class="btn btn-info w-100"><i class="fas fa-users"></i> Kelola Users</a>
                            </div>
                            <div class="col-6 col-md-4">
                                <a href="sewa.php" class="btn btn-warning w-100"><i class="fas fa-file-invoice"></i> Kelola Sewa</a>
                            </div>
                            <div class="col-6 col-md-4">
                                <a href="pembayaran.php" class="btn btn-secondary w-100"><i class="fas fa-credit-card"></i> Kelola Pembayaran</a>
                            </div>
                            <div class="col-6 col-md-4">
                                <a href="laporan.php" class="btn btn-dark w-100"><i class="fas fa-chart-bar"></i> Laporan</a>
                            </div>
                        </div>
                        <div class="text-center mt-4">
                            <a href="../index.php" class="btn btn-outline-primary"><i class="fas fa-home"></i> Kembali ke Website</a>
                            <a href="logout.php" class="btn btn-outline-danger ms-2"><i class="fas fa-sign-out-alt"></i> Logout</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html> 
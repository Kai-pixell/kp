<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Notifikasi Alasan Penolakan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">
                            <i class="fas fa-bell"></i> 
                            Status Notifikasi Alasan Penolakan Pembayaran
                        </h4>
                    </div>
                    <div class="card-body">
                        
                        <div class="alert alert-info">
                            <h5><i class="fas fa-info-circle"></i> Mengapa Notifikasi Tidak Muncul?</h5>
                            <p class="mb-0">Notifikasi alasan penolakan hanya muncul jika:</p>
                            <ul class="mb-0 mt-2">
                                <li>User sudah login</li>
                                <li>Ada pembayaran dengan status 'failed'</li>
                                <li>Pembayaran memiliki alasan penolakan yang tidak kosong</li>
                                <li>Pembayaran terkait dengan user yang sedang login</li>
                            </ul>
                        </div>

                        <h5>Lokasi Tampilan Alasan Penolakan:</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card mb-3">
                                    <div class="card-header">
                                        <h6><i class="fas fa-user"></i> Untuk User</h6>
                                    </div>
                                    <div class="card-body">
                                        <ul class="list-unstyled">
                                            <li><i class="fas fa-check text-success"></i> Halaman Utama (index.php)</li>
                                            <li><i class="fas fa-check text-success"></i> Navbar dengan badge merah</li>
                                            <li><i class="fas fa-check text-success"></i> Halaman Riwayat Sewa</li>
                                            <li><i class="fas fa-check text-success"></i> Demo notifikasi (untuk testing)</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card mb-3">
                                    <div class="card-header">
                                        <h6><i class="fas fa-user-shield"></i> Untuk Admin</h6>
                                    </div>
                                    <div class="card-body">
                                        <ul class="list-unstyled">
                                            <li><i class="fas fa-check text-success"></i> Daftar Pembayaran</li>
                                            <li><i class="fas fa-check text-success"></i> Halaman Verifikasi</li>
                                            <li><i class="fas fa-check text-success"></i> Detail Sewa</li>
                                            <li><i class="fas fa-check text-success"></i> Modal alasan lengkap</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h5>Langkah untuk Melihat Notifikasi:</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header bg-warning text-dark">
                                        <h6><i class="fas fa-lightbulb"></i> Cara 1: Buat Data Testing</h6>
                                    </div>
                                    <div class="card-body">
                                        <ol>
                                            <li>Login sebagai user</li>
                                            <li>Klik "Buat Data Testing" di halaman utama</li>
                                            <li>Refresh halaman utama</li>
                                            <li>Notifikasi akan muncul</li>
                                        </ol>
                                        <a href="create_test_data.php" class="btn btn-warning btn-sm">
                                            <i class="fas fa-plus"></i> Buat Data Testing
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header bg-info text-white">
                                        <h6><i class="fas fa-bug"></i> Cara 2: Debug Notifikasi</h6>
                                    </div>
                                    <div class="card-body">
                                        <ol>
                                            <li>Login sebagai user</li>
                                            <li>Klik "Debug Notifikasi"</li>
                                            <li>Periksa status database</li>
                                            <li>Lihat data yang ada</li>
                                        </ol>
                                        <a href="debug_notifikasi.php" class="btn btn-info btn-sm">
                                            <i class="fas fa-bug"></i> Debug Notifikasi
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h5 class="mt-4">Contoh Tampilan Notifikasi:</h5>
                        <div class="alert alert-danger border-danger">
                            <div class="d-flex align-items-start">
                                <i class="fas fa-exclamation-triangle me-3 mt-1 text-danger" style="font-size: 1.2rem;"></i>
                                <div class="flex-grow-1">
                                    <h6 class="alert-heading text-danger mb-2">
                                        <i class="fas fa-times-circle me-1"></i>
                                        Pembayaran Ditolak
                                    </h6>
                                    <div class="bg-white p-3 rounded border">
                                        <p class="mb-0 text-dark">Bukti pembayaran tidak jelas dan tidak sesuai dengan nominal yang dibayarkan. Mohon upload ulang bukti pembayaran yang lebih jelas.</p>
                                    </div>
                                    <small class="text-muted mt-2 d-block">
                                        <i class="fas fa-clock me-1"></i>
                                        Ditolak pada: 18/07/2025 14:30
                                    </small>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4">
                            <a href="index.php" class="btn btn-primary">
                                <i class="fas fa-home"></i> Kembali ke Halaman Utama
                            </a>
                            <a href="demo_alasan_penolakan.php" class="btn btn-info">
                                <i class="fas fa-eye"></i> Lihat Demo Lengkap
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html> 
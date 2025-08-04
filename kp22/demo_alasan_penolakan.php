<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demo Fitur Alasan Penolakan Pembayaran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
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
        .demo-section {
            border: 1px solid #dee2e6;
            border-radius: 0.375rem;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-12">
                <h1 class="text-center mb-5">
                    <i class="fas fa-exclamation-triangle text-danger"></i>
                    Demo Fitur Alasan Penolakan Pembayaran
                </h1>
                
                <div class="alert alert-info">
                    <h5><i class="fas fa-info-circle"></i> Fitur yang Telah Ditambahkan:</h5>
                    <ul class="mb-0">
                        <li>Kolom <code>alasan_penolakan</code> di tabel pembayaran</li>
                        <li>Form input alasan penolakan saat admin menolak pembayaran</li>
                        <li>Tampilan alasan penolakan di halaman verifikasi pembayaran</li>
                        <li>Tampilan alasan penolakan di halaman kelola pembayaran</li>
                        <li>Modal untuk melihat alasan penolakan lengkap</li>
                        <li>UI yang rapi dan responsif</li>
                        <li><strong>Notifikasi di navbar user</strong> - Badge merah menunjukkan jumlah pembayaran ditolak</li>
                        <li><strong>Notifikasi di halaman utama</strong> - Alert khusus untuk pembayaran yang ditolak</li>
                        <li><strong>Tampilan detail di riwayat</strong> - Alert merah dengan alasan lengkap</li>
                        <li><strong>Konsistensi di semua halaman</strong> - Alasan penolakan muncul di admin panel dan user panel</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="demo-section">
                    <h4><i class="fas fa-edit text-primary"></i> Form Input Alasan Penolakan</h4>
                    <p class="text-muted">Saat admin menolak pembayaran, akan muncul form untuk mengisi alasan penolakan:</p>
                    
                    <form class="border p-3 rounded bg-light">
                        <div class="mb-3">
                            <label for="alasan_penolakan" class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="alasan_penolakan" name="alasan_penolakan" rows="3" 
                                      placeholder="Masukkan alasan mengapa pembayaran ditolak..." required></textarea>
                            <div class="form-text">Alasan ini akan ditampilkan kepada pelanggan</div>
                        </div>
                        
                        <button type="button" class="btn btn-danger w-100">
                            <i class="fas fa-times"></i> Tolak Pembayaran
                        </button>
                    </form>
                </div>
            </div>

            <div class="col-md-6">
                <div class="demo-section">
                    <h4><i class="fas fa-eye text-success"></i> Tampilan Alasan Penolakan</h4>
                    <p class="text-muted">Alasan penolakan ditampilkan dengan rapi di berbagai halaman:</p>
                    
                    <div class="border p-3 rounded">
                        <table class="table table-sm">
                            <tr>
                                <td><strong>Status</strong></td>
                                <td>: 
                                    <span class="badge bg-danger">Failed</span>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Alasan Penolakan</strong></td>
                                <td>: 
                                    <div class="alert alert-danger alert-sm mb-0">
                                        <i class="fas fa-exclamation-circle"></i>
                                        Bukti pembayaran tidak jelas dan tidak sesuai dengan nominal yang dibayarkan
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="demo-section">
                    <h4><i class="fas fa-list text-warning"></i> Tampilan di Tabel</h4>
                    <p class="text-muted">Alasan penolakan ditampilkan di tabel dengan preview:</p>
                    
                    <div class="table-responsive">
                        <table class="table table-striped table-sm">
                            <thead>
                                <tr>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <span class="badge bg-danger">Failed</span>
                                        <br><small class="text-danger mt-1 d-block" style="font-size: 0.75rem;">
                                            <i class="fas fa-exclamation-circle"></i> Bukti pembayaran tidak jelas...
                                        </small>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button class="btn btn-sm btn-info" title="Detail">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn btn-sm btn-warning" title="Lihat Alasan Penolakan">
                                                <i class="fas fa-exclamation-triangle"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="demo-section">
                    <h4><i class="fas fa-window-maximize text-info"></i> Modal Alasan Penolakan</h4>
                    <p class="text-muted">Modal untuk melihat alasan penolakan lengkap:</p>
                    
                    <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#demoModal">
                        <i class="fas fa-exclamation-triangle"></i> Lihat Alasan Penolakan
                    </button>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="demo-section">
                    <h4><i class="fas fa-code text-secondary"></i> Implementasi Teknis</h4>
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Database Changes:</h6>
                            <pre><code>ALTER TABLE pembayaran 
ADD COLUMN alasan_penolakan TEXT 
AFTER bukti_pembayaran;</code></pre>
                        </div>
                        <div class="col-md-6">
                            <h6>Files Modified:</h6>
                            <ul>
                                <li><code>setup_tables.php</code> - Struktur database</li>
                                <li><code>admin/verifikasi_pembayaran.php</code> - Form input</li>
                                <li><code>admin/pembayaran.php</code> - Tampilan tabel</li>
                                <li><code>admin/sewa.php</code> - Tampilan sewa</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="demo-section">
                    <h4><i class="fas fa-bell text-warning"></i> Notifikasi User</h4>
                    <p class="text-muted">Fitur notifikasi yang ditambahkan untuk user:</p>
                    
                    <div class="border p-3 rounded bg-light">
                        <h6>Navbar Badge:</h6>
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-user text-primary"></i>
                            <span class="ms-2">John Doe</span>
                            <span class="badge bg-danger ms-2">2</span>
                        </div>
                        
                        <h6>Halaman Utama Alert:</h6>
                        <div class="alert alert-danger border-danger">
                            <div class="d-flex align-items-start">
                                <i class="fas fa-exclamation-triangle me-2 text-danger"></i>
                                <div>
                                    <h6 class="alert-heading text-danger">Pembayaran Ditolak</h6>
                                    <p class="mb-2">Anda memiliki pembayaran yang ditolak. Silakan periksa alasan penolakan.</p>
                                    <div class="bg-white p-2 rounded border">
                                        <small class="text-muted">Alasan: Bukti pembayaran tidak jelas</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="demo-section">
                    <h4><i class="fas fa-history text-info"></i> Tampilan di Riwayat</h4>
                    <p class="text-muted">Tampilan alasan penolakan di halaman riwayat user:</p>
                    
                    <div class="border p-3 rounded bg-light">
                        <div class="card">
                            <div class="card-body">
                                <h6>Kode Sewa: SEW202507184850</h6>
                                <p class="text-muted small">Toyota Fortuner</p>
                                
                                <div class="alert alert-danger border-danger">
                                    <div class="d-flex align-items-start">
                                        <i class="fas fa-exclamation-triangle me-2 text-danger"></i>
                                        <div>
                                            <h6 class="alert-heading text-danger">Pembayaran Ditolak</h6>
                                            <div class="bg-white p-2 rounded border">
                                                <small class="text-muted">Alasan Penolakan:</small><br>
                                                <small class="text-dark">Bukti pembayaran tidak jelas dan tidak sesuai dengan nominal yang dibayarkan</small>
                                            </div>
                                            <small class="text-muted mt-2 d-block">
                                                <i class="fas fa-clock me-1"></i>
                                                Ditolak pada: 18/07/2025 14:30
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Demo Modal -->
    <div class="modal fade" id="demoModal" tabindex="-1" aria-labelledby="demoModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="demoModalLabel">
                        <i class="fas fa-exclamation-triangle"></i> Alasan Penolakan Pembayaran
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Kode Pembayaran:</strong><br>
                            <span class="text-primary">PAY202507184850</span>
                        </div>
                        <div class="col-md-6">
                            <strong>Pelanggan:</strong><br>
                            <span>Agus</span>
                        </div>
                    </div>
                    <div class="alert alert-danger">
                        <h6><i class="fas fa-exclamation-circle"></i> Alasan Penolakan:</h6>
                        <p class="mb-0">Bukti pembayaran yang diupload tidak jelas dan tidak sesuai dengan nominal yang dibayarkan. Mohon upload ulang bukti pembayaran yang lebih jelas.</p>
                    </div>
                    <div class="text-muted small">
                        <i class="fas fa-clock"></i> Ditolak pada: 18/07/2025 14:30
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 
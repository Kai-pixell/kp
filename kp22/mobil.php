<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mobil - Rental Mobil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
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
                        <a class="nav-link active" href="mobil.php">Mobil</a>
                    </li>
                    <?php if (is_logged_in()): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="riwayat.php">Riwayat Sewa</a>
                        </li>
                        <?php if (is_admin()): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="admin/dashboard.php">Dashboard Admin</a>
                            </li>
                        <?php endif; ?>
                    <?php endif; ?>
                </ul>
                <ul class="navbar-nav">
                    <?php if (is_logged_in()): ?>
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
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="login.php">Masuk</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="register.php">Daftar</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <div class="container py-5">
        <div class="row">
            <div class="col-12">
                <h2 class="mb-4">Daftar Mobil Tersedia</h2>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <form method="GET" class="row g-3">
                            <div class="col-md-3">
                                <label for="merk" class="form-label">Merk</label>
                                <select class="form-select" id="merk" name="merk">
                                    <option value="">Semua Merk</option>
                                    <?php
                                    $merk_query = "SELECT DISTINCT merk FROM mobil ORDER BY merk ASC";
                                    $merk_result = mysqli_query($conn, $merk_query);
                                    while ($row = mysqli_fetch_assoc($merk_result)) {
                                        $selected = (isset($_GET['merk']) && $_GET['merk'] == $row['merk']) ? 'selected' : '';
                                        echo "<option value='{$row['merk']}' {$selected}>{$row['merk']}</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="transmisi" class="form-label">Transmisi</label>
                                <select class="form-select" id="transmisi" name="transmisi">
                                    <option value="">Semua</option>
                                    <option value="Manual">Manual</option>
                                    <option value="Automatic">Automatic</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="harga_min" class="form-label">Harga Min</label>
                                <input type="number" class="form-control" id="harga_min" name="harga_min" placeholder="Rp">
                            </div>
                            <div class="col-md-3">
                                <label for="harga_max" class="form-label">Harga Max</label>
                                <input type="number" class="form-control" id="harga_max" name="harga_max" placeholder="Rp">
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search"></i> Filter
                                </button>
                                <a href="mobil.php" class="btn btn-secondary">
                                    <i class="fas fa-refresh"></i> Reset
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Cars Grid -->
        <div class="row">
            <?php
            // Build query with filters
            $where_conditions = ["status = 'tersedia'"];
            
            if (isset($_GET['merk']) && !empty($_GET['merk'])) {
                $merk = isset($_GET['merk']) ? clean_input($_GET['merk']) : '';
                $where_conditions[] = "merk = '$merk'";
            }
            
            if (isset($_GET['transmisi']) && !empty($_GET['transmisi'])) {
                $transmisi = isset($_GET['transmisi']) ? clean_input($_GET['transmisi']) : '';
                $where_conditions[] = "transmisi = '$transmisi'";
            }
            
            if (isset($_GET['harga_min']) && !empty($_GET['harga_min'])) {
                $harga_min = isset($_GET['harga_min']) ? clean_input($_GET['harga_min']) : '';
                $where_conditions[] = "harga_per_hari >= $harga_min";
            }
            
            if (isset($_GET['harga_max']) && !empty($_GET['harga_max'])) {
                $harga_max = isset($_GET['harga_max']) ? clean_input($_GET['harga_max']) : '';
                $where_conditions[] = "harga_per_hari <= $harga_max";
            }
            
            $where_clause = implode(' AND ', $where_conditions);
            $query = "SELECT * FROM mobil WHERE $where_clause ORDER BY nama ASC";
            $result = mysqli_query($conn, $query);
            
            if (mysqli_num_rows($result) > 0):
                while ($mobil = mysqli_fetch_assoc($result)):
            ?>
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 shadow-sm">
                    <?php 
                        $gambar_path = "assets/image/" . ($mobil['gambar'] ? $mobil['gambar'] : 'default.jpg');
                    ?>
                    <img src="<?php echo $gambar_path; ?>" alt="<?php echo $mobil['nama']; ?>" class="img-fluid" style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $mobil['nama']; ?></h5>
                        <p class="card-text text-muted"><?php echo $mobil['deskripsi']; ?></p>
                        
                        <div class="row mb-3">
                            <div class="col-6">
                                <small class="text-muted">Merk</small><br>
                                <strong><?php echo $mobil['merk']; ?></strong>
                            </div>
                            <div class="col-6">
                                <small class="text-muted">Tahun</small><br>
                                <strong><?php echo $mobil['tahun']; ?></strong>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-6">
                                <small class="text-muted">Transmisi</small><br>
                                <strong><?php echo $mobil['transmisi']; ?></strong>
                            </div>
                            <div class="col-6">
                                <small class="text-muted">Kapasitas</small><br>
                                <strong><?php echo $mobil['kapasitas']; ?> Orang</strong>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-success"><?php echo $mobil['status']; ?></span>
                            <span class="fw-bold text-primary"><?php echo format_rupiah($mobil['harga_per_hari']); ?>/hari</span>
                        </div>
                    </div>
                    <div class="card-footer">
                        <div class="d-grid gap-2">
                            <?php if (is_logged_in()): ?>
                                <a href="sewa_mobil.php?id=<?php echo $mobil['id']; ?>" class="btn btn-success">
                                    <i class="fas fa-calendar-plus"></i> Sewa Sekarang
                                </a>
                            <?php else: ?>
                                <a href="login.php" class="btn btn-warning">
                                    <i class="fas fa-sign-in-alt"></i> Login untuk Menyewa
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php 
                endwhile;
            else:
            ?>
            <div class="col-12">
                <div class="alert alert-info text-center">
                    <i class="fas fa-info-circle fa-2x mb-3"></i>
                    <h4>Tidak ada mobil yang tersedia</h4>
                    <p>Silakan coba filter yang berbeda atau hubungi admin untuk informasi lebih lanjut.</p>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5>Rental Mobil</h5>
                    <p>Layanan sewa mobil terpercaya dengan harga terjangkau</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <h5>Kontak</h5>
                    <p>
                        <i class="fas fa-phone"></i> +62 856 8001 493<br>
                        <i class="fas fa-envelope"></i> rentalcemil@gmail.com
                    </p>
                </div>
            </div>
            <hr>
            <div class="text-center">
                <p>&copy; 2024 Rental Mobil. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 
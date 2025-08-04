<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Cek login
if (!is_logged_in()) {
    redirect('login.php');
}

$success = '';
$error = '';

// Ambil data user
$user_id = $_SESSION['user_id'];
$user = get_user_data($user_id);
if (!$user) {
    echo "<div class='alert alert-danger text-center mt-5'>Data user tidak ditemukan. Silakan <a href='logout.php'>logout</a> dan login kembali.</div>";
    exit;
}

// Proses update profil
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = isset($_POST['nama']) ? clean_input($_POST['nama']) : '';
    $email = isset($_POST['email']) ? clean_input($_POST['email']) : '';
    $no_hp = isset($_POST['no_hp']) ? clean_input($_POST['no_hp']) : '';
    $alamat = isset($_POST['alamat']) ? clean_input($_POST['alamat']) : '';
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validasi input
    if (empty($nama) || empty($email)) {
        $error = 'Nama dan email wajib diisi!';
    } elseif (!is_valid_email($email)) {
        $error = 'Format email tidak valid!';
    } elseif (!is_valid_phone($no_hp)) {
        $error = 'Format nomor HP tidak valid!';
    } else {
        // Cek email sudah digunakan user lain atau belum
        $check_email = mysqli_query($conn, "SELECT id FROM users WHERE email = '$email' AND id != $user_id");
        if (mysqli_num_rows($check_email) > 0) {
            $error = 'Email sudah digunakan user lain!';
        } else {
            // Update data profil
            $query = "UPDATE users SET nama = '$nama', email = '$email', no_hp = '$no_hp', alamat = '$alamat' WHERE id = $user_id";
            
            if (mysqli_query($conn, $query)) {
                // Update session
                $_SESSION['nama'] = $nama;
                
                // Update password jika diisi
                if (!empty($current_password) && !empty($new_password)) {
                    if (password_verify($current_password, $user['password'])) {
                        if (strlen($new_password) >= 6) {
                            if ($new_password === $confirm_password) {
                                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                                mysqli_query($conn, "UPDATE users SET password = '$hashed_password' WHERE id = $user_id");
                                $success = 'Profil dan password berhasil diupdate!';
                            } else {
                                $error = 'Konfirmasi password tidak cocok!';
                            }
                        } else {
                            $error = 'Password baru minimal 6 karakter!';
                        }
                    } else {
                        $error = 'Password saat ini salah!';
                    }
                } else {
                    $success = 'Profil berhasil diupdate!';
                }
            } else {
                $error = 'Error mengupdate profil!';
            }
        }
    }
}

// Refresh data user setelah update
$user = get_user_data($user_id);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil - Rental Mobil</title>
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
                        <a class="nav-link" href="mobil.php">Mobil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="riwayat.php">Riwayat Sewa</a>
                    </li>
                    <?php if (is_admin()): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="admin/dashboard.php">Dashboard Admin</a>
                        </li>
                    <?php endif; ?>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle active" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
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
                <div class="card">
                    <div class="card-header">
                        <h4><i class="fas fa-user-edit"></i> Edit Profil</h4>
                    </div>
                    <div class="card-body">
                        <?php if ($success): ?>
                            <div class="alert alert-success"><?php echo $success; ?></div>
                        <?php endif; ?>

                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>

                        <form method="POST">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="username" class="form-label">Username</label>
                                        <input type="text" class="form-control" id="username" value="<?php echo $user['username']; ?>" readonly>
                                        <div class="form-text">Username tidak dapat diubah</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="role" class="form-label">Role</label>
                                        <input type="text" class="form-control" id="role" value="<?php echo ucfirst($user['role']); ?>" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="nama" class="form-label">Nama Lengkap *</label>
                                        <input type="text" class="form-control" id="nama" name="nama" value="<?php echo $user['nama']; ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="email" class="form-label">Email *</label>
                                        <input type="email" class="form-control" id="email" name="email" value="<?php echo $user['email']; ?>" required>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="no_hp" class="form-label">No. HP</label>
                                        <input type="text" class="form-control" id="no_hp" name="no_hp" value="<?php echo $user['no_hp']; ?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="tanggal_daftar" class="form-label">Tanggal Daftar</label>
                                        <input type="text" class="form-control" id="tanggal_daftar" value="<?php echo date('d/m/Y', strtotime($user['created_at'])); ?>" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="alamat" class="form-label">Alamat</label>
                                <textarea class="form-control" id="alamat" name="alamat" rows="3"><?php echo $user['alamat']; ?></textarea>
                            </div>

                            <hr>

                            <h5><i class="fas fa-lock"></i> Ubah Password</h5>
                            <p class="text-muted">Kosongkan jika tidak ingin mengubah password</p>

                            <div class="row">
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="current_password" class="form-label">Password Saat Ini</label>
                                        <input type="password" class="form-control" id="current_password" name="current_password">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="new_password" class="form-label">Password Baru</label>
                                        <input type="password" class="form-control" id="new_password" name="new_password">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="confirm_password" class="form-label">Konfirmasi Password</label>
                                        <input type="password" class="form-control" id="confirm_password" name="confirm_password">
                                    </div>
                                </div>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Update Profil
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Statistik User -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h5><i class="fas fa-chart-bar"></i> Statistik Sewa</h5>
                    </div>
                    <div class="card-body">
                        <?php
                        $stats_query = "SELECT 
                            COUNT(*) as total_sewa,
                            SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed,
                            SUM(CASE WHEN status = 'ongoing' THEN 1 ELSE 0 END) as ongoing,
                            SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
                            SUM(total_harga) as total_spent
                            FROM sewa WHERE user_id = $user_id";
                        $stats_result = mysqli_query($conn, $stats_query);
                        $stats = mysqli_fetch_assoc($stats_result);
                        ?>
                        <div class="row text-center">
                            <div class="col-md-3">
                                <h4 class="text-primary"><?php echo $stats['total_sewa']; ?></h4>
                                <p class="text-muted">Total Sewa</p>
                            </div>
                            <div class="col-md-3">
                                <h4 class="text-success"><?php echo $stats['completed']; ?></h4>
                                <p class="text-muted">Completed</p>
                            </div>
                            <div class="col-md-3">
                                <h4 class="text-warning"><?php echo $stats['ongoing']; ?></h4>
                                <p class="text-muted">Ongoing</p>
                            </div>
                            <div class="col-md-3">
                                <h4 class="text-info"><?php echo format_rupiah($stats['total_spent'] ?: 0); ?></h4>
                                <p class="text-muted">Total Pengeluaran</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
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
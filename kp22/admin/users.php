<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

// Cek login dan role admin
if (!is_logged_in() || !is_admin()) {
    redirect('../login.php');
}

$success = '';
$error = '';

// Proses hapus user
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    if ($id != $_SESSION['user_id']) { // Tidak bisa hapus diri sendiri
        $query = "DELETE FROM users WHERE id = $id AND role != 'admin'";
        if (mysqli_query($conn, $query)) {
            $success = 'User berhasil dihapus!';
        } else {
            $error = 'Error menghapus user!';
        }
    } else {
        $error = 'Tidak bisa menghapus akun sendiri!';
    }
}

// Proses update role user
if (isset($_POST['update_role'])) {
    $user_id = (int)$_POST['user_id'];
            $new_role = isset($_POST['new_role']) ? clean_input($_POST['new_role']) : '';
    
    if ($user_id != $_SESSION['user_id']) { // Tidak bisa ubah role diri sendiri
        $query = "UPDATE users SET role = '$new_role' WHERE id = $user_id";
        if (mysqli_query($conn, $query)) {
            $success = 'Role user berhasil diupdate!';
        } else {
            $error = 'Error mengupdate role user!';
        }
    } else {
        $error = 'Tidak bisa mengubah role akun sendiri!';
    }
}

// Filter role
$role_filter = isset($_GET['role']) ? $_GET['role'] : '';
$where_clause = "1=1";
if ($role_filter) {
    $where_clause .= " AND role = '$role_filter'";
}

// Ambil data users
$query = "SELECT * FROM users WHERE $where_clause ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Users - Admin</title>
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
                            <a class="nav-link active" href="users.php">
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
                    <h1 class="h2">Kelola Users</h1>
                </div>

                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>

                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>

                <!-- Filter -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="btn-group" role="group">
                            <a href="users.php?role=admin" class="btn btn-outline-danger <?php echo $role_filter == 'admin' ? 'active' : ''; ?>">
                                Admin
                            </a>
                            <a href="users.php?role=user" class="btn btn-outline-success <?php echo $role_filter == 'user' ? 'active' : ''; ?>">
                                User
                            </a>
                        </div>
                    </div>
                    <div class="col-md-6 text-end">
                        <span class="badge bg-primary">Total: <?php echo mysqli_num_rows($result); ?> users</span>
                    </div>
                </div>

                <!-- Card Wrapper -->
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover align-middle text-center mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ID</th>
                                        <th>Nama</th>
                                        <th>Email</th>
                                        <th>No. HP</th>
                                        <th>Role</th>
                                        <?php if ($role_filter != 'admin'): ?>
                                        <th>Status</th>
                                        <?php endif; ?>
                                        <th>Tanggal Daftar</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($user = mysqli_fetch_assoc($result)): ?>
                                    <tr>
                                        <td><?php echo $user['id']; ?></td>
                                        <td><?php echo $user['nama']; ?></td>
                                        <td><?php echo $user['email']; ?></td>
                                        <td><?php echo $user['no_hp'] ?: '-'; ?></td>
                                        <td>
                                            <?php
                                            $role_colors = [
                                                'admin' => 'danger',
                                                'user' => 'success'
                                            ];
                                            $color = $role_colors[$user['role']] ?? 'secondary';
                                            ?>
                                            <span class="badge bg-<?php echo $color; ?>"> <?php echo ucfirst($user['role']); ?> </span>
                                        </td>
                                        <?php if ($role_filter != 'admin'): ?>
                                        <td>
                                            <?php
                                            $sewa_query = "SELECT COUNT(*) as total FROM sewa WHERE user_id = {$user['id']}";
                                            $sewa_result = mysqli_query($conn, $sewa_query);
                                            $total_sewa = mysqli_fetch_assoc($sewa_result)['total'];
                                            ?>
                                            <span class="badge bg-info"> <?php echo $total_sewa; ?> sewa </span>
                                        </td>
                                        <?php endif; ?>
                                        <td>
                                            <?php echo date('d/m/Y', strtotime($user['created_at'])); ?>
                                            <br>
                                            <small class="text-muted"><?php echo date('H:i', strtotime($user['created_at'])); ?></small>
                                        </td>
                                        <td>
                                            <div class="btn-group d-flex justify-content-center gap-1" role="group">
                                                <button type="button" class="btn btn-sm btn-info px-2 py-1" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#detailModal<?php echo $user['id']; ?>"
                                                        title="Detail">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-warning px-2 py-1" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#roleModal<?php echo $user['id']; ?>"
                                                        title="Update Role">
                                                    <i class="fas fa-user-edit"></i>
                                                </button>
                                                <a href="?delete=<?php echo $user['id']; ?>" 
                                                   class="btn btn-sm btn-danger px-2 py-1" 
                                                   onclick="return confirm('Yakin ingin menghapus user ini?')"
                                                   title="Hapus">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <?php if (mysqli_num_rows($result) == 0): ?>
                    <div class="text-center py-5">
                        <i class="fas fa-users fa-3x text-muted mb-3"></i>
                        <h4>Tidak ada data users</h4>
                        <p class="text-muted">Belum ada user yang terdaftar.</p>
                    </div>
                <?php endif; ?>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 
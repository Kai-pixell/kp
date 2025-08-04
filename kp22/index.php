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
    <title>Rental Mobil - Sistem Peminjaman Mobil</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50">
    <!-- Navbar -->
    <nav class="bg-blue-700 shadow">
        <div class="container mx-auto flex justify-between items-center px-4 py-3">
            <a href="index.php" class="flex items-center gap-2 text-white text-2xl font-bold">
                <i class="fas fa-car"></i> Rental Mobil
            </a>
            <ul class="flex gap-6 text-white font-medium">
                <li><a href="index.php" class="hover:underline">Beranda</a></li>
                <li><a href="mobil.php" class="hover:underline">Mobil</a></li>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li><a href="riwayat.php" class="hover:underline">Riwayat Sewa</a></li>
                    <?php if ($_SESSION['role'] == 'admin'): ?>
                        <li><a href="admin/dashboard.php" class="hover:underline">Dashboard Admin</a></li>
                    <?php endif; ?>
                <?php endif; ?>
            </ul>
            <ul class="flex gap-4 items-center">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php
                    // Cek jumlah pembayaran yang ditolak
                    $user_id = $_SESSION['user_id'];
                    $rejected_count = 0;
                    if ($_SESSION['role'] != 'admin') {
                        $check_rejected = mysqli_query($conn, "SELECT COUNT(*) as count FROM pembayaran p 
                                                              JOIN sewa s ON p.sewa_id = s.id 
                                                              WHERE s.user_id = $user_id AND p.status = 'failed' 
                                                              AND p.alasan_penolakan IS NOT NULL AND p.alasan_penolakan != ''");
                        if ($check_rejected && $rejected_data = mysqli_fetch_assoc($check_rejected)) {
                            $rejected_count = $rejected_data['count'];
                        } else {
                            $rejected_count = 0;
                        }
                    }
                    ?>
                    <li class="relative group">
                        <button class="flex items-center gap-2 text-white focus:outline-none">
                            <i class="fas fa-user"></i> <?php echo get_user_name(); ?>
                            <?php if ($rejected_count > 0): ?>
                            <span class="bg-red-500 text-white text-xs rounded-full px-2 py-1 ml-1">
                                <?php echo $rejected_count; ?>
                            </span>
                            <?php endif; ?>
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                        </button>
                        <ul class="absolute right-0 mt-2 w-40 bg-white rounded shadow-lg hidden group-hover:block z-10">
                            <li><a class="block px-4 py-2 hover:bg-gray-100" href="profile.php">Profil</a></li>
                            <?php if ($rejected_count > 0): ?>
                            <li><a class="block px-4 py-2 hover:bg-gray-100 text-red-600 font-medium" href="riwayat.php">
                                <i class="fas fa-exclamation-triangle mr-1"></i>
                                Pembayaran Ditolak (<?php echo $rejected_count; ?>)
                            </a></li>
                            <?php endif; ?>
                            <li><hr class="my-1"></li>
                            <li><a class="block px-4 py-2 hover:bg-gray-100" href="logout.php">Keluar</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li><a class="text-white hover:underline" href="login.php">Masuk</a></li>
                    <li><a class="text-white hover:underline" href="register.php">Daftar</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-blue-500 to-purple-500 py-16">
        <div class="container mx-auto flex flex-col md:flex-row items-center px-4 gap-8">
            <div class="md:w-1/2 text-center md:text-left">
                <h1 class="text-5xl font-extrabold text-white mb-4 leading-tight drop-shadow">Sewa Mobil Terpercaya</h1>
                <p class="text-lg text-blue-100 mb-6">Nikmati perjalanan Anda dengan mobil berkualitas tinggi. Proses sewa yang mudah dan aman dengan berbagai metode pembayaran.</p>
                <a href="mobil.php" class="inline-block bg-white text-blue-600 font-semibold px-6 py-3 rounded shadow hover:bg-blue-100 transition"><i class="fas fa-search mr-2"></i>Cari Mobil</a>
            </div>
            <div class="md:w-1/2 flex justify-center">
                <img src="assets/image/porce.jpeg" alt="Mobil Keren" class="rounded-xl shadow-2xl w-full max-w-md object-cover border-4 border-white">
            </div>
        </div>
    </section>

    <!-- Notifikasi Pembayaran Ditolak -->
    <?php if (isset($_SESSION['user_id'])): ?>
    <?php
    $user_id = $_SESSION['user_id'];
    // Gunakan query yang lebih sederhana dan aman
    $check_rejected_payments = mysqli_query($conn, "SELECT p.id, p.alasan_penolakan, p.created_at, s.kode_sewa, m.nama as nama_mobil 
                                                   FROM pembayaran p 
                                                   JOIN sewa s ON p.sewa_id = s.id 
                                                   JOIN mobil m ON s.mobil_id = m.id 
                                                   WHERE s.user_id = $user_id AND p.status = 'failed' 
                                                   AND p.alasan_penolakan IS NOT NULL AND p.alasan_penolakan != '' 
                                                   ORDER BY p.id DESC LIMIT 3");
    if ($check_rejected_payments && mysqli_num_rows($check_rejected_payments) > 0):
    ?>
    <section class="py-4">
        <div class="container mx-auto px-4">
            <div class="bg-red-50 border-l-4 border-red-400 p-4 rounded-lg">
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <i class="fas fa-exclamation-triangle text-red-400 text-xl"></i>
                    </div>
                    <div class="ml-3 flex-1">
                        <h3 class="text-lg font-medium text-red-800 mb-2">
                            <i class="fas fa-times-circle mr-2"></i>
                            Pembayaran Ditolak
                        </h3>
                        <div class="text-red-700">
                            <p class="mb-3">Anda memiliki pembayaran yang ditolak. Silakan periksa alasan penolakan dan lakukan pembayaran ulang jika diperlukan.</p>
                            <div class="space-y-2">
                                <?php while ($rejected = mysqli_fetch_assoc($check_rejected_payments)): ?>
                                <div class="bg-white p-3 rounded border border-red-200">
                                    <div class="flex justify-between items-start mb-2">
                                        <span class="font-medium text-gray-900"><?php echo $rejected['nama_mobil']; ?></span>
                                        <span class="text-sm text-gray-500"><?php echo $rejected['kode_sewa']; ?></span>
                                    </div>
                                    <div class="text-sm text-red-600 bg-red-50 p-2 rounded">
                                        <strong>Alasan Penolakan:</strong><br>
                                        <?php echo nl2br(htmlspecialchars($rejected['alasan_penolakan'])); ?>
                                    </div>
                                    <div class="mt-2 text-xs text-gray-500">
                                        Ditolak pada: <?php echo date('d/m/Y H:i', strtotime($rejected['created_at'])); ?>
                                    </div>
                                </div>
                                <?php endwhile; ?>
                            </div>
                            <div class="mt-4">
                                <a href="riwayat.php" class="inline-flex items-center px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-md hover:bg-red-700">
                                    <i class="fas fa-eye mr-2"></i>
                                    Lihat Semua Riwayat
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php endif; ?>
    <?php endif; ?>

    <!-- Demo Notifikasi (untuk testing) -->
    <?php if (isset($_SESSION['user_id']) && $_SESSION['role'] == 'user'): ?>
    <section class="py-4">
        <div class="container mx-auto px-4">
            <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded-lg">
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <i class="fas fa-info-circle text-yellow-400 text-xl"></i>
                    </div>
                    <div class="ml-3 flex-1">
                        <h3 class="text-lg font-medium text-yellow-800 mb-2">
                            <i class="fas fa-lightbulb mr-2"></i>
                            Demo Notifikasi Pembayaran Ditolak
                        </h3>
                        <div class="text-yellow-700">
                            <p class="mb-3">Ini adalah demo tampilan notifikasi pembayaran ditolak. Untuk melihat notifikasi yang sebenarnya, admin harus menolak pembayaran Anda.</p>
                            <div class="space-y-2">
                                <div class="bg-white p-3 rounded border border-yellow-200">
                                    <div class="flex justify-between items-start mb-2">
                                        <span class="font-medium text-gray-900">Toyota Fortuner</span>
                                        <span class="text-sm text-gray-500">SEW202507184850</span>
                                    </div>
                                    <div class="text-sm text-red-600 bg-red-50 p-2 rounded">
                                        <strong>Alasan Penolakan:</strong><br>
                                        Bukti pembayaran tidak jelas dan tidak sesuai dengan nominal yang dibayarkan. Mohon upload ulang bukti pembayaran yang lebih jelas.
                                    </div>
                                    <div class="mt-2 text-xs text-gray-500">
                                        Ditolak pada: 18/07/2025 14:30
                                    </div>
                                </div>
                            </div>
                            <div class="mt-4 space-x-2">
                                <a href="create_test_data.php" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700">
                                    <i class="fas fa-plus mr-2"></i>
                                    Buat Data Testing
                                </a>
                                <a href="debug_notifikasi.php" class="inline-flex items-center px-4 py-2 bg-gray-600 text-white text-sm font-medium rounded-md hover:bg-gray-700">
                                    <i class="fas fa-bug mr-2"></i>
                                    Debug Notifikasi
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Mobil Unggulan -->
    <section class="py-12">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-10 text-gray-800">Mobil Unggulan</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">
                <?php
                $query = "SELECT * FROM mobil WHERE status = 'tersedia' ORDER BY id DESC LIMIT 6";
                $result = mysqli_query($conn, $query);
                while ($mobil = mysqli_fetch_assoc($result)):
                $gambar = $mobil['gambar'];
                if (filter_var($gambar, FILTER_VALIDATE_URL)) {
                    $src = $gambar;
                } else {
                    $src = 'assets/image/' . $gambar;
                }
                ?>
                <div class="bg-white rounded-xl shadow-lg overflow-hidden flex flex-col hover:scale-105 transition-transform">
                    <img src="<?php echo $src; ?>" alt="Mobil" class="h-48 w-full object-cover">
                    <div class="p-5 flex-1 flex flex-col">
                        <h5 class="text-xl font-semibold mb-2 text-blue-700"><?php echo $mobil['nama']; ?></h5>
                        <p class="text-gray-500 mb-4 flex-1"><?php echo $mobil['deskripsi']; ?></p>
                        <div class="flex justify-between items-center mb-3">
                            <span class="inline-block bg-green-100 text-green-700 text-xs px-3 py-1 rounded-full"><?php echo $mobil['status']; ?></span>
                            <span class="font-bold text-blue-600">Rp <?php echo number_format($mobil['harga_per_hari']); ?>/hari</span>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>

    <!-- Fitur Keunggulan -->
    <section class="bg-blue-50 py-12">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-10 text-blue-700">Mengapa Memilih Kami?</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center">
                    <div class="flex justify-center mb-4"><i class="fas fa-shield-alt fa-3x text-blue-600"></i></div>
                    <h4 class="text-xl font-semibold mb-2">Terpercaya</h4>
                    <p class="text-gray-600">Mobil berkualitas tinggi dengan perawatan rutin</p>
                </div>
                <div class="text-center">
                    <div class="flex justify-center mb-4"><i class="fas fa-credit-card fa-3x text-blue-600"></i></div>
                    <h4 class="text-xl font-semibold mb-2">Pembayaran Mudah</h4>
                    <p class="text-gray-600">Berbagai metode pembayaran yang aman dan nyaman</p>
                </div>
                <div class="text-center">
                    <div class="flex justify-center mb-4"><i class="fas fa-headset fa-3x text-blue-600"></i></div>
                    <h4 class="text-xl font-semibold mb-2">Layanan 24/7</h4>
                    <p class="text-gray-600">Dukungan pelanggan yang siap membantu Anda</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-blue-700 text-white py-8 mt-10">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row justify-between items-center md:items-start gap-8">
                <div>
                    <h5 class="text-xl font-bold mb-2">Rental Mobil</h5>
                    <p class="text-blue-100">Layanan sewa mobil terpercaya dengan harga terjangkau</p>
                </div>
                <div class="text-right">
                    <h5 class="text-xl font-bold mb-2">Kontak</h5>
                    <p class="text-blue-100">
                        <i class="fas fa-phone"></i> +62 856 8001 493<br>
                        <i class="fas fa-envelope"></i> rentalcemil@gmail.com
                    </p>
                </div>
            </div>
            <hr class="my-6 border-blue-300">
            <div class="text-center text-blue-100">
                <p>&copy; 2024 Rental Mobil. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html> 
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

// Proses hapus mobil
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $query = "DELETE FROM mobil WHERE id = $id";
    if (mysqli_query($conn, $query)) {
        $success = 'Mobil berhasil dihapus!';
    } else {
        $error = 'Error menghapus mobil!';
    }
}

// Proses tambah/edit mobil
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $nama = isset($_POST['nama']) ? clean_input($_POST['nama']) : '';
        $merk = isset($_POST['merk']) ? clean_input($_POST['merk']) : '';
        $model = isset($_POST['model']) ? clean_input($_POST['model']) : '';
        $tahun = isset($_POST['tahun']) ? (int)$_POST['tahun'] : 0;
        $plat_nomor = isset($_POST['plat_nomor']) ? clean_input($_POST['plat_nomor']) : '';
        $warna = isset($_POST['warna']) ? clean_input($_POST['warna']) : '';
        $kapasitas = isset($_POST['kapasitas']) ? (int)$_POST['kapasitas'] : 0;
        $transmisi = isset($_POST['transmisi']) ? clean_input($_POST['transmisi']) : '';
        $bahan_bakar = isset($_POST['bahan_bakar']) ? clean_input($_POST['bahan_bakar']) : '';
        $harga_per_hari = isset($_POST['harga_per_hari']) ? (float)$_POST['harga_per_hari'] : 0;
        $deskripsi = isset($_POST['deskripsi']) ? clean_input($_POST['deskripsi']) : '';
        $status = isset($_POST['status']) ? clean_input($_POST['status']) : '';
    
    $gambar = '';
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $upload_result = upload_file($_FILES['gambar'], '../assets/image');
        if ($upload_result) {
            $gambar = $upload_result;
        }
    }
    
    if (isset($_POST['id'])) {
        // Update mobil
        $id = (int)$_POST['id'];
        $gambar_sql = $gambar ? ", gambar='$gambar'" : '';
        $query = "UPDATE mobil SET nama='$nama', merk='$merk', model='$model', tahun=$tahun, 
                 plat_nomor='$plat_nomor', warna='$warna', kapasitas=$kapasitas, transmisi='$transmisi', 
                 bahan_bakar='$bahan_bakar', harga_per_hari=$harga_per_hari, deskripsi='$deskripsi', 
                 status='$status' $gambar_sql WHERE id=$id";
        if (mysqli_query($conn, $query)) {
            $success = 'Mobil berhasil diupdate!';
        } else {
            $error = 'Error mengupdate mobil!';
        }
    } else {
        // Tambah mobil baru
        $query = "INSERT INTO mobil (nama, merk, model, tahun, plat_nomor, warna, kapasitas, 
                 transmisi, bahan_bakar, harga_per_hari, deskripsi, gambar, status) 
                 VALUES ('$nama', '$merk', '$model', $tahun, '$plat_nomor', '$warna', $kapasitas, 
                 '$transmisi', '$bahan_bakar', $harga_per_hari, '$deskripsi', '$gambar', '$status')";
        if (mysqli_query($conn, $query)) {
            $success = 'Mobil berhasil ditambahkan!';
        } else {
            $error = 'Error menambahkan mobil!';
        }
    }
}

// Ambil data mobil untuk edit
$edit_mobil = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $edit_mobil = get_mobil_data($id);
}

// Ambil semua data mobil
$query = "SELECT * FROM mobil ORDER BY nama ASC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mobil - Rental Mobil</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-blue-600 py-4 shadow">
        <div class="container mx-auto flex justify-between items-center px-4">
            <a class="text-white text-2xl font-bold flex items-center gap-2" href="index.php">
                <i class="fas fa-car"></i> Rental Mobil
            </a>
            <ul class="flex gap-6 text-white font-medium">
                <li><a href="index.php" class="hover:underline">Beranda</a></li>
                <li><a href="mobil.php" class="hover:underline font-bold underline">Mobil</a></li>
                <?php if (is_logged_in()): ?>
                    <?php if (is_admin()): ?>
                        <li><a href="admin/dashboard.php" class="hover:underline">Dashboard Admin</a></li>
                    <?php endif; ?>
                <?php endif; ?>
            </ul>
            <ul class="flex gap-4 items-center">
                <?php if (is_logged_in()): ?>
                    <li class="relative group">
                        <button class="flex items-center gap-2 text-white focus:outline-none">
                            <i class="fas fa-user"></i> <?php echo get_user_name(); ?>
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                        </button>
                        <ul class="absolute right-0 mt-2 w-40 bg-white rounded shadow-lg hidden group-hover:block z-10">
                            <li><a class="block px-4 py-2 hover:bg-gray-100" href="profile.php">Profil</a></li>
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

    <!-- Content -->
    <div class="container mx-auto px-4 py-10">
        <h2 class="text-3xl font-bold mb-8 text-gray-800 text-center">Daftar Mobil Tersedia</h2>

        <!-- Filter Section -->
        <form method="GET" class="bg-white rounded-xl shadow p-6 mb-10 flex flex-col md:flex-row gap-4 md:gap-8 items-end justify-center">
            <div>
                <label for="merk" class="block mb-1 font-medium text-gray-700">Merk</label>
                <select class="w-48 rounded border-gray-300" id="merk" name="merk">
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
            <div>
                <label for="transmisi" class="block mb-1 font-medium text-gray-700">Transmisi</label>
                <select class="w-48 rounded border-gray-300" id="transmisi" name="transmisi">
                    <option value="">Semua</option>
                    <option value="Manual" <?php if(isset($_GET['transmisi']) && $_GET['transmisi']=='Manual') echo 'selected'; ?>>Manual</option>
                    <option value="Automatic" <?php if(isset($_GET['transmisi']) && $_GET['transmisi']=='Automatic') echo 'selected'; ?>>Automatic</option>
                </select>
            </div>
            <div>
                <label for="harga_min" class="block mb-1 font-medium text-gray-700">Harga Min</label>
                <input type="number" class="w-32 rounded border-gray-300" id="harga_min" name="harga_min" placeholder="Rp" value="<?php echo isset($_GET['harga_min']) ? $_GET['harga_min'] : ''; ?>">
            </div>
            <div>
                <label for="harga_max" class="block mb-1 font-medium text-gray-700">Harga Max</label>
                <input type="number" class="w-32 rounded border-gray-300" id="harga_max" name="harga_max" placeholder="Rp" value="<?php echo isset($_GET['harga_max']) ? $_GET['harga_max'] : ''; ?>">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white font-semibold px-5 py-2 rounded shadow flex items-center gap-2">
                    <i class="fas fa-search"></i> Filter
                </button>
                <a href="mobil.php" class="bg-gray-400 hover:bg-gray-500 text-white font-semibold px-5 py-2 rounded shadow flex items-center gap-2">
                    <i class="fas fa-rotate-left"></i> Reset
                </a>
            </div>
        </form>

        <div class="flex flex-col md:flex-row gap-8 items-start">
            <!-- Grid Mobil -->
            <div class="flex-1">
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-2 gap-8">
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
                    $gambar_path = "../assets/image/" . ($mobil['gambar'] ? $mobil['gambar'] : 'default.jpg');
            ?>
            <div class="bg-white rounded-xl shadow-lg overflow-hidden flex flex-col hover:scale-105 transition-transform">
                <img src="<?php echo $gambar_path; ?>" alt="<?php echo $mobil['nama']; ?>" class="h-56 w-full object-cover">
                <div class="p-5 flex-1 flex flex-col">
                    <h5 class="text-xl font-semibold mb-2 text-blue-700"><?php echo $mobil['nama']; ?></h5>
                    <p class="text-gray-500 mb-4 flex-1"><?php echo $mobil['deskripsi']; ?></p>
                    <div class="flex justify-between items-center mb-3">
                        <span class="inline-block bg-green-100 text-green-700 text-xs px-3 py-1 rounded-full"><?php echo $mobil['status']; ?></span>
                        <span class="font-bold text-blue-600"><?php echo format_rupiah($mobil['harga_per_hari']); ?>/hari</span>
                    </div>
                    <div class="grid grid-cols-2 gap-2 text-sm text-gray-600 mb-3">
                        <div>
                            <span class="block font-medium">Merk</span>
                            <span><?php echo $mobil['merk']; ?></span>
                        </div>
                        <div>
                            <span class="block font-medium">Tahun</span>
                            <span><?php echo $mobil['tahun']; ?></span>
                        </div>
                        <div>
                            <span class="block font-medium">Transmisi</span>
                            <span><?php echo $mobil['transmisi']; ?></span>
                        </div>
                        <div>
                            <span class="block font-medium">Kapasitas</span>
                            <span><?php echo $mobil['kapasitas']; ?> Orang</span>
                        </div>
                    </div>
                    <div class="flex gap-2 mt-2">
                        <a href="mobil.php?edit=<?php echo $mobil['id']; ?>" class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 rounded"><i class="fas fa-edit"></i> Edit</a>
                        <a href="mobil.php?delete=<?php echo $mobil['id']; ?>" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded" onclick="return confirm('Yakin ingin menghapus mobil ini?')"><i class="fas fa-trash"></i> Hapus</a>
                    </div>
                        </div>
                    </div>
                    <?php endwhile; else: ?>
                        <div class="col-span-2 text-center text-gray-500 text-lg py-10">
                            Tidak ada mobil yang sesuai filter.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <!-- Form Tambah/Edit Mobil di samping -->
            <?php if (is_admin()): ?>
            <div class="w-full md:w-80 lg:w-72 xl:w-64">
                <div class="bg-white rounded-xl shadow p-6">
                    <button id="showFormBtn" type="button" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2 rounded shadow w-full mb-4">
                        <i class="fas fa-plus"></i> Tambah Mobil
                    </button>
                    <div id="formTambahMobil" style="display:none;">
                        <h3 class="text-xl font-bold mb-4 text-center"><?php echo $edit_mobil ? 'Edit Mobil' : 'Tambah Mobil'; ?></h3>
                        <form method="POST" enctype="multipart/form-data">
                            <?php if ($edit_mobil): ?>
                                <input type="hidden" name="id" value="<?php echo $edit_mobil['id']; ?>">
                            <?php endif; ?>
                            <div class="mb-4">
                                <label for="nama" class="form-label font-semibold">Nama Mobil</label>
                                <input type="text" class="form-control w-full" id="nama" name="nama" value="<?php echo $edit_mobil['nama'] ?? ''; ?>" required>
                            </div>
                            <div class="mb-4">
                                <label for="merk" class="form-label font-semibold">Merk</label>
                                <input type="text" class="form-control w-full" id="merk" name="merk" value="<?php echo $edit_mobil['merk'] ?? ''; ?>" required>
                            </div>
                            <div class="mb-4">
                                <label for="model" class="form-label font-semibold">Model</label>
                                <input type="text" class="form-control w-full" id="model" name="model" value="<?php echo $edit_mobil['model'] ?? ''; ?>" required>
                            </div>
                            <div class="mb-4">
                                <label for="tahun" class="form-label font-semibold">Tahun</label>
                                <input type="number" class="form-control w-full" id="tahun" name="tahun" value="<?php echo $edit_mobil['tahun'] ?? ''; ?>" required>
                            </div>
                            <div class="mb-4">
                                <label for="plat_nomor" class="form-label font-semibold">Plat Nomor</label>
                                <input type="text" class="form-control w-full" id="plat_nomor" name="plat_nomor" value="<?php echo $edit_mobil['plat_nomor'] ?? ''; ?>" required>
                            </div>
                            <div class="mb-4">
                                <label for="warna" class="form-label font-semibold">Warna</label>
                                <input type="text" class="form-control w-full" id="warna" name="warna" value="<?php echo $edit_mobil['warna'] ?? ''; ?>" required>
                            </div>
                            <div class="mb-4">
                                <label for="kapasitas" class="form-label font-semibold">Kapasitas</label>
                                <input type="number" class="form-control w-full" id="kapasitas" name="kapasitas" value="<?php echo $edit_mobil['kapasitas'] ?? ''; ?>" required>
                            </div>
                            <div class="mb-4">
                                <label for="transmisi" class="form-label font-semibold">Transmisi</label>
                                <input type="text" class="form-control w-full" id="transmisi" name="transmisi" value="<?php echo $edit_mobil['transmisi'] ?? ''; ?>" required>
                            </div>
                            <div class="mb-4">
                                <label for="bahan_bakar" class="form-label font-semibold">Bahan Bakar</label>
                                <input type="text" class="form-control w-full" id="bahan_bakar" name="bahan_bakar" value="<?php echo $edit_mobil['bahan_bakar'] ?? ''; ?>" required>
                            </div>
                            <div class="mb-4">
                                <label for="harga_per_hari" class="form-label font-semibold">Harga Per Hari</label>
                                <input type="number" class="form-control w-full" id="harga_per_hari" name="harga_per_hari" value="<?php echo $edit_mobil['harga_per_hari'] ?? ''; ?>" required>
                            </div>
                            <div class="mb-4">
                                <label for="deskripsi" class="form-label font-semibold">Deskripsi</label>
                                <textarea class="form-control w-full" id="deskripsi" name="deskripsi" rows="3" required><?php echo $edit_mobil['deskripsi'] ?? ''; ?></textarea>
                            </div>
                            <div class="mb-4">
                                <label for="status" class="form-label font-semibold">Status</label>
                                <input type="text" class="form-control w-full" id="status" name="status" value="<?php echo $edit_mobil['status'] ?? ''; ?>" required>
                            </div>
                            <div class="mb-4">
                                <label for="gambar" class="form-label font-semibold">Gambar Mobil</label>
                                <input type="file" class="form-control w-full" id="gambar" name="gambar">
                                <?php if(isset($edit_mobil) && $edit_mobil['gambar']): ?>
                                    <img src="../assets/image/<?php echo $edit_mobil['gambar']; ?>" alt="Gambar Mobil" style="max-width:100px; margin-top:10px;">
                                <?php endif; ?>
                            </div>
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2 rounded shadow mt-2 w-full max-w-xs mx-auto block">
                                <?php echo $edit_mobil ? 'Update' : 'Tambah'; ?> Mobil
                            </button>
                        </form>
                    </div>
                    <script>
                        const showFormBtn = document.getElementById('showFormBtn');
                        const formTambahMobil = document.getElementById('formTambahMobil');
                        showFormBtn.addEventListener('click', function() {
                            if(formTambahMobil.style.display === 'none') {
                                formTambahMobil.style.display = 'block';
                            } else {
                                formTambahMobil.style.display = 'none';
                            }
                        });
                    </script>
                </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html> 
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fix Database - Alasan Penolakan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4>Memperbaiki Database - Menambahkan Kolom Alasan Penolakan</h4>
                    </div>
                    <div class="card-body">
                        <?php
                        // Konfigurasi Database
                        $host = 'localhost';
                        $username = 'root';
                        $password = '';
                        $database = 'rental_mobil';

                        try {
                            // Membuat koneksi
                            $conn = mysqli_connect($host, $username, $password, $database);

                            // Cek koneksi
                            if (!$conn) {
                                throw new Exception("Koneksi gagal: " . mysqli_connect_error());
                            }

                            echo "<p style='color: green;'>✓ Koneksi ke database berhasil</p>";

                            // Cek apakah kolom alasan_penolakan sudah ada
                            $check_column = mysqli_query($conn, "SHOW COLUMNS FROM pembayaran LIKE 'alasan_penolakan'");
                            if (mysqli_num_rows($check_column) == 0) {
                                // Tambahkan kolom alasan_penolakan
                                $sql = "ALTER TABLE pembayaran ADD COLUMN alasan_penolakan TEXT AFTER bukti_pembayaran";
                                if (mysqli_query($conn, $sql)) {
                                    echo "<p style='color: green;'>✓ Kolom 'alasan_penolakan' berhasil ditambahkan ke tabel pembayaran</p>";
                                } else {
                                    echo "<p style='color: red;'>✗ Error menambahkan kolom alasan_penolakan: " . mysqli_error($conn) . "</p>";
                                }
                            } else {
                                echo "<p style='color: blue;'>ℹ Kolom 'alasan_penolakan' sudah ada</p>";
                            }

                            mysqli_close($conn);
                            
                        } catch (Exception $e) {
                            echo "<p style='color: red;'>✗ Error: " . $e->getMessage() . "</p>";
                        }
                        ?>
                        
                        <hr>
                        <div class="text-center">
                            <a href="admin/sewa.php" class="btn btn-primary">Kembali ke Kelola Sewa</a>
                            <a href="admin/dashboard.php" class="btn btn-secondary">Dashboard Admin</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html> 
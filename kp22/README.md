# Aplikasi Peminjaman Mobil

Aplikasi web untuk sistem peminjaman mobil dengan fitur pembayaran, struk, dan manajemen admin.

## Fitur Utama

### 🚗 Manajemen Mobil
- Daftar mobil yang tersedia
- Detail mobil dengan gambar
- Filter berdasarkan merk, transmisi, dan harga
- Status mobil (tersedia/disewa/maintenance)

### 👥 Sistem User
- Registrasi dan login user
- Role-based access control (admin/user)
- Profil user dengan data lengkap

### 📅 Sistem Peminjaman
- Form pemesanan mobil
- Validasi ketersediaan mobil
- Perhitungan otomatis total harga
- Status sewa (pending/confirmed/ongoing/completed/cancelled)

### 💳 Sistem Pembayaran
- Multiple metode pembayaran:
  - Cash
  - Transfer Bank
  - E-Wallet
  - Credit Card
- Upload bukti pembayaran
- Verifikasi pembayaran oleh admin
- **Alasan penolakan pembayaran** - Admin dapat memberikan alasan detail saat menolak pembayaran
- Notifikasi alasan penolakan di halaman user

### �� Struk Pembayaran
- Generate struk otomatis
- Format struk yang profesional
- Fitur cetak struk
- Nomor struk unik

### ⚙️ Dashboard Admin
- Statistik lengkap (total mobil, users, sewa, pendapatan)
- Manajemen mobil
- Manajemen users
- Manajemen sewa
- Verifikasi pembayaran
- Laporan keuangan

### 🚫 Fitur Alasan Penolakan Pembayaran
- **Form Input Alasan**: Admin wajib mengisi alasan saat menolak pembayaran
- **Tampilan di Admin Panel**: 
  - Daftar pembayaran dengan preview alasan penolakan
  - Modal untuk melihat alasan lengkap
  - Halaman verifikasi dengan tampilan alasan yang jelas
- **Notifikasi User**:
  - Badge notifikasi di navbar user
  - Notifikasi di halaman utama untuk pembayaran yang ditolak
  - Tampilan detail alasan di halaman riwayat
  - Alert khusus di halaman riwayat sewa
- **Konsistensi Data**: Alasan penolakan tersimpan di database dan ditampilkan di semua halaman terkait

## Instalasi

### 1. Persyaratan Sistem
- PHP 7.4 atau lebih tinggi
- MySQL 5.7 atau lebih tinggi
- Web server (Apache/Nginx)
- Extension PHP: mysqli, gd, fileinfo

### 2. Setup Database
1. Buat database MySQL dengan nama `rental_mobil`
2. Import file `database.sql` ke database
3. Atau jalankan file `setup_database.php` untuk setup otomatis

### 3. Konfigurasi
1. Edit file `config/database.php`
2. Sesuaikan konfigurasi database:
   ```php
   $host = 'localhost';
   $username = 'root';
   $password = '';
   $database = 'rental_mobil';
   ```

### 4. Setup Folder
1. Buat folder `uploads/` di root direktori
2. Buat folder `uploads/bukti_pembayaran/` di dalam folder uploads
3. Pastikan folder memiliki permission write (777)

### 5. Setup Otomatis (Direkomendasikan)
1. Akses `http://localhost/kp22/setup_database.php`
2. Ikuti instruksi yang muncul
3. Setup akan membuat database, tabel, dan data awal secara otomatis

## Login Default

### Admin
- **Username:** admin
- **Password:** password

### User
- Daftar sebagai user baru melalui halaman registrasi

## Struktur File

```
kp22/
├── admin/
│   ├── dashboard.php
│   ├── mobil.php
│   ├── users.php
│   ├── sewa.php
│   ├── pembayaran.php
│   └── laporan.php
├── assets/
│   ├── css/
│   │   └── style.css
│   └── images/
├── config/
│   └── database.php
├── includes/
│   └── functions.php
├── uploads/
│   └── bukti_pembayaran/
├── index.php
├── login.php
├── register.php
├── logout.php
├── mobil.php
├── sewa_mobil.php
├── pembayaran.php
├── upload_bukti.php
├── struk.php
├── riwayat.php
├── setup_database.php
├── setup_tables.php
├── database.sql
└── README.md
```

## Cara Penggunaan

### Untuk User
1. **Registrasi/Login**
   - Daftar akun baru atau login dengan akun yang ada

2. **Sewa Mobil**
   - Lihat daftar mobil di halaman "Mobil"
   - Pilih mobil yang diinginkan
   - Klik "Sewa Sekarang"
   - Isi form pemesanan
   - Pilih metode pembayaran

3. **Pembayaran**
   - Pilih metode pembayaran
   - Upload bukti pembayaran (jika diperlukan)
   - Tunggu verifikasi admin

4. **Struk**
   - Cetak struk setelah pembayaran berhasil
   - Simpan sebagai bukti transaksi

### Untuk Admin
1. **Login Admin**
   - Login dengan akun admin

2. **Dashboard**
   - Lihat statistik aplikasi
   - Monitor sewa pending
   - Monitor pembayaran pending

3. **Manajemen Data**
   - Kelola data mobil
   - Kelola data users
   - Kelola data sewa
   - Verifikasi pembayaran

## Keamanan

- Password di-hash menggunakan bcrypt
- Validasi input untuk mencegah SQL injection
- Session management yang aman
- Role-based access control
- File upload validation

## Troubleshooting

### Error Database
Jika muncul error "Unknown database 'rental_mobil'":
1. Jalankan `setup_database.php`
2. Atau buat database manual di phpMyAdmin

### Error Upload File
Jika upload file gagal:
1. Pastikan folder `uploads/` dan `uploads/bukti_pembayaran/` ada
2. Pastikan permission folder adalah 777
3. Cek ukuran file (maksimal 5MB)

### Error Koneksi Database
Jika koneksi database gagal:
1. Cek konfigurasi di `config/database.php`
2. Pastikan MySQL server berjalan
3. Cek username dan password database

## Kontribusi

Untuk berkontribusi pada proyek ini:
1. Fork repository
2. Buat branch fitur baru
3. Commit perubahan
4. Push ke branch
5. Buat Pull Request

## Lisensi

Proyek ini dilisensikan di bawah MIT License.

## Kontak

Untuk pertanyaan atau dukungan:
- Email: info@rentalmobil.com
- Phone: +62 123 456 789

---

**Dibuat dengan ❤️ untuk sistem peminjaman mobil yang lebih baik** 
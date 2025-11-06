# 🔧 Troubleshooting Guide - Website Sekolah

## ❌ Error: "No connection could be made because the target machine actively refused it"

### Penyebab:
MySQL di XAMPP belum running atau belum di-start.

### Solusi:

#### 1️⃣ Start MySQL di XAMPP
1. Buka **XAMPP Control Panel**
2. Klik tombol **Start** pada baris **MySQL**
3. Tunggu sampai statusnya berubah jadi hijau
4. Refresh browser

#### 2️⃣ Cek Port MySQL
Jika MySQL tidak bisa start:
1. Buka XAMPP Control Panel
2. Klik **Config** → **my.ini**
3. Cari baris `port=3306`
4. Pastikan port 3306 tidak dipakai aplikasi lain
5. Atau ganti ke port lain (misal: 3307)

#### 3️⃣ Import Database
Jika MySQL sudah running tapi masih error:
1. Buka browser: `http://localhost/phpmyadmin`
2. Klik tab **Import**
3. Pilih file `database.sql` dari folder project
4. Klik **Go**

---

## ❌ Error: "Access denied for user 'root'@'localhost'"

### Solusi:
1. Buka `config/db.php`
2. Cek username dan password:
   ```php
   define('DB_USER', 'root');
   define('DB_PASS', ''); // Kosongkan jika tidak ada password
   ```
3. Jika ada password, masukkan password MySQL Anda

---

## ❌ Error: "Unknown database 'sekolah_db'"

### Solusi:
Database belum dibuat. Import database:
1. Buka `http://localhost/phpmyadmin`
2. Klik **New** untuk buat database baru
3. Nama database: `sekolah_db`
4. Collation: `utf8mb4_general_ci`
5. Klik **Create**
6. Klik tab **Import**
7. Pilih file `database.sql`
8. Klik **Go**

---

## ❌ Error: "Call to undefined function imagecreatefrompng()"

### Solusi:
Extension GD belum aktif:
1. Buka `C:\xampp\php\php.ini`
2. Cari baris `;extension=gd`
3. Hapus tanda `;` menjadi `extension=gd`
4. Save file
5. Restart Apache di XAMPP

---

## ❌ Error: "Forbidden - You don't have permission to access"

### Solusi:
1. Pastikan file `.htaccess` ada di folder `public/`
2. Pastikan mod_rewrite aktif di Apache
3. Buka `C:\xampp\apache\conf\httpd.conf`
4. Cari dan uncomment: `LoadModule rewrite_module modules/mod_rewrite.so`
5. Restart Apache

---

## ❌ Gambar Tidak Muncul

### Solusi:
1. Pastikan folder `public/uploads/` ada
2. Buat subfolder:
   - `public/uploads/news/`
   - `public/uploads/gallery/`
   - `public/uploads/documents/`
   - `public/uploads/teachers/`
   - `public/uploads/staff/`
   - `public/uploads/settings/`
3. Pastikan file `.htaccess` ada di `public/uploads/`

---

## ❌ Login Admin Tidak Bisa

### Solusi:
1. Pastikan database sudah di-import
2. Login default:
   - Email: `admin@sekolah.com`
   - Password: `admin123`
3. Jika lupa password, jalankan SQL:
   ```sql
   UPDATE users SET password = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi' WHERE email = 'admin@sekolah.com';
   ```
   Password akan reset ke: `admin123`

---

## ❌ Halaman Blank/Putih

### Solusi:
1. Aktifkan error reporting
2. Buka `config/app.php`
3. Tambahkan di awal file:
   ```php
   error_reporting(E_ALL);
   ini_set('display_errors', 1);
   ```
4. Refresh browser untuk lihat error detail

---

## ❌ CSS/JS Tidak Load

### Solusi:
1. Cek BASE_URL di `config/app.php`
2. Pastikan sesuai dengan URL Anda:
   ```php
   define('BASE_URL', 'http://localhost/sekolah');
   ```
3. Jika folder berbeda, sesuaikan:
   ```php
   define('BASE_URL', 'http://localhost/nama_folder_anda');
   ```

---

## ✅ Checklist Instalasi

Pastikan semua ini sudah dilakukan:

- [ ] XAMPP sudah terinstall
- [ ] Apache sudah running (hijau di XAMPP)
- [ ] MySQL sudah running (hijau di XAMPP)
- [ ] Database `sekolah_db` sudah dibuat
- [ ] File `database.sql` sudah di-import
- [ ] Extension GD sudah aktif (untuk upload gambar)
- [ ] Folder `public/uploads/` sudah ada
- [ ] BASE_URL di `config/app.php` sudah benar
- [ ] Bisa login dengan `admin@sekolah.com` / `admin123`

---

## 📞 Masih Ada Masalah?

### Langkah Debug:
1. Cek error log Apache: `C:\xampp\apache\logs\error.log`
2. Cek error log PHP: `C:\xampp\php\logs\php_error_log`
3. Aktifkan display_errors di `php.ini`
4. Gunakan browser console (F12) untuk cek error JavaScript

### Test Koneksi Database:
Buat file `test.php` di folder `public/`:
```php
<?php
$conn = new mysqli('localhost', 'root', '', 'sekolah_db');
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
echo "Koneksi berhasil!";
?>
```

Akses: `http://localhost/sekolah/test.php`

---

## 🎯 Quick Fix Commands

### Reset Database:
```sql
DROP DATABASE IF EXISTS sekolah_db;
CREATE DATABASE sekolah_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE sekolah_db;
SOURCE database.sql;
```

### Reset Admin Password:
```sql
UPDATE users SET password = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi' WHERE email = 'admin@sekolah.com';
```

---

**Semoga membantu! 🚀**

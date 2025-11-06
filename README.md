# Website Sekolah - PHP Native

Website sekolah lengkap dengan fitur admin panel, dibangun menggunakan PHP native dengan arsitektur MVC sederhana.

## Fitur

### Fitur Publik
- **Beranda** - Menampilkan berita terbaru, pengumuman, dan agenda
- **Berita** - Sistem berita dengan kategori, tag, dan pencarian
- **Pengumuman** - Pengumuman sekolah
- **Agenda/Event** - Kalender event sekolah
- **Profil Sekolah** - Informasi profil, visi, misi
- **Guru & Staf** - Daftar guru dan staf sekolah
- **Galeri** - Galeri foto dengan lightbox
- **Dokumen** - Download dokumen sekolah
- **PPDB** - Form pendaftaran peserta didik baru
- **Kontak** - Form kontak dengan captcha
- **SEO Friendly** - Meta tags, sitemap.xml, robots.txt

### Fitur Admin
- **Dashboard** - Statistik dan ringkasan
- **Manajemen Berita** - CRUD berita dengan WYSIWYG editor
- **Manajemen Pengumuman** - CRUD pengumuman
- **Manajemen Halaman** - CRUD halaman statis
- **Manajemen Event** - CRUD event/agenda
- **Manajemen Galeri** - Upload dan kelola foto
- **Manajemen Dokumen** - Upload dan kelola dokumen
- **Manajemen Guru & Staf** - CRUD data guru dan staf
- **Manajemen PPDB** - Lihat dan kelola pendaftar, export CSV
- **Manajemen Kategori & Tag** - Kelola kategori dan tag
- **Manajemen User** - CRUD user dengan role (admin/editor)
- **Pengaturan Situs** - Konfigurasi website (logo, kontak, sosial media, dll)

## Teknologi

- PHP 7.4+ (native, tanpa framework)
- MySQL/MariaDB
- Bootstrap 5
- Font Awesome 6
- TinyMCE (WYSIWYG editor)
- jQuery (minimal)

## Instalasi

### Persyaratan
- XAMPP (atau server lokal lain dengan PHP & MySQL)
- PHP 7.4 atau lebih tinggi
- MySQL 5.7 atau lebih tinggi
- Extension PHP: mysqli, gd, fileinfo

### Langkah Instalasi

1. **Copy project ke htdocs**
   ```
   Copy folder web_sekolah ke C:\xampp\htdocs\
   ```

2. **Buat database**
   - Buka phpMyAdmin (http://localhost/phpmyadmin)
   - Import file `database.sql`
   - Database `sekolah_db` akan otomatis dibuat beserta data dummy

3. **Konfigurasi database**
   - Buka file `config/db.php`
   - Sesuaikan konfigurasi database jika perlu:
     ```php
     define('DB_HOST', 'localhost');
     define('DB_USER', 'root');
     define('DB_PASS', '');
     define('DB_NAME', 'sekolah_db');
     ```

4. **Konfigurasi base URL**
   - Buka file `config/app.php`
   - Sesuaikan BASE_URL:
     ```php
     define('BASE_URL', 'http://localhost/sekolah');
     ```

5. **Set permissions (Linux/Mac)**
   ```bash
   chmod -R 755 storage/
   chmod -R 755 storage/uploads/
   ```

6. **Buat folder uploads**
   ```
   storage/uploads/news/
   storage/uploads/gallery/
   storage/uploads/documents/
   storage/uploads/teachers/
   storage/uploads/staff/
   storage/uploads/settings/
   ```

7. **Akses website**
   - Frontend: http://localhost/sekolah
   - Admin: http://localhost/sekolah/admin

### Akun Default

**Admin:**
- Email: admin@sekolah.com
- Password: admin123

**Editor:**
- Email: editor@sekolah.com
- Password: admin123

## Struktur Folder

```
web_sekolah/
├── app/
│   ├── controllers/        # Controllers
│   │   ├── admin/         # Admin controllers
│   │   └── *.php          # Public controllers
│   ├── models/            # Models
│   ├── views/             # Views
│   │   ├── admin/         # Admin views
│   │   ├── layouts/       # Layouts
│   │   └── */             # Public views
│   └── helpers/           # Helper functions
├── config/                # Configuration files
│   ├── app.php           # App config
│   └── db.php            # Database config
├── public/               # Public accessible files
│   ├── admin/           # Admin entry point
│   ├── assets/          # CSS, JS, images
│   ├── .htaccess        # URL rewriting
│   ├── index.php        # Main entry point
│   └── robots.txt       # SEO
├── storage/             # Storage for uploads
│   └── uploads/         # Uploaded files
├── database.sql         # Database schema
└── README.md           # This file
```

## Fitur Keamanan

- **Password Hashing** - Menggunakan password_hash() PHP
- **Prepared Statements** - Mencegah SQL Injection
- **CSRF Protection** - Token CSRF pada form
- **XSS Protection** - Output sanitization dengan htmlspecialchars()
- **File Upload Validation** - Validasi tipe dan ukuran file
- **Session Management** - Session timeout dan secure cookies
- **Role-based Access** - Admin dan Editor roles

## Penggunaan

### Menambah Berita
1. Login ke admin panel
2. Klik menu "Berita"
3. Klik "Tambah Baru"
4. Isi form dan upload cover image
5. Pilih kategori dan tag
6. Klik "Simpan"

### Mengelola PPDB
1. Login ke admin panel
2. Klik menu "PPDB"
3. Lihat daftar pendaftar
4. Klik nama untuk melihat detail
5. Update status (pending/accepted/rejected)
6. Export ke CSV jika diperlukan

### Mengatur Website
1. Login sebagai admin
2. Klik menu "Pengaturan"
3. Isi informasi situs (nama, alamat, kontak, dll)
4. Upload logo dan favicon
5. Atur link sosial media
6. Klik "Simpan"

## Troubleshooting

### Error "Connection failed"
- Pastikan MySQL sudah running
- Cek konfigurasi database di `config/db.php`

### Error "Call to undefined function"
- Pastikan extension PHP yang diperlukan sudah aktif
- Cek php.ini untuk extension: mysqli, gd, fileinfo

### Upload file gagal
- Cek permissions folder storage/uploads/
- Cek php.ini untuk upload_max_filesize dan post_max_size
- Pastikan folder uploads sudah dibuat

### .htaccess tidak bekerja
- Pastikan mod_rewrite Apache sudah aktif
- Edit httpd.conf dan uncomment: LoadModule rewrite_module modules/mod_rewrite.so
- Restart Apache

## Pengembangan Lebih Lanjut

### Menambah Modul Baru
1. Buat model di `app/models/`
2. Buat controller di `app/controllers/` dan `app/controllers/admin/`
3. Buat view di `app/views/` dan `app/views/admin/`
4. Tambahkan routing di `public/index.php` dan `public/admin/index.php`
5. Tambahkan menu di sidebar admin

### Menambah Field Database
1. Buat migration SQL
2. Update model method
3. Update form di view
4. Update controller untuk handle field baru

## Lisensi

Free to use for educational purposes.

## Support

Untuk pertanyaan dan dukungan, silakan hubungi developer atau buat issue di repository.

## Credits

- Bootstrap 5 - https://getbootstrap.com
- Font Awesome - https://fontawesome.com
- TinyMCE - https://www.tiny.cloud

---

Dibuat dengan ❤️ untuk pendidikan

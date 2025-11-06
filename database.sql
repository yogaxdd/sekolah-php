-- ============================================
-- Database Schema for School Website
-- ============================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+07:00";

-- Create Database
CREATE DATABASE IF NOT EXISTS `sekolah_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `sekolah_db`;

-- ============================================
-- Table: users
-- ============================================
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','editor') NOT NULL DEFAULT 'editor',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `idx_role` (`role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: categories
-- ============================================
CREATE TABLE `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `type` enum('news','doc') NOT NULL DEFAULT 'news',
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug_type` (`slug`, `type`),
  KEY `idx_type` (`type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: posts
-- ============================================
CREATE TABLE `posts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `excerpt` text,
  `content` longtext,
  `cover_path` varchar(255) DEFAULT NULL,
  `status` enum('draft','publish') NOT NULL DEFAULT 'draft',
  `type` enum('news','announcement','page') NOT NULL DEFAULT 'news',
  `author_id` int(11) NOT NULL,
  `published_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `idx_status_type` (`status`, `type`),
  KEY `idx_published_at` (`published_at`),
  KEY `fk_author` (`author_id`),
  FULLTEXT KEY `ft_search` (`title`, `content`),
  CONSTRAINT `fk_posts_author` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: post_category
-- ============================================
CREATE TABLE `post_category` (
  `post_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  PRIMARY KEY (`post_id`, `category_id`),
  KEY `fk_category` (`category_id`),
  CONSTRAINT `fk_post_category_post` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_post_category_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: tags
-- ============================================
CREATE TABLE `tags` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `slug` varchar(50) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: post_tag
-- ============================================
CREATE TABLE `post_tag` (
  `post_id` int(11) NOT NULL,
  `tag_id` int(11) NOT NULL,
  PRIMARY KEY (`post_id`, `tag_id`),
  KEY `fk_tag` (`tag_id`),
  CONSTRAINT `fk_post_tag_post` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_post_tag_tag` FOREIGN KEY (`tag_id`) REFERENCES `tags` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: events
-- ============================================
CREATE TABLE `events` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `start_at` datetime NOT NULL,
  `end_at` datetime NOT NULL,
  `location` varchar(255) DEFAULT NULL,
  `description` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_start_at` (`start_at`),
  KEY `idx_end_at` (`end_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: media
-- ============================================
CREATE TABLE `media` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `path` varchar(255) NOT NULL,
  `module` varchar(50) NOT NULL,
  `alt` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_module` (`module`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: documents
-- ============================================
CREATE TABLE `documents` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `downloads_count` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_doc_category` (`category_id`),
  KEY `idx_downloads` (`downloads_count`),
  CONSTRAINT `fk_documents_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: teachers
-- ============================================
CREATE TABLE `teachers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `subject` varchar(100) DEFAULT NULL,
  `photo_path` varchar(255) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: staff
-- ============================================
CREATE TABLE `staff` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `position` varchar(100) DEFAULT NULL,
  `photo_path` varchar(255) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: applicants
-- ============================================
CREATE TABLE `applicants` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` text,
  `previous_school` varchar(255) DEFAULT NULL,
  `note` text,
  `status` enum('pending','accepted','rejected') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_status` (`status`),
  KEY `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: settings
-- ============================================
CREATE TABLE `settings` (
  `key` varchar(50) NOT NULL,
  `value` text,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Insert Dummy Data
-- ============================================

-- Insert default admin user (password: admin123)
INSERT INTO `users` (`name`, `email`, `password`, `role`) VALUES
('Administrator', 'admin@sekolah.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Editor User', 'editor@sekolah.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'editor');

-- Insert categories
INSERT INTO `categories` (`name`, `slug`, `type`) VALUES
('Akademik', 'akademik', 'news'),
('Prestasi', 'prestasi', 'news'),
('Kegiatan', 'kegiatan', 'news'),
('Pengumuman Umum', 'pengumuman-umum', 'news'),
('Dokumen Akademik', 'dokumen-akademik', 'doc'),
('Dokumen Administrasi', 'dokumen-administrasi', 'doc');

-- Insert tags
INSERT INTO `tags` (`name`, `slug`) VALUES
('Pendidikan', 'pendidikan'),
('Lomba', 'lomba'),
('Ekstrakurikuler', 'ekstrakurikuler'),
('PPDB', 'ppdb'),
('Ujian', 'ujian');

-- Insert sample posts (news)
INSERT INTO `posts` (`title`, `slug`, `excerpt`, `content`, `status`, `type`, `author_id`, `published_at`) VALUES
('Pembukaan Tahun Ajaran Baru 2024/2025', 'pembukaan-tahun-ajaran-baru-2024-2025', 'Sekolah kami dengan bangga mengumumkan pembukaan tahun ajaran baru 2024/2025.', '<p>Sekolah kami dengan bangga mengumumkan pembukaan tahun ajaran baru 2024/2025. Kegiatan akan dimulai pada tanggal 15 Juli 2024 dengan upacara bendera dan pengenalan lingkungan sekolah.</p><p>Seluruh siswa diharapkan hadir tepat waktu dan membawa perlengkapan sekolah yang telah ditentukan.</p>', 'publish', 'news', 1, NOW()),
('Prestasi Siswa dalam Olimpiade Matematika', 'prestasi-siswa-olimpiade-matematika', 'Siswa kami meraih juara 1 dalam Olimpiade Matematika tingkat provinsi.', '<p>Kami bangga mengumumkan bahwa siswa kami, Ahmad Fauzi dari kelas XII IPA 1, berhasil meraih juara 1 dalam Olimpiade Matematika tingkat provinsi yang diselenggarakan pada bulan Mei 2024.</p><p>Prestasi ini merupakan hasil kerja keras dan dedikasi tinggi dari siswa dan pembimbing.</p>', 'publish', 'news', 1, NOW()),
('Kegiatan Bakti Sosial di Panti Asuhan', 'kegiatan-bakti-sosial-panti-asuhan', 'OSIS mengadakan kegiatan bakti sosial ke panti asuhan.', '<p>Organisasi Siswa Intra Sekolah (OSIS) mengadakan kegiatan bakti sosial ke Panti Asuhan Kasih Sayang pada hari Sabtu, 20 Mei 2024.</p><p>Kegiatan ini diikuti oleh 50 siswa dan guru pendamping, dengan membawa donasi berupa sembako dan perlengkapan sekolah.</p>', 'publish', 'news', 1, NOW());

-- Insert sample announcements
INSERT INTO `posts` (`title`, `slug`, `excerpt`, `content`, `status`, `type`, `author_id`, `published_at`) VALUES
('Pengumuman Libur Semester', 'pengumuman-libur-semester', 'Libur semester akan dimulai tanggal 25 Juni 2024.', '<p>Diberitahukan kepada seluruh siswa dan orang tua bahwa libur semester akan dimulai pada tanggal 25 Juni 2024 dan masuk kembali pada tanggal 15 Juli 2024.</p>', 'publish', 'announcement', 1, NOW()),
('Jadwal Ujian Akhir Semester', 'jadwal-ujian-akhir-semester', 'Ujian akhir semester akan dilaksanakan mulai 10 Juni 2024.', '<p>Ujian Akhir Semester (UAS) akan dilaksanakan mulai tanggal 10 Juni hingga 20 Juni 2024. Siswa diharapkan mempersiapkan diri dengan baik.</p>', 'publish', 'announcement', 1, NOW());

-- Insert sample pages
INSERT INTO `posts` (`title`, `slug`, `excerpt`, `content`, `status`, `type`, `author_id`, `published_at`) VALUES
('Profil Sekolah', 'profil-sekolah', 'Sejarah dan profil lengkap sekolah kami.', '<h2>Sejarah</h2><p>Sekolah kami didirikan pada tahun 1985 dengan visi menjadi lembaga pendidikan terdepan yang menghasilkan generasi unggul dan berakhlak mulia.</p><h2>Visi</h2><p>Menjadi sekolah unggulan yang menghasilkan lulusan berkualitas, berakhlak mulia, dan berwawasan global.</p><h2>Misi</h2><ul><li>Menyelenggarakan pendidikan berkualitas</li><li>Mengembangkan potensi siswa secara optimal</li><li>Membentuk karakter siswa yang berakhlak mulia</li></ul>', 'publish', 'page', 1, NOW()),
('Visi dan Misi', 'visi-dan-misi', 'Visi dan misi sekolah kami.', '<h2>Visi</h2><p>Menjadi sekolah unggulan yang menghasilkan lulusan berkualitas, berakhlak mulia, dan berwawasan global.</p><h2>Misi</h2><ol><li>Menyelenggarakan pendidikan berkualitas dengan standar nasional</li><li>Mengembangkan potensi siswa secara optimal melalui pembelajaran inovatif</li><li>Membentuk karakter siswa yang berakhlak mulia dan bertanggung jawab</li><li>Membangun kerjasama dengan stakeholder pendidikan</li></ol>', 'publish', 'page', 1, NOW());

-- Link posts to categories
INSERT INTO `post_category` (`post_id`, `category_id`) VALUES
(1, 1), (2, 2), (3, 3), (4, 4), (5, 4);

-- Link posts to tags
INSERT INTO `post_tag` (`post_id`, `tag_id`) VALUES
(1, 1), (2, 1), (2, 2), (3, 3);

-- Insert sample events
INSERT INTO `events` (`title`, `start_at`, `end_at`, `location`, `description`) VALUES
('Upacara Hari Kemerdekaan', '2024-08-17 07:00:00', '2024-08-17 09:00:00', 'Lapangan Sekolah', 'Upacara peringatan Hari Kemerdekaan RI ke-79'),
('Penerimaan Rapor Semester Genap', '2024-06-28 08:00:00', '2024-06-28 12:00:00', 'Ruang Kelas Masing-masing', 'Pembagian rapor semester genap tahun ajaran 2023/2024'),
('Workshop Guru: Pembelajaran Digital', '2024-07-05 08:00:00', '2024-07-05 15:00:00', 'Aula Sekolah', 'Workshop peningkatan kompetensi guru dalam pembelajaran digital');

-- Insert sample teachers
INSERT INTO `teachers` (`name`, `subject`, `email`, `phone`) VALUES
('Dr. Budi Santoso, S.Pd., M.Pd.', 'Matematika', 'budi.santoso@sekolah.com', '081234567890'),
('Siti Nurhaliza, S.Pd.', 'Bahasa Indonesia', 'siti.nurhaliza@sekolah.com', '081234567891'),
('Ahmad Dahlan, S.Si., M.Si.', 'Fisika', 'ahmad.dahlan@sekolah.com', '081234567892'),
('Dewi Lestari, S.Pd.', 'Bahasa Inggris', 'dewi.lestari@sekolah.com', '081234567893'),
('Rudi Hartono, S.Kom.', 'Informatika', 'rudi.hartono@sekolah.com', '081234567894');

-- Insert sample staff
INSERT INTO `staff` (`name`, `position`, `email`, `phone`) VALUES
('Drs. Suryanto', 'Kepala Sekolah', 'kepala@sekolah.com', '081234567800'),
('Rina Wijaya, S.Pd.', 'Wakil Kepala Sekolah', 'wakil@sekolah.com', '081234567801'),
('Bambang Sugiarto', 'Kepala TU', 'tu@sekolah.com', '081234567802'),
('Ani Susanti', 'Staf Administrasi', 'admin@sekolah.com', '081234567803');

-- Insert sample applicants
INSERT INTO `applicants` (`name`, `email`, `phone`, `address`, `previous_school`, `status`) VALUES
('Muhammad Rizki', 'rizki@email.com', '081234567900', 'Jl. Merdeka No. 123, Jakarta', 'SMP Negeri 1 Jakarta', 'pending'),
('Siti Aisyah', 'aisyah@email.com', '081234567901', 'Jl. Sudirman No. 456, Jakarta', 'SMP Negeri 2 Jakarta', 'accepted'),
('Budi Prasetyo', 'budi@email.com', '081234567902', 'Jl. Gatot Subroto No. 789, Jakarta', 'SMP Swasta Al-Azhar', 'pending');

-- Insert default settings
INSERT INTO `settings` (`key`, `value`) VALUES
('site_name', 'SMA Negeri 1 Jakarta'),
('site_tagline', 'Unggul dalam Prestasi, Mulia dalam Budi Pekerti'),
('site_description', 'Website resmi SMA Negeri 1 Jakarta'),
('site_email', 'info@sekolah.com'),
('site_phone', '021-1234567'),
('site_address', 'Jl. Pendidikan No. 1, Jakarta Pusat, DKI Jakarta 10110'),
('site_logo', ''),
('site_favicon', ''),
('facebook_url', 'https://facebook.com/smanegarisatu'),
('twitter_url', 'https://twitter.com/smanegarisatu'),
('instagram_url', 'https://instagram.com/smanegarisatu'),
('youtube_url', 'https://youtube.com/@smanegarisatu'),
('meta_keywords', 'sma, sekolah, jakarta, pendidikan, prestasi'),
('smtp_host', 'smtp.gmail.com'),
('smtp_port', '587'),
('smtp_user', ''),
('smtp_password', ''),
('ppdb_open', '1'),
('ppdb_start_date', '2024-06-01'),
('ppdb_end_date', '2024-07-15');

-- ============================================
-- End of Database Schema
-- ============================================

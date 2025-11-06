<?php
/**
 * Application Configuration
 */

// Site Configuration
define('SITE_NAME', 'SMA Negeri 1 Jakarta');
define('SITE_TAGLINE', 'Unggul dalam Prestasi, Mulia dalam Budi Pekerti');
define('BASE_URL', 'http://localhost/sekolah');
define('ADMIN_URL', BASE_URL . '/admin');

// Path Configuration
define('ROOT_PATH', dirname(__DIR__));
define('APP_PATH', ROOT_PATH . '/app');
define('PUBLIC_PATH', ROOT_PATH . '/public');
define('STORAGE_PATH', ROOT_PATH . '/storage');
define('UPLOAD_PATH', PUBLIC_PATH . '/uploads');

// Timezone
date_default_timezone_set('Asia/Jakarta');

// Session Configuration
define('SESSION_LIFETIME', 3600); // 1 hour

// Pagination
define('ITEMS_PER_PAGE', 10);
define('ADMIN_ITEMS_PER_PAGE', 20);

// Upload Configuration
define('MAX_FILE_SIZE', 10 * 1024 * 1024); // 10MB
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/gif', 'image/webp']);
define('ALLOWED_DOC_TYPES', ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']);

// Thumbnail Configuration
define('THUMB_WIDTH', 300);
define('THUMB_HEIGHT', 300);

// SMTP Configuration (for email)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', '');
define('SMTP_PASSWORD', '');
define('SMTP_FROM', 'noreply@sekolah.com');
define('SMTP_FROM_NAME', SITE_NAME);

// Security
define('CSRF_TOKEN_NAME', 'csrf_token');
define('PASSWORD_MIN_LENGTH', 6);

// Error Reporting (set to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

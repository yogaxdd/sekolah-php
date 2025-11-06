<?php
/**
 * Database Configuration
 */

// Database credentials
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'sekolah_db');

/**
 * Get database connection
 */
function getConnection() {
    static $conn = null;
    
    if ($conn === null) {
        try {
            // Suppress warnings
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            
            $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
            $conn->set_charset("utf8mb4");
            
        } catch (mysqli_sql_exception $e) {
            // Show user-friendly error message
            $errorMsg = '<div style="font-family: Arial, sans-serif; max-width: 600px; margin: 50px auto; padding: 30px; background: #FEE2E2; border-left: 4px solid #EF4444; border-radius: 8px;">';
            $errorMsg .= '<h2 style="color: #DC2626; margin-top: 0;">⚠️ Koneksi Database Gagal</h2>';
            $errorMsg .= '<p style="color: #991B1B; line-height: 1.6;">Website tidak dapat terhubung ke database MySQL.</p>';
            $errorMsg .= '<h3 style="color: #DC2626; margin-top: 20px;">Solusi:</h3>';
            $errorMsg .= '<ol style="color: #991B1B; line-height: 1.8;">';
            $errorMsg .= '<li><strong>Pastikan MySQL sudah running</strong><br>Buka <strong>XAMPP Control Panel</strong> → Klik <strong>Start</strong> pada MySQL</li>';
            $errorMsg .= '<li><strong>Pastikan database sudah dibuat</strong><br>Buka <strong>phpMyAdmin</strong> → Import file <code>database.sql</code></li>';
            $errorMsg .= '<li><strong>Cek konfigurasi database</strong><br>File: <code>config/db.php</code><br>Host: <strong>' . DB_HOST . '</strong><br>Database: <strong>' . DB_NAME . '</strong></li>';
            $errorMsg .= '</ol>';
            $errorMsg .= '<p style="color: #7F1D1D; margin-top: 20px; padding: 15px; background: white; border-radius: 6px; font-size: 14px;">';
            $errorMsg .= '<strong>Error Detail:</strong><br>' . htmlspecialchars($e->getMessage());
            $errorMsg .= '</p>';
            $errorMsg .= '</div>';
            
            die($errorMsg);
        }
    }
    
    return $conn;
}

/**
 * Close Database Connection
 */
function closeConnection() {
    $conn = getConnection();
    if ($conn) {
        $conn->close();
    }
}

<?php
/**
 * Admin Setting Controller
 */

class AdminSettingController {
    public function __construct() {
        requireAdmin();
    }
    
    public function index() {
        if (isPost()) {
            if (!verifyCsrfToken(post('csrf_token'))) {
                setFlash('error', 'Invalid CSRF token');
                redirect(adminUrl('settings'));
                return;
            }
            
            $settings = [
                'site_name', 'site_tagline', 'site_description', 'site_email', 'site_phone',
                'site_address', 'facebook_url', 'twitter_url', 'instagram_url', 'youtube_url',
                'meta_keywords', 'ppdb_open', 'ppdb_start_date', 'ppdb_end_date',
                'navbar_color', 'navbar_color_end', 'navbar_style',
                'footer_color', 'footer_color_end', 'footer_style',
                'hero_overlay_opacity', 'admin_overlay_opacity',
                'principal_name', 'principal_message'
            ];
            
            foreach ($settings as $key) {
                $value = post($key, '');
                updateSetting($key, $value);
            }
            
            // Handle logo upload
            if (isset($_FILES['site_logo']) && $_FILES['site_logo']['error'] === UPLOAD_ERR_OK) {
                $upload = uploadImage($_FILES['site_logo'], 'settings');
                if ($upload['success']) {
                    $oldLogo = getSetting('site_logo');
                    if ($oldLogo) {
                        deleteUploadedFile($oldLogo);
                    }
                    updateSetting('site_logo', $upload['path']);
                }
            }
            
            // Handle favicon upload
            if (isset($_FILES['site_favicon']) && $_FILES['site_favicon']['error'] === UPLOAD_ERR_OK) {
                $upload = uploadImage($_FILES['site_favicon'], 'settings', false);
                if ($upload['success']) {
                    $oldFavicon = getSetting('site_favicon');
                    if ($oldFavicon) {
                        deleteUploadedFile($oldFavicon);
                    }
                    updateSetting('site_favicon', $upload['path']);
                }
            }
            
            // Handle hero background upload
            if (isset($_FILES['hero_background']) && $_FILES['hero_background']['error'] === UPLOAD_ERR_OK) {
                $upload = uploadImage($_FILES['hero_background'], 'settings', false);
                if ($upload['success']) {
                    $oldBackground = getSetting('hero_background');
                    if ($oldBackground) {
                        deleteUploadedFile($oldBackground);
                    }
                    updateSetting('hero_background', $upload['path']);
                }
            }
            
            // Handle admin background upload
            if (isset($_FILES['admin_background']) && $_FILES['admin_background']['error'] === UPLOAD_ERR_OK) {
                $upload = uploadImage($_FILES['admin_background'], 'settings', false);
                if ($upload['success']) {
                    $oldAdminBg = getSetting('admin_background');
                    if ($oldAdminBg) {
                        deleteUploadedFile($oldAdminBg);
                    }
                    updateSetting('admin_background', $upload['path']);
                }
            }
            
            // Handle principal photo upload
            if (isset($_FILES['principal_photo']) && $_FILES['principal_photo']['error'] === UPLOAD_ERR_OK) {
                $upload = uploadImage($_FILES['principal_photo'], 'settings', false);
                if ($upload['success']) {
                    $oldPhoto = getSetting('principal_photo');
                    if ($oldPhoto) {
                        deleteUploadedFile($oldPhoto);
                    }
                    updateSetting('principal_photo', $upload['path']);
                }
            }
            
            setFlash('success', 'Pengaturan berhasil disimpan');
            redirect(adminUrl('settings'));
        }
        
        $pageTitle = 'Pengaturan Situs';
        require_once APP_PATH . '/views/admin/settings/index.php';
    }
}

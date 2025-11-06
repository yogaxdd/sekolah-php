<?php
/**
 * Admin Gallery Controller
 */

require_once APP_PATH . '/models/Media.php';

class AdminGalleryController {
    private $mediaModel;
    
    public function __construct() {
        requireLogin();
        $this->mediaModel = new Media();
    }
    
    public function index() {
        $page = intval(get('page', 1));
        $result = $this->mediaModel->getByModule('gallery', $page, ADMIN_ITEMS_PER_PAGE);
        
        $media = $result['data'];
        $pagination = $result['pagination'];
        $pagination['base_url'] = adminUrl('gallery?');
        
        $pageTitle = 'Galeri - List';
        require_once APP_PATH . '/views/admin/gallery/index.php';
    }
    
    public function create() {
        if (isPost()) {
            if (!verifyCsrfToken(post('csrf_token'))) {
                setFlash('error', 'Invalid CSRF token');
                redirect(adminUrl('gallery?action=create'));
                return;
            }
            
            if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
                setFlash('error', 'Gambar wajib diupload');
                redirect(adminUrl('gallery?action=create'));
                return;
            }
            
            $alt = cleanInput(post('alt'));
            
            $upload = uploadImage($_FILES['image'], 'gallery');
            
            if ($upload['success']) {
                $data = [
                    'path' => $upload['path'],
                    'module' => 'gallery',
                    'alt' => $alt
                ];
                
                $result = $this->mediaModel->insert($data);
                
                if ($result) {
                    setFlash('success', 'Gambar berhasil ditambahkan');
                    redirect(adminUrl('gallery'));
                } else {
                    setFlash('error', 'Gagal menyimpan ke database');
                }
            } else {
                setFlash('error', $upload['error']);
            }
        }
        
        $pageTitle = 'Upload Gambar';
        require_once APP_PATH . '/views/admin/gallery/create.php';
    }
    
    public function delete($id) {
        requireAdmin();
        
        $media = $this->mediaModel->find($id);
        
        if ($media) {
            deleteUploadedFile($media['path']);
            $this->mediaModel->delete($id);
            setFlash('success', 'Gambar berhasil dihapus');
        } else {
            setFlash('error', 'Gambar tidak ditemukan');
        }
        
        redirect(adminUrl('gallery'));
    }
}

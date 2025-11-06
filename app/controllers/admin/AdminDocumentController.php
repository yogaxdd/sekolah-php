<?php
/**
 * Admin Document Controller
 */

require_once APP_PATH . '/models/Document.php';
require_once APP_PATH . '/models/Category.php';

class AdminDocumentController {
    private $documentModel;
    private $categoryModel;
    
    public function __construct() {
        requireLogin();
        $this->documentModel = new Document();
        $this->categoryModel = new Category();
    }
    
    public function index() {
        $page = intval(get('page', 1));
        $documents = $this->documentModel->getWithCategory($page, ADMIN_ITEMS_PER_PAGE);
        
        $total = $this->documentModel->count();
        $pagination = paginate($total, $page, ADMIN_ITEMS_PER_PAGE, adminUrl('documents?'));
        
        $pageTitle = 'Dokumen - List';
        require_once APP_PATH . '/views/admin/documents/index.php';
    }
    
    public function create() {
        if (isPost()) {
            if (!verifyCsrfToken(post('csrf_token'))) {
                setFlash('error', 'Invalid CSRF token');
                redirect(adminUrl('documents?action=create'));
                return;
            }
            
            $title = cleanInput(post('title'));
            $categoryId = post('category_id');
            
            if (empty($title)) {
                setFlash('error', 'Judul wajib diisi');
                redirect(adminUrl('documents?action=create'));
                return;
            }
            
            if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
                setFlash('error', 'File wajib diupload');
                redirect(adminUrl('documents?action=create'));
                return;
            }
            
            $upload = uploadDocument($_FILES['file']);
            
            if ($upload['success']) {
                $data = [
                    'title' => $title,
                    'file_path' => $upload['path'],
                    'category_id' => $categoryId ?: null
                ];
                
                $result = $this->documentModel->insert($data);
                
                if ($result) {
                    setFlash('success', 'Dokumen berhasil ditambahkan');
                    redirect(adminUrl('documents'));
                } else {
                    setFlash('error', 'Gagal menyimpan ke database');
                }
            } else {
                setFlash('error', $upload['error']);
            }
        }
        
        $categories = $this->categoryModel->getByType('doc');
        $pageTitle = 'Tambah Dokumen';
        require_once APP_PATH . '/views/admin/documents/create.php';
    }
    
    public function edit($id) {
        $document = $this->documentModel->find($id);
        
        if (!$document) {
            setFlash('error', 'Dokumen tidak ditemukan');
            redirect(adminUrl('documents'));
            return;
        }
        
        if (isPost()) {
            if (!verifyCsrfToken(post('csrf_token'))) {
                setFlash('error', 'Invalid CSRF token');
                redirect(adminUrl('documents?action=edit&id=' . $id));
                return;
            }
            
            $title = cleanInput(post('title'));
            $categoryId = post('category_id');
            
            if (empty($title)) {
                setFlash('error', 'Judul wajib diisi');
                redirect(adminUrl('documents?action=edit&id=' . $id));
                return;
            }
            
            $filePath = $document['file_path'];
            
            if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
                deleteUploadedFile($filePath);
                
                $upload = uploadDocument($_FILES['file']);
                
                if ($upload['success']) {
                    $filePath = $upload['path'];
                } else {
                    setFlash('error', $upload['error']);
                    redirect(adminUrl('documents?action=edit&id=' . $id));
                    return;
                }
            }
            
            $data = [
                'title' => $title,
                'file_path' => $filePath,
                'category_id' => $categoryId ?: null
            ];
            
            $result = $this->documentModel->update($id, $data);
            
            if ($result) {
                setFlash('success', 'Dokumen berhasil diupdate');
                redirect(adminUrl('documents'));
            } else {
                setFlash('error', 'Gagal mengupdate dokumen');
            }
        }
        
        $categories = $this->categoryModel->getByType('doc');
        $pageTitle = 'Edit Dokumen';
        require_once APP_PATH . '/views/admin/documents/edit.php';
    }
    
    public function delete($id) {
        requireAdmin();
        
        $document = $this->documentModel->find($id);
        
        if ($document) {
            deleteUploadedFile($document['file_path']);
            $this->documentModel->delete($id);
            setFlash('success', 'Dokumen berhasil dihapus');
        } else {
            setFlash('error', 'Dokumen tidak ditemukan');
        }
        
        redirect(adminUrl('documents'));
    }
}

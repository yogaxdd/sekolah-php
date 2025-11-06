<?php
/**
 * Document Controller
 */

require_once APP_PATH . '/models/Document.php';
require_once APP_PATH . '/models/Category.php';

class DocumentController {
    private $documentModel;
    private $categoryModel;
    
    public function __construct() {
        $this->documentModel = new Document();
        $this->categoryModel = new Category();
    }
    
    public function index() {
        $page = intval(get('page', 1));
        $documents = $this->documentModel->getWithCategory($page);
        
        // Get total for pagination
        $total = $this->documentModel->count();
        $pagination = paginate($total, $page, ITEMS_PER_PAGE, url('documents?'));
        
        // Get categories
        $categories = $this->categoryModel->getByType('doc');
        
        // Load view
        $pageTitle = 'Dokumen & Unduhan';
        require_once APP_PATH . '/views/documents/index.php';
    }
    
    public function download($id) {
        $document = $this->documentModel->find($id);
        
        if (!$document) {
            http_response_code(404);
            die('File tidak ditemukan');
        }
        
        // Increment download count
        $this->documentModel->incrementDownloads($id);
        
        // Download file
        $filePath = UPLOAD_PATH . '/' . $document['file_path'];
        
        if (!file_exists($filePath)) {
            http_response_code(404);
            die('File tidak ditemukan');
        }
        
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . basename($filePath) . '"');
        header('Content-Length: ' . filesize($filePath));
        readfile($filePath);
        exit;
    }
}

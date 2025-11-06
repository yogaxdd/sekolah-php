<?php
/**
 * Admin Category Controller
 */

require_once APP_PATH . '/models/Category.php';

class AdminCategoryController {
    private $categoryModel;
    
    public function __construct() {
        requireLogin();
        $this->categoryModel = new Category();
    }
    
    public function index() {
        $categories = $this->categoryModel->all('name', 'ASC');
        
        $pageTitle = 'Kategori - List';
        require_once APP_PATH . '/views/admin/categories/index.php';
    }
    
    public function create() {
        if (isPost()) {
            $name = cleanInput(post('name'));
            $slug = cleanInput(post('slug')) ?: createSlug($name);
            $type = post('type', 'news');
            
            if (empty($name)) {
                setFlash('error', 'Nama kategori wajib diisi');
                redirect(adminUrl('categories'));
                return;
            }
            
            $data = ['name' => $name, 'slug' => $slug, 'type' => $type];
            $result = $this->categoryModel->insert($data);
            
            if ($result) {
                setFlash('success', 'Kategori berhasil ditambahkan');
            } else {
                setFlash('error', 'Gagal menambahkan kategori');
            }
        }
        
        redirect(adminUrl('categories'));
    }
    
    public function delete($id) {
        requireAdmin();
        
        $result = $this->categoryModel->delete($id);
        
        if ($result) {
            setFlash('success', 'Kategori berhasil dihapus');
        } else {
            setFlash('error', 'Gagal menghapus kategori');
        }
        
        redirect(adminUrl('categories'));
    }
}

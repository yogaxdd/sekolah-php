<?php
/**
 * Admin Tag Controller
 */

require_once APP_PATH . '/models/Tag.php';

class AdminTagController {
    private $tagModel;
    
    public function __construct() {
        requireLogin();
        $this->tagModel = new Tag();
    }
    
    public function index() {
        $tags = $this->tagModel->all('name', 'ASC');
        
        $pageTitle = 'Tag - List';
        require_once APP_PATH . '/views/admin/tags/index.php';
    }
    
    public function create() {
        if (isPost()) {
            $name = cleanInput(post('name'));
            $slug = cleanInput(post('slug')) ?: createSlug($name);
            
            if (empty($name)) {
                setFlash('error', 'Nama tag wajib diisi');
                redirect(adminUrl('tags'));
                return;
            }
            
            $data = ['name' => $name, 'slug' => $slug];
            $result = $this->tagModel->insert($data);
            
            if ($result) {
                setFlash('success', 'Tag berhasil ditambahkan');
            } else {
                setFlash('error', 'Gagal menambahkan tag');
            }
        }
        
        redirect(adminUrl('tags'));
    }
    
    public function delete($id) {
        requireAdmin();
        
        $result = $this->tagModel->delete($id);
        
        if ($result) {
            setFlash('success', 'Tag berhasil dihapus');
        } else {
            setFlash('error', 'Gagal menghapus tag');
        }
        
        redirect(adminUrl('tags'));
    }
}

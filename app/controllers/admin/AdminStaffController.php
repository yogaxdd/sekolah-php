<?php
/**
 * Admin Staff Controller
 */

require_once APP_PATH . '/models/Staff.php';

class AdminStaffController {
    private $staffModel;
    
    public function __construct() {
        requireLogin();
        $this->staffModel = new Staff();
    }
    
    public function index() {
        $page = intval(get('page', 1));
        $result = $this->staffModel->paginate($page, ADMIN_ITEMS_PER_PAGE, '', [], 'name', 'ASC');
        
        $staff = $result['data'];
        $pagination = $result['pagination'];
        $pagination['base_url'] = adminUrl('staff?');
        
        $pageTitle = 'Staf - List';
        require_once APP_PATH . '/views/admin/staff/index.php';
    }
    
    public function create() {
        if (isPost()) {
            if (!verifyCsrfToken(post('csrf_token'))) {
                setFlash('error', 'Invalid CSRF token');
                redirect(adminUrl('staff?action=create'));
                return;
            }
            
            $name = cleanInput(post('name'));
            $position = cleanInput(post('position'));
            $email = cleanInput(post('email'));
            $phone = cleanInput(post('phone'));
            
            if (empty($name)) {
                setFlash('error', 'Nama wajib diisi');
                redirect(adminUrl('staff?action=create'));
                return;
            }
            
            $photoPath = null;
            if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
                $upload = uploadImage($_FILES['photo'], 'staff');
                if ($upload['success']) {
                    $photoPath = $upload['path'];
                }
            }
            
            $data = [
                'name' => $name,
                'position' => $position,
                'photo_path' => $photoPath,
                'email' => $email,
                'phone' => $phone
            ];
            
            $result = $this->staffModel->insert($data);
            
            if ($result) {
                setFlash('success', 'Staf berhasil ditambahkan');
                redirect(adminUrl('staff'));
            } else {
                setFlash('error', 'Gagal menambahkan staf');
            }
        }
        
        $pageTitle = 'Tambah Staf';
        require_once APP_PATH . '/views/admin/staff/create.php';
    }
    
    public function edit($id) {
        $staff = $this->staffModel->find($id);
        
        if (!$staff) {
            setFlash('error', 'Staf tidak ditemukan');
            redirect(adminUrl('staff'));
            return;
        }
        
        if (isPost()) {
            if (!verifyCsrfToken(post('csrf_token'))) {
                setFlash('error', 'Invalid CSRF token');
                redirect(adminUrl('staff?action=edit&id=' . $id));
                return;
            }
            
            $name = cleanInput(post('name'));
            $position = cleanInput(post('position'));
            $email = cleanInput(post('email'));
            $phone = cleanInput(post('phone'));
            
            if (empty($name)) {
                setFlash('error', 'Nama wajib diisi');
                redirect(adminUrl('staff?action=edit&id=' . $id));
                return;
            }
            
            $photoPath = $staff['photo_path'];
            if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
                if ($photoPath) {
                    deleteUploadedFile($photoPath);
                }
                
                $upload = uploadImage($_FILES['photo'], 'staff');
                if ($upload['success']) {
                    $photoPath = $upload['path'];
                }
            }
            
            $data = [
                'name' => $name,
                'position' => $position,
                'photo_path' => $photoPath,
                'email' => $email,
                'phone' => $phone
            ];
            
            $result = $this->staffModel->update($id, $data);
            
            if ($result) {
                setFlash('success', 'Staf berhasil diupdate');
                redirect(adminUrl('staff'));
            } else {
                setFlash('error', 'Gagal mengupdate staf');
            }
        }
        
        $pageTitle = 'Edit Staf';
        require_once APP_PATH . '/views/admin/staff/edit.php';
    }
    
    public function delete($id) {
        requireAdmin();
        
        $staff = $this->staffModel->find($id);
        
        if ($staff) {
            if ($staff['photo_path']) {
                deleteUploadedFile($staff['photo_path']);
            }
            $this->staffModel->delete($id);
            setFlash('success', 'Staf berhasil dihapus');
        } else {
            setFlash('error', 'Staf tidak ditemukan');
        }
        
        redirect(adminUrl('staff'));
    }
}

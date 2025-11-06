<?php
/**
 * Admin User Controller
 */

require_once APP_PATH . '/models/User.php';

class AdminUserController {
    private $userModel;
    
    public function __construct() {
        requireAdmin();
        $this->userModel = new User();
    }
    
    public function index() {
        $page = intval(get('page', 1));
        $result = $this->userModel->paginate($page, ADMIN_ITEMS_PER_PAGE, '', [], 'created_at', 'DESC');
        
        $users = $result['data'];
        $pagination = $result['pagination'];
        $pagination['base_url'] = adminUrl('users?');
        
        $pageTitle = 'Users - List';
        require_once APP_PATH . '/views/admin/users/index.php';
    }
    
    public function create() {
        if (isPost()) {
            if (!verifyCsrfToken(post('csrf_token'))) {
                setFlash('error', 'Invalid CSRF token');
                redirect(adminUrl('users?action=create'));
                return;
            }
            
            $name = cleanInput(post('name'));
            $email = cleanInput(post('email'));
            $password = post('password');
            $role = post('role', 'editor');
            
            if (empty($name) || empty($email) || empty($password)) {
                setFlash('error', 'Semua field wajib diisi');
                redirect(adminUrl('users?action=create'));
                return;
            }
            
            if ($this->userModel->emailExists($email)) {
                setFlash('error', 'Email sudah terdaftar');
                redirect(adminUrl('users?action=create'));
                return;
            }
            
            $result = $this->userModel->create($name, $email, $password, $role);
            
            if ($result) {
                setFlash('success', 'User berhasil ditambahkan');
                redirect(adminUrl('users'));
            } else {
                setFlash('error', 'Gagal menambahkan user');
            }
        }
        
        $pageTitle = 'Tambah User';
        require_once APP_PATH . '/views/admin/users/create.php';
    }
    
    public function edit($id) {
        $user = $this->userModel->find($id);
        
        if (!$user) {
            setFlash('error', 'User tidak ditemukan');
            redirect(adminUrl('users'));
            return;
        }
        
        if (isPost()) {
            if (!verifyCsrfToken(post('csrf_token'))) {
                setFlash('error', 'Invalid CSRF token');
                redirect(adminUrl('users?action=edit&id=' . $id));
                return;
            }
            
            $name = cleanInput(post('name'));
            $email = cleanInput(post('email'));
            $password = post('password');
            $role = post('role', 'editor');
            
            if (empty($name) || empty($email)) {
                setFlash('error', 'Nama dan email wajib diisi');
                redirect(adminUrl('users?action=edit&id=' . $id));
                return;
            }
            
            if ($this->userModel->emailExists($email, $id)) {
                setFlash('error', 'Email sudah digunakan user lain');
                redirect(adminUrl('users?action=edit&id=' . $id));
                return;
            }
            
            $data = ['name' => $name, 'email' => $email, 'role' => $role];
            
            if (!empty($password)) {
                $data['password'] = password_hash($password, PASSWORD_DEFAULT);
            }
            
            $result = $this->userModel->update($id, $data);
            
            if ($result) {
                setFlash('success', 'User berhasil diupdate');
                redirect(adminUrl('users'));
            } else {
                setFlash('error', 'Gagal mengupdate user');
            }
        }
        
        $pageTitle = 'Edit User';
        require_once APP_PATH . '/views/admin/users/edit.php';
    }
    
    public function delete($id) {
        if ($id == $_SESSION['user_id']) {
            setFlash('error', 'Tidak dapat menghapus akun sendiri');
            redirect(adminUrl('users'));
            return;
        }
        
        $result = $this->userModel->delete($id);
        
        if ($result) {
            setFlash('success', 'User berhasil dihapus');
        } else {
            setFlash('error', 'Gagal menghapus user');
        }
        
        redirect(adminUrl('users'));
    }
}

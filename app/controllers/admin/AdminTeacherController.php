<?php
/**
 * Admin Teacher Controller
 */

require_once APP_PATH . '/models/Teacher.php';

class AdminTeacherController {
    private $teacherModel;
    
    public function __construct() {
        requireLogin();
        $this->teacherModel = new Teacher();
    }
    
    public function index() {
        $page = intval(get('page', 1));
        $result = $this->teacherModel->paginate($page, ADMIN_ITEMS_PER_PAGE, '', [], 'name', 'ASC');
        
        $teachers = $result['data'];
        $pagination = $result['pagination'];
        $pagination['base_url'] = adminUrl('teachers?');
        
        $pageTitle = 'Guru - List';
        require_once APP_PATH . '/views/admin/teachers/index.php';
    }
    
    public function create() {
        if (isPost()) {
            if (!verifyCsrfToken(post('csrf_token'))) {
                setFlash('error', 'Invalid CSRF token');
                redirect(adminUrl('teachers?action=create'));
                return;
            }
            
            $name = cleanInput(post('name'));
            $subject = cleanInput(post('subject'));
            $email = cleanInput(post('email'));
            $phone = cleanInput(post('phone'));
            
            if (empty($name)) {
                setFlash('error', 'Nama wajib diisi');
                redirect(adminUrl('teachers?action=create'));
                return;
            }
            
            $photoPath = null;
            if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
                $upload = uploadImage($_FILES['photo'], 'teachers');
                if ($upload['success']) {
                    $photoPath = $upload['path'];
                }
            }
            
            $data = [
                'name' => $name,
                'subject' => $subject,
                'photo_path' => $photoPath,
                'email' => $email,
                'phone' => $phone
            ];
            
            $result = $this->teacherModel->insert($data);
            
            if ($result) {
                setFlash('success', 'Guru berhasil ditambahkan');
                redirect(adminUrl('teachers'));
            } else {
                setFlash('error', 'Gagal menambahkan guru');
            }
        }
        
        $pageTitle = 'Tambah Guru';
        require_once APP_PATH . '/views/admin/teachers/create.php';
    }
    
    public function edit($id) {
        $teacher = $this->teacherModel->find($id);
        
        if (!$teacher) {
            setFlash('error', 'Guru tidak ditemukan');
            redirect(adminUrl('teachers'));
            return;
        }
        
        if (isPost()) {
            if (!verifyCsrfToken(post('csrf_token'))) {
                setFlash('error', 'Invalid CSRF token');
                redirect(adminUrl('teachers?action=edit&id=' . $id));
                return;
            }
            
            $name = cleanInput(post('name'));
            $subject = cleanInput(post('subject'));
            $email = cleanInput(post('email'));
            $phone = cleanInput(post('phone'));
            
            if (empty($name)) {
                setFlash('error', 'Nama wajib diisi');
                redirect(adminUrl('teachers?action=edit&id=' . $id));
                return;
            }
            
            $photoPath = $teacher['photo_path'];
            if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
                if ($photoPath) {
                    deleteUploadedFile($photoPath);
                }
                
                $upload = uploadImage($_FILES['photo'], 'teachers');
                if ($upload['success']) {
                    $photoPath = $upload['path'];
                }
            }
            
            $data = [
                'name' => $name,
                'subject' => $subject,
                'photo_path' => $photoPath,
                'email' => $email,
                'phone' => $phone
            ];
            
            $result = $this->teacherModel->update($id, $data);
            
            if ($result) {
                setFlash('success', 'Guru berhasil diupdate');
                redirect(adminUrl('teachers'));
            } else {
                setFlash('error', 'Gagal mengupdate guru');
            }
        }
        
        $pageTitle = 'Edit Guru';
        require_once APP_PATH . '/views/admin/teachers/edit.php';
    }
    
    public function delete($id) {
        requireAdmin();
        
        $teacher = $this->teacherModel->find($id);
        
        if ($teacher) {
            if ($teacher['photo_path']) {
                deleteUploadedFile($teacher['photo_path']);
            }
            $this->teacherModel->delete($id);
            setFlash('success', 'Guru berhasil dihapus');
        } else {
            setFlash('error', 'Guru tidak ditemukan');
        }
        
        redirect(adminUrl('teachers'));
    }
}

<?php
/**
 * Admin Event Controller
 */

require_once APP_PATH . '/models/Event.php';

class AdminEventController {
    private $eventModel;
    
    public function __construct() {
        requireLogin();
        $this->eventModel = new Event();
    }
    
    public function index() {
        $page = intval(get('page', 1));
        $result = $this->eventModel->paginate($page, ADMIN_ITEMS_PER_PAGE, '', [], 'start_at', 'DESC');
        
        $events = $result['data'];
        $pagination = $result['pagination'];
        $pagination['base_url'] = adminUrl('events?');
        
        $pageTitle = 'Event - List';
        require_once APP_PATH . '/views/admin/events/index.php';
    }
    
    public function create() {
        if (isPost()) {
            if (!verifyCsrfToken(post('csrf_token'))) {
                setFlash('error', 'Invalid CSRF token');
                redirect(adminUrl('events?action=create'));
                return;
            }
            
            $title = cleanInput(post('title'));
            $startAt = post('start_at');
            $endAt = post('end_at');
            $location = cleanInput(post('location'));
            $description = cleanInput(post('description'));
            
            if (empty($title) || empty($startAt) || empty($endAt)) {
                setFlash('error', 'Judul, tanggal mulai, dan tanggal selesai wajib diisi');
                redirect(adminUrl('events?action=create'));
                return;
            }
            
            $data = [
                'title' => $title,
                'start_at' => $startAt,
                'end_at' => $endAt,
                'location' => $location,
                'description' => $description
            ];
            
            $result = $this->eventModel->insert($data);
            
            if ($result) {
                setFlash('success', 'Event berhasil ditambahkan');
                redirect(adminUrl('events'));
            } else {
                setFlash('error', 'Gagal menambahkan event');
            }
        }
        
        $pageTitle = 'Tambah Event';
        require_once APP_PATH . '/views/admin/events/create.php';
    }
    
    public function edit($id) {
        $event = $this->eventModel->find($id);
        
        if (!$event) {
            setFlash('error', 'Event tidak ditemukan');
            redirect(adminUrl('events'));
            return;
        }
        
        if (isPost()) {
            if (!verifyCsrfToken(post('csrf_token'))) {
                setFlash('error', 'Invalid CSRF token');
                redirect(adminUrl('events?action=edit&id=' . $id));
                return;
            }
            
            $title = cleanInput(post('title'));
            $startAt = post('start_at');
            $endAt = post('end_at');
            $location = cleanInput(post('location'));
            $description = cleanInput(post('description'));
            
            if (empty($title) || empty($startAt) || empty($endAt)) {
                setFlash('error', 'Judul, tanggal mulai, dan tanggal selesai wajib diisi');
                redirect(adminUrl('events?action=edit&id=' . $id));
                return;
            }
            
            $data = [
                'title' => $title,
                'start_at' => $startAt,
                'end_at' => $endAt,
                'location' => $location,
                'description' => $description
            ];
            
            $result = $this->eventModel->update($id, $data);
            
            if ($result) {
                setFlash('success', 'Event berhasil diupdate');
                redirect(adminUrl('events'));
            } else {
                setFlash('error', 'Gagal mengupdate event');
            }
        }
        
        $pageTitle = 'Edit Event';
        require_once APP_PATH . '/views/admin/events/edit.php';
    }
    
    public function delete($id) {
        requireAdmin();
        
        $result = $this->eventModel->delete($id);
        
        if ($result) {
            setFlash('success', 'Event berhasil dihapus');
        } else {
            setFlash('error', 'Gagal menghapus event');
        }
        
        redirect(adminUrl('events'));
    }
}

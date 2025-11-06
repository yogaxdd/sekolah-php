<?php
/**
 * Admin PPDB Controller
 */

require_once APP_PATH . '/models/Applicant.php';

class AdminPpdbController {
    private $applicantModel;
    
    public function __construct() {
        requireLogin();
        $this->applicantModel = new Applicant();
    }
    
    public function index() {
        $page = intval(get('page', 1));
        $status = get('status');
        
        if ($status) {
            $result = $this->applicantModel->getByStatus($status, $page);
        } else {
            $result = $this->applicantModel->paginate($page, ADMIN_ITEMS_PER_PAGE, '', [], 'created_at', 'DESC');
        }
        
        $applicants = $result['data'];
        $pagination = $result['pagination'];
        $pagination['base_url'] = adminUrl('ppdb?' . ($status ? 'status=' . $status . '&' : ''));
        
        // Get counts by status
        $pendingCount = $this->applicantModel->count("status = 'pending'");
        $acceptedCount = $this->applicantModel->count("status = 'accepted'");
        $rejectedCount = $this->applicantModel->count("status = 'rejected'");
        
        $pageTitle = 'PPDB - List Pendaftar';
        require_once APP_PATH . '/views/admin/ppdb/index.php';
    }
    
    public function view($id) {
        $applicant = $this->applicantModel->find($id);
        
        if (!$applicant) {
            setFlash('error', 'Pendaftar tidak ditemukan');
            redirect(adminUrl('ppdb'));
            return;
        }
        
        $pageTitle = 'Detail Pendaftar';
        require_once APP_PATH . '/views/admin/ppdb/view.php';
    }
    
    public function updateStatus($id) {
        if (!isPost()) {
            redirect(adminUrl('ppdb'));
            return;
        }
        
        $status = post('status');
        
        if (!in_array($status, ['pending', 'accepted', 'rejected'])) {
            setFlash('error', 'Status tidak valid');
            redirect(adminUrl('ppdb?action=view&id=' . $id));
            return;
        }
        
        $result = $this->applicantModel->update($id, ['status' => $status]);
        
        if ($result) {
            setFlash('success', 'Status berhasil diupdate');
        } else {
            setFlash('error', 'Gagal mengupdate status');
        }
        
        redirect(adminUrl('ppdb?action=view&id=' . $id));
    }
    
    public function export() {
        $status = get('status');
        $applicants = $this->applicantModel->exportToCSV($status);
        
        // Set headers for CSV download
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="ppdb_' . date('Y-m-d') . '.csv"');
        
        $output = fopen('php://output', 'w');
        
        // Add BOM for Excel UTF-8 support
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        // Add headers
        fputcsv($output, ['ID', 'Nama', 'Email', 'Telepon', 'Alamat', 'Sekolah Asal', 'Catatan', 'Status', 'Tanggal Daftar']);
        
        // Add data
        foreach ($applicants as $applicant) {
            fputcsv($output, [
                $applicant['id'],
                $applicant['name'],
                $applicant['email'],
                $applicant['phone'],
                $applicant['address'],
                $applicant['previous_school'],
                $applicant['note'],
                $applicant['status'],
                $applicant['created_at']
            ]);
        }
        
        fclose($output);
        exit;
    }
    
    public function delete($id) {
        requireAdmin();
        
        $result = $this->applicantModel->delete($id);
        
        if ($result) {
            setFlash('success', 'Pendaftar berhasil dihapus');
        } else {
            setFlash('error', 'Gagal menghapus pendaftar');
        }
        
        redirect(adminUrl('ppdb'));
    }
}

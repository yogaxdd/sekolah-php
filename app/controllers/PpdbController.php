<?php
/**
 * PPDB Controller
 */

require_once APP_PATH . '/models/Applicant.php';

class PpdbController {
    private $applicantModel;
    
    public function __construct() {
        $this->applicantModel = new Applicant();
    }
    
    public function index() {
        // Check if PPDB is open
        $ppdbOpen = getSetting('ppdb_open', '1') == '1';
        $startDate = getSetting('ppdb_start_date');
        $endDate = getSetting('ppdb_end_date');
        
        // Load view
        $pageTitle = 'Penerimaan Peserta Didik Baru (PPDB)';
        require_once APP_PATH . '/views/ppdb/index.php';
    }
    
    public function submit() {
        if (!isPost()) {
            redirect(url('ppdb'));
            return;
        }
        
        // Verify captcha
        $captchaAnswer = post('captcha');
        if (!verifyCaptcha($captchaAnswer)) {
            setFlash('error', 'Jawaban captcha salah');
            redirect(url('ppdb'));
            return;
        }
        
        // Validate input
        $name = cleanInput(post('name'));
        $email = cleanInput(post('email'));
        $phone = cleanInput(post('phone'));
        $address = cleanInput(post('address'));
        $previousSchool = cleanInput(post('previous_school'));
        $note = cleanInput(post('note'));
        
        if (empty($name) || empty($email) || empty($phone)) {
            setFlash('error', 'Nama, email, dan telepon wajib diisi');
            redirect(url('ppdb'));
            return;
        }
        
        if (!isValidEmail($email)) {
            setFlash('error', 'Format email tidak valid');
            redirect(url('ppdb'));
            return;
        }
        
        // Insert to database
        $data = [
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'address' => $address,
            'previous_school' => $previousSchool,
            'note' => $note,
            'status' => 'pending'
        ];
        
        $result = $this->applicantModel->insert($data);
        
        if ($result) {
            setFlash('success', 'Pendaftaran berhasil! Kami akan menghubungi Anda segera.');
        } else {
            setFlash('error', 'Terjadi kesalahan. Silakan coba lagi.');
        }
        
        redirect(url('ppdb'));
    }
}

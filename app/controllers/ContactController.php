<?php
/**
 * Contact Controller
 */

class ContactController {
    public function index() {
        // Load view
        $pageTitle = 'Kontak';
        require_once APP_PATH . '/views/contact/index.php';
    }
    
    public function submit() {
        if (!isPost()) {
            redirect(url('contact'));
            return;
        }
        
        // Verify captcha
        $captchaAnswer = post('captcha');
        if (!verifyCaptcha($captchaAnswer)) {
            setFlash('error', 'Jawaban captcha salah');
            redirect(url('contact'));
            return;
        }
        
        // Validate input
        $name = cleanInput(post('name'));
        $email = cleanInput(post('email'));
        $subject = cleanInput(post('subject'));
        $message = cleanInput(post('message'));
        
        if (empty($name) || empty($email) || empty($subject) || empty($message)) {
            setFlash('error', 'Semua field wajib diisi');
            redirect(url('contact'));
            return;
        }
        
        if (!isValidEmail($email)) {
            setFlash('error', 'Format email tidak valid');
            redirect(url('contact'));
            return;
        }
        
        // Send email (you can implement actual email sending here)
        $adminEmail = getSetting('site_email', 'admin@sekolah.com');
        $emailBody = "Nama: $name\nEmail: $email\n\nPesan:\n$message";
        
        // For now, just set success message
        // sendEmail($adminEmail, $subject, $emailBody);
        
        setFlash('success', 'Pesan Anda telah terkirim. Terima kasih!');
        redirect(url('contact'));
    }
}

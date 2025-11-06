<?php
/**
 * Admin Authentication Controller
 */

require_once APP_PATH . '/models/User.php';

class AdminAuthController {
    private $userModel;
    
    public function __construct() {
        $this->userModel = new User();
    }
    
    public function index() {
        // Redirect to login
        $this->login();
    }
    
    public function login() {
        // If already logged in, redirect to dashboard
        if (isLoggedIn()) {
            redirect(adminUrl());
        }
        
        // Handle login form submission
        if (isPost()) {
            $email = cleanInput(post('email'));
            $password = post('password');
            
            if (empty($email) || empty($password)) {
                setFlash('error', 'Email dan password wajib diisi');
            } else {
                $user = $this->userModel->verifyLogin($email, $password);
                
                if ($user) {
                    // Set session
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_data'] = $user;
                    
                    setFlash('success', 'Login berhasil! Selamat datang, ' . $user['name']);
                    redirect(adminUrl());
                } else {
                    setFlash('error', 'Email atau password salah');
                }
            }
        }
        
        // Load login view
        require_once APP_PATH . '/views/admin/auth/login.php';
    }
    
    public function logout() {
        // Destroy session
        session_destroy();
        setFlash('success', 'Logout berhasil');
        redirect(adminUrl('login'));
    }
}

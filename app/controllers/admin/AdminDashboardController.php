<?php
/**
 * Admin Dashboard Controller
 */

require_once APP_PATH . '/models/Post.php';
require_once APP_PATH . '/models/Event.php';
require_once APP_PATH . '/models/Applicant.php';
require_once APP_PATH . '/models/User.php';

class AdminDashboardController {
    private $postModel;
    private $eventModel;
    private $applicantModel;
    private $userModel;
    
    public function __construct() {
        requireLogin();
        
        $this->postModel = new Post();
        $this->eventModel = new Event();
        $this->applicantModel = new Applicant();
        $this->userModel = new User();
    }
    
    public function index() {
        // Get statistics
        $stats = [
            'total_news' => $this->postModel->count("type = 'news'"),
            'total_announcements' => $this->postModel->count("type = 'announcement'"),
            'total_pages' => $this->postModel->count("type = 'page'"),
            'total_events' => $this->eventModel->count(),
            'total_applicants' => $this->applicantModel->count(),
            'pending_applicants' => $this->applicantModel->count("status = 'pending'"),
            'total_users' => $this->userModel->count(),
        ];
        
        // Get recent news
        $recentNews = $this->postModel->getRecent('news', 5);
        
        // Get recent applicants
        $recentApplicants = $this->applicantModel->query(
            "SELECT * FROM applicants ORDER BY created_at DESC LIMIT 5"
        );
        
        // Get upcoming events
        $upcomingEvents = $this->eventModel->getUpcoming(5);
        
        // Load view
        $pageTitle = 'Dashboard';
        require_once APP_PATH . '/views/admin/dashboard/index.php';
    }
}

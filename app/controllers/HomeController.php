<?php
/**
 * Home Controller
 */

require_once APP_PATH . '/models/Post.php';
require_once APP_PATH . '/models/Event.php';

class HomeController {
    private $postModel;
    private $eventModel;
    
    public function __construct() {
        $this->postModel = new Post();
        $this->eventModel = new Event();
    }
    
    public function index() {
        // Get recent news
        $recentNews = $this->postModel->getRecent('news', 6);
        
        // Get recent announcements
        $recentAnnouncements = $this->postModel->getRecent('announcement', 5);
        
        // Get upcoming events
        $upcomingEvents = $this->eventModel->getUpcoming(5);
        
        // Load view
        $pageTitle = 'Beranda';
        require_once APP_PATH . '/views/home/index.php';
    }
}

<?php
/**
 * Main Entry Point
 */

// Start session
session_start();

// Load configuration
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/db.php';

// Load helpers
require_once APP_PATH . '/helpers/functions.php';
require_once APP_PATH . '/helpers/upload.php';
require_once APP_PATH . '/helpers/pagination.php';

// Simple routing
$route = get('route', 'home');
$action = get('action', 'index');

// Parse route
$parts = explode('/', $route);
$controller = $parts[0];
$id = $parts[1] ?? null;

// Map routes to controllers
$controllerMap = [
    'home' => 'HomeController',
    'news' => 'NewsController',
    'berita' => 'NewsController',
    'announcements' => 'AnnouncementController',
    'pengumuman' => 'AnnouncementController',
    'events' => 'EventController',
    'agenda' => 'EventController',
    'profile' => 'ProfileController',
    'profil' => 'ProfileController',
    'teachers' => 'TeacherController',
    'guru' => 'TeacherController',
    'staff' => 'StaffController',
    'gallery' => 'GalleryController',
    'galeri' => 'GalleryController',
    'documents' => 'DocumentController',
    'dokumen' => 'DocumentController',
    'ppdb' => 'PpdbController',
    'contact' => 'ContactController',
    'kontak' => 'ContactController',
    'page' => 'PageController',
    'search' => 'SearchController',
    'sitemap' => 'SitemapController',
];

// Get controller class
$controllerClass = $controllerMap[$controller] ?? 'HomeController';
$controllerFile = APP_PATH . '/controllers/' . $controllerClass . '.php';

// Load and execute controller
if (file_exists($controllerFile)) {
    require_once $controllerFile;
    
    $controllerInstance = new $controllerClass();
    
    // Call action method
    if ($id && method_exists($controllerInstance, 'show')) {
        $controllerInstance->show($id);
    } elseif (method_exists($controllerInstance, $action)) {
        $controllerInstance->$action();
    } else {
        $controllerInstance->index();
    }
} else {
    // 404 Not Found
    http_response_code(404);
    require_once APP_PATH . '/views/errors/404.php';
}

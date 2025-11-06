<?php
/**
 * Admin Entry Point
 */

session_start();

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';

require_once APP_PATH . '/helpers/functions.php';
require_once APP_PATH . '/helpers/upload.php';
require_once APP_PATH . '/helpers/pagination.php';

$route = get('route', '');
$action = get('action', 'index');
$id = get('id');

if (!isLoggedIn() && $route !== 'login') {
    $route = 'login';
}

if (isLoggedIn() && $route === 'login') {
    redirect(ADMIN_URL);
}

if (empty($route)) {
    $route = isLoggedIn() ? 'dashboard' : 'login';
}

$parts = explode('/', $route);
$controller = $parts[0];

$controllerMap = [
    'dashboard' => 'AdminDashboardController',
    'login' => 'AdminAuthController',
    'logout' => 'AdminAuthController',
    'posts' => 'AdminPostController',
    'news' => 'AdminPostController',
    'pages' => 'AdminPostController',
    'announcements' => 'AdminPostController',
    'categories' => 'AdminCategoryController',
    'tags' => 'AdminTagController',
    'events' => 'AdminEventController',
    'gallery' => 'AdminGalleryController',
    'media' => 'AdminGalleryController',
    'documents' => 'AdminDocumentController',
    'teachers' => 'AdminTeacherController',
    'staff' => 'AdminStaffController',
    'ppdb' => 'AdminPpdbController',
    'applicants' => 'AdminPpdbController',
    'users' => 'AdminUserController',
    'settings' => 'AdminSettingController',
];

// Get controller class
$controllerClass = $controllerMap[$controller] ?? 'AdminAuthController';
$controllerFile = APP_PATH . '/controllers/admin/' . $controllerClass . '.php';

// Load and execute controller
if (file_exists($controllerFile)) {
    require_once $controllerFile;
    
    $controllerInstance = new $controllerClass();
    
    // Special handling for logout
    if ($controller === 'logout') {
        $controllerInstance->logout();
        exit;
    }
    
    // Call action method
    if ($id && method_exists($controllerInstance, $action)) {
        $controllerInstance->$action($id);
    } elseif (method_exists($controllerInstance, $action)) {
        $controllerInstance->$action();
    } else {
        $controllerInstance->index();
    }
} else {
    // 404 Not Found
    http_response_code(404);
    echo '404 - Controller not found';
}

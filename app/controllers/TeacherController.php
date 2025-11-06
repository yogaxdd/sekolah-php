<?php
/**
 * Teacher Controller
 */

require_once APP_PATH . '/models/Teacher.php';

class TeacherController {
    private $teacherModel;
    
    public function __construct() {
        $this->teacherModel = new Teacher();
    }
    
    public function index() {
        $page = intval(get('page', 1));
        $result = $this->teacherModel->paginate($page, 12, '', [], 'name', 'ASC');
        
        $teachers = $result['data'];
        $pagination = $result['pagination'];
        $pagination['base_url'] = url('teachers?');
        
        // Load view
        $pageTitle = 'Guru & Pengajar';
        require_once APP_PATH . '/views/teachers/index.php';
    }
}

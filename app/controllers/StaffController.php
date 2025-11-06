<?php
/**
 * Staff Controller
 */

require_once APP_PATH . '/models/Staff.php';

class StaffController {
    private $staffModel;
    
    public function __construct() {
        $this->staffModel = new Staff();
    }
    
    public function index() {
        $page = intval(get('page', 1));
        $result = $this->staffModel->paginate($page, 12, '', [], 'name', 'ASC');
        
        $staff = $result['data'];
        $pagination = $result['pagination'];
        $pagination['base_url'] = url('staff?');
        
        // Load view
        $pageTitle = 'Staf & Karyawan';
        require_once APP_PATH . '/views/staff/index.php';
    }
}

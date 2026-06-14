<?php
/**
 * Projects Controller
 */
require_once 'Controller.php';

class ProjectsController extends Controller {
    private $projectModel;

    public function __construct() {
        // Ensure user is logged in
        if(!isLoggedIn()) {
            redirect('auth/login');
        }
        $this->projectModel = $this->model('Project');
    }

    public function index() {
        $projects = $this->projectModel->getAllWithClient();

        $data = [
            'title' => 'Projects',
            'projects' => $projects
        ];

        // Capture view output
        ob_start();
        extract($data);
        require APPROOT . '/views/projects/index.php';
        $content = ob_get_clean();

        $this->view('layouts/admin', [
            'title' => $data['title'],
            'content' => $content
        ]);
    }
}

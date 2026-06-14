<?php
/**
 * Leads Controller
 */
require_once 'Controller.php';

class LeadsController extends Controller {
    private $leadModel;

    public function __construct() {
        if (!isLoggedIn()) {
            redirect('auth/login');
        }
        $this->leadModel = $this->model('Lead');
    }

    /**
     * List all leads
     */
    public function index() {
        $leads = $this->leadModel->getAll();
        
        $data = [
            'title' => 'Leads',
            'leads' => $leads
        ];

        ob_start();
        $this->view('leads/index', $data);
        $content = ob_get_clean();

        $this->view('layouts/admin', [
            'title' => $data['title'],
            'content' => $content
        ]);
    }

    /**
     * Show single lead
     */
    public function show($id) {
        $lead = $this->leadModel->findById($id);
        if (!$lead) {
            redirect('leads');
        }

        $data = [
            'title' => 'Lead Details',
            'lead' => $lead
        ];

        ob_start();
        $this->view('leads/show', $data);
        $content = ob_get_clean();

        $this->view('layouts/admin', [
            'title' => $data['title'],
            'content' => $content
        ]);
    }
}

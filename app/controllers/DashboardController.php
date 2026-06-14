<?php
/**
 * Dashboard Controller
 */
require_once 'Controller.php';

class DashboardController extends Controller {

    public function __construct() {
        if (!isLoggedIn()) {
            redirect('auth/login');
        }
    }

    public function index() {
        // Mock data for now (will be connected to actual DB metrics later)
        $data = [
            'title' => 'Dashboard',
            'stats' => [
                'total_clients' => 124,
                'active_projects' => 45,
                'open_tickets' => 12,
                'monthly_revenue' => '12,500.00'
            ]
        ];

        // Capture dashboard view output
        ob_start();
        $this->view('dashboard/index', $data);
        $content = ob_get_clean();

        // Load content into master layout
        $this->view('layouts/admin', [
            'title' => $data['title'],
            'content' => $content
        ]);
    }
}

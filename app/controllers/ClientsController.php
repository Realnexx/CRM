<?php
/**
 * Clients Controller
 */
require_once 'Controller.php';

class ClientsController extends Controller {
    private $clientModel;

    public function __construct() {
        if (!isLoggedIn()) {
            redirect('auth/login');
        }
        $this->clientModel = $this->model('Client');
    }

    /**
     * List all clients
     */
    public function index() {
        $clients = $this->clientModel->getAll();
        
        $data = [
            'title' => 'Clients',
            'clients' => $clients
        ];

        // Capture view output
        ob_start();
        $this->view('clients/index', $data);
        $content = ob_get_clean();

        // Load into master layout
        $this->view('layouts/admin', [
            'title' => $data['title'],
            'content' => $content
        ]);
    }

    /**
     * Show single client
     */
    public function show($id) {
        $client = $this->clientModel->findById($id);
        if (!$client) {
            redirect('clients');
        }

        $data = [
            'title' => 'Client Details',
            'client' => $client
        ];

        ob_start();
        $this->view('clients/show', $data);
        $content = ob_get_clean();

        $this->view('layouts/admin', [
            'title' => $data['title'],
            'content' => $content
        ]);
    }
}

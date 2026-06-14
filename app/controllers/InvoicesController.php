<?php
/**
 * Invoices Controller
 */
require_once 'Controller.php';

class InvoicesController extends Controller {
    private $invoiceModel;

    public function __construct() {
        if(!isLoggedIn()) {
            redirect('auth/login');
        }
        $this->invoiceModel = $this->model('Invoice');
    }

    public function index() {
        $invoices = $this->invoiceModel->getAllWithClient();

        $data = [
            'title' => 'Invoices',
            'invoices' => $invoices
        ];

        // Capture view output
        ob_start();
        extract($data);
        require APPROOT . '/views/invoices/index.php';
        $content = ob_get_clean();

        $this->view('layouts/admin', [
            'title' => $data['title'],
            'content' => $content
        ]);
    }
}

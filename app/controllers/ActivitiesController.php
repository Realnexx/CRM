<?php
/**
 * Activities Controller
 */
require_once 'Controller.php';

class ActivitiesController extends Controller {
    private $activityModel;

    public function __construct() {
        if (!isLoggedIn()) {
            redirect('auth/login');
        }
        $this->activityModel = $this->model('Activity');
    }

    /**
     * Display activity logs
     */
    public function index() {
        $data = [
            'title' => 'Activity Logs',
            'stats' => [
                'total' => $this->activityModel->countTotal(),
                'today' => $this->activityModel->countToday(),
                'active_users' => $this->activityModel->countActiveUsersToday()
            ],
            'modules' => $this->activityModel->getUniqueModules(),
            'users' => $this->activityModel->getInvolvedUsers()
        ];

        ob_start();
        $this->view('activities/index', $data);
        $content = ob_get_clean();

        $this->view('layouts/admin', [
            'title'   => $data['title'],
            'content' => $content,
        ]);
    }

    /**
     * AJAX: Server-side DataTables
     */
    public function dataTable() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Invalid request'], 405);
        }

        $draw = $_POST['draw'];
        $start = $_POST['start'];
        $length = $_POST['length'];
        $search = $_POST['search']['value'];
        $orderColumn = $_POST['order'][0]['column'];
        $orderDir = $_POST['order'][0]['dir'];

        // Get filters from POST
        $filters = [
            'user_id' => $_POST['user_id'] ?? '',
            'module'  => $_POST['module'] ?? '',
            'action'  => $_POST['action'] ?? ''
        ];

        $result = $this->activityModel->getServerSide($start, $length, $search, $orderColumn, $orderDir, $filters);
        
        $totalRecordsRes = $this->activityModel->db->query("SELECT COUNT(*) as count FROM audit_logs");
        $totalRecords = $totalRecordsRes->fetch_assoc()['count'];

        $response = [
            "draw"            => intval($draw),
            "recordsTotal"    => intval($totalRecords),
            "recordsFiltered" => intval($result['totalFiltered']),
            "data"            => $result['data']
        ];

        $this->json($response);
    }
    /**
     * AJAX: Get metadata (stats, modules, users) for logs
     */
    public function getMetadata() {
        $data = [
            'stats' => [
                'total' => $this->activityModel->countTotal(),
                'today' => $this->activityModel->countToday(),
                'active_users' => $this->activityModel->countActiveUsersToday()
            ],
            'modules' => $this->activityModel->getUniqueModules(),
            'users' => $this->activityModel->getInvolvedUsers()
        ];
        $this->json($data);
    }
    /**
     * AJAX: Delete selected logs
     */
    public function deleteSelected() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Invalid request'], 405);
        }

        $ids = $_POST['ids'] ?? [];
        if (empty($ids)) {
            $this->json(['success' => false, 'message' => 'No logs selected'], 400);
        }

        if ($this->activityModel->deleteMultiple($ids)) {
            $count = count($ids);
            $this->activityModel->logActivity('Delete Logs', 'Activity Logs', "Bulk deleted $count audit log entries.");
            $this->json(['success' => true, 'message' => "$count logs deleted successfully"]);
        } else {
            $this->json(['success' => false, 'message' => 'Failed to delete logs']);
        }
    }
}

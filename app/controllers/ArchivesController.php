<?php
/**
 * Archives Controller
 */
require_once 'Controller.php';

class ArchivesController extends Controller {
    private $userModel;
    private $roleModel;
    private $invoiceModel;

    public function __construct() {
        if (!isLoggedIn()) {
            redirect('auth/login');
        }
        $this->userModel = $this->model('User');
        // $this->roleModel = $this->model('Role'); // Uncomment when Role model exists
        // $this->invoiceModel = $this->model('Invoice'); // Uncomment when Invoice model exists
    }

    /**
     * View Deleted Users
     */
    public function users() {
        requirePermission('users.view');
        $users = $this->userModel->getArchived();
        $stats = [
            'total' => $this->userModel->countArchived()
        ];

        $data = [
            'title' => 'Deleted Users',
            'users' => $users,
            'stats' => $stats
        ];

        ob_start();
        $this->view('archives/users', $data);
        $content = ob_get_clean();

        $this->view('layouts/admin', [
            'title'   => $data['title'],
            'content' => $content,
        ]);
    }

    /**
     * View Deleted Roles
     */
    public function roles() {
        $data = [
            'title' => 'Deleted Roles',
            'roles' => [],
            'stats' => ['total' => 0]
        ];

        ob_start();
        $this->view('archives/roles', $data);
        $content = ob_get_clean();

        $this->view('layouts/admin', [
            'title'   => $data['title'],
            'content' => $content,
        ]);
    }

    /**
     * View Deleted Transactions
     */
    public function transactions() {
        $data = [
            'title' => 'Deleted Transactions',
            'transactions' => [],
            'stats' => ['total' => 0]
        ];

        ob_start();
        $this->view('archives/transactions', $data);
        $content = ob_get_clean();

        $this->view('layouts/admin', [
            'title'   => $data['title'],
            'content' => $content,
        ]);
    }

    /**
     * AJAX: Restore user
     */
    public function restore_user($id) {
        requirePermission('restore_user');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Invalid request'], 405);
        }

        // Get user data BEFORE restoring to log it accurately
        $result = $this->userModel->db->query("SELECT name, username FROM users WHERE id = " . (int)$id);
        $user = $result->fetch_assoc();
        $name = $user['name'] ?? 'Unknown';
        $handle = $user['username'] ?? 'NoHandle';

        if ($this->userModel->restore((int)$id)) {
            $this->userModel->logActivity('Restore User', 'Archives', "Successfully restored user account: $name (@$handle). Account is now active.");
            $this->json(['success' => true, 'message' => 'User restored successfully.']);
        } else {
            $this->userModel->logActivity('Restore User Error', 'Archives', "Failed attempt to restore user account: $name (@$handle).");
            $this->json(['success' => false, 'message' => 'Failed to restore user.']);
        }
    }

    /**
     * AJAX: Permanent delete user
     */
    public function permanent_delete_user($id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Invalid request'], 405);
        }

        // Fetch user data before deletion for logging
        $result = $this->userModel->db->query("SELECT name, username FROM users WHERE id = " . (int)$id);
        $user = $result->fetch_assoc();
        $name = $user['name'] ?? 'Unknown';
        $handle = $user['username'] ?? 'NoHandle';

        if ($this->userModel->hardDelete((int)$id)) {
            $this->userModel->logActivity('Permanent Purge', 'Archives', "CRITICAL: Permanently purged user record: $name (@$handle). This action is irreversible.");
            $this->json(['success' => true, 'message' => 'User permanently deleted.']);
        } else {
            $this->userModel->logActivity('Purge Error', 'Archives', "Failed to permanently purge user record: $name (@$handle).");
            $this->json(['success' => false, 'message' => 'Failed to permanently delete user.']);
        }
    }
}

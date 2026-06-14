<?php
/**
 * Users Controller
 */
require_once 'Controller.php';

class UsersController extends Controller {
    private $userModel;

    public function __construct() {
        if (!isLoggedIn()) {
            redirect('auth/login');
        }
        $this->userModel = $this->model('User');
        
        // Define PUBROOT if not defined (fallback)
        if (!defined('PUBROOT')) {
            define('PUBROOT', dirname(APPROOT) . '/public');
        }
    }

    /**
     * List all users
     */
    public function index() {
        requirePermission('users.view');
        $users = $this->userModel->getAll();
        $roles = $this->userModel->getAllRoles();

        $stats = $this->getDashboardStats();

        $data = [
            'title'   => 'Users',
            'users'   => $users,
            'roles'   => $roles,
            'stats'   => $stats,
        ];

        ob_start();
        $this->view('users/index', $data);
        $content = ob_get_clean();

        $this->view('layouts/admin', [
            'title'   => $data['title'],
            'content' => $content,
        ]);
    }

    /**
     * AJAX: Create user
     */
    public function store() {
        requirePermission('users.create');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Invalid request'], 405);
        }

        $data = [
            'role_id'     => (int)($_POST['role_id'] ?? 0),
            'unique_id'   => trim($_POST['unique_id'] ?? ''),
            'username'    => trim($_POST['username'] ?? ''),
            'first_name'  => trim($_POST['first_name'] ?? ''),
            'middle_name' => trim($_POST['middle_name'] ?? ''),
            'last_name'   => trim($_POST['last_name'] ?? ''),
            'ext_name'    => trim($_POST['ext_name'] ?? ''),
            'email'       => trim($_POST['email'] ?? ''),
            'password'    => $_POST['password'] ?? '',
            'phone'       => trim($_POST['phone'] ?? ''),
            'status'      => $_POST['status'] ?? 'active',
            'image'       => null
        ];

        // Handle Image Upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $targetDir = 'uploads/users/';
            $uploadPath = PUBROOT . '/' . $targetDir;
            if (!is_dir($uploadPath)) mkdir($uploadPath, 0777, true);
            
            $fileName = time() . '_' . basename($_FILES['image']['name']);
            if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath . $fileName)) {
                $data['image'] = $targetDir . $fileName;
            }
        }

        // Auto-generate Unique ID if not present (for new users)
        if (empty($data['unique_id']) || $data['unique_id'] === 'GENERATING...') {
            $data['unique_id'] = 'RYL-' . rand(1000, 9999) . '-' . date('y');
        }

        // Auto-generate Password: username + current year
        if (empty($data['password'])) {
            $data['password'] = $data['username'] . date('Y');
        }

        if (empty($data['first_name']) || empty($data['last_name']) || empty($data['email']) || empty($data['username'])) {
            $this->json(['success' => false, 'message' => 'First name, last name, email, and username are required.']);
            return;
        }

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $this->json(['success' => false, 'message' => 'Invalid email address.']);
            return;
        }

        // Check email uniqueness
        $existing = $this->userModel->findByEmail($data['email']);
        if ($existing) {
            $this->json(['success' => false, 'message' => 'Email is already in use.']);
            return;
        }

        // Check username uniqueness
        $existingUser = $this->userModel->findByUsername($data['username']);
        if ($existingUser) {
            $this->json(['success' => false, 'message' => 'Username is already in use.']);
            return;
        }

        $id = $this->userModel->create($data);
        if ($id) {
            $user = $this->userModel->findById($id);
            if ($user) {
                $userName = $user['name'] ?? 'Unnamed';
                $userHandle = $user['username'] ?? 'NoUsername';
                $roleName = $user['role_name'] ?? 'NoRole';
                $this->userModel->logActivity('Create User', 'Users', "Created new user: $userName (@$userHandle) with role '$roleName'");
            }
            $this->json([
                'success' => true, 
                'message' => 'User created successfully.', 
                'user' => $user,
                'stats' => $this->getDashboardStats()
            ]);
        } else {
            $this->json(['success' => false, 'message' => 'Failed to create user. Please try again.']);
        }
    }

    /**
     * AJAX: Get single user for editing
     */
    public function show($id) {
        $user = $this->userModel->findById((int)$id);
        if (!$user) {
            $this->json(['success' => false, 'message' => 'User not found.'], 404);
            return;
        }
        unset($user['password']);
        $this->json(['success' => true, 'user' => $user]);
    }

    /**
     * AJAX: Update user
     */
    public function update($id) {
        requirePermission('users.edit');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Invalid request'], 405);
        }

        $existing = $this->userModel->findById((int)$id);
        if (!$existing) {
            $this->json(['success' => false, 'message' => 'User not found.'], 404);
            return;
        }

        $data = [
            'role_id'     => (int)($_POST['role_id'] ?? 0),
            'unique_id'   => trim($_POST['unique_id'] ?? ''),
            'username'    => trim($_POST['username'] ?? ''),
            'first_name'  => trim($_POST['first_name'] ?? ''),
            'middle_name' => trim($_POST['middle_name'] ?? ''),
            'last_name'   => trim($_POST['last_name'] ?? ''),
            'ext_name'    => trim($_POST['ext_name'] ?? ''),
            'email'       => trim($_POST['email'] ?? ''),
            'password'    => $_POST['password'] ?? '',
            'phone'       => trim($_POST['phone'] ?? ''),
            'status'      => $_POST['status'] ?? 'active',
            'image'       => $existing['image']
        ];

        // Handle Image Upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $targetDir = 'uploads/users/';
            $uploadPath = PUBROOT . '/' . $targetDir;
            if (!is_dir($uploadPath)) mkdir($uploadPath, 0777, true);
            
            $fileName = time() . '_' . basename($_FILES['image']['name']);
            if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath . $fileName)) {
                $data['image'] = $targetDir . $fileName;
            }
        }

        if (empty($data['first_name']) || empty($data['last_name']) || empty($data['email']) || empty($data['username'])) {
            $this->json(['success' => false, 'message' => 'First name, last name, email, and username are required.']);
            return;
        }

        // Check email uniqueness (exclude current user)
        $emailCheck = $this->userModel->findByEmail($data['email']);
        if ($emailCheck && $emailCheck['id'] != $id) {
            $this->json(['success' => false, 'message' => 'Email is already in use by another account.']);
            return;
        }

        // Check username uniqueness (exclude current user)
        $userCheck = $this->userModel->findByUsername($data['username']);
        if ($userCheck && $userCheck['id'] != $id) {
            $this->json(['success' => false, 'message' => 'Username is already in use by another account.']);
            return;
        }

        if ($this->userModel->update((int)$id, $data)) {
            $user = $this->userModel->findById((int)$id);
            
            // Sync session if updating own profile
            if ($id == $_SESSION['user_id']) {
                $_SESSION['user_name'] = $user['name'] ?? $_SESSION['user_name'];
                $_SESSION['user_email'] = $user['email'] ?? $_SESSION['user_email'];
                $_SESSION['user_image'] = $user['image'] ?? null;
            }

            if ($user) {
                $userName = $user['name'] ?? 'Unnamed';
                $userHandle = $user['username'] ?? 'NoUsername';
                $this->userModel->logActivity('Update User', 'Users', "Updated user details for: $userName (@$userHandle)");
            }
            if ($user) unset($user['password']);
            $this->json([
                'success' => true, 
                'message' => 'User updated successfully.', 
                'user' => $user,
                'image_url' => URLROOT . '/' . $data['image'],
                'stats' => $this->getDashboardStats()
            ]);
        } else {
            $this->json(['success' => false, 'message' => 'Failed to update user. Database Error: ' . $this->userModel->db->error]);
        }
    }

    /**
     * AJAX: Delete user
     */
    public function destroy($id) {
        requirePermission('users.delete');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Invalid request'], 405);
        }

        // Prevent self-deletion
        if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $id) {
            $this->json(['success' => false, 'message' => 'You cannot delete your own account.']);
            return;
        }

        $user = $this->userModel->findById((int)$id);
        if (!$user) {
            $this->json(['success' => false, 'message' => 'User not found.'], 404);
            return;
        }

        if ($this->userModel->delete((int)$id)) {
            $userName = $user['name'] ?? 'Unnamed';
            $userHandle = $user['username'] ?? 'NoUsername';
            $this->userModel->logActivity('Delete User', 'Users', "Soft deleted user account: $userName (@$userHandle)");
            $this->json([
                'success' => true, 
                'message' => 'User deleted successfully.',
                'stats' => $this->getDashboardStats()
            ]);
        } else {
            $this->json(['success' => false, 'message' => 'Failed to delete user.']);
        }
    }
    /**
     * AJAX: DataTables Server-side
     */
     public function dataTable() {
        requirePermission('users.view');
        $draw = $_POST['draw'];
        $start = $_POST['start'];
        $length = $_POST['length'];
        $search = $_POST['search']['value'];
        $orderColumn = $_POST['order'][0]['column'];
        $orderDir = $_POST['order'][0]['dir'];

        $totalRecords = $this->userModel->countAll();
        $result = $this->userModel->getServerSide($start, $length, $search, $orderColumn, $orderDir);
        
        $data = $result['data'];
        $totalFiltered = $result['totalFiltered'];

        $response = [
            "draw"            => intval($draw),
            "recordsTotal"    => intval($totalRecords),
            "recordsFiltered" => intval($totalFiltered),
            "data"            => $data
        ];
        $this->json($response);
    }
    /**
     * Helper: Get dashboard statistics
     */
    private function getDashboardStats() {
        return [
            'total'     => $this->userModel->countAll(),
            'online'    => $this->userModel->countOnline(),
            'active'    => $this->userModel->countByStatus('active'),
            'suspended' => $this->userModel->countByStatus('suspended'),
            'inactive'  => $this->userModel->countByStatus('inactive'),
        ];
    }
}

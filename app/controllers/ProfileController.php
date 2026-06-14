<?php
/**
 * Profile Controller
 */
require_once 'Controller.php';

class ProfileController extends Controller {
    private $userModel;

    public function __construct() {
        if (!isLoggedIn()) {
            redirect('auth/login');
        }
        $this->userModel = $this->model('User');
    }

    /**
     * Show Profile Page
     */
    public function index() {
        $user = $this->userModel->findById($_SESSION['user_id']);

        if (!$user) {
            redirect('auth/logout');
        }

        $data = ['title' => 'My Profile', 'user' => $user];

        ob_start();
        $this->view('profile/index', $data);
        $content = ob_get_clean();

        $this->view('layouts/admin', [
            'title'   => $data['title'],
            'content' => $content,
        ]);
    }

    /**
     * AJAX: Update profile info
     */
    public function update() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Invalid request'], 405);
        }

        $id = $_SESSION['user_id'];
        $user = $this->userModel->findById($id);

        if (!$user) {
            $this->json(['success' => false, 'message' => 'User not found'], 404);
        }

        $first_name  = trim($_POST['first_name'] ?? '');
        $last_name   = trim($_POST['last_name'] ?? '');
        $middle_name = trim($_POST['middle_name'] ?? '');
        $ext_name    = trim($_POST['ext_name'] ?? '');
        $email       = trim($_POST['email'] ?? '');
        $phone       = trim($_POST['phone'] ?? '');

        if (empty($first_name) || empty($last_name) || empty($email)) {
            $this->json(['success' => false, 'message' => 'First name, last name, and email are required.']);
        }

        $data = [
            'role_id'     => $user['role_id'],
            'unique_id'   => $user['unique_id'],
            'username'    => $user['username'],
            'first_name'  => $first_name,
            'middle_name' => $middle_name,
            'last_name'   => $last_name,
            'ext_name'    => $ext_name,
            'email'       => $email,
            'image'       => $user['image'],
            'phone'       => $phone,
            'status'      => $user['status'],
            'password'    => '' // no password change here
        ];

        // Handle Profile Image Upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $targetDir = 'uploads/users/';
            $uploadPath = dirname(APPROOT) . '/public/' . $targetDir;
            if (!is_dir($uploadPath)) mkdir($uploadPath, 0777, true);
            
            $fileName = time() . '_' . basename($_FILES['image']['name']);
            if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath . $fileName)) {
                $data['image'] = $targetDir . $fileName;
            }
        }

        if ($this->userModel->update($id, $data)) {
            // Refresh session data
            $fullName = trim("$first_name $last_name");
            $_SESSION['user_name']  = $fullName;
            $_SESSION['user_email'] = $email;
            $_SESSION['user_image'] = $data['image'];

            $this->userModel->logActivity('Update Profile', 'Profile', "User updated their profile information.");
            $this->json([
                'success' => true, 
                'message' => 'Profile updated successfully.', 
                'name' => $fullName,
                'image_url' => URLROOT . '/' . $data['image']
            ]);
        } else {
            $this->json(['success' => false, 'message' => 'Failed to update profile.']);
        }
    }

    /**
     * AJAX: Change password
     */
    public function changePassword() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Invalid request'], 405);
        }

        $id   = $_SESSION['user_id'];
        $user = $this->userModel->findById($id);

        $current  = $_POST['current_password'] ?? '';
        $new      = $_POST['new_password'] ?? '';
        $confirm  = $_POST['confirm_password'] ?? '';

        if (empty($current) || empty($new) || empty($confirm)) {
            $this->json(['success' => false, 'message' => 'All password fields are required.']);
        }

        if (!password_verify($current, $user['password'])) {
            $this->json(['success' => false, 'message' => 'Current password is incorrect.']);
        }

        if (strlen($new) < 6) {
            $this->json(['success' => false, 'message' => 'New password must be at least 6 characters.']);
        }

        if ($new !== $confirm) {
            $this->json(['success' => false, 'message' => 'New passwords do not match.']);
        }

        $stmt = $this->userModel->db->prepare("UPDATE users SET password = ?, updated_at = NOW() WHERE id = ?");
        $hashed = password_hash($new, PASSWORD_DEFAULT);
        $stmt->bind_param("si", $hashed, $id);

        if ($stmt->execute()) {
            $this->userModel->logActivity('Change Password', 'Profile', "User changed their account password.");
            $this->json(['success' => true, 'message' => 'Password changed successfully.']);
        } else {
            $this->json(['success' => false, 'message' => 'Failed to change password.']);
        }
    }
}

<?php
/**
 * Authentication Controller
 */
require_once 'Controller.php';

class AuthController extends Controller {
    private $userModel;
    private $settingModel;

    public function __construct() {
        $this->userModel = $this->model('User');
        $this->settingModel = $this->model('Setting');
    }

    /**
     * Default Index (Show Login)
     */
    public function index() {
        $this->login();
    }

    /**
     * Show Login Page
     */
    public function login() {
        if (isLoggedIn()) {
            redirect('dashboard');
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Process form
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_FULL_SPECIAL_CHARS);
            
            $data = [
                'username' => trim($_POST['username'] ?? ''),
                'password' => trim($_POST['password'] ?? ''),
                'username_err' => '',
                'password_err' => ''
            ];

            // Validate username
            if (empty($data['username'])) {
                $data['username_err'] = 'Please enter username';
            }

            // Validate password
            if (empty($data['password'])) {
                $data['password_err'] = 'Please enter password';
            }

            // Check for user
            if (empty($data['username_err']) && empty($data['password_err'])) {
                $user = $this->userModel->findByUsername($data['username']);

                if ($user) {
                    // ─── Check Lockout ───────────────────────────────────────────────
                    if (!empty($user['lockout_until'])) {
                        $lockout = strtotime($user['lockout_until']);
                        if ($lockout > time()) {
                            $remainingSecs = $lockout - time();
                            $msg = "Account locked.";
                            if (isset($_POST['ajax'])) {
                                $this->json([
                                    'success' => false, 
                                    'message' => $msg, 
                                    'is_locked' => true,
                                    'remaining_seconds' => $remainingSecs
                                ]);
                            }
                            $data['username_err'] = $msg;
                            $this->view('auth/login', $data);
                            return;
                        }
                    }

                    if (password_verify($data['password'], $user['password'])) {
                        // Reset Attempts on Success
                        $this->userModel->resetLoginAttempts($user['id']);

                        // Create Session
                        $this->createUserSession($user);
                        
                        if (isset($_POST['ajax'])) {
                            $this->json(['success' => true, 'redirect' => URLROOT . '/dashboard']);
                        }
                    } else {
                        // Increment Attempts on Failure
                        $attempts = (int)$user['login_attempts'] + 1;
                        $maxAttempts = (int)($this->settingModel->get('security_max_login_attempts') ?: 5);
                        
                        $isLocked = false;
                        $remainingSecs = 0;

                        if ($attempts >= $maxAttempts) {
                            // Base Lock in minutes
                            $baseMins = (int)($this->settingModel->get('security_lockout_time') ?: 30);
                            
                            // Extra Penalty: 30 seconds for every failed attempt beyond the max
                            $extraSeconds = ($attempts - $maxAttempts) * 30;
                            
                            $lockoutUntil = date('Y-m-d H:i:s', strtotime("+$baseMins minutes +$extraSeconds seconds"));
                            $this->userModel->setLockout($user['id'], $attempts, $lockoutUntil);
                            
                            $isLocked = true;
                            $remainingSecs = ($baseMins * 60) + $extraSeconds;
                        } else {
                            $this->userModel->incrementLoginAttempts($user['id'], $attempts);
                        }

                        $remainingStrikes = $maxAttempts - $attempts;
                        $msg = "Password incorrect. " . ($remainingStrikes > 0 ? "$remainingStrikes attempts remaining." : "Account locked.");
                        
                        if (isset($_POST['ajax'])) {
                            $this->json([
                                'success' => false, 
                                'message' => $msg, 
                                'is_locked' => $isLocked,
                                'remaining_seconds' => $remainingSecs
                            ]);
                        }
                        $data['password_err'] = $msg;
                        $this->view('auth/login', $data);
                    }
                } else {
                    $msg = 'No user found';
                    if (isset($_POST['ajax'])) {
                        $this->json(['success' => false, 'message' => $msg]);
                    }
                    $data['username_err'] = $msg;
                    $this->view('auth/login', $data);
                }
            } else {
                if (isset($_POST['ajax'])) {
                    $this->json(['success' => false, 'message' => 'Please enter both fields']);
                }
                $this->view('auth/login', $data);
            }

        } else {
            // Init data
            $data = [
                'username' => '',
                'password' => '',
                'username_err' => '',
                'password_err' => ''
            ];

            $this->view('auth/login', $data);
        }
    }

    /**
     * Create User Session
     */
    private function createUserSession($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_username'] = $user['username'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_role'] = $user['role_slug'];
        $_SESSION['user_image'] = $user['image'];
        $_SESSION['role_id'] = $user['role_id'];
        $_SESSION['permissions'] = $this->userModel->getPermissions($user['role_id']);
        
        // Track the current version of the role's permissions to detect future online updates
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT permissions_updated_at FROM roles WHERE id = ?");
        $stmt->bind_param("i", $user['role_id']);
        $stmt->execute();
        $roleInfo = $stmt->get_result()->fetch_assoc();
        $_SESSION['permissions_role_version'] = isset($roleInfo['permissions_updated_at']) ? strtotime($roleInfo['permissions_updated_at']) : time();
        
        // Update login info
        $this->userModel->updateLoginInfo($user['id'], getIP());

        // Detailed Activity Log
        $this->userModel->logActivity('Login', 'Auth', "User '{$user['username']}' logged in successfully.");

        if (!isset($_POST['ajax'])) {
            redirect('dashboard');
        }
    }

    /**
     * Logout
     */
    public function logout() {
        if (isset($_SESSION['user_id'])) {
            $this->userModel->logActivity('Logout', 'Auth', "User '{$_SESSION['user_username']}' logged out.");
            $this->userModel->statusLogout($_SESSION['user_id']);
        }

        unset($_SESSION['user_id']);
        unset($_SESSION['user_email']);
        unset($_SESSION['user_username']);
        unset($_SESSION['user_name']);
        unset($_SESSION['user_role']);
        unset($_SESSION['permissions']);
        session_destroy();
        redirect('auth/login');
    }
    /**
     * Restricted Page (Access Denied)
     */
    public function restricted() {
        if (!isLoggedIn()) {
            redirect('auth/login');
        }
        $data = [
            'title' => 'Access Denied'
        ];
        $this->view('auth/restricted', $data);
    }
}

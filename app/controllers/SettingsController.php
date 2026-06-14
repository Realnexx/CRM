<?php
/**
 * Settings Controller
 */
require_once 'Controller.php';

class SettingsController extends Controller {
    private $settingModel;
    private $userModel;

    public function __construct() {
        if (!isLoggedIn()) {
            redirect('auth/login');
        }
        $this->settingModel = $this->model('Setting');
        $this->userModel    = $this->model('User');
    }

    /**
     * Main settings page
     */
    public function index() {
        requirePermission('settings.manage');
        $settings = $this->settingModel->getAll();

        ob_start();
        $this->view('settings/index', ['settings' => $settings]);
        $content = ob_get_clean();

        $this->view('layouts/admin', [
            'title'   => 'Settings',
            'content' => $content,
        ]);
    }

    /**
     * AJAX: Load general settings (GET)
     */
    public function getGeneral() {
        requirePermission('view_general_settings');
        $defaults = [
            'company_name'    => 'Reyal Studios',
            'system_email'    => 'hello@reyal.com',
            'company_phone'   => '',
            'company_address' => '',
            'timezone'        => 'Asia/Manila',
            'currency'        => 'PHP',
            'date_format'     => 'M d, Y',
            'app_name'        => 'Reyal CRM',
        ];

        $stored   = $this->settingModel->getAll();
        $settings = array_merge($defaults, $stored);
        $this->json(['success' => true, 'settings' => $settings]);
    }

    /**
     * AJAX: Save general settings (POST)
     */
    public function saveGeneral() {
        requirePermission('view_general_settings');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Invalid request'], 405);
        }

        $allowed = [
            'company_name', 'system_email', 'company_phone',
            'company_address', 'timezone', 'currency',
            'date_format', 'app_name',
        ];

        $data = [];
        foreach ($allowed as $key) {
            if (isset($_POST[$key])) {
                $data[$key] = trim($_POST[$key]);
            }
        }

        if (empty($data['company_name'])) {
            $this->json(['success' => false, 'message' => 'Company name is required.']);
        }
        if (empty($data['system_email']) || !filter_var($data['system_email'], FILTER_VALIDATE_EMAIL)) {
            $this->json(['success' => false, 'message' => 'A valid system email is required.']);
        }

        if ($this->settingModel->saveMany($data)) {
            $this->userModel->logActivity('Update Settings', 'Settings', 'General settings were updated.');
            $this->json(['success' => true, 'message' => 'General settings saved successfully.']);
        } else {
            $this->json(['success' => false, 'message' => 'Failed to save settings.']);
        }
    }

    /**
     * AJAX: Load branding settings (GET)
     */
    public function getBranding() {
        requirePermission('view_branding_settings');
        $defaults = [
            'brand_name'    => 'Royal CRM',
            'brand_tagline' => '',
            'brand_color'   => '#0EA5E9',
            'brand_logo'    => '',
        ];

        $stored   = $this->settingModel->getAll();
        $settings = array_merge($defaults, $stored);

        // Only expose branding-related keys
        $branding = [
            'brand_name'    => $settings['brand_name'],
            'brand_tagline' => $settings['brand_tagline'],
            'brand_color'   => $settings['brand_color'],
            'brand_logo'    => $settings['brand_logo'],
        ];

        $this->json(['success' => true, 'settings' => $branding]);
    }

    /**
     * AJAX: Save branding settings (POST)
     */
    public function saveBranding() {
        requirePermission('view_branding_settings');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Invalid request'], 405);
        }

        $allowed = ['brand_name', 'brand_tagline', 'brand_color'];
        $data = [];
        foreach ($allowed as $key) {
            if (isset($_POST[$key])) {
                $data[$key] = trim($_POST[$key]);
            }
        }

        // Validate hex color if provided
        if (!empty($data['brand_color']) && !preg_match('/^#[0-9A-Fa-f]{3,6}$/', $data['brand_color'])) {
            $this->json(['success' => false, 'message' => 'Invalid brand color format.']);
        }

        if ($this->settingModel->saveMany($data)) {
            $this->userModel->logActivity('Update Settings', 'Settings', 'Branding settings were updated.');
            $this->json(['success' => true, 'message' => 'Branding saved successfully.']);
        } else {
            $this->json(['success' => false, 'message' => 'Failed to save branding.']);
        }
    }

    /**
     * AJAX: Upload brand logo (POST multipart)
     */
    public function uploadLogo() {
        requirePermission('view_branding_settings');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Invalid request'], 405);
        }

        if (empty($_FILES['logo']['name'])) {
            $this->json(['success' => false, 'message' => 'No file received.']);
        }

        $file     = $_FILES['logo'];
        $allowed  = ['image/png', 'image/jpeg', 'image/svg+xml', 'image/webp'];
        $maxBytes = 2 * 1024 * 1024; // 2 MB

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $this->json(['success' => false, 'message' => 'Upload error: ' . $file['error']]);
        }

        if ($file['size'] > $maxBytes) {
            $this->json(['success' => false, 'message' => 'File exceeds 2MB limit.']);
        }

        $mime = mime_content_type($file['tmp_name']);
        if (!in_array($mime, $allowed)) {
            $this->json(['success' => false, 'message' => 'Invalid file type. PNG, JPG, SVG and WebP only.']);
        }

        $ext      = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = 'logo_' . time() . '.' . strtolower($ext);
        $destDir  = PUBROOT . '/uploads/branding/';
        $destPath = $destDir . $filename;

        if (!is_dir($destDir)) {
            mkdir($destDir, 0755, true);
        }

        if (!move_uploaded_file($file['tmp_name'], $destPath)) {
            $this->json(['success' => false, 'message' => 'Failed to save file.']);
        }

        // Delete old logo if stored
        $oldLogo = $this->settingModel->get('brand_logo');
        if ($oldLogo && $oldLogo !== 'uploads/branding/' . $filename) {
            $oldPath = PUBROOT . '/' . ltrim($oldLogo, '/');
            if (file_exists($oldPath)) {
                @unlink($oldPath);
            }
        }

        $relativePath = 'uploads/branding/' . $filename;
        $this->settingModel->set('brand_logo', $relativePath);

        $this->userModel->logActivity('Update Settings', 'Settings', 'Brand logo was updated.');
        $this->json([
            'success' => true,
            'message' => 'Logo uploaded.',
            'url'     => URLROOT . '/' . $relativePath,
        ]);
    }

    /**
     * AJAX: Load security settings (GET)
     */
    public function getSecurity() {
        requirePermission('view_security_and_access');
        $defaults = [
            'security_max_login_attempts' => '5',
            'security_session_timeout'    => '30',
            'security_password_complexity' => 'Strong (8+ chars, special symbols, mixed case)',
            'security_ip_whitelist'       => '',
            'security_ip_restrict'        => '0',
            'security_lockout_time'       => '30'
        ];

        $stored   = $this->settingModel->getAll();
        $settings = array_merge($defaults, $stored);

        $security = [
            'security_max_login_attempts' => $settings['security_max_login_attempts'] ?? '5',
            'security_session_timeout'    => $settings['security_session_timeout'] ?? '30',
            'security_password_complexity' => $settings['security_password_complexity'] ?? 'Strong (8+ chars, special symbols, mixed case)',
            'security_ip_whitelist'       => $settings['security_ip_whitelist'] ?? '',
            'security_ip_restrict'        => $settings['security_ip_restrict'] ?? '0',
            'security_lockout_time'       => $settings['security_lockout_time'] ?? '30'
        ];

        $this->json(['success' => true, 'settings' => $security]);
    }

    /**
     * AJAX: Save security settings (POST)
     */
    public function saveSecurity() {
        requirePermission('view_security_and_access');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Invalid request'], 405);
        }

        $allowed = [
            'security_max_login_attempts', 
            'security_session_timeout', 
            'security_password_complexity',
            'security_ip_whitelist',
            'security_lockout_time'
        ];
        
        $data = [];
        foreach ($allowed as $key) {
            if (isset($_POST[$key])) {
                $data[$key] = trim($_POST[$key]);
            }
        }

        // Handle checkbox
        $data['security_ip_restrict'] = isset($_POST['security_ip_restrict']) ? '1' : '0';

        if ($this->settingModel->saveMany($data)) {
            $this->userModel->logActivity('Update Security', 'Settings', 'Security settings were updated.');
            $this->json(['success' => true, 'message' => 'Security settings hardened successfully.']);
        } else {
            $this->json(['success' => false, 'message' => 'Failed to save security settings.']);
        }
    }

    /**
     * AJAX: Load SMTP settings (GET)
     */
    public function getEmail() {
        requirePermission('view_smtp_and_email');
        $defaults = [
            'smtp_host'         => 'smtp.mailtrap.io',
            'smtp_port'         => '2525',
            'smtp_user'         => '',
            'smtp_pass'         => '',
            'smtp_encryption'   => 'TLS',
            'mail_from_address' => 'noreply@reyal.com',
            'mail_from_name'    => 'Reyal CRM System',
        ];

        $stored   = $this->settingModel->getAll();
        $settings = array_merge($defaults, $stored);

        $email = [
            'smtp_host'         => $settings['smtp_host'],
            'smtp_port'         => $settings['smtp_port'],
            'smtp_user'         => $settings['smtp_user'],
            'smtp_pass'         => $settings['smtp_pass'],
            'smtp_encryption'   => $settings['smtp_encryption'],
            'mail_from_address' => $settings['mail_from_address'],
            'mail_from_name'    => $settings['mail_from_name'],
        ];

        $this->json(['success' => true, 'settings' => $email]);
    }

    /**
     * AJAX: Save SMTP settings (POST)
     */
    public function saveEmail() {
        requirePermission('view_smtp_and_email');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Invalid request'], 405);
        }

        $allowed = [
            'smtp_host', 
            'smtp_port', 
            'smtp_user', 
            'smtp_pass', 
            'smtp_encryption', 
            'mail_from_address', 
            'mail_from_name'
        ];
        
        $data = [];
        foreach ($allowed as $key) {
            if (isset($_POST[$key])) {
                $data[$key] = trim($_POST[$key]);
            }
        }

        if ($this->settingModel->saveMany($data)) {
            $this->userModel->logActivity('Update Email Settings', 'Settings', 'SMTP/Email settings were updated.');
            $this->json(['success' => true, 'message' => 'Email settings saved successfully.']);
        } else {
            $this->json(['success' => false, 'message' => 'Failed to save email settings.']);
        }
    }

    /**
     * AJAX: Load payment gateway settings (GET)
     */
    public function getPayments() {
        requirePermission('view_payment_gateways');
        $defaults = [
            'paymongo_test_mode'      => '1',
            'paymongo_public_key'     => '',
            'paymongo_secret_key'     => '',
            'paymongo_webhook_secret' => '',
        ];

        $stored   = $this->settingModel->getAll();
        $settings = array_merge($defaults, $stored);

        $payments = [
            'paymongo_test_mode'      => $settings['paymongo_test_mode'],
            'paymongo_public_key'     => $settings['paymongo_public_key'],
            'paymongo_secret_key'     => $settings['paymongo_secret_key'],
            'paymongo_webhook_secret' => $settings['paymongo_webhook_secret'],
        ];

        $this->json(['success' => true, 'settings' => $payments]);
    }

    /**
     * AJAX: Save payment gateway settings (POST)
     */
    public function savePayments() {
        requirePermission('view_payment_gateways');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Invalid request'], 405);
        }

        $allowed = [
            'paymongo_public_key',
            'paymongo_secret_key',
            'paymongo_webhook_secret',
        ];
        
        $data = [];
        foreach ($allowed as $key) {
            if (isset($_POST[$key])) {
                $data[$key] = trim($_POST[$key]);
            }
        }

        // Handle checkbox
        $data['paymongo_test_mode'] = isset($_POST['paymongo_test_mode']) ? '1' : '0';

        if ($this->settingModel->saveMany($data)) {
            $this->userModel->logActivity('Update Payment Gateway', 'Settings', 'Payment gateway (PayMongo) settings were updated.');
            $this->json(['success' => true, 'message' => 'Payment gateway settings activated.']);
        } else {
            $this->json(['success' => false, 'message' => 'Failed to save payment settings.']);
        }
    }

    /**
     * AJAX: Load system settings (GET)
     */
    public function getSystem() {
        requirePermission('view_system_control');
        $defaults = [
            'maintenance_mode' => '0',
            'admin_login_url'  => 'admin-secure-portal',
            'debug_mode'       => '0',
        ];

        $stored   = $this->settingModel->getAll();
        $settings = array_merge($defaults, $stored);

        $system = [
            'maintenance_mode' => $settings['maintenance_mode'],
            'admin_login_url'  => $settings['admin_login_url'],
            'debug_mode'       => $settings['debug_mode'],
        ];

        $this->json(['success' => true, 'settings' => $system]);
    }

    /**
     * AJAX: Save system settings (POST)
     */
    public function saveSystem() {
        requirePermission('view_system_control');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Invalid request'], 405);
        }

        $allowed = ['admin_login_url'];
        $data = [];
        foreach ($allowed as $key) {
            if (isset($_POST[$key])) {
                $data[$key] = trim($_POST[$key]);
            }
        }

        // Handle checkboxes
        $data['maintenance_mode'] = isset($_POST['maintenance_mode']) ? '1' : '0';
        $data['debug_mode']       = isset($_POST['debug_mode']) ? '1' : '0';

        if ($this->settingModel->saveMany($data)) {
            $this->userModel->logActivity('Update System Settings', 'Settings', 'System/Maintenance settings were updated.');
            $this->json(['success' => true, 'message' => 'System configuration updated.']);
        } else {
            $this->json(['success' => false, 'message' => 'Failed to save system settings.']);
        }
    }

    /**
     * AJAX: Load backup settings (GET)
     */
    public function getBackup() {
        requirePermission('view_backup_and_data');
        $defaults = [
            'backup_frequency'     => 'Weekly (Sunday)',
            'backup_cloud_storage' => '0',
        ];

        $stored   = $this->settingModel->getAll();
        $settings = array_merge($defaults, $stored);

        $this->json(['success' => true, 'settings' => $settings]);
    }

    /**
     * AJAX: Save backup settings (POST)
     */
    public function saveBackup() {
        requirePermission('view_backup_and_data');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Invalid request'], 405);
        }

        $data = [
            'backup_frequency'     => $_POST['backup_frequency'] ?? 'Weekly (Sunday)',
            'backup_cloud_storage' => isset($_POST['backup_cloud_storage']) ? '1' : '0',
        ];

        if ($this->settingModel->saveMany($data)) {
            $this->userModel->logActivity('Update Backup Settings', 'Settings', 'Backup frequency/settings were updated.');
            $this->json(['success' => true, 'message' => 'Backup preferences saved.']);
        } else {
            $this->json(['success' => false, 'message' => 'Failed to save backup settings.']);
        }
    }

    /**
     * Direct: Download Database Backup (.sql)
     */
    public function downloadBackup() {
        requirePermission('view_backup_and_data');
        $db = Database::getInstance()->getConnection();
        $tables = [];
        $result = $db->query("SHOW TABLES");
        while ($row = $result->fetch_row()) {
            $tables[] = $row[0];
        }

        $output = "-- Reyal CRM Database Backup\n";
        $output .= "-- Generated: " . date('Y-m-d H:i:s') . "\n\n";
        $output .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

        foreach ($tables as $table) {
            // Structure
            $result = $db->query("SHOW CREATE TABLE $table");
            $row    = $result->fetch_row();
            $output .= "\n\n" . $row[1] . ";\n\n";

            // Data
            $result = $db->query("SELECT * FROM $table");
            while ($row = $result->fetch_assoc()) {
                $keys   = array_keys($row);
                $values = array_map(function($v) use ($db) {
                    if ($v === null) return 'NULL';
                    return "'" . $db->real_escape_string($v) . "'";
                }, array_values($row));
                
                $output .= "INSERT INTO $table (" . implode(', ', $keys) . ") VALUES (" . implode(', ', $values) . ");\n";
            }
        }

        $output .= "\nSET FOREIGN_KEY_CHECKS=1;";

        $filename = 'backup_' . DB_NAME . '_' . date('Y-m-d_H-i-s') . '.sql';
        
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        echo $output;
        exit;
    }

    /**
     * AJAX: Restore Database Backup
     */
    public function restoreBackup() {
        requirePermission('view_backup_and_data');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Invalid request'], 405);
        }

        if (!isset($_FILES['backup_file']) || $_FILES['backup_file']['error'] !== UPLOAD_ERR_OK) {
            $this->json(['success' => false, 'message' => 'Please select a valid .sql file.']);
        }

        $file = $_FILES['backup_file'];
        $ext  = pathinfo($file['name'], PATHINFO_EXTENSION);
        
        if ($ext !== 'sql') {
            $this->json(['success' => false, 'message' => 'Only .sql files are supported.']);
        }

        $sql = file_get_contents($file['tmp_name']);
        if (!$sql) {
            $this->json(['success' => false, 'message' => 'File is empty or unreadable.']);
        }

        $db = Database::getInstance()->getConnection();
        
        // Use multi_query for the backup file
        if ($db->multi_query($sql)) {
            // Consume all results
            do {
                if ($res = $db->store_result()) {
                    $res->free();
                }
            } while ($db->more_results() && $db->next_result());

            if ($db->error) {
                $this->json(['success' => false, 'message' => 'SQL Error: ' . $db->error]);
            }

            $this->userModel->logActivity('Restore Database', 'Settings', 'Database was restored from backup file: ' . $file['name']);
            $this->json(['success' => true, 'message' => 'Database restored successfully.']);
        } else {
            $this->json(['success' => false, 'message' => 'Restore failed: ' . $db->error]);
        }
    }
    /**
     * Get Notification Settings
     */
    public function getNotifications() {
        requirePermission('view_notifications');
        
        $defaults = [
            'notify_email' => '1',
            'notify_push' => '1',
            'notify_sms' => '0',
            'notify_new_lead' => '1',
            'notify_invoice_paid' => '1',
            'notify_deadline_warning' => '1',
            'notify_system_maintenance' => '1'
        ];

        $stored = $this->settingModel->getAll();
        $settings = array_merge($defaults, $stored);

        // Only expose notification-related keys
        $keys = array_keys($defaults);
        $notifications = [];
        foreach ($keys as $key) {
            $notifications[$key] = $settings[$key];
        }

        $this->json(['success' => true, 'settings' => $notifications]);
    }

    /**
     * Save Notification Settings
     */
    public function saveNotifications() {
        requirePermission('view_notifications');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Invalid request'], 405);
        }

        $keys = [
            'notify_email', 'notify_push', 'notify_sms',
            'notify_new_lead', 'notify_invoice_paid',
            'notify_deadline_warning', 'notify_system_maintenance'
        ];

        $data = [];
        foreach ($keys as $key) {
            // Handle checkboxes (if not set in POST, it's 0)
            $data[$key] = isset($_POST[$key]) ? '1' : '0';
        }

        if ($this->settingModel->saveMany($data)) {
            $this->userModel->logActivity('Update Settings', 'Notifications', 'User updated notification preferences');
            $this->json(['success' => true, 'message' => 'Notification preferences updated successfully.']);
        } else {
            $this->json(['success' => false, 'message' => 'Failed to update preferences.']);
        }
    }
}

<?php
/**
 * Setting Model — Key/Value store backed by `settings` table.
 * Auto-creates table if missing.
 */
require_once 'Model.php';

class Setting extends Model
{
    public function __construct()
    {
        parent::__construct();
        $this->ensureTable();
    }

    /**
     * Create settings table if it doesn't already exist
     */
    private function ensureTable()
    {
        $this->db->query("CREATE TABLE IF NOT EXISTS `settings` (
            `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
            `setting_key`   VARCHAR(100) NOT NULL UNIQUE,
            `setting_value` TEXT,
            `created_at` DATETIME DEFAULT NOW(),
            `updated_at` DATETIME DEFAULT NOW() ON UPDATE NOW()
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
    }

    /**
     * Get all settings as key => value associative array
     */
    public function getAll(): array
    {
        $result = $this->db->query("SELECT setting_key, setting_value FROM settings");
        $settings = [];
        while ($row = $result->fetch_assoc()) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }
        return $settings;
    }

    /**
     * Get a single setting by key, with optional default
     */
    public function get(string $key, $default = null)
    {
        $stmt = $this->db->prepare("SELECT setting_value FROM settings WHERE setting_key = ?");
        $stmt->bind_param("s", $key);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return $row ? $row['setting_value'] : $default;
    }

    /**
     * Upsert a single setting
     */
    public function set(string $key, $value): bool
    {
        $stmt = $this->db->prepare(
            "INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)
             ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value), updated_at = NOW()"
        );
        $stmt->bind_param("ss", $key, $value);
        return $stmt->execute();
    }

    /**
     * Bulk upsert an associative array of key => value
     */
    public function saveMany(array $data): bool
    {
        $success = true;
        foreach ($data as $key => $value) {
            if (!$this->set($key, $value)) {
                $success = false;
            }
        }
        return $success;
    }
}

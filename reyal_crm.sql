-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 14, 2026 at 01:01 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `reyal_crm`
--

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `action` varchar(255) NOT NULL,
  `module` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES
(2, 1, 'Create User', 'Users', 'Created new user: Juan R. Tamad (@juan) with role \'Developer\'', '::1', '2026-06-12 03:49:44'),
(3, 1, 'Delete Logs', 'Activity Logs', 'Bulk deleted 1 audit log entries.', '::1', '2026-06-12 04:06:06'),
(4, 1, 'Delete User', 'Users', 'Soft deleted user account: Joana R. Golosino (@joan)', '::1', '2026-06-12 04:08:39'),
(5, 1, 'Logout', 'Auth', 'User \'admin\' logged out.', '::1', '2026-06-12 04:08:47'),
(6, 1, 'Login', 'Auth', 'User \'admin\' logged in successfully.', '::1', '2026-06-12 04:08:57'),
(7, 1, 'Logout', 'Auth', 'User \'admin\' logged out.', '::1', '2026-06-12 04:11:34'),
(8, 1, 'Login', 'Auth', 'User \'admin\' logged in successfully.', '::1', '2026-06-12 04:12:59'),
(9, 1, 'Update Settings', 'Settings', 'General settings were updated.', '::1', '2026-06-12 04:22:06'),
(10, 1, 'Update Settings', 'Settings', 'General settings were updated.', '::1', '2026-06-12 04:22:09'),
(11, 1, 'Update Settings', 'Settings', 'General settings were updated.', '::1', '2026-06-12 04:24:45'),
(12, 1, 'Update Settings', 'Settings', 'General settings were updated.', '::1', '2026-06-12 04:28:21'),
(13, 1, 'Update Settings', 'Settings', 'General settings were updated.', '::1', '2026-06-12 04:28:34'),
(14, 1, 'Update Settings', 'Settings', 'General settings were updated.', '::1', '2026-06-12 04:29:21'),
(15, 1, 'Update Settings', 'Settings', 'Brand logo was updated.', '::1', '2026-06-12 04:34:13'),
(16, 1, 'Update Settings', 'Settings', 'Branding settings were updated.', '::1', '2026-06-12 04:34:48'),
(17, 1, 'Update Security', 'Settings', 'Security settings were updated.', '::1', '2026-06-12 04:39:55'),
(18, 1, 'Update Email Settings', 'Settings', 'SMTP/Email settings were updated.', '::1', '2026-06-12 04:40:06'),
(19, 1, 'Update Backup Settings', 'Settings', 'Backup frequency/settings were updated.', '::1', '2026-06-12 04:41:50'),
(20, 1, 'Update System Settings', 'Settings', 'System/Maintenance settings were updated.', '::1', '2026-06-12 04:42:08'),
(21, 1, 'Update System Settings', 'Settings', 'System/Maintenance settings were updated.', '::1', '2026-06-12 04:42:15'),
(22, 1, 'Update Settings', 'Notifications', 'User updated notification preferences', '::1', '2026-06-12 04:47:08'),
(23, 1, 'Logout', 'Auth', 'User \'admin\' logged out.', '::1', '2026-06-12 04:48:35'),
(24, 1, 'Login', 'Auth', 'User \'admin\' logged in successfully.', '::1', '2026-06-12 04:56:00'),
(25, 1, 'Update Security', 'Settings', 'Security settings were updated.', '::1', '2026-06-12 04:56:36'),
(26, 1, 'Logout', 'Auth', 'User \'admin\' logged out.', '::1', '2026-06-12 05:00:02'),
(27, 1, 'Login', 'Auth', 'User \'admin\' logged in successfully.', '::1', '2026-06-12 05:02:34'),
(28, 1, 'Logout', 'Auth', 'User \'admin\' logged out.', '::1', '2026-06-12 05:07:05'),
(29, 1, 'Login', 'Auth', 'User \'admin\' logged in successfully.', '::1', '2026-06-13 10:00:08'),
(30, 1, 'Restore User', 'Archives', 'Successfully restored user account: Joana R. Golosino (@joan). Account is now active.', '::1', '2026-06-13 10:18:51'),
(31, 1, 'Create Role', 'Roles', 'Created new system role: Sales Manager ()', '::1', '2026-06-13 10:30:17'),
(32, 1, 'Update Role', 'Roles', 'Updated system role ID: 4 (Client)', '::1', '2026-06-13 10:33:43'),
(33, 1, 'Create Role', 'Roles', 'Created new system role: cute (cute)', '::1', '2026-06-13 10:35:52'),
(34, 1, 'Update Role', 'Roles', 'Updated system role ID: 6 (cute)', '::1', '2026-06-13 10:36:21'),
(35, 1, 'Soft Delete Role', 'Roles', 'Moved role to archives: cute', '::1', '2026-06-13 10:38:46'),
(36, 1, 'Soft Delete Role', 'Roles', 'Moved role to archives: cute', '::1', '2026-06-13 10:41:20'),
(37, 1, 'Update Role', 'Roles', 'Updated system role ID: 5 (Sales Manager)', '::1', '2026-06-13 10:46:46'),
(38, 1, 'Update Role', 'Roles', 'Updated system role ID: 5 (Sales Manager)', '::1', '2026-06-13 10:51:06'),
(39, 1, 'Update Permissions', 'Roles', 'Updated permissions for Role ID: 5', '::1', '2026-06-13 11:14:39'),
(40, 1, 'Create Permission', 'Permissions', 'Added new system capability: Restore User (Users)', '::1', '2026-06-13 12:08:51'),
(41, 1, 'Update Permission', 'Permissions', 'Updated capability ID 11 to Create Invoices (Accounting)', '::1', '2026-06-13 12:23:27'),
(42, 1, 'Login', 'Auth', 'User \'admin\' logged in successfully.', '::1', '2026-06-14 03:56:42'),
(43, 1, 'Update Permission', 'Permissions', 'Updated capability ID 11 to Create Invoices (Accounting)', '::1', '2026-06-14 03:58:29'),
(44, 1, 'Update Settings', 'Settings', 'General settings were updated.', '::1', '2026-06-14 04:01:20'),
(45, 1, 'Update Permissions', 'Roles', 'Updated permissions for Role ID: 1', '::1', '2026-06-14 04:09:26'),
(46, 1, 'Update Permissions', 'Roles', 'Updated permissions for Role ID: 1', '::1', '2026-06-14 04:22:41'),
(47, 1, 'Update Permissions', 'Roles', 'Updated permissions for Role ID: 4', '::1', '2026-06-14 04:25:28'),
(48, 1, 'Update Permissions', 'Roles', 'Updated permissions for Role ID: 4', '::1', '2026-06-14 04:26:01'),
(49, 1, 'Update Permissions', 'Roles', 'Updated permissions for Role ID: 1', '::1', '2026-06-14 04:26:27'),
(50, 1, 'Update Permissions', 'Roles', 'Updated permissions for Role ID: 1', '::1', '2026-06-14 04:26:39'),
(51, 1, 'Create Permission', 'Permissions', 'Added new system capability: View Archived User (Users)', '::1', '2026-06-14 04:31:19'),
(52, 1, 'Logout', 'Auth', 'User \'admin\' logged out.', '::1', '2026-06-14 04:32:18'),
(53, 1, 'Login', 'Auth', 'User \'admin\' logged in successfully.', '::1', '2026-06-14 04:32:25'),
(54, 1, 'Update User', 'Users', 'Updated user details for: Juan R. Tamad (@juan)', '::1', '2026-06-14 04:33:17'),
(55, 4, 'Login', 'Auth', 'User \'juan\' logged in successfully.', '::1', '2026-06-14 04:33:37'),
(56, 1, 'Update Permission', 'Permissions', 'Updated capability ID 27 to View General Settings (Settings)', '::1', '2026-06-14 04:48:08'),
(57, 1, 'Delete Permission', 'Permissions', 'Permanently removed capability ID 27', '::1', '2026-06-14 04:48:24'),
(58, 1, 'Create Permission', 'Permissions', 'Added new system capability: View General Settings (Settings)', '::1', '2026-06-14 04:48:41'),
(59, 1, 'Create Permission', 'Permissions', 'Added new system capability: View Branding Settings (Settings)', '::1', '2026-06-14 04:49:00'),
(60, 1, 'Create Permission', 'Permissions', 'Added new system capability: View Payment Gateways (Settings)', '::1', '2026-06-14 04:49:28'),
(61, 1, 'Create Permission', 'Permissions', 'Added new system capability: View Security and Access (Settings)', '::1', '2026-06-14 04:49:47'),
(62, 1, 'Create Permission', 'Permissions', 'Added new system capability: View SMTP and Email (Settings)', '::1', '2026-06-14 04:50:04'),
(63, 1, 'Create Permission', 'Permissions', 'Added new system capability: View Integrations (Settings)', '::1', '2026-06-14 04:50:23'),
(64, 1, 'Create Permission', 'Permissions', 'Added new system capability: View Backup and Data (Settings)', '::1', '2026-06-14 04:50:37'),
(65, 1, 'Create Permission', 'Permissions', 'Added new system capability: View System Control (Settings)', '::1', '2026-06-14 04:50:54'),
(66, 1, 'Create Permission', 'Permissions', 'Added new system capability: View Notifications (Settings)', '::1', '2026-06-14 04:51:12'),
(67, 1, 'Update Permissions', 'Roles', 'Updated permissions for Role ID: 1', '::1', '2026-06-14 04:54:50'),
(68, 1, 'Update Permissions', 'Roles', 'Updated permissions for Role ID: 3', '::1', '2026-06-14 04:55:25'),
(69, 1, 'Update Permissions', 'Roles', 'Updated permissions for Role ID: 3', '::1', '2026-06-14 04:55:47'),
(70, 4, 'Logout', 'Auth', 'User \'juan\' logged out.', '::1', '2026-06-14 04:55:57'),
(71, 4, 'Login', 'Auth', 'User \'juan\' logged in successfully.', '::1', '2026-06-14 04:56:05'),
(72, 1, 'Update Permissions', 'Roles', 'Updated permissions for Role ID: 3', '::1', '2026-06-14 04:56:24'),
(73, 4, 'Logout', 'Auth', 'User \'juan\' logged out.', '::1', '2026-06-14 04:56:38'),
(74, 4, 'Login', 'Auth', 'User \'juan\' logged in successfully.', '::1', '2026-06-14 04:56:50'),
(75, 1, 'Update Permissions', 'Roles', 'Updated permissions for Role ID: 3', '::1', '2026-06-14 04:57:08'),
(76, 4, 'Logout', 'Auth', 'User \'juan\' logged out.', '::1', '2026-06-14 04:57:23'),
(77, 4, 'Login', 'Auth', 'User \'juan\' logged in successfully.', '::1', '2026-06-14 04:57:32'),
(78, 1, 'Update Permissions', 'Roles', 'Updated permissions for Role ID: 3', '::1', '2026-06-14 05:08:22'),
(79, 1, 'Update Permissions', 'Roles', 'Updated permissions for Role ID: 3', '::1', '2026-06-14 05:08:41'),
(80, 1, 'Update Permissions', 'Roles', 'Updated permissions for Role ID: 3', '::1', '2026-06-14 05:09:01'),
(81, 4, 'Update Security', 'Settings', 'Security settings were updated.', '::1', '2026-06-14 05:13:47'),
(82, 4, 'Update Security', 'Settings', 'Security settings were updated.', '::1', '2026-06-14 05:14:02'),
(83, 4, 'Update Security', 'Settings', 'Security settings were updated.', '::1', '2026-06-14 05:14:10'),
(84, 4, 'Update Email Settings', 'Settings', 'SMTP/Email settings were updated.', '::1', '2026-06-14 05:15:29'),
(85, 4, 'Update Security', 'Settings', 'Security settings were updated.', '::1', '2026-06-14 05:17:11'),
(86, 4, 'Update Security', 'Settings', 'Security settings were updated.', '::1', '2026-06-14 05:18:30'),
(87, 4, 'Update Security', 'Settings', 'Security settings were updated.', '::1', '2026-06-14 05:18:32'),
(88, 4, 'Update Security', 'Settings', 'Security settings were updated.', '::1', '2026-06-14 05:19:19'),
(89, 4, 'Logout', 'Auth', 'User \'juan\' logged out.', '::1', '2026-06-14 05:33:46'),
(90, 4, 'Login', 'Auth', 'User \'juan\' logged in successfully.', '::1', '2026-06-14 05:33:56'),
(91, 1, 'Update User', 'Users', 'Updated user details for: Alvin R. Golosino (@admin)', '::1', '2026-06-14 05:34:34'),
(92, 1, 'Logout', 'Auth', 'User \'admin\' logged out.', '::1', '2026-06-14 05:35:00'),
(93, 1, 'Login', 'Auth', 'User \'admin\' logged in successfully.', '::1', '2026-06-14 05:35:05'),
(94, 1, 'Update User', 'Users', 'Updated user details for: Alvin R. Golosino (@admin)', '::1', '2026-06-14 05:37:47'),
(95, 1, 'Update User', 'Users', 'Updated user details for: Alvin R. Golosino (@admin)', '::1', '2026-06-14 05:39:58'),
(96, 1, 'Update User', 'Users', 'Updated user details for: Alvin R. Golosino (@admin)', '::1', '2026-06-14 05:41:39'),
(97, 1, 'Update User', 'Users', 'Updated user details for: Alvin R. Golosino (@admin)', '::1', '2026-06-14 05:42:25'),
(98, 1, 'Update User', 'Users', 'Updated user details for: Alvin R. Golosino (@admin)', '::1', '2026-06-14 05:43:52');

-- --------------------------------------------------------

--
-- Table structure for table `clients`
--

CREATE TABLE `clients` (
  `id` int(10) UNSIGNED NOT NULL,
  `company_name` varchar(150) DEFAULT NULL,
  `contact_person` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `invoices`
--

CREATE TABLE `invoices` (
  `id` int(10) UNSIGNED NOT NULL,
  `client_id` int(10) UNSIGNED NOT NULL,
  `project_id` int(10) UNSIGNED DEFAULT NULL,
  `invoice_number` varchar(50) NOT NULL,
  `issue_date` date DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `sub_total` decimal(15,2) DEFAULT 0.00,
  `tax_amount` decimal(15,2) DEFAULT 0.00,
  `discount_amount` decimal(15,2) DEFAULT 0.00,
  `total_amount` decimal(15,2) DEFAULT 0.00,
  `status` enum('unpaid','paid','partial','overdue') DEFAULT 'unpaid',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `leads`
--

CREATE TABLE `leads` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `source` varchar(50) DEFAULT 'Website',
  `status` enum('new','contacted','proposal_sent','negotiation','won','lost') DEFAULT 'new',
  `assigned_to` int(10) UNSIGNED DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `module` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `slug`, `module`, `created_at`) VALUES
(1, 'View Users', 'users.view', 'Users', '2026-06-13 12:08:42'),
(2, 'Create User', 'users.create', 'Users', '2026-06-13 12:08:42'),
(3, 'Edit User', 'users.edit', 'Users', '2026-06-13 12:08:42'),
(4, 'Delete User', 'users.delete', 'Users', '2026-06-13 12:08:42'),
(5, 'View Roles', 'roles.view', 'Role Management', '2026-06-14 04:22:19'),
(6, 'Manage Permissions', 'roles.manage', 'RBAC', '2026-06-13 12:08:42'),
(7, 'View Clients', 'clients.view', 'CRM', '2026-06-13 12:08:42'),
(8, 'Manage Clients', 'clients.manage', 'CRM', '2026-06-13 12:08:42'),
(9, 'View Projects', 'projects.view', 'Projects', '2026-06-13 12:08:42'),
(10, 'Manage Projects', 'projects.manage', 'Projects', '2026-06-13 12:08:42'),
(11, 'Create Invoices', 'invoices.create', 'Accounting', '2026-06-13 12:08:42'),
(12, 'View Reports', 'reports.view', 'Reporting', '2026-06-13 12:08:42'),
(13, 'Manage Settings', 'settings.manage', 'Settings', '2026-06-14 04:54:41'),
(14, 'Restore User', 'restore_user', 'Users', '2026-06-13 12:08:51'),
(21, 'Create Role', 'roles.create', 'Role Management', '2026-06-14 04:22:19'),
(22, 'Edit Role', 'roles.edit', 'Role Management', '2026-06-14 04:22:19'),
(23, 'Delete Role', 'roles.delete', 'Role Management', '2026-06-14 04:22:19'),
(24, 'View Products', 'view_products', 'Inventory Management', '2026-06-14 04:22:19'),
(25, 'Manage Stock', 'manage_stock', 'Inventory Management', '2026-06-14 04:22:19'),
(26, 'View Sales Report', 'view_sales_report', 'Reports', '2026-06-14 04:22:19'),
(145, 'View Archived User', 'view_archived_user', 'Users', '2026-06-14 04:31:19'),
(172, 'View General Settings', 'view_general_settings', 'Settings', '2026-06-14 04:48:41'),
(173, 'View Branding Settings', 'view_branding_settings', 'Settings', '2026-06-14 04:49:00'),
(174, 'View Payment Gateways', 'view_payment_gateways', 'Settings', '2026-06-14 04:49:28'),
(175, 'View Security and Access', 'view_security_and_access', 'Settings', '2026-06-14 04:49:47'),
(176, 'View SMTP and Email', 'view_smtp_and_email', 'Settings', '2026-06-14 04:50:04'),
(177, 'View Integrations', 'view_integrations', 'Settings', '2026-06-14 04:50:23'),
(178, 'View Backup and Data', 'view_backup_and_data', 'Settings', '2026-06-14 04:50:37'),
(179, 'View System Control', 'view_system_control', 'Settings', '2026-06-14 04:50:54'),
(180, 'View Notifications', 'view_notifications', 'Settings', '2026-06-14 04:51:12');

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

CREATE TABLE `projects` (
  `id` int(10) UNSIGNED NOT NULL,
  `client_id` int(10) UNSIGNED NOT NULL,
  `name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('planning','development','testing','deployment','completed','cancelled') DEFAULT 'planning',
  `start_date` date DEFAULT NULL,
  `deadline` date DEFAULT NULL,
  `budget` decimal(15,2) DEFAULT 0.00,
  `progress` int(11) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(50) NOT NULL,
  `slug` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `is_system` tinyint(1) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(2) NOT NULL,
  `permissions_updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `slug`, `description`, `is_system`, `created_at`, `updated_at`, `is_deleted`, `permissions_updated_at`) VALUES
(1, 'Super Admin', 'super_admin', 'Full access to everything', 1, '2026-06-11 11:20:21', '2026-06-11 11:20:21', 0, NULL),
(2, 'Manager', 'manager', 'Can manage clients, projects and teams', 0, '2026-06-11 11:20:21', '2026-06-11 11:20:21', 0, NULL),
(3, 'Developer', 'developer', 'Access to projects and tickets', 0, '2026-06-11 11:20:21', '2026-06-14 05:09:01', 0, '2026-06-14 13:09:01'),
(4, 'Client', 'client', 'Portal access for clients', 0, '2026-06-11 11:20:21', '2026-06-13 10:33:43', 0, NULL),
(5, 'Sales Manager', 'sales_manager', 'Manages all sales', 0, '2026-06-13 10:30:17', '2026-06-13 10:51:06', 0, NULL),
(6, 'cute', 'cute', 'cutest', 0, '2026-06-13 10:35:52', '2026-06-13 10:41:20', 1, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `role_permissions`
--

CREATE TABLE `role_permissions` (
  `role_id` int(10) UNSIGNED NOT NULL,
  `permission_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `role_permissions`
--

INSERT INTO `role_permissions` (`role_id`, `permission_id`) VALUES
(1, 1),
(1, 2),
(1, 3),
(1, 4),
(1, 5),
(1, 6),
(1, 7),
(1, 8),
(1, 9),
(1, 10),
(1, 11),
(1, 12),
(1, 13),
(1, 14),
(1, 21),
(1, 22),
(1, 23),
(1, 24),
(1, 25),
(1, 26),
(1, 145),
(1, 172),
(1, 173),
(1, 174),
(1, 175),
(1, 176),
(1, 177),
(1, 178),
(1, 179),
(1, 180),
(3, 1),
(3, 2),
(3, 3),
(3, 4),
(3, 5),
(3, 6),
(3, 7),
(3, 8),
(3, 9),
(3, 10),
(3, 11),
(3, 12),
(3, 13),
(3, 14),
(3, 21),
(3, 22),
(3, 23),
(3, 24),
(3, 25),
(3, 26),
(3, 145),
(3, 172),
(3, 173),
(3, 174),
(3, 175),
(3, 176),
(3, 177),
(3, 178),
(3, 179),
(3, 180),
(4, 11),
(5, 1),
(5, 2),
(5, 3),
(5, 4),
(5, 5),
(5, 6),
(5, 7),
(5, 8),
(5, 9),
(5, 10),
(5, 11),
(5, 12),
(5, 13);

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `price` decimal(15,2) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(10) UNSIGNED NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `setting_key`, `setting_value`, `created_at`, `updated_at`) VALUES
(1, 'company_name', 'Reyal Solutions', '2026-06-12 12:22:06', '2026-06-14 12:01:20'),
(2, 'system_email', 'reyalsolutions@gmail.com', '2026-06-12 12:22:06', '2026-06-14 12:01:20'),
(3, 'company_phone', '+639367613275', '2026-06-12 12:22:06', '2026-06-14 12:01:20'),
(4, 'company_address', 'Poblacion, ubay, Bohol', '2026-06-12 12:22:06', '2026-06-14 12:01:20'),
(5, 'timezone', 'Asia/Manila', '2026-06-12 12:22:06', '2026-06-14 12:01:20'),
(6, 'currency', 'PHP', '2026-06-12 12:22:06', '2026-06-14 12:01:20'),
(7, 'date_format', 'M d, Y', '2026-06-12 12:22:06', '2026-06-14 12:01:20'),
(8, 'app_name', 'Reyal Solutions CMS', '2026-06-12 12:22:06', '2026-06-14 12:01:20'),
(49, 'brand_logo', 'uploads/branding/logo_1781238853.png', '2026-06-12 12:34:13', '2026-06-12 12:34:13'),
(50, 'brand_name', 'Reyal Solutions CMS', '2026-06-12 12:34:48', '2026-06-12 12:34:48'),
(51, 'brand_tagline', 'Powering client technologies smartly', '2026-06-12 12:34:48', '2026-06-12 12:34:48'),
(52, 'brand_color', '#0EA5E9', '2026-06-12 12:34:48', '2026-06-12 12:34:48'),
(53, 'security_max_login_attempts', '3', '2026-06-12 12:39:55', '2026-06-14 13:19:19'),
(54, 'security_session_timeout', '30', '2026-06-12 12:39:55', '2026-06-14 13:19:19'),
(55, 'security_password_complexity', 'Strong (8+ chars, special symbols, mixed case)', '2026-06-12 12:39:55', '2026-06-14 13:19:19'),
(56, 'security_ip_whitelist', '', '2026-06-12 12:39:55', '2026-06-14 13:19:19'),
(57, 'security_ip_restrict', '0', '2026-06-12 12:39:55', '2026-06-14 13:19:19'),
(58, 'smtp_host', 'smtp.mailtrap.io', '2026-06-12 12:40:06', '2026-06-14 13:15:29'),
(59, 'smtp_port', '2525', '2026-06-12 12:40:06', '2026-06-14 13:15:29'),
(60, 'smtp_user', 'czczc', '2026-06-12 12:40:06', '2026-06-14 13:15:29'),
(61, 'smtp_pass', '', '2026-06-12 12:40:06', '2026-06-14 13:15:29'),
(62, 'smtp_encryption', 'TLS', '2026-06-12 12:40:06', '2026-06-14 13:15:29'),
(63, 'mail_from_address', 'noreply@reyal.com', '2026-06-12 12:40:06', '2026-06-14 13:15:29'),
(64, 'mail_from_name', 'Reyal CRM System', '2026-06-12 12:40:06', '2026-06-14 13:15:29'),
(65, 'backup_frequency', 'Weekly (Sunday)', '2026-06-12 12:41:50', '2026-06-12 12:41:50'),
(66, 'backup_cloud_storage', '0', '2026-06-12 12:41:50', '2026-06-12 12:41:50'),
(67, 'admin_login_url', 'admin-secure-portal', '2026-06-12 12:42:08', '2026-06-12 12:42:15'),
(68, 'maintenance_mode', '0', '2026-06-12 12:42:08', '2026-06-12 12:42:15'),
(69, 'debug_mode', '0', '2026-06-12 12:42:08', '2026-06-12 12:42:15'),
(73, 'notify_email', '1', '2026-06-12 12:46:23', '2026-06-12 12:47:08'),
(74, 'notify_push', '1', '2026-06-12 12:46:23', '2026-06-12 12:47:08'),
(75, 'notify_sms', '1', '2026-06-12 12:46:23', '2026-06-12 12:47:08'),
(76, 'notify_new_lead', '1', '2026-06-12 12:46:23', '2026-06-12 12:47:08'),
(77, 'notify_invoice_paid', '1', '2026-06-12 12:46:23', '2026-06-12 12:47:08'),
(78, 'notify_deadline_warning', '1', '2026-06-12 12:46:23', '2026-06-12 12:47:08'),
(79, 'notify_system_maintenance', '1', '2026-06-12 12:46:23', '2026-06-12 12:47:08'),
(91, 'security_lockout_time', '1', '2026-06-12 12:56:36', '2026-06-14 13:19:19');

-- --------------------------------------------------------

--
-- Table structure for table `tickets`
--

CREATE TABLE `tickets` (
  `id` int(10) UNSIGNED NOT NULL,
  `client_id` int(10) UNSIGNED NOT NULL,
  `assigned_to` int(10) UNSIGNED DEFAULT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `priority` enum('low','medium','high','critical') DEFAULT 'low',
  `status` enum('open','in_progress','waiting_client','resolved','closed') DEFAULT 'open',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `unique_id` varchar(50) DEFAULT NULL,
  `is_active` tinyint(2) NOT NULL,
  `login_attempts` int(11) DEFAULT 0,
  `lockout_until` datetime DEFAULT NULL,
  `username` varchar(50) NOT NULL,
  `role_id` int(10) UNSIGNED DEFAULT NULL,
  `first_name` varchar(100) DEFAULT NULL,
  `middle_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) DEFAULT NULL,
  `ext_name` varchar(20) DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `avatar` varchar(255) DEFAULT 'default.png',
  `phone` varchar(20) DEFAULT NULL,
  `status` enum('active','suspended','inactive') DEFAULT 'active',
  `is_deleted` tinyint(2) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `last_login` datetime DEFAULT NULL,
  `last_ip` varchar(45) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `unique_id`, `is_active`, `login_attempts`, `lockout_until`, `username`, `role_id`, `first_name`, `middle_name`, `last_name`, `ext_name`, `name`, `email`, `image`, `password`, `avatar`, `phone`, `status`, `is_deleted`, `remember_token`, `last_login`, `last_ip`, `created_at`, `updated_at`) VALUES
(1, '', 1, 0, NULL, 'admin', 1, 'Alvin', 'Real', 'Golosino', '', 'Alvin R. Golosino', 'reyalsolutions@gmail.com', 'uploads/users/1781415745_Gemini_Generated_Image_na4fivna4fivna4f.png', '$2y$10$ntFRrltHBXUWBzA.0ICo0eW6zwCnRdRBnCvBaE5Lx/2F2FRNPfSp.', 'default.png', '09367613275', 'active', 0, NULL, '2026-06-14 13:35:05', '::1', '2026-06-11 11:20:22', '2026-06-14 05:43:52'),
(2, NULL, 0, 0, NULL, '', 2, 'Joana', 'Real', 'Golosino', '', 'Joana R. Golosino', 'joana@gmail.com', 'uploads/users/1781231291_reyal_favicon.png', '$2y$10$bdwOXvhmMOxcTHXgjpj9Fuxyeh1OWxcg1pIxeXU0MRHPVWc0f0AIu', 'default.png', '09161061525', 'active', 0, NULL, NULL, NULL, '2026-06-12 02:28:11', '2026-06-12 02:28:11'),
(3, 'RYL-7218-26', 0, 0, NULL, 'joan', 2, 'Joana', 'Roa', 'Golosino', '', 'Joana R. Golosino', 'joan@gmail.com', 'uploads/users/1781232121_reyal_logo.png', '$2y$10$RZsVF18Cp5kKbNMWkTf/RuVLIznI7YzbiOsLIQJSK0CYLZX.fS/iO', 'default.png', '09161061526', 'active', 0, NULL, NULL, NULL, '2026-06-12 02:42:01', '2026-06-13 10:18:51'),
(4, 'RYL-1561-26', 1, 0, NULL, 'juan', 3, 'Juan', 'Roa', 'Tamad', '', 'Juan R. Tamad', 'alvin.gosino@bnsc.edu.ph', NULL, '$2y$10$gJjwmES3rRtO/kazelGY/uXQoJNVW4ValubIN6aKTTlpT6sSNHXWG', 'default.png', '09367613277', 'active', 0, NULL, '2026-06-14 13:33:56', '::1', '2026-06-12 03:49:44', '2026-06-14 05:33:56');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_audit_user` (`user_id`);

--
-- Indexes for table `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `invoices`
--
ALTER TABLE `invoices`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `invoice_number` (`invoice_number`),
  ADD KEY `fk_invoice_client` (`client_id`),
  ADD KEY `fk_invoice_project` (`project_id`);

--
-- Indexes for table `leads`
--
ALTER TABLE `leads`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_lead_user` (`assigned_to`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_project_client` (`client_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD PRIMARY KEY (`role_id`,`permission_id`),
  ADD KEY `fk_rp_permission` (`permission_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Indexes for table `tickets`
--
ALTER TABLE `tickets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_ticket_client` (`client_id`),
  ADD KEY `fk_ticket_user` (`assigned_to`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `fk_user_role` (`role_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=99;

--
-- AUTO_INCREMENT for table `clients`
--
ALTER TABLE `clients`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `invoices`
--
ALTER TABLE `invoices`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `leads`
--
ALTER TABLE `leads`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=357;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=150;

--
-- AUTO_INCREMENT for table `tickets`
--
ALTER TABLE `tickets`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `fk_audit_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `invoices`
--
ALTER TABLE `invoices`
  ADD CONSTRAINT `fk_invoice_client` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_invoice_project` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `leads`
--
ALTER TABLE `leads`
  ADD CONSTRAINT `fk_lead_user` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `projects`
--
ALTER TABLE `projects`
  ADD CONSTRAINT `fk_project_client` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD CONSTRAINT `fk_rp_permission` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_rp_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tickets`
--
ALTER TABLE `tickets`
  ADD CONSTRAINT `fk_ticket_client` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_ticket_user` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_user_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

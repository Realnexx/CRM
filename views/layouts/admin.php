<?php
$title = $title ?? '';
$content = $content ?? '';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title ?? 'Dashboard'; ?> - <?php echo e(getSetting('company_name', APP_NAME)); ?></title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- DataTables Bootstrap 5 -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">
    <link rel="stylesheet" href="<?php echo URLROOT; ?>/css/datatables.css">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <style>
        :root {
            --sidebar-width: 260px;
            --sidebar-collapsed-width: 80px;
            --primary: #0EA5E9;
            --primary-stop: #2DD4BF;
            --primary-soft: #F0F9FF;
            --bg-light: #F8FAFC;
            --text-dark: #0F172A;
            --text-muted: #64748B;
            --border: #F1F5F9;
            --transition: all 0.3s cubic-bezier(0.19, 1, 0.22, 1);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-light);
            color: var(--text-dark);
            margin: 0;
            overflow-x: hidden;
        }

        /* Sidebar Styles */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: #FFFFFF;
            border-right: 1px solid var(--border);
            z-index: 1050;
            padding: 0;
            display: flex;
            flex-direction: column;
            transition: var(--transition);
            overflow-y: auto;
            overflow-x: hidden;
        }

        /* Custom Scrollbar for Sidebar */
        .sidebar::-webkit-scrollbar {
            width: 4px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: transparent;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: #E2E8F0;
            border-radius: 10px;
        }

        .sidebar:hover::-webkit-scrollbar-thumb {
            background: #CBD5E1;
        }

        .sidebar-brand {
            padding: 0 1.5rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 12px;
            white-space: nowrap;
        }

        .brand-icon {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, var(--primary), var(--primary-stop));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
            box-shadow: 0 8px 15px rgba(14, 165, 233, 0.25);
            flex-shrink: 0;
        }

        .brand-name {
            font-size: 1.25rem;
            font-weight: 800;
            letter-spacing: -0.5px;
            color: var(--text-dark);
            transition: var(--transition);
        }

        .sidebar-header {
            padding: 1.5rem 1rem 0.75rem;
            font-size: 0.65rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #94A3B8;
            white-space: nowrap;
        }

        .nav-section {
            padding: 0 1rem;
            flex-grow: 1;
        }

        .nav-link {
            color: var(--text-muted);
            padding: 0.85rem 1rem;
            font-weight: 600;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 12px;
            border-radius: 14px;
            margin-bottom: 4px;
            transition: var(--transition);
            position: relative;
            white-space: nowrap;
            text-decoration: none;
        }

        .nav-link:hover {
            color: var(--primary);
            background: var(--primary-soft);
        }

        .nav-link.active {
            color: #FFFFFF;
            background: linear-gradient(135deg, var(--primary), var(--primary-stop));
            box-shadow: 0 10px 20px rgba(14, 165, 233, 0.3);
        }

        .nav-link i {
            font-size: 1.15rem;
            width: 24px;
            text-align: center;
        }

        /* Sidebar Footer Promo */
        .sidebar-promo {
            transition: var(--transition);
        }

        .sidebar-close {
            display: none;
            width: 32px;
            height: 32px;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            color: var(--text-muted);
            cursor: pointer;
            border-radius: 8px;
            transition: 0.2s;
        }

        .sidebar-close:hover {
            background: var(--bg-light);
            color: var(--primary);
        }

        /* Responsive Mobile Sidebar */
        @media (max-width: 991.98px) {
            .sidebar-close {
                display: flex;
            }

            .sidebar {
                left: calc(-1 * var(--sidebar-width));
            }

            .sidebar.mobile-open {
                left: 0;
                box-shadow: 0 0 50px rgba(0, 0, 0, 0.15);
            }

            .main-wrapper {
                margin-left: 0 !important;
            }
        }

        /* Overlay */
        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(15, 23, 42, 0.4);
            backdrop-filter: blur(2px);
            z-index: 1040;
            display: none;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .sidebar-overlay.active {
            display: block;
            opacity: 1;
        }

        /* Main Wrapper */
        .main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            transition: var(--transition);
        }

        /* Top Header */
        .top-header {
            height: 75px;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            padding: 0 1.5rem;
            position: sticky;
            top: 0;
            z-index: 1040;
        }

        .toggle-btn {
            width: 44px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            cursor: pointer;
            color: var(--text-dark);
            margin-right: 1.5rem;
            border-radius: 12px;
            transition: all 0.2s;
            background: #F8FAFC;
            border: 1px solid var(--border);
        }

        .toggle-btn:hover {
            background: var(--primary-soft);
            color: var(--primary);
        }

        .search-container {
            position: relative;
            width: 100%;
            max-width: 400px;
        }

        .search-input {
            width: 100%;
            height: 48px;
            background: #FFFFFF;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 0 1rem 0 3rem;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .search-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .action-btn {
            width: 40px;
            height: 40px;
            background: #FFFFFF;
            border: 1px solid var(--border);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-muted);
            cursor: pointer;
            position: relative;
        }

        .notification-dot {
            position: absolute;
            top: 8px;
            right: 8px;
            width: 8px;
            height: 8px;
            background: #EF4444;
            border-radius: 50%;
            border: 2px solid #FFFFFF;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            padding-left: 20px;
            border-left: 1px solid var(--border);
            cursor: pointer;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            object-fit: cover;
        }

        .user-meta {
            line-height: 1.2;
        }

        .user-name {
            font-weight: 700;
            font-size: 0.9rem;
            display: block;
        }

        .user-role {
            font-size: 0.75rem;
            color: var(--text-muted);
            font-weight: 600;
            text-transform: uppercase;
        }

        .content-area {
            padding: 2rem;
        }

        /* Card Styles */
        .card-p {
            background: #FFFFFF;
            border-radius: 20px;
            padding: 1.5rem;
            border: 1px solid var(--border);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
        }

        /* Dropdown Utilities */
        .icon-box-xs {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .dropdown-item {
            transition: all 0.2s ease;
        }

        .dropdown-item:hover {
            background: var(--primary-soft) !important;
            color: var(--primary) !important;
            transform: translateX(4px);
        }

        .dropdown-item:active {
            background: var(--primary) !important;
            color: #fff !important;
        }

        .animate-fade-in {
            animation: fadeIn 0.2s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>

    <!-- Sidebar Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-brand d-flex align-items-center justify-content-center position-relative" style="padding: 0;">
            <a href="<?php echo URLROOT; ?>/dashboard" class="d-flex align-items-center justify-content-center text-decoration-none w-100">
                <?php $logo = getSetting('brand_logo'); ?>
                <?php if ($logo): ?>
                    <img src="<?php echo URLROOT . '/' . $logo; ?>" alt="Logo" style="height: 104px; width: auto; max-width: 180px; object-fit: contain; transition: transform 0.3s ease;">
                <?php else: ?>
                    <div class="brand-icon shadow-sm me-2">
                        <i class="fas fa-bolt"></i>
                    </div>
                    <span class="brand-name"><?php echo e(getSetting('company_name', 'Royal CRM')); ?></span>
                <?php endif; ?>
            </a>
            <div class="sidebar-close position-absolute" id="sidebarClose" style="right: 1rem; top: 50%; transform: translateY(-50%);">
                <i class="fas fa-times"></i>
            </div>
        </div>

        <div class="nav-section">
            <div class="sidebar-header">Main Menu</div>
            <a href="<?php echo URLROOT; ?>/dashboard" class="nav-link <?php echo ($title == 'Dashboard') ? 'active' : ''; ?>">
                <i class="fas fa-th-large"></i> <span>Dashboard</span>
            </a>
            <a href="<?php echo URLROOT; ?>/clients" class="nav-link <?php echo ($title == 'Clients' || $title == 'Client Details') ? 'active' : ''; ?>">
                <i class="fas fa-users"></i> <span>Clients</span>
            </a>
            <a href="<?php echo URLROOT; ?>/leads" class="nav-link <?php echo ($title == 'Leads') ? 'active' : ''; ?>">
                <i class="fas fa-bullseye"></i> <span>Leads</span>
                <span class="badge rounded-pill bg-danger ms-auto" style="font-size: 0.65rem; padding: 0.4em 0.8em;">5</span>
            </a>
            <a href="<?php echo URLROOT; ?>/projects" class="nav-link <?php echo ($title == 'Projects') ? 'active' : ''; ?>">
                <i class="fas fa-folder-open"></i> <span>Projects</span>
            </a>
            <?php if (hasPermission('users.view')): ?>
                <a href="<?php echo URLROOT; ?>/users" class="nav-link <?php echo ($title == 'Users') ? 'active' : ''; ?>">
                    <i class="fas fa-users-cog"></i> <span>Users</span>
                </a>
            <?php endif; ?>
            <?php if (stripos($_SESSION['user_role'] ?? '', 'admin') !== false): ?>
                <a href="<?php echo URLROOT; ?>/roles" class="nav-link <?php echo ($title == 'Roles & Permissions') ? 'active' : ''; ?>">
                    <i class="fas fa-user-shield"></i> <span>Roles &amp; Permissions</span>
                </a>
            <?php endif; ?>

            <div class="sidebar-header mt-4">Management</div>
            <a href="<?php echo URLROOT; ?>/invoices" class="nav-link <?php echo ($title == 'Invoices') ? 'active' : ''; ?>">
                <i class="fas fa-file-invoice-dollar"></i> <span>Invoices</span>
            </a>
            <a href="<?php echo URLROOT; ?>/tickets" class="nav-link <?php echo ($title == 'Tickets') ? 'active' : ''; ?>">
                <i class="fas fa-headset"></i> <span>Tickets</span>
                <span class="badge rounded-pill bg-primary bg-opacity-10 text-primary ms-auto" style="font-size: 0.65rem;">NEW</span>
            </a>
            <a href="<?php echo URLROOT; ?>/calendar" class="nav-link <?php echo ($title == 'Calendar') ? 'active' : ''; ?>">
                <i class="fas fa-calendar-alt"></i> <span>Calendar</span>
            </a>

            <div class="sidebar-header mt-4">System</div>
            <a href="<?php echo URLROOT; ?>/reports" class="nav-link <?php echo ($title == 'Reports') ? 'active' : ''; ?>">
                <i class="fas fa-chart-bar"></i> <span>Reports</span>
            </a>
            <?php if (hasPermission('settings.manage')): ?>
                <a href="<?php echo URLROOT; ?>/settings" class="nav-link <?php echo ($title == 'Settings') ? 'active' : ''; ?>">
                    <i class="fas fa-cog"></i> <span>Settings</span>
                </a>
            <?php endif; ?>

            <div class="sidebar-header mt-4">Archives</div>
            <?php if (hasPermission('users.view')): ?>
                <a href="<?php echo URLROOT; ?>/archives/users" class="nav-link <?php echo ($title == 'Deleted Users') ? 'active' : ''; ?>">
                    <i class="fas fa-user-slash"></i> <span>Deleted Users</span>
                </a>
            <?php endif; ?>
            <a href="<?php echo URLROOT; ?>/archives/roles" class="nav-link <?php echo ($title == 'Deleted Roles') ? 'active' : ''; ?>">
                <i class="fas fa-user-shield"></i> <span>Deleted Roles</span>
            </a>
            <a href="<?php echo URLROOT; ?>/archives/transactions" class="nav-link <?php echo ($title == 'Deleted Transactions') ? 'active' : ''; ?>">
                <i class="fas fa-receipt"></i> <span>Deleted Transactions</span>
            </a>
        </div>

        <!-- Sidebar Footer/Premium Upgrade -->
        <div class="sidebar-promo mx-3 mt-auto mb-4 p-3 rounded-4 shadow-sm" style="background: linear-gradient(135deg, var(--primary), var(--primary-stop)); color: white;">
            <div class="fw-800 small mb-1">PRO FEATURES</div>
            <p class="extra-small opacity-75 mb-3" style="line-height: 1.4;">Unlock advanced AI analytics and 50GB storage.</p>
            <button class="btn btn-light btn-sm w-100 fw-800 text-primary" style="background: white; border: none; border-radius: 8px; font-size: 0.75rem;">Upgrade Now</button>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-wrapper">
        <header class="top-header">
            <div class="d-flex align-items-center flex-grow-1">
                <div class="toggle-btn" id="sidebarToggle">
                    <i class="fas fa-indent"></i>
                </div>
                <div class="search-container d-none d-md-block">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" class="search-input" placeholder="Search anything...">
                </div>
            </div>

            <div class="header-actions">
                <div class="action-btn d-none d-sm-flex">
                    <i class="far fa-moon"></i>
                </div>
                <div class="action-btn">
                    <i class="far fa-bell"></i>
                    <div class="notification-dot"></div>
                </div>
                <div class="dropdown">
                    <div class="user-profile" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="text-end d-none d-sm-block">
                            <div class="fw-800 small lh-1 user-name"><?php echo $_SESSION['user_name'] ?? 'Super Admin'; ?></div>
                            <div class="text-muted extra-small" style="font-size: 0.65rem;"><?php echo $_SESSION['user_role'] ?? 'System Admin'; ?></div>
                        </div>
                        <img src="<?php echo getUserImage(); ?>" class="user-avatar" alt="Avatar">
                        <i class="fas fa-chevron-down extra-small text-muted ms-1" style="font-size: 0.7rem;"></i>
                    </div>
                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg mt-3 p-2 animate-fade-in" aria-labelledby="userDropdown" style="border-radius: 20px; min-width: 240px; background: #ffffff; border: 1px solid rgba(0,0,0,0.05);">
                        <li class="px-3 py-3 border-bottom mb-2" style="border-color: #f1f5f9 !important;">
                            <div class="d-flex align-items-center gap-3">
                                <img src="<?php echo getUserImage(); ?>" class="rounded-pill" style="width: 44px; height: 44px; object-fit: cover;">
                                <div>
                                    <h6 class="fw-800 m-0 text-dark user-name"><?php echo $_SESSION['user_name'] ?? 'Super Admin'; ?></h6>
                                    <p class="extra-small text-muted fw-600 m-0 user-email"><?php echo $_SESSION['user_email'] ?? 'admin@royal.com'; ?></p>
                                </div>
                            </div>
                        </li>
                        <li>
                            <a class="dropdown-item d-flex align-items-center gap-3 py-2 px-3 rounded-4" href="<?php echo URLROOT; ?>/profile">
                                <div class="icon-box-xs bg-primary bg-opacity-10 text-primary">
                                    <i class="far fa-user small"></i>
                                </div>
                                <div class="fw-700 small">My Profile</div>
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item d-flex align-items-center gap-3 py-2 px-3 rounded-4" href="<?php echo URLROOT; ?>/settings">
                                <div class="icon-box-xs bg-primary bg-opacity-10 text-primary">
                                    <i class="far fa-id-badge small"></i>
                                </div>
                                <div class="fw-700 small">Account Settings</div>
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item d-flex align-items-center gap-3 py-2 px-3 rounded-4" href="<?php echo URLROOT; ?>/activities">
                                <div class="icon-box-xs bg-primary bg-opacity-10 text-primary">
                                    <i class="far fa-clock small"></i>
                                </div>
                                <div class="fw-700 small">Activity Logs</div>
                            </a>
                        </li>
                        <li>
                            <hr class="dropdown-divider opacity-50 mx-2">
                        </li>
                        <li>
                            <a class="dropdown-item d-flex align-items-center gap-3 py-2 px-3 rounded-4 text-danger" href="javascript:void(0)" id="logoutTrigger">
                                <div class="icon-box-xs bg-danger bg-opacity-10 text-danger">
                                    <i class="fas fa-power-off small"></i>
                                </div>
                                <div class="fw-700 small">Sign Out</div>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <div class="content-area d-flex flex-column" style="min-height: calc(100vh - 80px);">
            <div class="flex-grow-1">
                <?php echo $content; ?>
            </div>
            <?php include APPROOT . '/views/inc/footer.php'; ?>
            <?php include APPROOT . '/views/inc/toast.php'; ?>
            <?php include APPROOT . '/views/inc/tooltips.php'; ?>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
        <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
        <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
        <!-- Global JS config -->
        <script>
            window.URLROOT = '<?php echo URLROOT; ?>';
        </script>
        <script>
            const sidebar = document.getElementById('sidebar');
            const sidebarToggle = document.getElementById('sidebarToggle');
            const sidebarClose = document.getElementById('sidebarClose');
            const sidebarOverlay = document.getElementById('sidebarOverlay');

            function toggleSidebar() {
                if (window.innerWidth < 992) {
                    sidebar.classList.toggle('mobile-open');
                    sidebarOverlay.classList.toggle('active');
                }
            }

            sidebarToggle.addEventListener('click', toggleSidebar);
            sidebarClose.addEventListener('click', toggleSidebar);
            sidebarOverlay.addEventListener('click', toggleSidebar);

            // Close sidebar on escape
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && sidebar.classList.contains('mobile-open')) {
                    toggleSidebar();
                }
            });

            // Close sidebar when clicking a link on mobile
            const navLinks = document.querySelectorAll('.nav-link');
            navLinks.forEach(link => {
                link.addEventListener('click', () => {
                    if (window.innerWidth < 992 && sidebar.classList.contains('mobile-open')) {
                        toggleSidebar();
                    }
                });
            });

            // Logout Confirmation
            $('#logoutTrigger').on('click', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Sign Out?',
                    text: "Are you sure you want to end your session?",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#EF4444',
                    cancelButtonColor: '#64748B',
                    confirmButtonText: 'Yes, Sign Out',
                    cancelButtonText: 'Cancel',
                    background: '#fff',
                    borderRadius: '24px'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = '<?php echo URLROOT; ?>/auth/logout';
                    }
                });
            });
        </script>
</body>

</html>
<div class="container-fluid p-0 page-mesh-bg">
    <style>
        /* Mesh Gradient Background */
        .page-mesh-bg {
            background-color: #f8fafc;
            background-image:
                radial-gradient(at 0% 0%, hsla(200, 100%, 90%, 1) 0, transparent 50%),
                radial-gradient(at 100% 100%, hsla(220, 100%, 92%, 1) 0, transparent 50%),
                radial-gradient(at 100% 0%, hsla(240, 100%, 95%, 1) 0, transparent 50%),
                radial-gradient(at 0% 100%, hsla(180, 100%, 93%, 1) 0, transparent 50%);
            min-height: 100vh;
            padding: 40px !important;
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate__animated {
            animation-duration: 0.8s;
            animation-fill-mode: both;
        }

        .animate__fadeInUp {
            animation-name: fadeInUp;
        }

        /* Utility & General Styles */
        .fw-800 {
            font-weight: 800;
        }

        .fw-700 {
            font-weight: 700;
        }

        .fw-600 {
            font-weight: 600;
        }

        .extra-small {
            font-size: 0.65rem;
        }

        .ls-1 {
            letter-spacing: 1px;
        }

        /* Premium Role Card Design System */
        .role-card {
            background: #fff;
            border-radius: 28px;
            position: relative;
            overflow: hidden;
            transition: all 0.5s cubic-bezier(0.23, 1, 0.32, 1);
            border: 1px solid rgba(226, 232, 240, 0.6);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
        }

        .role-card:hover {
            transform: translateY(-10px) scale(1.01);
            box-shadow: 0 30px 60px -12px rgba(50, 50, 93, 0.12), 0 18px 36px -18px rgba(0, 0, 0, 0.1) !important;
            border-color: rgba(14, 165, 233, 0.3);
        }

        .role-card::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: linear-gradient(90deg, #0EA5E9, #6366F1);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .role-card:hover::after {
            opacity: 1;
        }

        .card-p {
            padding: 32px;
        }

        .role-icon-wrapper {
            position: relative;
            width: 64px;
            height: 64px;
            margin-bottom: 24px;
        }

        .role-icon-box {
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #0EA5E9 0%, #3B82F6 100%);
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 1.5rem;
            position: relative;
            z-index: 2;
            transition: transform 0.3s ease;
            box-shadow: 0 10px 20px -5px rgba(14, 165, 233, 0.4);
        }

        .role-card:hover .role-icon-box {
            transform: rotate(-5deg) scale(1.1);
        }

        .role-icon-glow {
            position: absolute;
            width: 100%;
            height: 100%;
            background: inherit;
            filter: blur(15px);
            opacity: 0.4;
            top: 5px;
            left: 0;
            z-index: 1;
        }

        .btn-capability {
            background: #fff;
            border: 1.5px solid #F1F5F9;
            border-radius: 18px;
            height: 60px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            color: #0369A1;
        }

        .btn-capability:hover {
            border-color: #0EA5E9;
            background: #F0F9FF;
            transform: translateY(-2px);
        }

        .capability-icon {
            width: 36px;
            height: 36px;
            background: #F8FAFC;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #0EA5E9;
        }

        .permission-preview {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .permission-tag {
            background: rgba(15, 23, 42, 0.04);
            color: #475569;
            font-size: 0.7rem;
            font-weight: 700;
            padding: 6px 12px;
            border-radius: 12px;
            transition: all 0.2s ease;
            border: 1px solid transparent;
        }

        .role-card:hover .permission-tag {
            background: #fff;
            border-color: #E2E8F0;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        .permission-tag-more {
            background: #0EA5E91A;
            color: #0EA5E9;
            font-size: 0.7rem;
            font-weight: 800;
            padding: 6px 12px;
            border-radius: 12px;
        }

        .avatar-stack {
            display: flex;
            align-items: center;
        }

        .stack-item {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            border: 2px solid #fff;
            margin-left: -10px;
            background: #E2E8F0;
            transition: transform 0.3s ease, margin-left 0.3s ease;
            object-fit: cover;
        }

        .stack-item:first-child {
            margin-left: 0;
        }

        .role-card:hover .stack-item {
            margin-left: -4px;
        }

        .stack-item-more {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            border: 2px solid #fff;
            margin-left: -10px;
            background: #F1F5F9;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.6rem;
            font-weight: 800;
            color: #64748B;
            z-index: 5;
        }

        .card-footer-premium {
            background: rgba(248, 250, 252, 0.5);
            border-top: 1px solid #F1F5F9;
            backdrop-filter: blur(8px);
        }

        .btn-action-pill {
            background: #fff;
            border: 1px solid #E2E8F0;
            padding: 8px 20px;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 800;
            color: #0369A1;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-action-pill:hover {
            background: #00D1FF;
            color: #fff;
            border-color: #00D1FF;
            transform: translateX(5px);
        }

        .modal-content {
            border-radius: 32px !important;
            border: none !important;
        }

        .form-control {
            border-radius: 16px !important;
            padding: 14px 20px !important;
            border: 2px solid #F1F5F9 !important;
            background: #F8FAFC !important;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #0EA5E9 !important;
            background: #fff !important;
            box-shadow: 0 0 0 4px rgba(14, 165, 233, 0.1) !important;
        }

        .perm-card {
            background: #fff;
            border: 1.5px solid #F1F5F9;
            border-radius: 24px;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            cursor: pointer;
            overflow: hidden;
        }

        .perm-card:hover {
            border-color: #0EA5E9;
            background: #F8FAFC;
            transform: scale(1.02);
        }

        .perm-header {
            padding: 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .perm-body {
            padding: 0 24px 24px;
            display: none;
            border-top: 1px dashed #E2E8F0;
            padding-top: 20px;
        }

        .toggle-icon {
            width: 36px;
            height: 36px;
            border-radius: 12px;
            background: #F1F5F9;
            color: #64748B;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .perm-card.expanded .toggle-icon {
            background: #0EA5E9;
            color: #fff;
            transform: rotate(45deg) scale(1.1);
        }

        .custom-checkbox {
            width: 24px;
            height: 24px;
            border: 2.5px solid #E2E8F0;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
        }

        .perm-check-input:checked+.custom-checkbox {
            border-color: #00D1FF;
            background: #fff;
            box-shadow: 0 0 15px rgba(0, 209, 255, 0.2);
        }

        .custom-checkbox::after {
            content: '\f00c';
            font-family: 'Font Awesome 5 Free';
            font-weight: 900;
            font-size: 0.75rem;
            color: #00D1FF;
            opacity: 0;
            transform: scale(0.5);
            transition: all 0.2s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .perm-check-input:checked+.custom-checkbox::after {
            opacity: 1;
            transform: scale(1);
        }

        .audit-item {
            position: relative;
            padding-bottom: 24px;
        }

        .audit-dot {
            position: absolute;
            left: -22px;
            top: 4px;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #fff;
            border: 2.5px solid #0EA5E9;
            z-index: 1;
        }

        .audit-content {
            background: #FDFDFD;
            border: 1px solid #F1F5F9;
            border-radius: 14px;
            padding: 12px 16px;
            transition: all 0.2s ease;
        }

        /* Category Specific Styles */
        .category-info span {
            font-size: 0.6rem;
            font-weight: 800;
            text-transform: uppercase;
            color: #94A3B8;
            letter-spacing: 0.5px;
            display: block;
            margin-bottom: 2px;
        }

        .category-info h6 {
            margin: 0;
            font-weight: 800;
            color: #0369A1;
            font-size: 0.9rem;
        }

        .perm-check-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 14px;
            border-radius: 14px;
            cursor: pointer;
            transition: all 0.2s ease;
            margin-bottom: 4px;
        }

        .perm-check-item:hover {
            background: #F1F5F9;
        }

        .perm-check-input {
            display: none;
        }

        .perm-label {
            font-size: 0.8rem;
            font-weight: 700;
            color: #475569;
        }

        .perm-check-input:checked~.perm-label {
            color: #00D1FF;
        }

        /* Master Registry Premium Styling */
        .master-list-card {
            background: rgba(255, 255, 255, 0.7) !important;
            backdrop-filter: blur(20px) saturate(180%);
            border: 1px solid rgba(255, 255, 255, 0.4) !important;
            border-radius: 30px !important;
        }

        .master-header-row {
            background: linear-gradient(90deg, rgba(0, 209, 255, 0.08), transparent) !important;
        }

        .master-row {
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .master-row:hover {
            background: rgba(0, 209, 255, 0.03) !important;
        }

        .action-btn-pill {
            width: 36px;
            height: 36px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1.5px solid #F1F5F9;
            background: #fff;
            transition: all 0.3s ease;
            color: #64748B;
        }

        .action-btn-pill:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px -5px rgba(0, 209, 255, 0.3);
            border-color: #00D1FF;
            color: #00D1FF;
        }

        .action-btn-pill.delete:hover {
            box-shadow: 0 10px 20px -5px rgba(239, 68, 68, 0.3);
            border-color: #EF4444;
            color: #EF4444;
        }
    </style>

    <!-- Header Section -->
    <div class="d-flex align-items-center justify-content-between mb-5 animate__animated animate__fadeInUp">
        <div>
            <h3 class="fw-800 mb-1" style="letter-spacing: -0.5px;">Roles & Permissions</h3>
            <p class="text-muted small mb-0 fw-600">Architect your system's security and access hierarchy</p>
        </div>
        <div class="d-flex gap-3">
            <button class="btn btn-capability d-flex align-items-center gap-3 px-4 shadow-sm border-0" id="manageCapabilitiesBtn">
                <div class="capability-icon shadow-sm" style="background: #6366F1;">
                    <i class="fas fa-list-ul"></i>
                </div>
                <div class="text-start">
                    <span class="d-block fw-800 small lh-1">Manage List</span>

                </div>
            </button>
            <button class="btn btn-capability d-flex align-items-center gap-3 px-4 shadow-sm border-0" data-bs-toggle="modal" data-bs-target="#permissionModal">
                <div class="capability-icon shadow-sm">
                    <i class="fas fa-plus"></i>
                </div>
                <div class="text-start">
                    <span class="d-block fw-800 small lh-1">New Permission</span>

                </div>
            </button>
            <button class="btn btn-primary d-flex align-items-center gap-2 px-4 rounded-4 fw-800 shadow-sm border-0" style="height: 60px; background: #00D1FF; box-shadow: 0 10px 15px -3px rgba(0, 209, 255, 0.4);" id="createRoleBtn">
                <i class="fas fa-shield-alt opacity-50"></i> Create New Role
            </button>
        </div>
    </div>

    <!-- Roles Container -->
    <div class="row g-4" id="rolesContainer">
        <!-- Skeleton Loading -->
        <div class="col-12 text-center py-5" id="rolesLoader">
            <div class="spinner-border text-primary opacity-25" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="text-muted mt-3 small fw-600">Syncing roles...</p>
        </div>
    </div>
</div>

<!-- Add Role Modal -->
<div class="modal fade" id="addRoleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 24px;">
            <div class="modal-header border-0 px-4 pt-4">
                <h5 class="fw-800 m-0">New System Role</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body px-4 pb-4">
                <form id="addRoleForm">
                    <div class="mb-3">
                        <label class="form-label small fw-700 text-muted text-uppercase ls-1">Role Name</label>
                        <input type="text" name="name" id="roleNameInput" class="form-control form-control-lg bg-light border-0 px-3" placeholder="e.g. Sales Manager" style="border-radius: 14px; font-size: 0.95rem;" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-700 text-muted text-uppercase ls-1">Slug (Identifier)</label>
                        <input type="text" name="slug" id="roleSlugInput" class="form-control form-control-lg bg-light border-0 px-3" placeholder="e.g. sales_manager" style="border-radius: 14px; font-size: 0.95rem;">
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-700 text-muted text-uppercase ls-1">Description</label>
                        <textarea name="description" class="form-control bg-light border-0 px-3" rows="3" placeholder="Describe the responsibilities of this role..." style="border-radius: 14px; font-size: 0.95rem;"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-3 fw-800 rounded-4 shadow-sm">
                        <i class="fas fa-plus-circle me-2"></i> Confirm & Create Role
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Edit Role Modal -->
<div class="modal fade" id="editRoleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 24px;">
            <div class="modal-header border-0 px-4 pt-4">
                <h5 class="fw-800 m-0">Edit System Role</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body px-4 pb-4">
                <form id="editRoleForm">
                    <input type="hidden" name="id" id="editRoleId">
                    <div class="mb-3">
                        <label class="form-label small fw-700 text-muted text-uppercase ls-1">Role Name</label>
                        <input type="text" name="name" id="editRoleNameInput" class="form-control form-control-lg bg-light border-0 px-3" placeholder="e.g. Sales Manager" style="border-radius: 14px; font-size: 0.95rem;" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-700 text-muted text-uppercase ls-1">Slug (Identifier)</label>
                        <input type="text" name="slug" id="editRoleSlugInput" class="form-control form-control-lg bg-light border-0 px-3" placeholder="e.g. sales_manager" style="border-radius: 14px; font-size: 0.95rem;">
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-700 text-muted text-uppercase ls-1">Description</label>
                        <textarea name="description" id="editRoleDescription" class="form-control bg-light border-0 px-3" rows="3" placeholder="Describe the responsibilities of this role..." style="border-radius: 14px; font-size: 0.95rem;"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-3 fw-800 rounded-4 shadow-sm">
                        <i class="fas fa-save me-2"></i> Save Changes
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteRoleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 24px;">
            <div class="modal-body p-4 text-center">
                <div class="icon-box-lg bg-danger bg-opacity-10 text-danger rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px;">
                    <i class="fas fa-exclamation-triangle fs-3"></i>
                </div>
                <h5 class="fw-800 mb-2">Archive Role?</h5>
                <p class="text-muted small mb-4">Are you sure you want to move the <span id="deleteRoleNameDisplay" class="fw-800 text-dark"></span> role to archives?</p>
                <input type="hidden" id="deleteRoleId">
                <div class="d-flex flex-column gap-2">
                    <button type="button" class="btn btn-danger py-3 fw-800 rounded-4 shadow-sm" id="confirmDeleteBtn">
                        Yes, Archive Role
                    </button>
                    <button type="button" class="btn btn-link text-muted fw-700 text-decoration-none py-2" data-bs-dismiss="modal">
                        Cancel
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Security Audit Modal -->
<div class="modal fade" id="auditRoleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 24px;">
            <div class="modal-header border-0 px-4 pt-4">
                <div>
                    <h5 class="fw-800 m-0">Security Audit Trail</h5>
                    <p class="text-muted small mb-0">Timeline for <span id="auditRoleName" class="text-dark fw-800"></span></p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body px-4 pb-4">
                <div id="auditTimeline" class="audit-timeline mt-2"></div>
                <div id="auditEmptyState" class="text-center py-5 d-none">
                    <div class="icon-box-lg bg-light text-muted rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 60px; height: 60px;">
                        <i class="fas fa-file-invoice fs-4"></i>
                    </div>
                    <h6 class="fw-800 text-muted mb-1">No Recent Activity</h6>
                </div>
                <div id="auditLoader" class="text-center py-5">
                    <div class="spinner-border text-primary spinner-border-sm" role="status"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Configure Permissions Modal -->
<div class="modal fade" id="configRoleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 24px;">
            <div class="modal-header border-0 px-4 pt-4">
                <div>
                    <h5 class="fw-800 m-0">Configure Capabilities</h5>
                    <p class="text-muted small mb-0">Mapping permissions for <span id="configRoleName" class="text-dark fw-800"></span></p>
                </div>
                <div class="ms-auto d-flex gap-2">
                    <button type="button" class="btn btn-light rounded-3 fw-700 small px-3" id="selectAllPerms">Select All</button>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
            </div>
            <div class="modal-body px-4 pb-4">
                <form id="configRoleForm">
                    <input type="hidden" name="role_id" id="configRoleId">
                    <div id="permissionsGrid" class="row g-4 mt-1"></div>
                </form>
            </div>
            <div class="modal-footer border-0 px-4 pb-4">
                <button type="button" class="btn btn-link text-muted fw-700 text-decoration-none" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" form="configRoleForm" class="btn btn-primary px-5 py-3 fw-800 rounded-4 shadow-sm">
                    <i class="fas fa-save me-2"></i> Save Permissions
                </button>
            </div>
        </div>
    </div>
</div>


<!-- Modal: Define Capability -->
<div class="modal fade" id="permissionModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form id="permissionForm" class="w-100">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 28px;">
                <div class="modal-header border-0 p-4 pb-0">
                    <div>
                        <h5 class="fw-800 m-0">Define New Capability</h5>
                        <p class="extra-small text-muted fw-600 m-0">Add a granular permission to the system</p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-4">
                        <label class="form-label extra-small fw-800 text-muted text-uppercase">Module Group</label>
                        <input type="text" name="module" class="form-control" placeholder="e.g. Sales, Inventory..." required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label extra-small fw-800 text-muted text-uppercase">Permission Name</label>
                        <input type="text" name="name" id="permNameInput" class="form-control" placeholder="e.g. Export Reports" required>
                    </div>
                    <div class="mb-0">
                        <label class="form-label extra-small fw-800 text-muted text-uppercase">Slug (Identifier)</label>
                        <input type="text" name="slug" id="permSlugInput" class="form-control" placeholder="e.g. export_reports (Optional)">
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light fw-700 rounded-3 px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary fw-800 rounded-3 px-4">Register Capability</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Master Permissions List Modal -->
<div class="modal fade" id="managePermissionsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 28px; background: #f8fafc;">
            <div class="modal-header border-0 p-4 pb-0">
                <div>
                    <h5 class="fw-800 mb-1">System Capabilities</h5>
                    <p class="text-muted extra-small fw-600 text-uppercase ls-1 mb-0">Master Registry of Permissions</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-4 position-relative">
                    <div class="position-absolute d-flex align-items-center" style="left: 25px; top: 0; bottom: 0; pointer-events: none; z-index: 10;">
                        <i class="fas fa-search text-primary opacity-50" style="font-size: 1.1rem;"></i>
                    </div>
                    <input type="text" id="masterPermSearch" class="form-control border-0 shadow-sm" placeholder="Search by name, slug, or module..." style="border-radius: 20px; background: #fff !important; height: 55px; font-size: 0.95rem; padding-left: 70px !important;">
                </div>
                <div class="card master-list-card overflow-hidden">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0" id="permissionsMasterTable">
                            <thead>
                                <tr class="bg-light bg-opacity-50">
                                    <th class="ps-4 py-3 border-0 extra-small fw-800 text-muted text-uppercase ls-1" style="width: 40%;">Capability Name</th>
                                    <th class="py-3 border-0 extra-small fw-800 text-muted text-uppercase ls-1" style="width: 25%;">System Slug</th>
                                    <th class="py-3 border-0 extra-small fw-800 text-muted text-uppercase ls-1" style="width: 20%;">Module</th>
                                    <th class="text-end pe-4 py-3 border-0 extra-small fw-800 text-muted text-uppercase ls-1">Control</th>
                                </tr>
                            </thead>
                            <tbody id="masterPermissionsBody">
                                <!-- Loaded via AJAX -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Permission Modal -->
<div class="modal fade" id="editPermissionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 24px;">
            <div class="modal-body p-4">
                <h5 class="fw-800 mb-4 text-center">Edit Capability</h5>
                <form id="editPermissionForm">
                    <input type="hidden" name="id" id="editPermId">
                    <div class="mb-3">
                        <label class="form-label extra-small fw-800 text-muted text-uppercase">Permission Name</label>
                        <input type="text" name="name" id="editPermName" class="form-control" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label extra-small fw-800 text-muted text-uppercase">Module</label>
                        <input type="text" name="module" id="editPermModule" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-2 fw-800 rounded-3 shadow-sm mb-2" style="background: #00D1FF; border: none;">Update Capability</button>
                    <button type="button" class="btn btn-link w-100 text-muted fw-700 text-decoration-none extra-small" data-bs-dismiss="modal">Discard Changes</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        const URLROOT = '<?php echo URLROOT; ?>';

        loadRoles();

        function loadRoles() {
            $.getJSON(URLROOT + '/roles/list', (res) => {
                if (res.success) renderRoles(res.roles);
            });
        }

        // Auto-slug generation for permissions
        $(document).on('input', '#permNameInput', function() {
            const val = $(this).val();
            const slug = val.toLowerCase()
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '_')
                .replace(/-+/g, '_');
            $('#permSlugInput').val(slug);
        });

        $(document).on('submit', '#permissionForm', function(e) {
            e.preventDefault();
            const $form = $(this);
            const $btn = $form.find('button[type="submit"]');
            const data = $form.serialize();

            console.group('Capability Registration Debug');
            console.log('Target Endpoint:', URLROOT + '/roles/store_permission');
            console.log('Submitting Payload:', data);

            $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Syncing...');

            $.post(URLROOT + '/roles/store_permission', data, (res) => {
                console.log('Server Response Received:', res);
                if (res.success) {
                    console.info('Successfully registered capability');
                    window.showAlert(res.message, 'success');
                    $('#permissionModal').modal('hide');
                    $form[0].reset();
                    loadRoles();
                } else {
                    console.warn('Registration rejected by server:', res.message);
                    window.showAlert(res.message || 'Validation failed. Please check your inputs.', 'error');
                }
            }, 'json').fail((xhr) => {
                console.error('Critical Network/Server Error');
                console.error('Status:', xhr.status, xhr.statusText);
                console.error('Response:', xhr.responseText);
                window.showAlert('Network or Server error. Please try again.', 'error');
            }).always(() => {
                console.groupEnd();
                $btn.prop('disabled', false).text('Register Capability');
            });
        });

        // --- Master Permission Management Logic ---
        let allMasterPermissions = [];
        $('#manageCapabilitiesBtn').on('click', function() {
            loadMasterList();
            $('#managePermissionsModal').modal('show');
        });

        function loadMasterList() {
            $('#masterPermissionsBody').html('<tr><td colspan="4" class="text-center py-5"><div class="spinner-border text-primary opacity-25"></div></td></tr>');
            $.getJSON(URLROOT + '/roles/list_permissions', (res) => {
                if (res.success) {
                    allMasterPermissions = res.permissions;
                    renderMasterList(allMasterPermissions);
                }
            });
        }

        function renderMasterList(permissions) {
            const groups = {};
            permissions.forEach(p => {
                if (!groups[p.module]) groups[p.module] = [];
                groups[p.module].push(p);
            });

            let html = '';
            if (Object.keys(groups).length === 0) {
                $('#masterPermissionsBody').html('<tr><td colspan="4" class="text-center py-5 text-muted fw-600">No matching capabilities found.</td></tr>');
                return;
            }

            for (const mod in groups) {
                html += `
                <tr class="master-header-row">
                    <td colspan="4" class="ps-4 py-3 border-0">
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-primary rounded-circle" style="width: 10px; height: 10px; background: #00D1FF !important; box-shadow: 0 0 10px #00D1FF;"></div>
                                <span class="fw-800 text-dark text-uppercase ls-1" style="font-size: 0.85rem;">${mod}</span>
                            </div>
                            <span class="badge rounded-pill bg-white border text-muted extra-small fw-700 px-3 py-2 shadow-sm">${groups[mod].length} Capabilities</span>
                        </div>
                    </td>
                </tr>`;

                groups[mod].forEach(p => {
                    html += `
                    <tr class="master-row">
                        <td class="ps-5 border-0">
                            <div class="fw-700 text-dark small" style="font-size: 0.9rem;">${p.name}</div>
                        </td>
                        <td class="border-0">
                            <code class="extra-small text-primary fw-700 bg-white border border-primary border-opacity-10 px-3 py-1 rounded-pill" style="font-size: 0.65rem;">@${p.slug}</code>
                        </td>
                        <td class="border-0">
                            <span class="extra-small fw-800 text-muted text-uppercase ls-1 opacity-75">${p.module}</span>
                        </td>
                        <td class="text-end pe-4 border-0">
                            <div class="d-flex justify-content-end gap-2">
                                <button class="action-btn-pill edit edit-master-perm" data-id="${p.id}" data-name="${p.name}" data-module="${p.module}">
                                    <i class="fas fa-pen-nib small"></i>
                                </button>
                                <button class="action-btn-pill delete delete-master-perm" data-id="${p.id}">
                                    <i class="fas fa-trash-alt small"></i>
                                </button>
                            </div>
                        </td>
                    </tr>`;
                });
            }
            $('#masterPermissionsBody').html(html);
        }

        $('#masterPermSearch').on('input', function() {
            const query = $(this).val().toLowerCase();
            const filtered = allMasterPermissions.filter(p =>
                p.name.toLowerCase().includes(query) ||
                p.slug.toLowerCase().includes(query) ||
                p.module.toLowerCase().includes(query)
            );
            renderMasterList(filtered);
        });

        $(document).on('click', '.edit-master-perm', function() {
            $('#editPermId').val($(this).data('id'));
            $('#editPermName').val($(this).data('id') ? $(this).data('name') : '');
            $('#editPermModule').val($(this).data('module'));

            // Hide master list and show edit modal
            $('#managePermissionsModal').modal('hide');
            setTimeout(() => {
                $('#editPermissionModal').modal('show');
            }, 400); // Small delay for smooth transition
        });

        // When edit modal is closed (successfully or cancelled), go back to master list
        $('#editPermissionModal').on('hidden.bs.modal', function() {
            $('#managePermissionsModal').modal('show');
        });

        $('#editPermissionForm').on('submit', function(e) {
            e.preventDefault();
            $.post(URLROOT + '/roles/update_permission_detail', $(this).serialize(), (res) => {
                if (res.success) {
                    window.showAlert(res.message, 'success');
                    $('#editPermissionModal').modal('hide');
                    loadMasterList();
                } else {
                    window.showAlert(res.message, 'error');
                }
            }, 'json');
        });

        $(document).on('click', '.delete-master-perm', function() {
            if (confirm('Are you sure you want to permanently delete this system capability? This will remove it from all roles.')) {
                const id = $(this).data('id');
                $.post(URLROOT + '/roles/destroy_permission/' + id, (res) => {
                    if (res.success) {
                        window.showAlert(res.message, 'success');
                        loadMasterList();
                    } else {
                        window.showAlert(res.message, 'error');
                    }
                }, 'json');
            }
        });

        function renderRoles(roles) {
            const container = $('#rolesContainer');
            container.empty();

            roles.forEach(role => {
                const colors = {
                    'Admin': 'linear-gradient(135deg, #00D1FF 0%, #00A3FF 100%)',
                    'Super Admin': 'linear-gradient(135deg, #22D3EE 0%, #0891B2 100%)',
                    'Manager': 'linear-gradient(135deg, #34D399 0%, #059669 100%)',
                    'Editor': 'linear-gradient(135deg, #F59E0B 0%, #D97706 100%)',
                    'Staff': 'linear-gradient(135deg, #10B981 0%, #059669 100%)'
                };

                const roleGradient = colors[role.name] || 'linear-gradient(135deg, #64748B 0%, #475569 100%)';

                const card = `
                <div class="col-12 col-md-6 col-xl-4 animate__animated animate__fadeInUp">
                    <div class="role-card h-100 d-flex flex-column shadow-hover">
                        <div class="card-p flex-grow-1">
                            <div class="d-flex align-items-start justify-content-between">
                                <div class="role-icon-wrapper">
                                    <div class="role-icon-box" style="background: ${roleGradient}">
                                        <i class="fas fa-shield-alt"></i>
                                    </div>
                                    <div class="role-icon-glow" style="background: ${roleGradient}"></div>
                                </div>
                                <div class="dropdown">
                                    <button class="btn btn-icon-sm" data-bs-toggle="dropdown"><i class="fas fa-ellipsis-h fs-4 opacity-25"></i></button>
                                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg p-2 rounded-4">
                                        <li><a class="dropdown-item rounded-3 small fw-700 py-2 edit-role" href="javascript:void(0)" data-id="${role.id}"><i class="fas fa-edit me-2 opacity-50"></i> Edit Base Role</a></li>
                                        <li><a class="dropdown-item rounded-3 small fw-700 py-2 security-audit" href="javascript:void(0)" data-id="${role.id}"><i class="fas fa-fingerprint me-2 opacity-50"></i> Security Audit</a></li>
                                        <li><hr class="dropdown-divider opacity-50"></li>
                                        <li><a class="dropdown-item rounded-3 small fw-700 py-2 delete-role text-danger" href="javascript:void(0)" data-id="${role.id}" data-name="${role.name}"><i class="fas fa-trash-alt me-2 opacity-50"></i> Delete Role</a></li>
                                    </ul>
                                </div>
                            </div>

                            <div class="mb-2">
                                <h5 class="fw-800 text-dark mb-1">${role.name}</h5>
                                <div class="d-flex align-items-center gap-2 mb-3">
                                    <span class="badge bg-light text-muted extra-small fw-800 px-2 py-1 rounded-3 border">${role.slug}</span>
                                    <span class="badge bg-success bg-opacity-10 text-success extra-small fw-800 border-success border-opacity-10 px-2 py-1 rounded-3">System Active</span>
                                </div>
                                <p class="small text-muted mb-4 opacity-75" style="line-height: 1.6; min-height: 2.8rem;">${role.description || 'System-wide access controls and mission-critical capabilities.'}</p>
                            </div>

                            <div class="mb-4">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <label class="extra-small fw-800 text-muted text-uppercase ls-1">Core Capabilities</label>
                                    <span class="extra-small fw-800 text-primary">${role.permissions_count} Active</span>
                                </div>
                                <div class="permission-preview configure-permissions" style="cursor: pointer;" data-id="${role.id}" data-name="${role.name}">
                                    ${role.permissions.map(p => `<div class="permission-tag">${p.name}</div>`).join('')}
                                    ${role.permissions.length === 0 ? '<div class="extra-small text-muted fw-600">No permissions assigned</div>' : ''}
                                    ${role.permissions_count > role.permissions.length ? `<div class="permission-tag-more">+${role.permissions_count - role.permissions.length} more</div>` : ''}
                                </div>
                            </div>
                        </div>
                        <div class="card-footer-premium px-4 py-4 d-flex align-items-center justify-content-between mt-auto">
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar-stack">
                                    <img src="https://ui-avatars.com/api/?name=${encodeURIComponent(role.name)}&background=0EA5E9&color=fff" class="stack-item" title="Owner">
                                    <img src="https://ui-avatars.com/api/?name=Admin&background=6366F1&color=fff" class="stack-item">
                                    <div class="stack-item-more">+...</div>
                                </div>
                                <span class="extra-small text-muted fw-700 ms-1 d-none d-sm-inline">Assigned Logic</span>
                            </div>
                            <button class="btn btn-action-pill configure-permissions" data-id="${role.id}" data-name="${role.name}">
                                <span>Configure</span>
                                <i class="fas fa-arrow-right extra-small"></i>
                            </button>
                        </div>
                    </div>
                </div>`;
                container.append(card);
            });

            container.append(`
            <div class="col-12 col-md-6 col-xl-4 animate__animated animate__fadeInUp">
                <div class="role-card h-100 d-flex flex-column align-items-center justify-content-center border-dashed border-2 border-light bg-transparent" style="cursor: pointer; min-height: 420px; transition: all 0.3s ease;" data-bs-toggle="modal" data-bs-target="#addRoleModal" onmouseover="this.style.borderColor='#0EA5E9'; this.style.background='#F8FAFC';" onmouseout="this.style.borderColor='#F1F5F9'; this.style.background='transparent';">
                    <div class="role-icon-box bg-light text-muted mb-3" style="box-shadow: none; background: #F1F5F9;"><i class="fas fa-plus fs-4"></i></div>
                    <h6 class="fw-800 text-muted mb-1">New System Role</h6>
                    <p class="extra-small text-muted fw-700 text-uppercase ls-1">Initialize Framework</p>
                </div>
            </div>`);
        }


        // --- Event Handlers ---

        $('#createRoleBtn').on('click', () => $('#addRoleModal').modal('show'));

        $('#roleNameInput, #editRoleNameInput, #permNameInput').on('input', function() {
            const val = $(this).val();
            const slug = val.toLowerCase().replace(/[^\w\s-]/g, '').replace(/[\s-]+/g, '_').replace(/^_+|_+$/g, '');

            if ($(this).attr('id') === 'roleNameInput') $('#roleSlugInput').val(slug);
            else if ($(this).attr('id') === 'editRoleNameInput') $('#editRoleSlugInput').val(slug);
            else if ($(this).attr('id') === 'permNameInput') $('#permSlugInput').val(slug);
        });

        $('#addRoleForm').on('submit', function(e) {
            e.preventDefault();
            const $btn = $(this).find('button[type="submit"]');
            $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i> Creating...');
            $.post(URLROOT + '/roles/store', $(this).serialize(), (res) => {
                if (res.success) {
                    $('#addRoleModal').modal('hide');
                    $('#addRoleForm')[0].reset();
                    window.showAlert(res.message, 'success');
                    loadRoles();
                } else window.showAlert(res.message, 'error');
                $btn.prop('disabled', false).html('<i class="fas fa-plus-circle me-2"></i> Confirm & Create Role');
            }, 'json');
        });

        $(document).on('click', '.edit-role', function() {
            const id = $(this).data('id');
            $.getJSON(URLROOT + '/roles/show/' + id, (res) => {
                if (res.success) {
                    $('#editRoleId').val(res.role.id);
                    $('#editRoleNameInput').val(res.role.name);
                    $('#editRoleSlugInput').val(res.role.slug);
                    $('#editRoleDescription').val(res.role.description);
                    $('#editRoleModal').modal('show');
                }
            });
        });

        $('#editRoleForm').on('submit', function(e) {
            e.preventDefault();
            const id = $('#editRoleId').val();
            $.post(URLROOT + '/roles/update/' + id, $(this).serialize(), (res) => {
                if (res.success) {
                    $('#editRoleModal').modal('hide');
                    window.showAlert(res.message, 'success');
                    loadRoles();
                } else window.showAlert(res.message, 'error');
            }, 'json');
        });

        $(document).on('click', '.delete-role', function() {
            const id = $(this).data('id'),
                name = $(this).data('name');
            if (['Admin', 'Super Admin'].some(p => name.includes(p))) {
                window.showAlert('Core roles are protected.', 'warning');
                return;
            }
            $('#deleteRoleId').val(id);
            $('#deleteRoleNameDisplay').text(name);
            $('#deleteRoleModal').modal('show');
        });

        $('#confirmDeleteBtn').on('click', function() {
            const id = $('#deleteRoleId').val();
            $.post(URLROOT + '/roles/destroy/' + id, (res) => {
                if (res.success) {
                    $('#deleteRoleModal').modal('hide');
                    window.showAlert(res.message, 'success');
                    loadRoles();
                } else window.showAlert(res.message, 'error');
            }, 'json');
        });

        // --- Configure Permissions Logic ---
        $(document).on('click', '.configure-permissions', function() {
            const id = $(this).data('id'),
                name = $(this).data('name');
            console.log('Opening configuration for Role ID:', id, 'Name:', name);

            $('#configRoleId').val(id);
            $('#configRoleName').text(name);
            $('#permissionsGrid').empty().append('<div class="col-12 text-center py-5"><div class="spinner-border text-primary"></div></div>');
            $('#configRoleModal').modal('show');

            $.getJSON(URLROOT + '/roles/get_permissions/' + id, (res) => {
                console.log('Fetched permissions data:', res);
                $('#permissionsGrid').empty();
                if (res.success) {
                    const assigned = (res.assigned || []).map(String);
                    const groups = {};
                    res.permissions.forEach(p => {
                        if (!groups[p.module]) groups[p.module] = [];
                        groups[p.module].push(p);
                    });

                    for (const mod in groups) {
                        // Check if this module has any assigned permissions to auto-expand it
                        const hasAssigned = groups[mod].some(p => assigned.includes(String(p.id)));

                        const col = `
                        <div class="col-12 col-md-6">
                            <div class="perm-card ${hasAssigned ? 'expanded' : ''}" data-module="${mod}">
                                <div class="perm-header">
                                    <div class="category-info">
                                        <span>Module</span>
                                        <h6>${mod}</h6>
                                    </div>
                                    <div class="toggle-icon">
                                        <i class="fas fa-${hasAssigned ? 'minus' : 'plus'} small"></i>
                                    </div>
                                </div>
                                <div class="perm-body" style="${hasAssigned ? 'display: block;' : ''}">
                                    ${groups[mod].map(p => `
                                        <label class="perm-check-item">
                                            <input type="checkbox" name="permissions[]" value="${p.id}" class="perm-check-input" ${assigned.includes(String(p.id)) ? 'checked' : ''}>
                                            <div class="custom-checkbox"></div>
                                            <span class="perm-label">${p.name}</span>
                                        </label>
                                    `).join('')}
                                </div>
                            </div>
                        </div>`;
                        $('#permissionsGrid').append(col);
                    }
                    updateSelectAllButtonState();
                } else {
                    window.showAlert(res.message || 'Failed to load permissions configuration', 'error');
                    $('#permissionsGrid').append('<div class="col-12 text-center py-5 text-danger fw-700">Database error: Tables might be missing.</div>');
                }
            }).fail((xhr, status, error) => {
                console.error('AJAX Failure Status:', status);
                console.error('AJAX Failure Error:', error);
                console.error('Raw Server Response (HTML Error):', xhr.responseText);

                $('#permissionsGrid').empty().append('<div class="col-12 text-center py-5 text-danger fw-700">Connection Failed (500). Please check console for raw server error.</div>');
                window.showAlert('System Error: Could not reach permissions server.', 'error');
            });
        });

        // Toggle Perm Card Expansion
        $(document).on('click', '.perm-card', function(e) {
            // Prevent if clicking a checkbox or label directly
            if ($(e.target).closest('.perm-check-item').length) return;

            const $card = $(this);
            const $body = $card.find('.perm-body');

            // Prevent double-triggering if already animating
            if ($card.data('animating')) return;

            $card.data('animating', true);
            $card.toggleClass('expanded');

            $body.stop(true, true).slideToggle({
                duration: 300,
                complete: function() {
                    $card.data('animating', false);
                    console.log('Toggled card for module:', $card.data('module'), 'Expanded:', $card.hasClass('expanded'));
                }
            });
        });

        $('#configRoleForm').on('submit', function(e) {
            e.preventDefault();
            const id = $('#configRoleId').val();
            const formData = $(this).serialize();
            console.log('Saving permissions for Role ID:', id, 'Payload:', formData);

            $.post(URLROOT + '/roles/update_permissions/' + id, formData, (res) => {
                console.log('Save response:', res);
                if (res.success) {
                    $('#configRoleModal').modal('hide');
                    window.showAlert(res.message, 'success');
                } else window.showAlert(res.message, 'error');
            }, 'json');
        });

        function updateSelectAllButtonState() {
            const $all = $('.perm-check-input');
            const $checked = $('.perm-check-input:checked');
            const $btn = $('#selectAllPerms');

            if ($all.length > 0 && $all.length === $checked.length) {
                $btn.text('Deselect All').removeClass('btn-light').addClass('btn-primary shadow-sm');
            } else {
                $btn.text('Select All').removeClass('btn-primary shadow-sm').addClass('btn-light');
            }
        }

        $(document).on('change', '.perm-check-input', function() {
            updateSelectAllButtonState();
        });

        $('#selectAllPerms').on('click', function() {
            const allChecked = $('.perm-check-input:not(:checked)').length === 0;
            $('.perm-check-input').prop('checked', !allChecked);
            updateSelectAllButtonState();
        });

        // --- Security Audit Logic ---
        $(document).on('click', '.security-audit', function() {
            const id = $(this).data('id');
            $('#auditTimeline').empty();
            $('#auditLoader').removeClass('d-none');
            $('#auditEmptyState').addClass('d-none');
            $('#auditRoleModal').modal('show');

            $.getJSON(URLROOT + '/roles/audit/' + id, (res) => {
                $('#auditLoader').addClass('d-none');
                if (res.success) {
                    $('#auditRoleName').text(res.role_name);
                    if (res.logs.length === 0) $('#auditEmptyState').removeClass('d-none');
                    else {
                        res.logs.forEach(log => {
                            const date = new Date(log.created_at).toLocaleString('en-US', {
                                month: 'short',
                                day: 'numeric',
                                hour: '2-digit',
                                minute: '2-digit'
                            });
                            $('#auditTimeline').append(`
                            <div class="audit-item"><div class="audit-dot"></div><div class="audit-content">
                                <div class="d-flex align-items-center justify-content-between mb-1"><span class="badge bg-primary bg-opacity-10 text-primary extra-small fw-800">${log.action}</span><span class="extra-small text-muted fw-700">${date}</span></div>
                                <p class="small fw-700 text-dark mb-1">${log.description}</p>
                                <div class="extra-small text-muted fw-600">By ${log.user_name || 'System'} • ${log.ip_address}</div>
                            </div></div>`);
                        });
                    }
                }
            });
        });
    });
</script>
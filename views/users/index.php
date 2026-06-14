<?php
$stats = $stats ?? ['total' => 0, 'online' => 0, 'active' => 0, 'suspended' => 0, 'inactive' => 0];
$roles = $roles ?? [];
$users = $users ?? [];
?>
<div class="animate-fade-in">

    <!-- Page Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h3 class="fw-800 m-0 text-dark d-flex align-items-center gap-2">
                <i class="fas fa-users-cog text-primary"></i> Users
            </h3>
            <p class="text-muted small fw-600 m-0">Manage system accounts, roles, and access levels.</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-secondary px-3 fw-700 btn-animate" id="exportUsersBtn" style="border-radius: 12px; border: 1px solid var(--border);">
                <i class="fas fa-cloud-download-alt me-1"></i> Export
            </button>
            <?php if (hasPermission('users.create')): ?>
            <button class="btn btn-primary px-4 fw-700 btn-animate" id="addUserBtn" data-bs-toggle="modal" data-bs-target="#userModal" style="border-radius: 12px; background: var(--primary); border: none; box-shadow: 0 8px 15px rgba(14, 165, 233, 0.2);">
                <i class="fas fa-plus-circle me-1"></i> Add User
            </button>
            <?php endif; ?>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-5" id="statsContainer">
        <!-- Rendered via JS -->
    </div>

    <!-- Filter & Search Bar -->
    <div class="card-p border-0 shadow-sm mb-3 animate-slide-up" style="animation-delay:0.45s; border-radius:16px; padding: 1rem 1.5rem;">
            <div class="d-flex gap-2 flex-wrap" id="filterTabs">
                <button class="filter-btn active" data-filter="all">All</button>
                <button class="filter-btn" data-filter="active"><span class="pulse-dot pulse-green me-1"></span>Active</button>
                <button class="filter-btn" data-filter="suspended"><span class="pulse-dot pulse-red me-1"></span>Suspended</button>
                <button class="filter-btn" data-filter="inactive"><span class="pulse-dot pulse-yellow me-1"></span>Inactive</button>
            </div>
        </div>
    </div>
    </div>

    <!-- Users Table -->
    <div class="card-p border-0 shadow-sm animate-slide-up" style="animation-delay:0.5s; padding:0; overflow:visible !important;">
        <div class="table-responsive" style="overflow:visible !important;">
            <table class="table table-hover align-middle custom-table mb-0" id="usersTable">
                <thead>
                    <tr>
                        <th class="ps-4">NAME</th>
                        <th>EMAIL</th>
                        <th class="d-none d-md-table-cell">ROLE</th>
                        <th>STATUS</th>
                        <th class="d-none d-lg-table-cell">LAST UPDATED</th>
                        <th class="text-end pe-4">ACTION</th>
                    </tr>
                </thead>
                <tbody id="usersTableBody">
                    <!-- Rendered via JS -->
                </tbody>
            </table>
        </div>
        <!-- Loader -->
        <div id="tableLoader" class="text-center py-5">
            <div class="spinner-border text-primary" role="status"></div>
            <p class="text-muted small mt-2">Loading users...</p>
        </div>
        <!-- No Results -->
        <div id="noResultsRow" class="text-center py-5 d-none">
            <i class="fas fa-search fa-2x text-light mb-3"></i>
            <p class="text-muted fw-600 mb-0">No users found.</p>
        </div>
    </div>
</div>

<?php include APPROOT . '/views/users/users_modals.php'; ?>

<style>
    /* Styles remain same */
    @keyframes fadeInUp { from { opacity:0; transform:translateY(20px); } to { opacity:1; transform:translateY(0); } }
    .animate-fade-in { animation: fadeInUp 0.5s ease-out forwards; }
    .animate-slide-up { opacity:0; animation: fadeInUp 0.6s ease-out forwards; }
    .row-animate { opacity:0; animation: fadeInUp 0.4s ease-out forwards; }
    .status-card { transition:all 0.3s; cursor:default; background:#FFFFFF; border-radius:16px; }
    .status-card:hover { transform:translateY(-5px); box-shadow:0 15px 30px rgba(0,0,0,0.08) !important; }
    .card-accent-icon { position:absolute; bottom:-10px; right:-10px; font-size:5rem; opacity:0.03; transform:rotate(-15deg); pointer-events:none; }
    .z-index-1 { z-index:1; }
    .icon-box-sm { width:38px; height:38px; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:1.1rem; }
    .icon-box-del { width:64px; height:64px; border-radius:16px; background:#FEF2F2; display:flex; align-items:center; justify-content:center; }
    .user-avatar-circle { width:42px; height:42px; border-radius:12px; display:flex; align-items:center; justify-content:center; font-weight:800; font-size:1.1rem; color:#fff; flex-shrink:0; }
    .custom-table thead th { background:#F8FAFC; padding:1.1rem 1rem; color:#94A3B8; font-size:0.7rem; font-weight:800; text-transform:uppercase; letter-spacing:1px; border:none; }
    .custom-table tbody tr { transition:all 0.2s; border-color:#F1F5F9; }
    .custom-table tbody tr:hover { background:#F8FAFC; }
    .role-badge { background:var(--primary-soft); color:var(--primary); border-radius:8px; padding:0.35em 0.75em; font-size:0.72rem; }
    .status-pill { border-radius:20px; padding:0.4em 0.85em; }
    .pulse-dot { display:inline-block; width:8px; height:8px; border-radius:50%; flex-shrink:0; animation:pulseAnim 2s infinite; }
    .pulse-green { background:#10B981; box-shadow:0 0 0 rgba(16,185,129,0.4); }
    .pulse-red { background:#EF4444; box-shadow:0 0 0 rgba(239,68,68,0.4); }
    .pulse-yellow { background:#F59E0B; box-shadow:0 0 0 rgba(245,158,11,0.4); }
    @keyframes pulseAnim { 0% { box-shadow:0 0 0 0 rgba(16,185,129,0.7); } 70% { box-shadow:0 0 0 8px rgba(16,185,129,0); } 100% { box-shadow:0 0 0 0 rgba(16,185,129,0); } }
    .filter-btn { display:inline-flex; align-items:center; padding:0.4rem 1rem; font-size:0.82rem; font-weight:700; border-radius:20px; border:1px solid var(--border); background:#fff; color:var(--text-muted); cursor:pointer; transition:all 0.2s; }
    .filter-btn:hover,.filter-btn.active { background:var(--primary-soft); color:var(--primary); border-color:var(--primary); }
    .btn-primary { background:var(--primary); border:none; box-shadow:0 8px 15px rgba(14, 165, 233, 0.2); border-radius:12px; }
    .btn-action-refined { background: #F0F9FF; border: 1px solid #BAE6FD; border-radius: 10px; padding: 0.45rem 0.85rem; color: #0284C7; transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1); display: inline-flex; align-items: center; justify-content: center; box-shadow: 0 2px 4px rgba(14, 165, 233, 0.05); }
    .btn-action-refined:hover, .btn-action-refined[aria-expanded="true"] { background: var(--primary); border-color: var(--primary); color: #FFFFFF; box-shadow: 0 8px 15px rgba(14, 165, 233, 0.2); transform: translateY(-2px); }
    .icon-spin-hover { transition: transform 0.5s ease; font-size: 0.9rem; }
    .btn-action-refined:hover .icon-spin-hover { transform: rotate(180deg); }
    .btn-action-refined:hover .fa-chevron-down { color: #FFFFFF; opacity: 1 !important; }
    .uppercase { text-transform:uppercase; letter-spacing:0.5px; }
    .letter-spacing-1 { letter-spacing: 1px; }
    .shadow-2xl { box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15); }
    .custom-input { border-radius: 12px; padding: 0.65rem 1rem; border: 1px solid #E2E8F0; font-size: 0.85rem; transition: all 0.2s; }
    .custom-input:focus { border-color: var(--primary); box-shadow: 0 0 0 4px rgba(14, 165, 233, 0.15); background: #fff; }
    .rounded-4 { border-radius: 1rem !important; }
    .extra-small { font-size:0.72rem; }
    .fw-800 { font-weight:800 !important; }
    .dropdown-menu { z-index: 1100 !important; border-radius: 16px; border: none; box-shadow: 0 10px 40px rgba(0,0,0,0.12); padding: 0.5rem; border: 1px solid rgba(0,0,0,0.03); }
    .table-responsive { overflow: visible !important; }
    
    /* Enhanced Action Button */
    .action-btn-pill {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #F8FAFC;
        border: 1px solid #E2E8F0;
        color: #64748B;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
    }
    .action-btn-pill:hover, .action-btn-pill[aria-expanded="true"] {
        background: #F1F5F9;
        border-color: var(--primary);
        color: var(--primary);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(14, 165, 233, 0.15);
    }
    
    .dropdown-item {
        border-radius: 10px;
        padding: 0.6rem 0.75rem;
        font-size: 0.82rem;
        font-weight: 700;
        color: #475569;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .dropdown-item i {
        width: 20px;
        text-align: center;
        font-size: 0.9rem;
    }
    .dropdown-item:hover {
        background: #F1F5F9;
        color: var(--primary);
        transform: translateX(4px);
    }
    .dropdown-item.text-danger:hover {
        background: #FEF2F2;
        color: #DC2626 !important;
    }
    
    .animate-small-fade-in {
        animation: smallFadeIn 0.2s cubic-bezier(0, 0, 0.2, 1) forwards;
        transform-origin: top right;
    }
    @keyframes smallFadeIn {
        from { opacity: 0; transform: scale(0.95) translateY(-10px); }
        to { opacity: 1; transform: scale(1) translateY(0); }
    }

    /* Online/Offline Status Styling */
    .status-dot-indicator {
        position: absolute;
        bottom: 2px;
        right: 2px;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        border: 2.5px solid #fff;
    }
    .status-online { background-color: #10B981; box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.2); }
    .status-offline { background-color: #94A3B8; }
    .status-badge-mini { padding: 0.25rem 0.6rem; font-size: 0.65rem; border-radius: 8px; font-weight: 800; letter-spacing: 0.5px; }
    .bg-online { background: #ECFDF5; color: #059669; }
    .bg-offline { background: #F8FAFC; color: #64748B; }

</style>

<script>
$(document).ready(function() {
    const URLROOT = '<?php echo URLROOT; ?>';
    let statsData = <?php echo json_encode($stats); ?>;
    let rolesList = <?php echo json_encode($roles); ?>;
    const canEdit = <?php echo hasPermission('users.edit') ? 'true' : 'false'; ?>;
    const canDelete = <?php echo hasPermission('users.delete') ? 'true' : 'false'; ?>;

    // Initialize DataTable
    const usersTable = $('#usersTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: `${URLROOT}/users/dataTable`,
            type: 'POST',
            data: function(d) {
                // You can add extra filters here if needed
            }
        },
        columns: [
            { 
                data: 'name',
                render: function(data, type, row) {
                    const initials = data.charAt(0).toUpperCase();
                    const colorList = ['#0EA5E9', '#6366F1', '#10B981', '#F59E0B', '#F43F5E', '#8B5CF6'];
                    const color = colorList[row.id % colorList.length];
                    const avatarContent = row.image 
                        ? `<img src="${URLROOT}/${row.image}" style="width:100%; height:100%; object-fit:cover; border-radius:12px;">` 
                        : initials;
                    
                    const statusClass = row.is_active == 1 ? 'status-online' : 'status-offline';

                    return `
                        <div class="d-flex align-items-center gap-3 py-1">
                            <div class="position-relative">
                                <div class="user-avatar-circle shadow-sm" style="background:${color};">${avatarContent}</div>
                                <span class="status-dot-indicator ${statusClass}"></span>
                            </div>
                            <div>
                                <div class="fw-800 text-dark lh-1 mb-1 d-flex align-items-center gap-2">
                                    ${data}
                                    ${row.is_active == 1 
                                        ? '<span class="badge bg-success bg-opacity-10 text-success fw-800 extra-small" style="font-size:0.55rem; padding: 0.15rem 0.4rem;">ONLINE</span>' 
                                        : '<span class="badge bg-secondary bg-opacity-10 text-muted fw-800 extra-small" style="font-size:0.55rem; padding: 0.15rem 0.4rem;">OFFLINE</span>'}
                                </div>
                                <div class="extra-small text-muted fw-600">${row.phone || '—'}</div>
                            </div>
                        </div>
                    `;
                }
            },
            { data: 'email', render: data => `<div class="text-muted small fw-600">${data}</div>` },
            { 
                data: 'role_name', 
                className: 'd-none d-md-table-cell',
                render: data => data ? `<span class="badge role-badge fw-700">${data}</span>` : '<span class="text-muted small fw-600">No Role</span>'
            },
            { 
                data: 'status',
                render: function(data) {
                    const config = {
                        active: { dot: 'pulse-green', bg: '#ECFDF5', color: '#059669' },
                        suspended: { dot: 'pulse-red', bg: '#FEF2F2', color: '#DC2626' },
                        inactive: { dot: 'pulse-yellow', bg: '#FFFBEB', color: '#D97706' }
                    }[data] || { dot: 'pulse-gray', bg: '#F1F5F9', color: '#64748B' };
                    
                    return `
                        <div class="d-flex align-items-center gap-2">
                            <span class="pulse-dot ${config.dot}"></span>
                            <span class="badge status-pill fw-800 uppercase" style="background:${config.bg};color:${config.color};font-size:0.65rem;">${data}</span>
                        </div>
                    `;
                }
            },
            { 
                data: 'updated_at',
                className: 'd-none d-lg-table-cell',
                render: data => data ? `<div class="text-muted small fw-600">${new Date(data).toLocaleDateString()}</div>` : '—'
            },
            {
                data: null,
                orderable: false,
                className: 'text-end pe-4',
                render: function(data, type, row) {
                    let actions = `
                        <div class="dropdown">
                            <button class="btn p-0 border-0 bg-transparent action-btn-pill ms-auto" data-bs-toggle="dropdown">
                                <i class="fas fa-ellipsis-v"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg animate-small-fade-in" style="min-width:190px;">
                                <div class="px-3 py-2 extra-small text-muted fw-800 uppercase" style="letter-spacing:1px;">Account Actions</div>
                                <li><a class="dropdown-item view-btn" href="javascript:void(0)" data-id="${row.id}"><i class="fas fa-id-card text-primary opacity-75"></i> View Profile</a></li>`;
                    
                    if (canEdit) {
                        actions += `<li><a class="dropdown-item edit-user-btn" href="javascript:void(0)" data-id="${row.id}"><i class="fas fa-user-edit text-info opacity-75"></i> Edit Details</a></li>`;
                    }

                    if (canDelete) {
                        actions += `<li><hr class="dropdown-divider mx-2 opacity-50"></li>
                                    <div class="px-3 py-1 extra-small text-danger fw-800 uppercase" style="letter-spacing:1px; opacity:0.7;">Security</div>
                                    <li><a class="dropdown-item text-danger delete-user-btn" href="javascript:void(0)" data-id="${row.id}" data-name="${row.name}"><i class="fas fa-user-shield"></i> Delete Account</a></li>`;
                    }

                    actions += `</ul></div>`;
                    return actions;
                }
            }
        ],
        dom: '<"d-flex justify-content-between align-items-center p-4"lf>rt<"d-flex justify-content-between align-items-center p-3 border-top"ip>',
        language: {
            paginate: {
                previous: '<i class="fas fa-chevron-left small"></i>',
                next: '<i class="fas fa-chevron-right small"></i>'
            },
            processing: '<div class="spinner-border text-primary" role="status"></div>',
            zeroRecords: `
                <div class="text-center py-5 animate-fade-in">
                    <div class="mb-3">
                        <i class="fas fa-search fa-4x" style="color: #E2E8F0;"></i>
                    </div>
                    <h5 class="fw-800 text-dark opacity-50">No matching users found</h5>
                    <p class="text-muted small fw-600 mb-0">Try adjusting your search or filters to find what you're looking for.</p>
                </div>
            `,
            emptyTable: `
                <div class="text-center py-5 animate-fade-in">
                    <div class="mb-3">
                        <i class="fas fa-users fa-4x" style="color: #E2E8F0;"></i>
                    </div>
                    <h5 class="fw-800 text-dark opacity-50">No users available</h5>
                    <p class="text-muted small fw-600 mb-0">There are currently no user accounts in the system.</p>
                </div>
            `
        },
        pageLength: 10,
        order: [[4, 'desc']], // Sorted by last updated
        drawCallback: function() {
            $('#tableLoader').addClass('d-none');
            $('.user-row').addClass('row-animate');
        }
    });

    // Custom Filters
    $('.filter-btn').on('click', function() {
        $('.filter-btn').removeClass('active');
        $(this).addClass('active');
        const filter = $(this).data('filter');
        usersTable.search(filter === 'all' ? '' : filter).draw();
    });

    function init() {
        renderStats(statsData);
        renderRoles(rolesList);
    }

    function renderStats(stats) {
        const html = `
            <div class="col-6 col-md-3 animate-slide-up" style="animation-delay:0.1s;">
                <div class="card-p h-100 border-0 status-card shadow-sm position-relative overflow-hidden">
                    <i class="fas fa-users card-accent-icon"></i>
                    <div class="position-relative z-index-1">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="icon-box-sm bg-primary bg-opacity-10 text-primary"><i class="fas fa-users"></i></div>
                            <span class="badge bg-primary bg-opacity-10 text-primary fw-700">Total</span>
                        </div>
                        <div class="text-muted extra-small fw-800 uppercase mb-1">All Users</div>
                        <h2 class="fw-800 m-0 text-dark">${stats.total}</h2>
                        <div class="progress mt-3" style="height:4px;border-radius:10px;background:rgba(0,0,0,0.05);">
                            <div class="progress-bar bg-primary" style="width:100%;border-radius:10px;"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3 animate-slide-up" style="animation-delay:0.2s;">
                <div class="card-p h-100 border-0 status-card shadow-sm position-relative overflow-hidden">
                    <i class="fas fa-user-check card-accent-icon"></i>
                    <div class="position-relative z-index-1">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="icon-box-sm bg-success bg-opacity-10 text-success"><i class="fas fa-user-check"></i></div>
                            <span class="badge bg-success bg-opacity-10 text-success fw-700">Online</span>
                        </div>
                        <div class="text-muted extra-small fw-800 uppercase mb-1">Active Now</div>
                        <h2 class="fw-800 m-0 text-dark">${stats.online}</h2>
                        <div class="progress mt-3" style="height:4px;border-radius:10px;background:rgba(0,0,0,0.05);">
                            <div class="progress-bar bg-success" style="width:${stats.total > 0 ? (stats.online/stats.total*100) : 0}%;border-radius:10px;"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3 animate-slide-up d-none d-md-block" style="animation-delay:0.3s;">
                <div class="card-p h-100 border-0 status-card shadow-sm position-relative overflow-hidden">
                    <i class="fas fa-user-tag card-accent-icon"></i>
                    <div class="position-relative z-index-1">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="icon-box-sm bg-info bg-opacity-10 text-info"><i class="fas fa-user-check"></i></div>
                            <span class="badge bg-info bg-opacity-10 text-info fw-700">Accounts</span>
                        </div>
                        <div class="text-muted extra-small fw-800 uppercase mb-1">Active Status</div>
                        <h2 class="fw-800 m-0 text-dark">${stats.active}</h2>
                        <div class="progress mt-3" style="height:4px;border-radius:10px;background:rgba(0,0,0,0.05);">
                            <div class="progress-bar bg-info" style="width:${stats.total > 0 ? (stats.active/stats.total*100) : 0}%;border-radius:10px;"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3 animate-slide-up d-none d-md-block" style="animation-delay:0.4s;">
                <div class="card-p h-100 border-0 status-card shadow-sm position-relative overflow-hidden">
                    <i class="fas fa-user-slash card-accent-icon"></i>
                    <div class="position-relative z-index-1">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="icon-box-sm bg-danger bg-opacity-10 text-danger"><i class="fas fa-ban"></i></div>
                            <span class="badge bg-danger bg-opacity-10 text-danger fw-700">Restricted</span>
                        </div>
                        <div class="text-muted extra-small fw-800 uppercase mb-1">Suspended</div>
                        <h2 class="fw-800 m-0 text-dark">${stats.suspended}</h2>
                        <div class="progress mt-3" style="height:4px;border-radius:10px;background:rgba(0,0,0,0.05);">
                            <div class="progress-bar bg-danger" style="width:${stats.total > 0 ? (stats.suspended/stats.total*100) : 0}%;border-radius:10px;"></div>
                        </div>
                    </div>
                </div>
            </div>
        `;
        $('#statsContainer').html(html);
    }

    function renderRoles(roles) {
        let html = '<option value="">— No Role —</option>';
        roles.forEach(role => {
            html += `<option value="${role.id}">${role.name}</option>`;
        });
        $('#userRole').html(html);
    }

    /* ---- Modals etc ---- */
    function resetForm() {
        $('#userForm')[0].reset();
        $('#userId').val('');
        $('#userModalLabel').text('Add New User');
        $('#userModalSubtitle').text('Set up a new system account');
        $('#pwRequired').show();
        $('#pwHint').hide();
        $('#pwAddNote').show();
        $('#userFormError').addClass('d-none');
        $('#userSubmitBtn').prop('disabled', false).html('<i class="fas fa-save me-1"></i> Save User');
        $('#modalHeaderIcon').attr('class', 'fas fa-user-plus');
        $('#modalAvatar').text('?').css('background', 'var(--primary)');
        $('#modalStatusBadge').html('<span class="badge status-pill fw-800 uppercase bg-success bg-opacity-10 text-success" style="font-size:0.65rem;">New Member</span>');
    }

    $('#addUserBtn').on('click', function() {
        resetForm();
        $('#userSubmitBtn').html('<i class="fas fa-save me-1"></i> Save User');
        bootstrap.Modal.getOrCreateInstance($('#userModal')[0]).show();
    });

    $(document).on('click', '.edit-user-btn', function(e) {
        e.preventDefault();
        const id = $(this).data('id');
        resetForm();
        
        $('#userModalLabel').text('Edit User Profile');
        $('#userModalSubtitle').text('Update account and personal information');
        $('#modalHeaderIcon').attr('class', 'fas fa-user-edit');
        $('#pwRequired').hide();
        $('#pwHint').show();
        $('#pwAddNote').hide();
        $('#userSubmitBtn').html('<i class="fas fa-save me-1"></i> Update User');
        
        const $btn = $(this);

        $.getJSON(`${URLROOT}/users/show/${id}`, function(res) {
            if (!res.success) { 
                showAlert(res.message, 'error'); 
                return; 
            }
            const u = res.user;
            $('#userId').val(u.id);
            $('#userUniqueId').val(u.unique_id);
            $('#userUsername').val(u.username);
            $('#userFirstName').val(u.first_name);
            $('#userMiddleName').val(u.middle_name);
            $('#userLastName').val(u.last_name);
            $('#userExtName').val(u.ext_name);
            $('#userEmail').val(u.email);
            $('#userPhone').val(u.phone);
            $('#userRole').val(u.role_id);
            $('#userStatus').val(u.status);
            
            // Update Modal Preview
            const initials = u.name ? u.name.charAt(0).toUpperCase() : '?';
            const avatarColors = ['#0EA5E9', '#6366F1', '#10B981', '#F59E0B', '#F43F5E', '#8B5CF6'];
            const color = avatarColors[u.id % avatarColors.length];
            
            if (u.image) {
                $('#modalAvatar').html(`<img src="${URLROOT}/${u.image}" style="width:100%; height:100%; object-fit:cover;">`);
            } else {
                $('#modalAvatar').text(initials).css('background', color);
            }
            
            const statusConfig = {
                active: { bg: 'bg-success', text: 'text-success', label: 'Active Member' },
                suspended: { bg: 'bg-danger', text: 'text-danger', label: 'Suspended' },
                inactive: { bg: 'bg-warning', text: 'text-warning', label: 'Inactive' }
            }[u.status];
            $('#modalStatusBadge').html(`<span class="badge status-pill fw-800 uppercase ${statusConfig.bg} bg-opacity-10 ${statusConfig.text}" style="font-size:0.65rem;">${statusConfig.label}</span>`);
            bootstrap.Modal.getOrCreateInstance($('#userModal')[0]).show();
        });
    });

    // View User Handler
    $(document).on('click', '.view-btn', function() {
        const id = $(this).data('id');
        $.getJSON(`${URLROOT}/users/show/${id}`, function(res) {
            if (res.success) {
                const user = res.user;
                const initials = user.name ? user.name.charAt(0).toUpperCase() : '?';
                const avatarColors = ['#0EA5E9', '#6366F1', '#10B981', '#F59E0B', '#F43F5E', '#8B5CF6'];
                const color = avatarColors[user.id % avatarColors.length];
                
                if (user.image) {
                    $('#viewUserAvatar').html(`<img src="${URLROOT}/${user.image}" style="width:100%; height:100%; object-fit:cover;">`);
                } else {
                    $('#viewUserAvatar').html(initials).css('background', color);
                }

                const activeStatus = user.is_active == 1 
                    ? '<span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2 status-badge-mini ms-1 align-middle"><i class="fas fa-circle me-1 small"></i>ONLINE</span>'
                    : '<span class="badge bg-secondary bg-opacity-10 text-muted rounded-pill px-2 status-badge-mini ms-1 align-middle"><i class="fas fa-moon me-1 small"></i>OFFLINE</span>';

                $('#viewUserName').html(user.name + activeStatus);
                $('#viewUserUsername').text('@' + user.username);
                $('#viewUserEmail').text(user.email);
                $('#viewUserPhone').text(user.phone || 'Not provided');
                $('#viewUserRole').text(user.role_name);
                
                const formatDate = (dateStr) => {
                    if (!dateStr) return 'N/A';
                    return new Date(dateStr).toLocaleString('en-US', { 
                        month: 'long', day: 'numeric', year: 'numeric',
                        hour: 'numeric', minute: '2-digit', hour12: true 
                    });
                };
                
                $('#viewUserCreated').text(formatDate(user.created_at));
                $('#viewUserUpdated').text(formatDate(user.updated_at));

                const statusConfig = {
                    active: { bg: 'bg-success', text: 'text-success', label: 'Active Member' },
                    suspended: { bg: 'bg-danger', text: 'text-danger', label: 'Suspended' },
                    inactive: { bg: 'bg-warning', text: 'text-warning', label: 'Inactive' }
                }[user.status];
                
                $('#viewUserBadge').html(`<span class="badge rounded-pill fw-800 uppercase ${statusConfig.bg} bg-opacity-10 ${statusConfig.text}" style="font-size:0.7rem; letter-spacing:0.5px;">${statusConfig.label}</span>`);
                bootstrap.Modal.getOrCreateInstance($('#viewUserModal')[0]).show();
            }
        });
    });

    // Image Upload Handlers
    $('#triggerImageUpload').on('click', function() {
        $('#userImageInput').click();
    });

    $('#userImageInput').on('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                $('#modalAvatar').html(`<img src="${e.target.result}" style="width:100%; height:100%; object-fit:cover;">`);
            }
            reader.readAsDataURL(file);
        }
    });

    $('#userForm').on('submit', function(e) {
        e.preventDefault();
        const id = $('#userId').val();
        const $btn = $('#userSubmitBtn');
        
        $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-1"></i> Processing...');
        
        const url = id ? `${URLROOT}/users/update/${id}` : `${URLROOT}/users/store`;
        const formData = new FormData(this);

        console.log('Sending update/store request to:', url);
        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            dataType: 'json',
            success: function(res) {
                console.log('Response received:', res);
                if (res.success) {
                    bootstrap.Modal.getInstance($('#userModal')[0]).hide();
                    usersTable.ajax.reload(null, false);
                    
                    if (!id) {
                        // If it was a new user, show the credentials modal
                        const username = res.user.username;
                        const year = new Date().getFullYear();
                        $('#successUsername').text(username);
                        $('#successPassword').text(username + year);
                        bootstrap.Modal.getOrCreateInstance($('#successAddModal')[0]).show();
                    } else {
                        showAlert(res.message, 'success');
                        
                        // MAGIC: Update global header if you edited yourself
                        if (res.user && res.user.id == <?php echo $_SESSION['user_id']; ?>) {
                           if (res.user.name) $('.user-name').text(res.user.name);
                           if (res.user.email) $('.user-email').text(res.user.email);
                           if (res.image_url) {
                               const cacheBuster = '?t=' + new Date().getTime();
                               $('.user-avatar, .rounded-pill').attr('src', res.image_url + cacheBuster);
                           }
                        }
                    }

                    // Update stats cards
                    if (res.stats) {
                        renderStats(res.stats);
                    }
                } else {
                    console.error('Server returned success:false:', res.message);
                    $('#userFormError').text(res.message).removeClass('d-none');
                    $btn.prop('disabled', false).html('<i class="fas fa-save me-1"></i> Save');
                }
            },
            error: function(xhr, status, error) {
                console.group('AJAX Error Debugging');
                console.error('Status:', status);
                console.error('Error:', error);
                console.error('Response Text:', xhr.responseText);
                console.groupEnd();
                
                $('#userFormError').text('An unexpected error occurred. Check browser console for details.').removeClass('d-none');
                $btn.prop('disabled', false).html('<i class="fas fa-save me-1"></i> Save');
                showAlert('Server Error: See console for details', 'error');
            },
            complete: function() {
                console.log('Request completed.');
                $btn.prop('disabled', false); // Always ensure button is re-enabled
            }
        });
    });

    $(document).on('click', '.delete-user-btn', function(e) {
        e.preventDefault();
        const id = $(this).data('id');
        const name = $(this).data('name');
        $('#deleteConfirmText').text(`Delete "${name}"?`);
        $('#confirmDeleteBtn').off('click').on('click', function() {
            console.log('Sending delete request for user ID:', id);
            $.post(`${URLROOT}/users/destroy/${id}`, function(res) {
                console.log('Delete response:', res);
                bootstrap.Modal.getInstance($('#deleteModal')[0]).hide();
                if (res.success) {
                    showAlert(res.message, 'success');
                    usersTable.ajax.reload(null, false);
                    if (res.stats) {
                        renderStats(res.stats);
                    }
                }
            }, 'json').fail(function(xhr) {
                console.error('Delete failed:', xhr.responseText);
                showAlert('Failed to delete user. See console.', 'error');
            });
        });
        bootstrap.Modal.getOrCreateInstance($('#deleteModal')[0]).show();
    });

    $('#togglePassword').on('click', function() {
        const input = $('#userPassword');
        input.attr('type', input.attr('type') === 'password' ? 'text' : 'password');
        $(this).find('i').toggleClass('fa-eye fa-eye-slash');
    });

    $('#exportUsersBtn').on('click', function() {
        window.location.href = `${URLROOT}/users/export`; // If implemented
    });

    init();
});
</script>

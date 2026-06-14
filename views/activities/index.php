<!-- Stats Section -->
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card-p border-0 shadow-sm stats-card" style="background: linear-gradient(135deg, #6366F1, #4F46E5); color: white;">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="extra-small fw-800 uppercase opacity-75 mb-1">Total Logs</div>
                    <h2 class="fw-800 m-0" id="statTotal">--</h2>
                </div>
                <div class="stats-icon-box text-white">
                    <i class="fas fa-history"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-p border-0 shadow-sm stats-card" style="background: linear-gradient(135deg, #10B981, #059669); color: white;">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="extra-small fw-800 uppercase opacity-75 mb-1">Actions Today</div>
                    <h2 class="fw-800 m-0" id="statToday">--</h2>
                </div>
                <div class="stats-icon-box text-white">
                    <i class="fas fa-calendar-check"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-p border-0 shadow-sm stats-card" style="background: linear-gradient(135deg, #F59E0B, #D97706); color: white;">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="extra-small fw-800 uppercase opacity-75 mb-1">Active Staff Today</div>
                    <h2 class="fw-800 m-0" id="statActiveUsers">--</h2>
                </div>
                <div class="stats-icon-box text-white">
                    <i class="fas fa-user-clock"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filters Section -->
<div class="card-p border-0 shadow-sm mb-4 animate-fade-in">
    <div class="row g-3 align-items-end">
        <div class="col-md-3">
            <label class="form-label extra-small fw-800 text-muted uppercase">Filter by User</label>
            <select class="form-select border-0 bg-light fw-700" id="filterUser" style="border-radius:12px; height:45px;">
                <option value="">All Users</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label extra-small fw-800 text-muted uppercase">Filter by Module</label>
            <select class="form-select border-0 bg-light fw-700" id="filterModule" style="border-radius:12px; height:45px;">
                <option value="">All Modules</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label extra-small fw-800 text-muted uppercase">Action Type</label>
            <input type="text" class="form-control border-0 bg-light fw-700" id="filterAction" placeholder="e.g. Login, Create..." style="border-radius:12px; height:45px;">
        </div>
        <div class="col-md-3">
            <div class="d-flex gap-2">
                <button class="btn btn-primary w-100 fw-800 uppercase py-2" id="applyFilters" style="border-radius:12px; height:45px;">Apply</button>
                <button class="btn btn-light w-100 fw-800 uppercase py-2" id="resetFilters" style="border-radius:12px; height:45px;">Reset</button>
            </div>
        </div>
    </div>
</div>

<!-- Activity Logs Header -->
<div class="row align-items-center mb-4 g-3">
    <div class="col-sm-6">
        <h3 class="fw-800 text-dark m-0">Activity History</h3>
        <p class="text-muted small fw-600 mb-0">Detailed system-wide action history</p>
    </div>
    <div class="col-sm-6 text-sm-end">
        <div class="d-flex justify-content-sm-end gap-2">
            <button class="btn btn-danger border-0 shadow-sm rounded-4 px-3 fw-800 uppercase extra-small d-none" id="deleteSelected">
                <i class="fas fa-trash-alt me-2"></i> Delete Selected (<span id="selectedCount">0</span>)
            </button>
            <button class="btn-premium-refresh shadow-sm" id="refreshLogs">
                <i class="fas fa-sync-alt text-primary"></i> 
                <span>Sync Data</span>
            </button>
        </div>
    </div>
</div>

<!-- Logs Table -->
<div class="card-p border-0 shadow-sm animate-fade-in">
    <div class="table-responsive">
        <table id="activitiesTable" class="table table-hover align-middle w-100" style="border-collapse: separate; border-spacing: 0 10px;">
            <thead>
                <tr class="text-muted extra-small fw-800 uppercase letter-spacing-1">
                    <th style="width: 40px;"><input type="checkbox" class="form-check-input" id="checkAll"></th>
                    <th>Timestamp</th>
                    <th>User</th>
                    <th>Action</th>
                    <th>Module</th>
                    <th>Description</th>
                    <th>IP Address</th>
                </tr>
            </thead>
            <tbody>
                <!-- DataTables will populate this -->
            </tbody>
        </table>
    </div>
</div>

<style>
/* Custom DataTables styling for Activities */
#activitiesTable_wrapper .dataTables_length select {
    border-radius: 10px;
    padding: 0.4rem 0.8rem;
    border: 1px solid var(--border);
    font-weight: 700;
    font-size: 0.8rem;
}
#activitiesTable_wrapper .dataTables_filter input {
    border-radius: 12px;
    padding: 0.6rem 1rem 0.6rem 2.5rem;
    border: 1px solid var(--border);
    font-weight: 600;
    font-size: 0.9rem;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%2364748B' class='bi bi-search' viewBox='0 0 16 16'%3E%3Cpath d='M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: 1rem center;
    background-size: 1rem;
}

.stats-card {
    transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
    cursor: default;
}

.stats-card:hover {
    transform: translateY(-8px) scale(1.02);
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04) !important;
}

.stats-icon-box {
    width: 56px; height: 56px;
    border-radius: 18px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.8rem;
    background: rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(4px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    transition: all 0.3s ease;
}

.stats-card:hover .stats-icon-box {
    transform: rotate(12deg) scale(1.1);
    background: rgba(255, 255, 255, 0.3);
}

.btn-premium-refresh {
    background: #fff;
    border: 1px solid rgba(0,0,0,0.05);
    border-radius: 12px;
    padding: 10px 20px;
    font-weight: 800;
    text-transform: uppercase;
    font-size: 0.7rem;
    letter-spacing: 0.5px;
    color: var(--dark);
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.btn-premium-refresh:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    background: #f8fafc;
    border-color: var(--primary-soft);
}

.btn-premium-refresh:active {
    transform: translateY(0);
}

.btn-premium-refresh i {
    transition: transform 0.6s ease;
}

.btn-premium-refresh.spinning i {
    animation: spin 0.6s linear infinite;
}

@keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}
</style>

<script>
$(document).ready(function() {
    // Initial data load
    loadMetadata();

    const activitiesTable = $('#activitiesTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '<?php echo URLROOT; ?>/activities/dataTable',
            type: 'POST',
            data: function(d) {
                d.user_id = $('#filterUser').val();
                d.module = $('#filterModule').val();
                d.action = $('#filterAction').val();
            }
        },
        columns: [
            {
                data: 'id',
                orderable: false,
                render: function(data) {
                    return `<input type="checkbox" class="form-check-input row-checkbox" value="${data}">`;
                }
            },
            { 
                data: 'created_at',
                render: function(data) {
                    const date = new Date(data);
                    return `
                        <div>
                            <div class="fw-800 text-dark small">${date.toLocaleDateString()}</div>
                            <div class="extra-small text-muted fw-600">${date.toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})}</div>
                        </div>
                    `;
                }
            },
            { 
                data: 'user_name',
                render: function(data, type, row) {
                    const avatar = row.user_image 
                        ? `<img src="<?php echo URLROOT; ?>/${row.user_image}" class="rounded-pill me-2" style="width:28px; height:28px; object-fit:cover;">`
                        : `<div class="rounded-pill me-2 d-inline-flex align-items-center justify-content-center bg-primary bg-opacity-10 text-primary fw-800 extra-small" style="width:28px; height:28px;">${data ? data.charAt(0) : '?'}</div>`;
                    return `
                        <div class="d-flex align-items-center">
                            ${avatar}
                            <span class="fw-700 small">${data || 'System'}</span>
                        </div>
                    `;
                }
            },
            { 
                data: 'action',
                render: function(data) {
                    let badgeClass = 'bg-secondary';
                    if (data.includes('Create')) badgeClass = 'bg-success';
                    if (data.includes('Update')) badgeClass = 'bg-info';
                    if (data.includes('Delete')) badgeClass = 'bg-danger';
                    if (data.includes('Login')) badgeClass = 'bg-primary';
                    
                    return `<span class="badge ${badgeClass} bg-opacity-10 text-${badgeClass.replace('bg-', '')} rounded-pill px-2 extra-small fw-800 uppercase">${data}</span>`;
                }
            },
            { data: 'module', className: 'fw-700 text-muted extra-small uppercase' },
            { 
                data: 'description',
                className: 'small fw-600 text-dark',
                render: function(data) {
                    return `<div style="max-width: 300px; white-space: normal;">${data}</div>`;
                }
            },
            { data: 'ip_address', className: 'font-monospace extra-small text-muted fw-800' }
        ],
        order: [[1, 'desc']],
        pageLength: 25,
        language: {
            processing: '<div class="spinner-border text-primary" role="status"></div>',
            search: '',
            searchPlaceholder: 'Filter logs...'
        },
        drawCallback: function() {
            $('.dataTables_paginate .paginate_button').addClass('btn btn-sm btn-light mx-1 border-0 rounded-3 fw-800');
        }
    });

    $('#refreshLogs, #applyFilters').on('click', function() {
        const btn = $('#refreshLogs');
        btn.addClass('spinning');
        
        activitiesTable.ajax.reload(function() {
            setTimeout(() => btn.removeClass('spinning'), 600);
        });
        
        // Also refresh stats
        loadMetadata();
    });

    $('#resetFilters').on('click', function() {
        $('#filterUser').val('');
        $('#filterModule').val('');
        $('#filterAction').val('');
        activitiesTable.ajax.reload();
    });

    // Check All functionality
    $('#checkAll').on('change', function() {
        $('.row-checkbox').prop('checked', $(this).is(':checked'));
        updateDeleteButton();
    });

    $(document).on('change', '.row-checkbox', function() {
        updateDeleteButton();
    });

    function updateDeleteButton() {
        const selected = $('.row-checkbox:checked').length;
        $('#selectedCount').text(selected);
        if (selected > 0) {
            $('#deleteSelected').removeClass('d-none').addClass('animate-fade-in');
        } else {
            $('#deleteSelected').addClass('d-none');
            $('#checkAll').prop('checked', false);
        }
    }

    // Delete Selected functionality
    $('#deleteSelected').on('click', function() {
        console.log("Delete Selected clicked");
        const ids = $('.row-checkbox:checked').map(function() {
            return $(this).val();
        }).get();

        console.log("Selected IDs:", ids);
        if (ids.length === 0) {
            console.warn("No IDs selected");
            return;
        }

        Swal.fire({
            title: 'Are you sure?',
            text: `You are about to delete ${ids.length} selected logs. This cannot be undone!`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#EF4444',
            cancelButtonColor: '#64748B',
            confirmButtonText: 'Yes, delete them!',
            cancelButtonText: 'Cancel',
            background: '#fff',
            borderRadius: '20px'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '<?php echo URLROOT; ?>/activities/deleteSelected',
                    type: 'POST',
                    data: { ids: ids },
                    success: function(res) {
                        if (res.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: res.message,
                                timer: 2000,
                                showConfirmButton: false,
                                borderRadius: '20px'
                            });
                            activitiesTable.ajax.reload();
                            loadMetadata();
                            $('#checkAll').prop('checked', false);
                            updateDeleteButton();
                        } else {
                            Swal.fire('Error', res.message, 'error');
                        }
                    }
                });
            }
        });
    });

    function loadMetadata() {
        $.getJSON('<?php echo URLROOT; ?>/activities/getMetadata', function(res) {
            // Populate Stats with counter animation
            animateCounter('#statTotal', res.stats.total);
            animateCounter('#statToday', res.stats.today);
            animateCounter('#statActiveUsers', res.stats.active_users);

            // Populate User Filter
            const userSelect = $('#filterUser');
            res.users.forEach(u => {
                userSelect.append(`<option value="${u.id}">${u.name}</option>`);
            });

            // Populate Module Filter
            const moduleSelect = $('#filterModule');
            res.modules.forEach(m => {
                moduleSelect.append(`<option value="${m.module}">${m.module}</option>`);
            });
        });
    }

    function animateCounter(selector, value) {
        $({ countNum: 0 }).animate({ countNum: value }, {
            duration: 1200,
            easing: 'swing',
            step: function() {
                $(selector).text(Math.floor(this.countNum).toLocaleString());
            },
            complete: function() {
                $(selector).text(this.countNum.toLocaleString());
            }
        });
    }
});
</script>

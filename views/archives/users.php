<div class="container-fluid p-0">
    <!-- Header Section -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-800 mb-1">Archived Users</h4>
            <p class="text-muted small mb-0">Manage and restore deleted user accounts</p>
        </div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="<?php echo URLROOT; ?>/dashboard" class="text-decoration-none">Home</a></li>
                <li class="breadcrumb-item active">Archives</li>
                <li class="breadcrumb-item active" aria-current="page">Users</li>
            </ol>
        </nav>
    </div>

    <!-- Stats Row -->
    <div class="row g-4 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card-p">
                <div class="d-flex align-items-center gap-3">
                    <div class="icon-box bg-danger bg-opacity-10 text-danger rounded-4" style="width: 48px; height: 48px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-user-slash"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-600">Total Archived</div>
                        <div class="fs-4 fw-800"><?php echo $stats['total'] ?? 0; ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Card -->
    <div class="card-p border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="archivedUsersTable">
                <thead>
                    <tr>
                        <th class="border-0 text-muted small fw-700 text-uppercase">User</th>
                        <th class="border-0 text-muted small fw-700 text-uppercase">Role</th>
                        <th class="border-0 text-muted small fw-700 text-uppercase">Deleted At</th>
                        <th class="border-0 text-muted small fw-700 text-uppercase text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($users)): ?>
                    <tr>
                        <td colspan="4" class="text-center py-5">
                            <div class="py-4">
                                <i class="fas fa-folder-open fs-1 text-muted opacity-25 mb-3"></i>
                                <p class="text-muted fw-600">No archived users found</p>
                            </div>
                        </td>
                    </tr>
                    <?php else: ?>
                        <?php foreach($users as $user): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($user['name']); ?>&background=F1F5F9&color=64748B" class="rounded-pill" width="38" height="38">
                                        <div>
                                            <div class="fw-700 text-dark"><?php echo $user['name']; ?></div>
                                            <div class="extra-small text-muted"><?php echo $user['email']; ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-muted fw-700 rounded-pill px-3"><?php echo $user['role_name']; ?></span>
                                </td>
                                <td>
                                    <div class="small fw-600 text-muted"><?php echo date('M d, Y', strtotime($user['updated_at'])); ?></div>
                                    <div class="extra-small opacity-75"><?php echo date('h:i A', strtotime($user['updated_at'])); ?></div>
                                </td>
                                <td class="text-end">
                                    <div class="d-flex justify-content-end gap-2">
                                        <button class="btn btn-sm restore-user action-btn-premium restore" data-id="<?php echo $user['id']; ?>" data-tooltip="Restore User Account">
                                            <i class="fas fa-undo"></i>
                                            <span>Restore</span>
                                        </button>
                                        <button class="btn btn-sm delete-permanent action-btn-premium delete" data-id="<?php echo $user['id']; ?>" data-tooltip="Delete Permanently">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
.action-btn-premium {
    padding: 0.5rem 1rem;
    border-radius: 12px;
    font-weight: 700;
    font-size: 0.8rem;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s cubic-bezier(0.19, 1, 0.22, 1);
    border: 1px solid transparent;
}

.action-btn-premium.restore {
    background: rgba(14, 165, 233, 0.1);
    color: var(--primary);
    border-color: rgba(14, 165, 233, 0.1);
}

.action-btn-premium.restore:hover {
    background: var(--primary);
    color: #fff;
    box-shadow: 0 8px 15px rgba(14, 165, 233, 0.3);
    transform: translateY(-2px);
}

.action-btn-premium.delete {
    background: rgba(239, 68, 68, 0.1);
    color: #EF4444;
    border-color: rgba(239, 68, 68, 0.1);
    padding: 0.5rem 0.75rem;
}

.action-btn-premium.delete:hover {
    background: #EF4444;
    color: #fff;
    box-shadow: 0 8px 15px rgba(239, 68, 68, 0.3);
    transform: translateY(-2px);
}
</style>

<script>
$(document).ready(function() {
    // Restore User
    $('.restore-user').on('click', function() {
        const id = $(this).data('id');
        Swal.fire({
            title: 'Restore User Account?',
            text: "This user will regain access to the system immediately.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#0EA5E9',
            cancelButtonColor: '#64748B',
            confirmButtonText: 'Yes, Restore Access',
            background: '#fff',
            borderRadius: '24px',
            showClass: { popup: 'animate__animated animate__fadeInDown' },
            hideClass: { popup: 'animate__animated animate__fadeOutUp' }
        }).then((result) => {
            if (result.isConfirmed) {
                $.post(URLROOT + '/archives/restore_user/' + id, function(res) {
                    if (res.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Account Restored',
                            text: res.message,
                            timer: 1500,
                            showConfirmButton: false,
                            borderRadius: '24px'
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire('Error', res.message, 'error');
                    }
                });
            }
        });
    });

    // Permanent Delete
    $('.delete-permanent').on('click', function() {
        const id = $(this).data('id');
        Swal.fire({
            title: 'Delete Permanently?',
            text: "Warning: This action is IRREVERSIBLE. All data associated with this user will be purged.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#EF4444',
            cancelButtonColor: '#64748B',
            confirmButtonText: 'Yes, Purge Record',
            background: '#fff',
            borderRadius: '24px',
            showClass: { popup: 'animate__animated animate__shakeX' }
        }).then((result) => {
            if (result.isConfirmed) {
                $.post(URLROOT + '/archives/permanent_delete_user/' + id, function(res) {
                    if (res.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Record Purged',
                            text: res.message,
                            timer: 1500,
                            showConfirmButton: false,
                            borderRadius: '24px'
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire('Error', res.message, 'error');
                    }
                });
            }
        });
    });
});
</script>

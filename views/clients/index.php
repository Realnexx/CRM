<div class="animate-fade-in">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h3 class="fw-800 m-0 text-dark d-flex align-items-center gap-2">
                <i class="fas fa-user-tie text-primary"></i> Client Directory
            </h3>
            <p class="text-muted small fw-600 m-0">Manage your enterprise relationships and contact database.</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-secondary px-3 fw-700 btn-animate" style="border-radius: 12px; border: 1px solid var(--border);">
                <i class="fas fa-cloud-download-alt me-1"></i> Export
            </button>
            <button class="btn btn-primary px-4 fw-700 btn-animate" style="border-radius: 12px; background: var(--primary); border: none; box-shadow: 0 8px 15px rgba(14, 165, 233, 0.2);">
                <i class="fas fa-plus-circle me-1"></i> New Client
            </button>
        </div>
    </div>

    <!-- Client Metrics -->
    <div class="row g-4 mb-5">
        <div class="col-6 col-md-3 animate-slide-up" style="animation-delay: 0.1s;">
            <div class="card-p h-100 border-0 status-card shadow-sm position-relative overflow-hidden">
                <i class="fas fa-users card-accent-icon"></i>
                <div class="position-relative z-index-1">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="icon-box-sm bg-primary bg-opacity-10 text-primary">
                            <i class="fas fa-users-cog"></i>
                        </div>
                        <span class="badge bg-success bg-opacity-10 text-success fw-700">+8.2%</span>
                    </div>
                    <div class="text-muted extra-small fw-800 uppercase mb-1">Total Clients</div>
                    <h2 class="fw-800 m-0 text-dark">1,284</h2>
                    <div class="progress mt-3" style="height: 4px; border-radius: 10px; background: rgba(0,0,0,0.05);">
                        <div class="progress-bar bg-primary" role="progressbar" style="width: 75%; border-radius: 10px;"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3 animate-slide-up" style="animation-delay: 0.2s;">
            <div class="card-p h-100 border-0 status-card shadow-sm position-relative overflow-hidden">
                <i class="fas fa-user-check card-accent-icon"></i>
                <div class="position-relative z-index-1">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="icon-box-sm bg-info bg-opacity-10 text-info">
                            <i class="fas fa-signal"></i>
                        </div>
                        <span class="extra-small text-muted fw-700">Verifying...</span>
                    </div>
                    <div class="text-muted extra-small fw-800 uppercase mb-1">Active Now</div>
                    <h2 class="fw-800 m-0 text-dark">942</h2>
                    <div class="progress mt-3" style="height: 4px; border-radius: 10px; background: rgba(0,0,0,0.05);">
                        <div class="progress-bar bg-info" role="progressbar" style="width: 90%; border-radius: 10px;"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3 d-none d-md-block animate-slide-up" style="animation-delay: 0.3s;">
            <div class="card-p h-100 border-0 status-card shadow-sm position-relative overflow-hidden">
                <i class="fas fa-wallet card-accent-icon"></i>
                <div class="position-relative z-index-1">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="icon-box-sm bg-warning bg-opacity-10 text-warning">
                            <i class="fas fa-file-invoice-dollar"></i>
                        </div>
                        <span class="badge bg-warning bg-opacity-10 text-warning fw-700">Target</span>
                    </div>
                    <div class="text-muted extra-small fw-800 uppercase mb-1">Total Billing</div>
                    <h2 class="fw-800 m-0 text-dark">$42.5k</h2>
                    <div class="progress mt-3" style="height: 4px; border-radius: 10px; background: rgba(0,0,0,0.05);">
                        <div class="progress-bar bg-warning" role="progressbar" style="width: 65%; border-radius: 10px;"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3 d-none d-md-block animate-slide-up" style="animation-delay: 0.4s;">
            <div class="card-p h-100 border-0 status-card shadow-sm position-relative overflow-hidden">
                <i class="fas fa-chart-pie card-accent-icon"></i>
                <div class="position-relative z-index-1">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="icon-box-sm bg-success bg-opacity-10 text-success">
                            <i class="fas fa-heartbeat"></i>
                        </div>
                        <span class="badge bg-primary bg-opacity-10 text-primary fw-700">Health</span>
                    </div>
                    <div class="text-muted extra-small fw-800 uppercase mb-1">Retention</div>
                    <h2 class="fw-800 m-0 text-dark">98.4%</h2>
                    <div class="progress mt-3" style="height: 4px; border-radius: 10px; background: rgba(0,0,0,0.05);">
                        <div class="progress-bar bg-primary-stop" role="progressbar" style="width: 98%; border-radius: 10px; background: var(--primary-stop) !important;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Table -->
    <div class="card-p border-0 shadow-sm overflow-hidden animate-slide-up" style="animation-delay: 0.5s;">
        <div class="table-responsive">
            <table class="table table-hover align-middle custom-table mb-0">
                <thead>
                    <tr>
                        <th class="ps-4"><i class="fas fa-building me-2 text-muted opacity-50"></i>COMPANY & CONTACT</th>
                        <th class="d-none d-lg-table-cell"><i class="fas fa-link me-2 text-muted opacity-50"></i>WEBSITE</th>
                        <th class="d-none d-md-table-cell"><i class="fas fa-envelope me-2 text-muted opacity-50"></i>EMAIL</th>
                        <th><i class="fas fa-shield-alt me-2 text-muted opacity-50"></i>STATUS</th>
                        <th class="text-end pe-4">ACTION</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($clients)): ?>
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <div class="py-4">
                                    <i class="fas fa-user-friends fa-3x text-light mb-3"></i>
                                    <p class="text-muted fw-600">No clients in your database yet.</p>
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach($clients as $index => $client): ?>
                            <tr class="row-animate" style="animation-delay: <?php echo 0.6 + ($index * 0.1); ?>s;">
                                <td class="ps-4 py-3">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="client-avatar-l shadow-sm" style="background: linear-gradient(135deg, var(--primary), var(--primary-stop)); color: white;">
                                            <?php echo strtoupper(substr($client['company_name'], 0, 1)); ?>
                                        </div>
                                        <div>
                                            <div class="fw-800 text-dark lh-1 mb-1"><?php echo e($client['company_name']); ?></div>
                                            <div class="text-muted small fw-600"><i class="far fa-user me-1"></i> <?php echo e($client['contact_person']); ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="d-none d-lg-table-cell">
                                    <a href="#" class="text-primary text-decoration-none small fw-700">
                                        <?php echo e($client['website'] ?: 'N/A'); ?>
                                    </a>
                                </td>
                                <td class="d-none d-md-table-cell">
                                    <div class="text-muted small fw-600"><?php echo e($client['email']); ?></div>
                                </td>
                                <td>
                                    <?php if($client['status'] == 'active'): ?>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="pulse-green"></div>
                                            <span class="badge rounded-pill fw-800 px-3 py-2 uppercase" style="background: #ECFDF5; color: #059669; font-size: 0.65rem;">Active</span>
                                        </div>
                                    <?php else: ?>
                                        <span class="badge rounded-pill fw-800 px-3 py-2 uppercase" style="background: #F1F5F9; color: #64748B; font-size: 0.65rem;">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="dropdown">
                                        <button class="btn btn-light btn-sm rounded-3 shadow-none border-0 action-btn-hover" data-bs-toggle="dropdown">
                                            <i class="fas fa-ellipsis-v text-muted"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg p-2" style="border-radius: 12px; font-size: 0.9rem;">
                                            <li><a class="dropdown-item py-2 px-3 rounded-3 fw-600" href="#"><i class="far fa-eye me-2 text-primary"></i> View Profile</a></li>
                                            <li><a class="dropdown-item py-2 px-3 rounded-3 fw-600" href="#"><i class="far fa-edit me-2 text-info"></i> Edit Account</a></li>
                                            <li><hr class="dropdown-divider opacity-50"></li>
                                            <li><a class="dropdown-item py-2 px-3 rounded-3 fw-600 text-danger" href="#"><i class="far fa-trash-alt me-2"></i> Archive client</a></li>
                                        </ul>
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
    /* Premium Animations */
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .animate-fade-in { animation: fadeInUp 0.5s ease-out forwards; }
    .animate-slide-up { opacity: 0; animation: fadeInUp 0.6s ease-out forwards; }
    .row-animate { opacity: 0; animation: fadeInUp 0.4s ease-out forwards; }

    .icon-box-sm {
        width: 38px; height: 38px;
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.1rem;
    }

    .status-card { transition: all 0.3s; cursor: pointer; background: #FFFFFF; }
    .status-card:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(0,0,0,0.08) !important; }

    .card-accent-icon {
        position: absolute;
        bottom: -10px;
        right: -10px;
        font-size: 5rem;
        opacity: 0.03;
        transform: rotate(-15deg);
        pointer-events: none;
    }

    .z-index-1 { z-index: 1; }

    .client-avatar-l {
        width: 44px; height: 44px;
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-weight: 800; font-size: 1.1rem;
    }

    .custom-table thead th {
        background: #F8FAFC;
        padding: 1.25rem 1rem;
        color: #94A3B8;
        font-size: 0.7rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1px;
        border: none;
    }

    .custom-table tbody tr { transition: all 0.2s; border-color: #F1F5F9; }
    .custom-table tbody tr:hover { background: #F8FAFC; transform: scale(1.002); }

    .pulse-green {
        width: 8px; height: 8px;
        background: #10B981;
        border-radius: 50%;
        box-shadow: 0 0 0 rgba(16, 185, 129, 0.4);
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
        70% { box-shadow: 0 0 0 10px rgba(16, 185, 129, 0); }
        100% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
    }

    .btn-animate { transition: all 0.2s; }
    .btn-animate:active { transform: scale(0.95); }

    .action-btn-hover:hover { background: var(--primary-soft) !important; color: var(--primary) !important; }

    .uppercase { text-transform: uppercase; letter-spacing: 0.5px; }
</style>

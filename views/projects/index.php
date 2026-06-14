<div class="animate-fade-in">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h3 class="fw-800 m-0 text-dark d-flex align-items-center gap-2">
                <i class="fas fa-tasks text-primary"></i> Project Portfolio
            </h3>
            <p class="text-muted small fw-600 m-0">Track development milestones, budgets, and delivery status.</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-secondary px-3 fw-700 btn-animate" style="border-radius: 12px; border: 1px solid var(--border);">
                <i class="fas fa-layer-group me-1"></i> KanBan
            </button>
            <button class="btn btn-primary px-4 fw-700 btn-animate" style="border-radius: 12px; background: var(--primary); border: none; box-shadow: 0 8px 15px rgba(14, 165, 233, 0.2);">
                <i class="fas fa-plus-circle me-1"></i> Start Project
            </button>
        </div>
    </div>

    <!-- Project Metrics -->
    <div class="row g-4 mb-5">
        <div class="col-6 col-md-3 animate-slide-up" style="animation-delay: 0.1s;">
            <div class="card-p h-100 border-0 status-card shadow-sm position-relative overflow-hidden">
                <i class="fas fa-rocket card-accent-icon"></i>
                <div class="position-relative z-index-1">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="icon-box-sm bg-primary bg-opacity-10 text-primary">
                            <i class="fas fa-project-diagram"></i>
                        </div>
                        <span class="badge bg-primary bg-opacity-10 text-primary fw-700">Live</span>
                    </div>
                    <div class="text-muted extra-small fw-800 uppercase mb-1">Active Projects</div>
                    <h2 class="fw-800 m-0 text-dark">24</h2>
                    <div class="progress mt-3" style="height: 4px; border-radius: 10px; background: rgba(0,0,0,0.05);">
                        <div class="progress-bar bg-primary" role="progressbar" style="width: 60%; border-radius: 10px;"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3 animate-slide-up" style="animation-delay: 0.2s;">
            <div class="card-p h-100 border-0 status-card shadow-sm position-relative overflow-hidden">
                <i class="fas fa-clock card-accent-icon"></i>
                <div class="position-relative z-index-1">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="icon-box-sm bg-warning bg-opacity-10 text-warning">
                            <i class="far fa-hourglass"></i>
                        </div>
                        <span class="badge bg-warning bg-opacity-10 text-warning fw-700">Alert</span>
                    </div>
                    <div class="text-muted extra-small fw-800 uppercase mb-1">Near Deadline</div>
                    <h2 class="fw-800 m-0 text-dark">08</h2>
                    <div class="progress mt-3" style="height: 4px; border-radius: 10px; background: rgba(0,0,0,0.05);">
                        <div class="progress-bar bg-warning" role="progressbar" style="width: 40%; border-radius: 10px;"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3 d-none d-md-block animate-slide-up" style="animation-delay: 0.3s;">
            <div class="card-p h-100 border-0 status-card shadow-sm position-relative overflow-hidden">
                <i class="fas fa-check-circle card-accent-icon"></i>
                <div class="position-relative z-index-1">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="icon-box-sm bg-success bg-opacity-10 text-success">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <span class="badge bg-success bg-opacity-10 text-success fw-700">100%</span>
                    </div>
                    <div class="text-muted extra-small fw-800 uppercase mb-1">Completed</div>
                    <h2 class="fw-800 m-0 text-dark">142</h2>
                    <div class="progress mt-3" style="height: 4px; border-radius: 10px; background: rgba(0,0,0,0.05);">
                        <div class="progress-bar bg-success" role="progressbar" style="width: 100%; border-radius: 10px;"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3 d-none d-md-block animate-slide-up" style="animation-delay: 0.4s;">
            <div class="card-p h-100 border-0 status-card shadow-sm position-relative overflow-hidden">
                <i class="fas fa-gem card-accent-icon"></i>
                <div class="position-relative z-index-1">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="icon-box-sm bg-info bg-opacity-10 text-info">
                            <i class="fas fa-coins"></i>
                        </div>
                        <span class="badge bg-info bg-opacity-10 text-info fw-700">Q3</span>
                    </div>
                    <div class="text-muted extra-small fw-800 uppercase mb-1">Total Budget</div>
                    <h2 class="fw-800 m-0 text-dark">$1.2M</h2>
                    <div class="progress mt-3" style="height: 4px; border-radius: 10px; background: rgba(0,0,0,0.05);">
                        <div class="progress-bar bg-info" role="progressbar" style="width: 85%; border-radius: 10px;"></div>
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
                        <th class="ps-4">PROJECT NAME</th>
                        <th>CLIENT</th>
                        <th class="d-none d-lg-table-cell">DELIVERY</th>
                        <th>PROGRESS</th>
                        <th class="text-end pe-4">ACTION</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($projects)): ?>
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <div class="py-4">
                                    <i class="fas fa-briefcase fa-3x text-light mb-3"></i>
                                    <p class="text-muted fw-600">No projects currently in your portfolio.</p>
                                    <button class="btn btn-primary btn-sm rounded-pill px-4 mt-2">Create First Project</button>
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach($projects as $index => $project): ?>
                            <tr class="row-animate" style="animation-delay: <?php echo 0.6 + ($index * 0.1); ?>s;">
                                <td class="ps-4 py-3">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="project-icon-box shadow-sm" style="background: var(--primary-soft); color: var(--primary);">
                                            <i class="fas fa-layer-group"></i>
                                        </div>
                                        <div>
                                            <div class="fw-800 text-dark lh-1 mb-1"><?php echo e($project['name']); ?></div>
                                            <div class="text-muted small fw-600 uppercase" style="font-size: 0.65rem; letter-spacing: 0.5px;"><?php echo e($project['status']); ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-700 text-dark small text-truncate" style="max-width: 150px;"><?php echo e($project['client_name']); ?></div>
                                </td>
                                <td class="d-none d-lg-table-cell">
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="far fa-calendar-alt text-muted small"></i>
                                        <span class="small fw-700 text-muted"><?php echo date('M d, Y', strtotime($project['deadline'])); ?></span>
                                    </div>
                                </td>
                                <td style="min-width: 140px;">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="flex-grow-1">
                                            <div class="progress" style="height: 6px; border-radius: 10px; background: rgba(0,0,0,0.05);">
                                                <div class="progress-bar" role="progressbar" style="width: <?php echo $project['progress']; ?>%; border-radius: 10px; background: linear-gradient(90deg, var(--primary), var(--primary-stop));"></div>
                                            </div>
                                        </div>
                                        <span class="small fw-800 text-dark" style="font-size: 0.75rem;"><?php echo $project['progress']; ?>%</span>
                                    </div>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="dropdown">
                                        <button class="btn btn-light btn-sm rounded-3 shadow-none border-0 action-btn-hover" data-bs-toggle="dropdown">
                                            <i class="fas fa-chevron-down text-muted" style="font-size: 0.8rem;"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg p-2" style="border-radius: 12px; font-size: 0.9rem;">
                                            <li><a class="dropdown-item py-2 px-3 rounded-3 fw-600" href="#"><i class="fas fa-external-link-alt me-2 text-primary"></i> Project Board</a></li>
                                            <li><a class="dropdown-item py-2 px-3 rounded-3 fw-600" href="#"><i class="far fa-edit me-2 text-info"></i> Edit Scope</a></li>
                                            <li><hr class="dropdown-divider opacity-50"></li>
                                            <li><a class="dropdown-item py-2 px-3 rounded-3 fw-600 text-danger" href="#"><i class="far fa-trash-alt me-2"></i> Archive Project</a></li>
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

    .project-icon-box {
        width: 42px; height: 42px;
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.1rem;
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

    .btn-animate { transition: all 0.2s; }
    .btn-animate:active { transform: scale(0.95); }

    .action-btn-hover:hover { background: var(--primary-soft) !important; color: var(--primary) !important; }

    .uppercase { text-transform: uppercase; letter-spacing: 1px; }
    .z-index-1 { z-index: 1; }
</style>

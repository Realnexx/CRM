<div class="animate-fade-in">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h3 class="fw-800 m-0 text-dark d-flex align-items-center gap-2">
                <i class="fas fa-file-invoice-dollar text-primary"></i> Billing & Invoices
            </h3>
            <p class="text-muted small fw-600 m-0">Manage revenue collection, recurring billing and transaction history.</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-secondary px-3 fw-700 btn-animate" style="border-radius: 12px; border: 1px solid var(--border);">
                <i class="fas fa-chart-line me-1"></i> Revenue Report
            </button>
            <button class="btn btn-primary px-4 fw-700 btn-animate" style="border-radius: 12px; background: var(--primary); border: none; box-shadow: 0 8px 15px rgba(14, 165, 233, 0.2);">
                <i class="fas fa-plus-circle me-1"></i> Create Invoice
            </button>
        </div>
    </div>

    <!-- Invoice Metrics -->
    <div class="row g-4 mb-5">
        <div class="col-6 col-md-3 animate-slide-up" style="animation-delay: 0.1s;">
            <div class="card-p h-100 border-0 status-card shadow-sm position-relative overflow-hidden">
                <i class="fas fa-file-invoice card-accent-icon"></i>
                <div class="position-relative z-index-1">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="icon-box-sm bg-primary bg-opacity-10 text-primary">
                            <i class="fas fa-receipt"></i>
                        </div>
                        <span class="badge bg-primary bg-opacity-10 text-primary fw-700">Monthly</span>
                    </div>
                    <div class="text-muted extra-small fw-800 uppercase mb-1">Total Invoiced</div>
                    <h2 class="fw-800 m-0 text-dark">$128.5k</h2>
                    <div class="progress mt-3" style="height: 4px; border-radius: 10px; background: rgba(0,0,0,0.05);">
                        <div class="progress-bar bg-primary" role="progressbar" style="width: 80%; border-radius: 10px;"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3 animate-slide-up" style="animation-delay: 0.2s;">
            <div class="card-p h-100 border-0 status-card shadow-sm position-relative overflow-hidden" style="border-left: 4px solid #10B981 !important;">
                <i class="fas fa-check-circle card-accent-icon"></i>
                <div class="position-relative z-index-1">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="icon-box-sm bg-success bg-opacity-10 text-success">
                            <i class="fas fa-hand-holding-usd"></i>
                        </div>
                        <span class="badge bg-success bg-opacity-10 text-success fw-700">Paid</span>
                    </div>
                    <div class="text-muted extra-small fw-800 uppercase mb-1">Total Paid</div>
                    <h2 class="fw-800 m-0 text-dark">$94.2k</h2>
                    <div class="progress mt-3" style="height: 4px; border-radius: 10px; background: rgba(0,0,0,0.05);">
                        <div class="progress-bar bg-success" role="progressbar" style="width: 73%; border-radius: 10px;"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3 d-none d-md-block animate-slide-up" style="animation-delay: 0.3s;">
            <div class="card-p h-100 border-0 status-card shadow-sm position-relative overflow-hidden" style="border-left: 4px solid #F59E0B !important;">
                <i class="fas fa-hourglass-half card-accent-icon"></i>
                <div class="position-relative z-index-1">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="icon-box-sm bg-warning bg-opacity-10 text-warning">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <span class="badge bg-warning bg-opacity-10 text-warning fw-700">Due</span>
                    </div>
                    <div class="text-muted extra-small fw-800 uppercase mb-1">Outstanding</div>
                    <h2 class="fw-800 m-0 text-dark">$32.5k</h2>
                    <div class="progress mt-3" style="height: 4px; border-radius: 10px; background: rgba(0,0,0,0.05);">
                        <div class="progress-bar bg-warning" role="progressbar" style="width: 25%; border-radius: 10px;"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3 d-none d-md-block animate-slide-up" style="animation-delay: 0.4s;">
            <div class="card-p h-100 border-0 status-card shadow-sm position-relative overflow-hidden" style="border-left: 4px solid #EF4444 !important;">
                <i class="fas fa-times-circle card-accent-icon"></i>
                <div class="position-relative z-index-1">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="icon-box-sm bg-danger bg-opacity-10 text-danger">
                            <i class="fas fa-ban"></i>
                        </div>
                        <span class="badge bg-danger bg-opacity-10 text-danger fw-700">Late</span>
                    </div>
                    <div class="text-muted extra-small fw-800 uppercase mb-1">Overdue 30+</div>
                    <h2 class="fw-800 m-0 text-dark">$1.8k</h2>
                    <div class="progress mt-3" style="height: 4px; border-radius: 10px; background: rgba(0,0,0,0.05);">
                        <div class="progress-bar bg-danger" role="progressbar" style="width: 5%; border-radius: 10px;"></div>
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
                        <th class="ps-4">INVOICE #</th>
                        <th>CLIENT</th>
                        <th class="d-none d-lg-table-cell">ISSUED DATE</th>
                        <th>AMOUNT</th>
                        <th>STATUS</th>
                        <th class="text-end pe-4">ACTION</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($invoices)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="py-4">
                                    <i class="fas fa-file-invoice-dollar fa-3x text-light mb-3"></i>
                                    <p class="text-muted fw-600">No invoices generated yet.</p>
                                    <button class="btn btn-primary btn-sm rounded-pill px-4 mt-2">Generate First Invoice</button>
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach($invoices as $index => $invoice): ?>
                            <tr class="row-animate" style="animation-delay: <?php echo 0.6 + ($index * 0.1); ?>s;">
                                <td class="ps-4 py-3">
                                    <div class="fw-800 text-dark lh-1 mb-1">INV-<?php echo str_pad($invoice['id'], 5, '0', STR_PAD_LEFT); ?></div>
                                    <div class="text-muted extra-small fw-600">Standard Billing</div>
                                </td>
                                <td>
                                    <div class="fw-700 text-dark small text-truncate" style="max-width: 150px;"><?php echo e($invoice['client_name']); ?></div>
                                </td>
                                <td class="d-none d-lg-table-cell">
                                    <div class="text-muted small fw-600"><?php echo date('M d, Y', strtotime($invoice['created_at'])); ?></div>
                                </td>
                                <td>
                                    <div class="fw-800 text-dark">$<?php echo number_format($invoice['amount'], 2); ?></div>
                                </td>
                                <td>
                                    <?php if($invoice['status'] == 'paid'): ?>
                                        <span class="badge rounded-pill fw-800 px-3 py-2 uppercase" style="background: #ECFDF5; color: #059669; font-size: 0.6rem;">Paid</span>
                                    <?php elseif($invoice['status'] == 'unpaid'): ?>
                                        <span class="badge rounded-pill fw-800 px-3 py-2 uppercase" style="background: #FFFBEB; color: #D97706; font-size: 0.6rem;">Pending</span>
                                    <?php else: ?>
                                        <span class="badge rounded-pill fw-800 px-3 py-2 uppercase" style="background: #FEF2F2; color: #DC2626; font-size: 0.6rem;">Overdue</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="dropdown">
                                        <button class="btn btn-light btn-sm rounded-3 shadow-none border-0 action-btn-hover" data-bs-toggle="dropdown">
                                            <i class="fas fa-print text-muted" style="font-size: 0.8rem;"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg p-2" style="border-radius: 12px; font-size: 0.9rem;">
                                            <li><a class="dropdown-item py-2 px-3 rounded-3 fw-600" href="#"><i class="fas fa-file-pdf me-2 text-danger"></i> Download PDF</a></li>
                                            <li><a class="dropdown-item py-2 px-3 rounded-3 fw-600" href="#"><i class="far fa-envelope me-2 text-info"></i> Send to Client</a></li>
                                            <li><hr class="dropdown-divider opacity-50"></li>
                                            <li><a class="dropdown-item py-2 px-3 rounded-3 fw-600" href="#"><i class="far fa-edit me-2"></i> Edit Invoice</a></li>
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

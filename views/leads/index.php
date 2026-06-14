<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-800 m-0">Leads Pipeline</h3>
        <p class="text-muted small fw-600 m-0">Manage and track your potential enterprise opportunities.</p>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-outline-secondary px-4 fw-700 h-100" style="border-radius: 12px; border: 1px solid var(--border);">
            <i class="fas fa-filter me-2"></i> Filter
        </button>
        <button class="btn btn-primary px-4 fw-700 h-100" style="border-radius: 12px; box-shadow: 0 8px 16px rgba(79, 70, 229, 0.2);">
            <i class="fas fa-plus me-2"></i> New Prospect
        </button>
    </div>
</div>

<!-- Premium Metrics Row -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card-p h-100 border-0 shadow-sm" style="background: linear-gradient(135deg, #FFFFFF, #F8FAFC);">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="icon-sm bg-primary bg-opacity-10 text-primary">
                    <i class="fas fa-star"></i>
                </div>
                <span class="badge bg-success bg-opacity-10 text-success fw-700">+12%</span>
            </div>
            <div class="text-muted small fw-700 uppercase">Incoming Leads</div>
            <h2 class="fw-800 mt-1 mb-0">156</h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-p h-100 border-0 shadow-sm">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="icon-sm bg-info bg-opacity-10 text-info">
                    <i class="fas fa-phone-volume"></i>
                </div>
                <span class="text-muted small fw-600">Active</span>
            </div>
            <div class="text-muted small fw-700 uppercase">Contacted</div>
            <h2 class="fw-800 mt-1 mb-0">42</h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-p h-100 border-0 shadow-sm">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="icon-sm bg-warning bg-opacity-10 text-warning">
                    <i class="fas fa-user-check"></i>
                </div>
                <span class="text-muted small fw-600">Verified</span>
            </div>
            <div class="text-muted small fw-700 uppercase">Qualified</div>
            <h2 class="fw-800 mt-1 mb-0">18</h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-p h-100 border-0 shadow-sm">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="icon-sm bg-success bg-opacity-10 text-success">
                    <i class="fas fa-handshake"></i>
                </div>
                <span class="badge bg-primary bg-opacity-10 text-primary fw-700">Win Rate: 24%</span>
            </div>
            <div class="text-muted small fw-700 uppercase">Converted</div>
            <h2 class="fw-800 mt-1 mb-0">34</h2>
        </div>
    </div>
</div>

<!-- Main Table Card -->
<div class="card-p border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle custom-table">
            <thead>
                <tr>
                    <th class="ps-4">LEAD INFORMATION</th>
                    <th>COMPANY / ORGANIZATION</th>
                    <th>SOURCE</th>
                    <th>PROGRESS</th>
                    <th class="text-end pe-4">ACTION</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($leads)): ?>
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <img src="https://cdni.iconscout.com/illustration/premium/thumb/empty-box-2524458-2116081.png" width="120" class="mb-3 opacity-50">
                            <p class="text-muted fw-600">No leads found in the current pipeline.</p>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach($leads as $lead): ?>
                        <tr>
                            <td class="ps-4 py-3">
                                <div class="d-flex align-items-center gap-3">
                                    <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($lead['name']); ?>&background=random&color=fff&font-size=0.33" class="rounded-pill" width="40" height="40">
                                    <div>
                                        <div class="fw-800 text-dark"><?php echo e($lead['name']); ?></div>
                                        <div class="text-muted small fw-500"><?php echo e($lead['email']); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="fw-700"><?php echo e($lead['company']); ?></div>
                            </td>
                            <td>
                                <?php 
                                    $sourceIcon = 'fa-globe';
                                    $sourceColor = '#64748B';
                                    if(stripos($lead['source'], 'linkedin') !== false) { $sourceIcon = 'fab fa-linkedin'; $sourceColor = '#0A66C2'; }
                                    if(stripos($lead['source'], 'google') !== false) { $sourceIcon = 'fab fa-google'; $sourceColor = '#DB4437'; }
                                    if(stripos($lead['source'], 'facebook') !== false) { $sourceIcon = 'fab fa-facebook'; $sourceColor = '#1877F2'; }
                                ?>
                                <div class="d-flex align-items-center gap-2">
                                    <i class="<?php echo $sourceIcon; ?>" style="color: <?php echo $sourceColor; ?>; font-size: 1.1rem;"></i>
                                    <span class="small fw-700 text-uppercase"><?php echo e($lead['source']); ?></span>
                                </div>
                            </td>
                            <td>
                                <?php
                                    $statusStyle = 'background: #EEF2FF; color: #4F46E5;';
                                    if($lead['status'] == 'won' || $lead['status'] == 'qualified') $statusStyle = 'background: #DCFCE7; color: #16A34A;';
                                    if($lead['status'] == 'lost') $statusStyle = 'background: #FEE2E2; color: #DC2626;';
                                    if($lead['status'] == 'negotiating') $statusStyle = 'background: #FEF3C7; color: #D97706;';
                                ?>
                                <span class="badge rounded-pill fw-800 px-3 py-2" style="<?php echo $statusStyle; ?> text-transform: uppercase; font-size: 0.7rem; letter-spacing: 0.5px;">
                                    <?php echo e($lead['status']); ?>
                                </span>
                            </td>
                            <td class="text-end pe-4">
                                <div class="dropdown">
                                    <button class="btn btn-light btn-sm rounded-3 shadow-none border-0" data-bs-toggle="dropdown">
                                        <i class="fas fa-ellipsis-v text-muted"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm p-2" style="border-radius: 12px;">
                                        <li><a class="dropdown-item py-2 px-3 rounded-2 fw-600" href="<?php echo URLROOT; ?>/leads/show/<?php echo $lead['id']; ?>"><i class="far fa-edit me-2"></i> Edit Details</a></li>
                                        <li><a class="dropdown-item py-2 px-3 rounded-2 fw-600 text-danger" href="#"><i class="far fa-trash-alt me-2"></i> Archive Lead</a></li>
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

<style>
    .icon-sm {
        width: 36px; height: 36px;
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1rem;
    }

    .custom-table thead th {
        background: #F8FAFC;
        padding-top: 1rem;
        padding-bottom: 1rem;
        color: #64748B;
        font-size: 0.75rem;
        font-weight: 800;
        letter-spacing: 0.5px;
        border: none;
    }

    .custom-table tbody tr {
        border-bottom: 1px solid #F1F5F9;
        transition: background 0.2s;
    }
    
    .custom-table tbody tr:hover { background: #F8FAFC; }

    .uppercase { text-transform: uppercase; letter-spacing: 0.5px; }

    .dropdown-item:active { background-color: var(--primary); }
</style>

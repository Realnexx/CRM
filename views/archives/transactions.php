<div class="container-fluid p-0">
    <!-- Header Section -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-800 mb-1">Archived Transactions</h4>
            <p class="text-muted small mb-0">Financial records and invoice history for deleted items</p>
        </div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="<?php echo URLROOT; ?>/dashboard" class="text-decoration-none">Home</a></li>
                <li class="breadcrumb-item active">Archives</li>
                <li class="breadcrumb-item active" aria-current="page">Transactions</li>
            </ol>
        </nav>
    </div>

    <!-- Main Content Card -->
    <div class="card-p border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="archivedTransactionsTable">
                <thead>
                    <tr>
                        <th class="border-0 text-muted small fw-700 text-uppercase">Reference</th>
                        <th class="border-0 text-muted small fw-700 text-uppercase">Amount</th>
                        <th class="border-0 text-muted small fw-700 text-uppercase">Category</th>
                        <th class="border-0 text-muted small fw-700 text-uppercase">Deleted At</th>
                        <th class="border-0 text-muted small fw-700 text-uppercase text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <div class="py-4">
                                <i class="fas fa-file-invoice-dollar fs-1 text-muted opacity-25 mb-3"></i>
                                <p class="text-muted fw-600">No archived transactions found</p>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

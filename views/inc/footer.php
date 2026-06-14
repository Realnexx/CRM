<footer class="footer-p mt-auto py-3 px-3">
    <div class="container-fluid">
        <div class="row align-items-center g-3">
            <div class="col-md-6 text-center text-md-start">
                <div class="text-muted small fw-600">
                    &copy; <?php echo date('Y'); ?> <span class="text-primary fw-800">Royal CRM</span>. All rights reserved.
                </div>
            </div>
            <div class="col-md-6">
                <div class="d-flex flex-wrap justify-content-center justify-content-md-end gap-3 gap-md-4 align-items-center">
                    <a href="#" class="text-muted text-decoration-none extra-small fw-700 uppercase hover-primary">Privacy</a>
                    <a href="#" class="text-muted text-decoration-none extra-small fw-700 uppercase hover-primary">Terms</a>
                    <a href="#" class="text-muted text-decoration-none extra-small fw-700 uppercase hover-primary">Support</a>
                    <div class="badge bg-light text-muted border fw-800 d-none d-sm-inline-block" style="font-size: 0.6rem;">v1.0.4-STABLE</div>
                </div>
            </div>
        </div>
    </div>
</footer>

<style>
    .footer-p {
        border-top: 1px solid var(--border);
        margin-top: 5rem !important;
        background: transparent;
    }
    
    @media (max-width: 767.98px) {
        .footer-p { margin-top: 2rem !important; }
    }

    .hover-primary:hover {
        color: var(--primary) !important;
    }
</style>

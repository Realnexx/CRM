<!-- Enhanced Global Toast Notification -->
<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 99999;">
    <div id="globalToast" class="toast align-items-center border-0 shadow-lg" role="alert" aria-live="assertive" aria-atomic="true" style="border-radius: 16px; background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); min-width: 320px;">
        <div class="d-flex">
            <div id="toastAccent" style="width: 6px; border-radius: 16px 0 0 16px; background: var(--primary);"></div>
            <div class="toast-body p-3 d-flex align-items-center gap-3 w-100">
                <div id="toastIconContainer" class="d-flex align-items-center justify-content-center shadow-sm" style="width: 40px; height: 40px; border-radius: 12px;">
                    <i id="globalToastIcon" class="fas fa-check"></i>
                </div>
                <div class="flex-grow-1">
                    <div id="globalToastTitle" class="fw-800 text-dark small uppercase mb-0">Success</div>
                    <div id="globalToastText" class="text-muted fw-600 extra-small">Action completed successfully.</div>
                </div>
                <button type="button" class="btn-close ms-auto me-1" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
        <!-- Progress Bar -->
        <div class="toast-progress" style="height: 3px; width: 100%; background: rgba(0,0,0,0.05); border-radius: 0 0 16px 16px; overflow: hidden;">
            <div id="toastProgressBar" style="height: 100%; width: 100%; background: var(--primary); transition: width linear;"></div>
        </div>
    </div>
</div>

<style>
    .toast-container { transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55); }
    #globalToast { transition: transform 0.3s ease; }
    #globalToast.showing { transform: translateX(100%); }
    #globalToast.show { transform: translateX(0); }
    
    .toast-success-bg { background: #ECFDF5 !important; color: #10B981 !important; }
    .toast-error-bg { background: #FEF2F2 !important; color: #EF4444 !important; }
    .toast-warning-bg { background: #FFFBEB !important; color: #F59E0B !important; }
    .toast-info-bg { background: #F0F9FF !important; color: #0EA5E9 !important; }
</style>

<script>
/**
 * Global Toast Notifier
 * @param {string} message - The message to display
 * @param {string} type - success | error | warning | info
 * @param {string} title - Optional title
 */
window.showAlert = function(message, type = 'success', title = '') {
    const $toast = $('#globalToast');
    const $icon = $('#globalToastIcon');
    const $title = $('#globalToastTitle');
    const $text = $('#globalToastText');
    const $accent = $('#toastAccent');
    const $iconBox = $('#toastIconContainer');
    const $progress = $('#toastProgressBar');
    
    // Reset classes
    $iconBox.removeClass('toast-success-bg toast-error-bg toast-warning-bg toast-info-bg');
    $icon.removeClass('fa-check-circle fa-times-circle fa-exclamation-triangle fa-info-circle');
    
    const types = {
        success: { color: '#10B981', icon: 'fa-check-circle', title: 'Success', bgClass: 'toast-success-bg' },
        error: { color: '#EF4444', icon: 'fa-times-circle', title: 'Error', bgClass: 'toast-error-bg' },
        warning: { color: '#F59E0B', icon: 'fa-exclamation-triangle', title: 'Warning', bgClass: 'toast-warning-bg' },
        info: { color: '#0EA5E9', icon: 'fa-info-circle', title: 'Information', bgClass: 'toast-info-bg' }
    };
    
    let config = types[type] || types.success;

    $accent.css('background', config.color);
    $progress.css('background', config.color);
    $iconBox.addClass(config.bgClass);
    $icon.addClass('fas ' + config.icon);
    $title.text(title || config.title).css('color', config.color);
    $text.text(message);
    
    const duration = 4000;
    
    // Reset progress bar immediately for next show
    $progress.stop().css({
        'transition': 'none',
        'width': '100%'
    });

    const toastInstance = bootstrap.Toast.getOrCreateInstance($toast[0], { 
        delay: duration,
        autohide: true 
    });
    
    toastInstance.show();
    
    // Animate progress bar with a slight delay to ensure transition applies
    setTimeout(() => {
        $progress.css({
            'transition': `width ${duration}ms linear`,
            'width': '0%'
        });
    }, 50);
};
</script>

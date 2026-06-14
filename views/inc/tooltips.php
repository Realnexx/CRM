<style>
/* Custom Premium Tooltips */
.custom-tooltip {
    position: absolute;
    background: rgba(15, 23, 42, 0.9);
    backdrop-filter: blur(8px);
    color: #fff;
    padding: 6px 12px;
    border-radius: 8px;
    font-size: 0.75rem;
    font-weight: 600;
    z-index: 2000;
    pointer-events: none;
    opacity: 0;
    transition: opacity 0.2s ease, transform 0.2s ease;
    transform: translateY(5px);
    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
    white-space: nowrap;
    border: 1px solid rgba(255, 255, 255, 0.1);
}

.custom-tooltip.show {
    opacity: 1;
    transform: translateY(0);
}

/* Arrow */
.custom-tooltip::after {
    content: '';
    position: absolute;
    bottom: -4px;
    left: 50%;
    transform: translateX(-50%);
    border-width: 4px 4px 0 4px;
    border-style: solid;
    border-color: rgba(15, 23, 42, 0.9) transparent transparent transparent;
}
</style>

<script>
$(document).ready(function() {
    let tooltipTimeout;
    
    $(document).on('mouseenter', '[data-tooltip]', function(e) {
        const text = $(this).attr('data-tooltip');
        if (!text) return;
        
        // Remove existing if any
        $('.custom-tooltip').remove();
        
        const tooltip = $('<div class="custom-tooltip">' + text + '</div>').appendTo('body');
        
        const updatePosition = () => {
            const rect = this.getBoundingClientRect();
            const tooltipRect = tooltip[0].getBoundingClientRect();
            
            const top = rect.top - tooltipRect.height - 8 + window.scrollY;
            const left = rect.left + (rect.width / 2) - (tooltipRect.width / 2) + window.scrollX;
            
            tooltip.css({
                top: top + 'px',
                left: left + 'px'
            });
        };
        
        updatePosition();
        
        // Use requestAnimationFrame for smoother entry
        requestAnimationFrame(() => {
            tooltip.addClass('show');
        });
    });
    
    $(document).on('mouseleave', '[data-tooltip]', function() {
        const tooltip = $('.custom-tooltip');
        tooltip.removeClass('show');
        setTimeout(() => tooltip.remove(), 200);
    });
});
</script>

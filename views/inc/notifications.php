<style>
    .notification-center {
        position: fixed;
        top: 25px;
        right: 25px;
        z-index: 9999;
        display: flex;
        flex-direction: column;
        gap: 15px;
        pointer-events: none;
        transition: all 0.3s ease;
    }

    .reyal-toast {
        width: 380px;
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.4);
        border-radius: 20px;
        padding: 1.1rem 1.4rem;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        display: flex;
        align-items: center;
        gap: 15px;
        transform: translateX(125%);
        transition: all 0.6s cubic-bezier(0.19, 1, 0.22, 1);
        pointer-events: auto;
        position: relative;
        overflow: hidden;
    }

    .reyal-toast.active { transform: translateX(0); }

    .toast-icon {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        flex-shrink: 0;
    }

    .toast-success .toast-icon { background: #DCFCE7; color: #16A34A; }
    .toast-error .toast-icon { background: #FEE2E2; color: #DC2626; }
    .toast-info .toast-icon { background: #E0E7FF; color: #4F46E5; }

    .toast-content { flex: 1; }
    .toast-title {
        font-weight: 700;
        font-size: 0.95rem;
        color: #1E293B;
        margin-bottom: 2px;
    }
    .toast-msg {
        font-size: 0.85rem;
        color: #64748B;
        font-weight: 500;
        line-height: 1.4;
    }

    .toast-close {
        color: #94A3B8;
        cursor: pointer;
        padding: 5px;
        font-size: 0.85rem;
        transition: color 0.2s;
    }
    .toast-close:hover { color: #1E293B; }

    .progress-bar {
        position: absolute;
        bottom: 0;
        left: 0;
        height: 3px;
        background: currentColor;
        width: 100%;
        transform-origin: left;
    }

    @keyframes progress {
        from { transform: scaleX(1); }
        to { transform: scaleX(0); }
    }

    /* --- RESPONSIVE ADJUSTMENTS --- */
    @media (max-width: 576px) {
        .notification-center {
            top: 15px;
            right: 15px;
            left: 15px;
            align-items: center;
        }

        .reyal-toast {
            width: 100%;
            max-width: 100%;
            padding: 1rem 1.2rem;
            border-radius: 16px;
            /* Slide from top on mobile instead of right */
            transform: translateY(-150%);
            gap: 12px;
        }

        .reyal-toast.active { transform: translateY(0); }

        .toast-icon { width: 36px; height: 36px; font-size: 1rem; }
        .toast-title { font-size: 0.9rem; }
        .toast-msg { font-size: 0.8rem; }
    }
</style>

<div class="notification-center" id="notificationCenter"></div>

<script>
    const notificationCenter = document.getElementById('notificationCenter');

    function showNotification(type, title, message) {
        const toast = document.createElement('div');
        toast.className = `reyal-toast toast-${type}`;
        
        const icon = type === 'success' ? 'fa-check-circle' : (type === 'error' ? 'fa-exclamation-triangle' : 'fa-info-circle');
        
        toast.innerHTML = `
            <div class="toast-icon">
                <i class="fas ${icon}"></i>
            </div>
            <div class="toast-content">
                <div class="toast-title">${title}</div>
                <div class="toast-msg">${message}</div>
            </div>
            <i class="fas fa-times toast-close" onclick="closeToast(this.parentElement)"></i>
            <div class="progress-bar" style="animation: progress 5s linear forwards; color: ${type === 'success' ? '#16A34A' : (type === 'error' ? '#DC2626' : '#4F46E5')}"></div>
        `;

        notificationCenter.appendChild(toast);
        
        // Trigger entrance
        setTimeout(() => toast.classList.add('active'), 10);

        // Auto remove
        const timeoutId = setTimeout(() => {
            closeToast(toast);
        }, 5000);

        // Manual close function to handle animation
        window.closeToast = function(el) {
            el.classList.remove('active');
            setTimeout(() => el.remove(), 600);
        };
    }
</script>

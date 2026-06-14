<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | <?php echo APP_NAME; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #4F46E5;
            --primary-stop: #0991e5ff;
            --text-dark: #0F172A;
            --text-gray: #475569;
            --bg-base: #F8FAFC;
        }

        * {
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg-base);
            height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }

        /* Stripe-Inspired Premium Background */
        .stripe-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            background-color: #f6f9fc;
            background-image:
                skewY(-12deg);
            transform-origin: 0;
        }

        .stripe-shape {
            position: absolute;
            width: 100%;
            height: 50%;
            background: linear-gradient(150deg, #53f 15%, #05d 70%, #43c 94%);
            transform: skewY(-12deg);
            top: -20%;
            z-index: -1;
        }

        .login-container {
            width: 100%;
            max-width: 480px;
            padding: 3.5rem;
            background: #FFFFFF;
            border-radius: 24px;
            box-shadow:
                0 50px 100px -20px rgba(50, 50, 93, 0.25),
                0 30px 60px -30px rgba(0, 0, 0, 0.3);
            position: relative;
            z-index: 10;
        }

        .brand-icon-wrap {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--primary), var(--primary-stop));
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 2rem;
            box-shadow: 0 10px 20px rgba(79, 70, 229, 0.2);
        }

        .hero-title {
            font-size: 2.2rem;
            font-weight: 800;
            color: var(--text-dark);
            letter-spacing: -1.5px;
            margin-bottom: 0.5rem;
        }

        .hero-subtitle {
            font-size: 1rem;
            color: var(--text-gray);
            font-weight: 500;
            margin-bottom: 3rem;
        }

        /* Modern Input Styling */
        .form-group-p {
            margin-bottom: 1.75rem;
        }

        .label-p {
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 10px;
            display: block;
        }

        .input-p {
            width: 100%;
            height: 56px;
            background: #F1F5F9;
            border: 2px solid transparent;
            border-radius: 14px;
            padding: 0 1.5rem 0 3.5rem;
            font-size: 1rem;
            color: var(--text-dark);
            font-weight: 600;
        }

        .input-p:focus {
            outline: none;
            background: #FFFFFF;
            border-color: var(--primary);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }

        .input-p-icon {
            position: absolute;
            left: 1.25rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94A3B8;
            font-size: 1.1rem;
        }

        .input-p:focus+.input-p-icon {
            color: var(--primary);
        }

        .auth-footer-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2.5rem;
        }

        .btn-modern-login {
            width: 100%;
            height: 60px;
            background: linear-gradient(to right, #4F46E5, #3a93edff);
            color: #FFFFFF;
            border: none;
            border-radius: 14px;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 10px 20px rgba(79, 70, 229, 0.3);
            position: relative;
            overflow: hidden;
        }

        .btn-modern-login::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            transform: rotate(45deg);
            transition: 0.5s;
        }

        .btn-modern-login:hover::after {
            left: 100%;
        }

        .btn-modern-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(79, 70, 229, 0.4);
        }

        .is-error {
            border-color: #EF4444 !important;
            background: #FEF2F2 !important;
        }

        @media (max-width: 576px) {
            .login-container {
                padding: 2rem;
                border-radius: 0;
                height: 100vh;
                max-width: 100%;
            }

            .stripe-bg {
                display: none;
            }
        }
    </style>
</head>

<body>

    <div class="stripe-bg">
        <div class="stripe-shape"></div>
    </div>

    <!-- Reusable Notifications -->
    <?php include APPROOT . '/views/inc/notifications.php'; ?>

    <div class="login-container">
        <div class="brand-icon-wrap">
            <i class="fas fa-bolt text-white fa-2x"></i>
        </div>

        <h1 class="hero-title">Sign In</h1>
        <p class="hero-subtitle">Access your command center and manage your growth.</p>

        <form action="<?php echo URLROOT; ?>/auth/login" method="POST" id="loginForm">
            <div class="form-group-p">
                <label class="label-p">Username</label>
                <div class="position-relative d-flex align-items-center">
                    <input type="text" name="username" class="input-p <?php echo (!empty($data['username_err'])) ? 'is-error' : ''; ?>" placeholder="Enter username" required value="<?php echo $data['username'] ?? ''; ?>">
                    <i class="fas fa-id-card-alt input-p-icon"></i>
                </div>
            </div>

            <div class="form-group-p">
                <label class="label-p">Password</label>

                <div class="position-relative d-flex align-items-center">
                    <input type="password" name="password" class="input-p <?php echo (!empty($data['password_err'])) ? 'is-error' : ''; ?>" placeholder="Enter password" id="pass" required>
                    <i class="fas fa-shield-virus input-p-icon"></i>
                    <i class="far fa-eye p-2 text-muted" style="position:absolute; right:1rem; cursor:pointer;" onclick="tgl()"></i>
                </div>
            </div>

            <div class="auth-footer-actions">
                <label class="d-flex align-items-center gap-2 small fw-600 text-muted" style="cursor:pointer;">
                    <input type="checkbox" style="width:18px;height:18px;accent-color:var(--primary);" checked> Stay connected
                </label>
                <a href="#" class="small fw-700 text-primary text-decoration-none">Reset password?</a>
            </div>

            <button type="submit" class="btn-modern-login">
                Login <i class="fas fa-chevron-right ms-2 small"></i>
            </button>
        </form>

        <div class="mt-5 text-center text-muted small fw-600">
            Powered by &bull; <strong>Reyal CRM Pro</strong>
        </div>
    </div>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script>
        function tgl() {
            const p = document.getElementById('pass');
            p.type = p.type === 'password' ? 'text' : 'password';
            $(event.target).toggleClass('fa-eye fa-eye-slash');
        }

        $(document).ready(function() {
            $('#loginForm').on('submit', function(e) {
                e.preventDefault();
                
                const btn = $(this).find('button');
                const originalText = btn.html();
                
                btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Authenticating...');

                $.ajax({
                    url: $(this).attr('action'),
                    type: 'POST',
                    data: $(this).serialize() + '&ajax=true',
                    dataType: 'json',
                    success: function(res) {
                        if (res.success) {
                            showNotification('success', 'Login Successful', 'Welcome back! Redirecting you now...');
                            
                            setTimeout(() => {
                                window.location.href = res.redirect;
                            }, 1500);
                        } else {
                            if (res.is_locked) {
                                // Disable everything
                                $('#loginForm input, #loginForm button').prop('disabled', true).css('opacity', '0.6');
                                
                                let seconds = res.remaining_seconds;
                                const timerInterval = setInterval(() => {
                                    seconds--;
                                    
                                    const mins = Math.floor(seconds / 60);
                                    const secs = seconds % 60;
                                    const timeStr = `${mins}:${secs.toString().padStart(2, '0')}`;
                                    
                                    btn.html(`<i class="fas fa-lock me-2"></i>Locked (${timeStr})`);
                                    
                                    if (seconds <= 0) {
                                        clearInterval(timerInterval);
                                        $('#loginForm input, #loginForm button').prop('disabled', false).css('opacity', '1');
                                        btn.html(originalText);
                                        showNotification('info', 'Account Unlocked', 'You can now try logging in again.');
                                    }
                                }, 1000);
                            } else {
                                btn.prop('disabled', false).html(originalText);
                            }
                            showNotification('error', 'Authentication Failed', res.message);
                        }
                    },
                    error: function() {
                        btn.prop('disabled', false).html(originalText);
                        showNotification('error', 'Error', 'Something went wrong. Please try again.');
                    }
                });
            });
        });

        <?php if (!empty($data['username_err']) || !empty($data['password_err'])): ?>
            showNotification('error', 'Login Error', 'Access denied. Please check your credentials.');
        <?php endif; ?>
    </script>
</body>

</html>
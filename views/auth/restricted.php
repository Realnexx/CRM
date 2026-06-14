<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo APP_NAME; ?> | Access Denied</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        :root {
            --primary: #0EA5E9;
            --primary-dark: #0284C7;
            --dark: #0F172A;
            --accent: #6366F1;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            background-image: 
                radial-gradient(at 0% 0%, hsla(200, 100%, 90%, 1) 0, transparent 50%),
                radial-gradient(at 100% 100%, hsla(220, 100%, 92%, 1) 0, transparent 50%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            overflow: hidden;
        }

        .restricted-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(20px);
            border-radius: 40px;
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.08);
            padding: 60px 40px;
            max-width: 500px;
            width: 100%;
            text-align: center;
            position: relative;
            z-index: 10;
        }

        .icon-shield-wrapper {
            position: relative;
            width: 120px;
            height: 120px;
            margin: 0 auto 40px;
        }

        .icon-shield {
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #FF4B2B 0%, #FF416C 100%);
            border-radius: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 3.5rem;
            box-shadow: 0 15px 35px -10px rgba(255, 65, 108, 0.4);
            transform: rotate(-5deg);
            z-index: 2;
            position: relative;
        }

        .icon-glow {
            position: absolute;
            top: 10px;
            left: 0;
            width: 100%;
            height: 100%;
            background: inherit;
            filter: blur(20px);
            opacity: 0.4;
            z-index: 1;
        }

        h1 {
            font-weight: 800;
            color: var(--dark);
            margin-bottom: 15px;
            letter-spacing: -1px;
        }

        p {
            color: #64748B;
            font-weight: 600;
            line-height: 1.6;
            margin-bottom: 40px;
        }

        .btn-restricted {
            padding: 16px 32px;
            border-radius: 20px;
            font-weight: 800;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 0.9rem;
        }

        .btn-home {
            background: var(--dark);
            color: white;
            border: none;
            box-shadow: 0 10px 20px -5px rgba(15, 23, 42, 0.3);
        }

        .btn-home:hover {
            background: #000;
            transform: translateY(-3px);
            color: white;
        }

        .btn-back {
            background: #F1F5F9;
            color: #475569;
            border: none;
        }

        .btn-back:hover {
            background: #E2E8F0;
            transform: translateY(-3px);
        }

        .security-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #FFF1F2;
            color: #E11D48;
            padding: 8px 16px;
            border-radius: 50px;
            font-weight: 800;
            font-size: 0.7rem;
            text-transform: uppercase;
            margin-bottom: 25px;
        }

        /* Abstract Background Elements */
        .shape {
            position: absolute;
            border-radius: 50%;
            filter: blur(60px);
            z-index: 1;
        }

        .shape-1 {
            width: 400px;
            height: 400px;
            background: rgba(14, 165, 233, 0.1);
            top: -100px;
            right: -100px;
        }

        .shape-2 {
            width: 300px;
            height: 300px;
            background: rgba(99, 102, 241, 0.1);
            bottom: -50px;
            left: -100px;
        }
    </style>
</head>
<body>
    <div class="shape shape-1"></div>
    <div class="shape shape-2"></div>

    <div class="restricted-card">
        <div class="security-badge">
            <i class="fas fa-lock"></i> Security Protocol Active
        </div>

        <div class="icon-shield-wrapper">
            <div class="icon-shield">
                <i class="fas fa-user-shield"></i>
            </div>
            <div class="icon-glow" style="background: linear-gradient(135deg, #FF4B2B 0%, #FF416C 100%);"></div>
        </div>

        <h1>Access Restricted</h1>
        <p>Your current role does not have the required capabilities to view this section. If you believe this is an error, please contact your system administrator.</p>

        <div class="d-grid gap-3">
            <a href="<?php echo URLROOT; ?>/dashboard" class="btn btn-restricted btn-home shadow-lg">
                <i class="fas fa-th-large me-2 opacity-50"></i> Return to Dashboard
            </a>
            <button onclick="window.history.back()" class="btn btn-restricted btn-back">
                <i class="fas fa-arrow-left me-2 opacity-50"></i> Go Back
            </button>
        </div>
    </div>

    <!-- Optional: Add a subtle watermark or branding -->
    <div class="position-absolute bottom-0 start-50 translate-middle-x pb-4" style="z-index: 20;">
        <p class="small fw-700 m-0" style="color: #94A3B8;"><?php echo APP_NAME; ?> Security Architecture v<?php echo APP_VERSION; ?></p>
    </div>
</body>
</html>

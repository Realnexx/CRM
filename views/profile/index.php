<?php
$user = $user ?? [];
$name = htmlspecialchars($user['name'] ?? 'User');
$email = htmlspecialchars($user['email'] ?? '');
$username = htmlspecialchars($user['username'] ?? '');
$phone = htmlspecialchars($user['phone'] ?? '');
$role = htmlspecialchars($user['role_name'] ?? $user['role_slug'] ?? 'Staff');
$uniqueId = htmlspecialchars($user['unique_id'] ?? '');
$status = htmlspecialchars($user['status'] ?? 'Active');
$lastLogin = $user['last_login'] ? date('M d, Y h:i A', strtotime($user['last_login'])) : 'Never';
$lastIp = htmlspecialchars($user['last_ip'] ?? 'N/A');
$firstName = htmlspecialchars($user['first_name'] ?? '');
$middleName = htmlspecialchars($user['middle_name'] ?? '');
$lastName = htmlspecialchars($user['last_name'] ?? '');
$extName = htmlspecialchars($user['ext_name'] ?? '');

$avatarUrl = getUserImage();
?>

<style>
    .profile-hero {
        background: linear-gradient(135deg, #0F172A 0%, #1E3A5F 50%, #0EA5E9 100%);
        border-radius: 24px;
        padding: 2.5rem;
        color: #fff;
        position: relative;
        overflow: hidden;
        margin-bottom: 2rem;
    }
    .profile-hero::before {
        content: '';
        position: absolute;
        top: -60px; right: -60px;
        width: 200px; height: 200px;
        background: rgba(255,255,255,0.05);
        border-radius: 50%;
    }
    .profile-hero::after {
        content: '';
        position: absolute;
        bottom: -80px; left: 40%;
        width: 300px; height: 300px;
        background: rgba(255,255,255,0.03);
        border-radius: 50%;
    }
    .profile-avatar-wrap {
        width: 100px; height: 100px;
        border-radius: 24px;
        border: 4px solid rgba(255,255,255,0.3);
        overflow: hidden;
        flex-shrink: 0;
        background: rgba(255,255,255,0.1);
        position: relative;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .profile-avatar-wrap:hover {
        border-color: rgba(255,255,255,0.8);
        transform: scale(1.05);
    }
    .avatar-overlay {
        position: absolute;
        bottom: 0; left: 0; right: 0;
        background: rgba(15, 23, 42, 0.7);
        height: 35%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 0.7rem;
        font-weight: 800;
        backdrop-filter: blur(4px);
        opacity: 0;
        transition: opacity 0.3s;
    }
    .profile-avatar-wrap:hover .avatar-overlay { opacity: 1; }
    .profile-avatar-wrap img { width: 100%; height: 100%; object-fit: cover; }
    .badge-role {
        background: rgba(255,255,255,0.15);
        border: 1px solid rgba(255,255,255,0.25);
        color: #fff;
        border-radius: 20px;
        padding: 0.3rem 0.9rem;
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.5px;
        backdrop-filter: blur(6px);
    }
    .stat-pill {
        background: rgba(255,255,255,0.08);
        border: 1px solid rgba(255,255,255,0.12);
        border-radius: 14px;
        padding: 0.8rem 1.2rem;
        min-width: 120px;
    }
    .profile-card {
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 4px 24px rgba(0,0,0,0.06);
        padding: 2rem;
        margin-bottom: 1.5rem;
    }
    .section-title {
        font-size: 0.8rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1.2px;
        color: #94A3B8;
        margin-bottom: 1.5rem;
        padding-bottom: 0.75rem;
        border-bottom: 1px solid #F1F5F9;
    }
    .profile-input {
        background: #F8FAFC;
        border: 1.5px solid #E2E8F0;
        border-radius: 12px;
        padding: 0.7rem 1rem;
        font-size: 0.9rem;
        font-weight: 600;
        color: #0F172A;
        width: 100%;
        transition: all 0.2s;
    }
    .profile-input:focus {
        outline: none;
        border-color: #0EA5E9;
        background: #fff;
        box-shadow: 0 0 0 4px rgba(14,165,233,0.1);
    }
    .profile-input:disabled {
        background: #F1F5F9;
        color: #94A3B8;
        cursor: not-allowed;
    }
    .profile-label {
        font-size: 0.78rem;
        font-weight: 700;
        color: #475569;
        margin-bottom: 0.4rem;
        display: block;
    }
    .btn-save {
        background: linear-gradient(135deg, #0EA5E9, #2DD4BF);
        border: none;
        border-radius: 12px;
        color: #fff;
        font-weight: 700;
        font-size: 0.9rem;
        padding: 0.7rem 2rem;
        cursor: pointer;
        transition: all 0.2s;
        box-shadow: 0 6px 15px rgba(14,165,233,0.25);
    }
    .btn-save:hover { transform: translateY(-2px); box-shadow: 0 10px 20px rgba(14,165,233,0.3); }
    .btn-password {
        background: #0F172A;
        border: none;
        border-radius: 12px;
        color: #fff;
        font-weight: 700;
        font-size: 0.9rem;
        padding: 0.7rem 2rem;
        cursor: pointer;
        transition: all 0.2s;
    }
    .btn-password:hover { background: #1E293B; transform: translateY(-2px); }
    .info-row {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.7rem 0;
        border-bottom: 1px dashed #F1F5F9;
    }
    .info-row:last-child { border-bottom: none; }
    .info-icon { width: 34px; height: 34px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 0.85rem; flex-shrink: 0; }
    .pass-eye { position: absolute; right: 1rem; top: 50%; transform: translateY(-50%); cursor: pointer; color: #94A3B8; }
    .tab-btn { background: none; border: none; padding: 0.6rem 1.4rem; border-radius: 10px; font-weight: 700; font-size: 0.85rem; color: #64748B; cursor: pointer; transition: all 0.2s; }
    .tab-btn.active { background: #0EA5E9; color: #fff; box-shadow: 0 4px 12px rgba(14,165,233,0.3); }
</style>

<div class="animate-fade-in">

    <!-- Hero Banner -->
    <div class="profile-hero">
        <div class="d-flex align-items-start gap-4 flex-wrap">
            <div class="profile-avatar-wrap" onclick="document.getElementById('profileImageInput').click();">
                <img src="<?php echo $avatarUrl; ?>" alt="Avatar" id="heroAvatar">
                <div class="avatar-overlay"><i class="fas fa-camera me-1"></i>EDIT</div>
            </div>
            <div class="flex-grow-1 z-index-1">
                <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                    <h2 class="fw-800 m-0" style="font-size: 1.6rem;" id="heroName"><?php echo $name; ?></h2>
                    <span class="badge-role"><?php echo $role; ?></span>
                </div>
                <div class="text-white text-opacity-75 small fw-600 mb-3"><?php echo $email; ?></div>
                <div class="d-flex gap-3 flex-wrap">
                    <div class="stat-pill text-center">
                        <div class="extra-small text-white text-opacity-60 fw-700 mb-1 uppercase letter-spacing-1">ID</div>
                        <div class="fw-800 small"><?php echo $uniqueId ?: '—'; ?></div>
                    </div>
                    <div class="stat-pill text-center">
                        <div class="extra-small text-white text-opacity-60 fw-700 mb-1 uppercase letter-spacing-1">Status</div>
                        <div class="fw-800 small"><?php echo $status; ?></div>
                    </div>
                    <div class="stat-pill text-center">
                        <div class="extra-small text-white text-opacity-60 fw-700 mb-1 uppercase letter-spacing-1">Last Login</div>
                        <div class="fw-800 small"><?php echo $lastLogin; ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Left: Edit Forms -->
        <div class="col-lg-8">
            <!-- Tab toggle -->
            <div class="d-flex gap-2 mb-3 p-2 bg-white rounded-4 shadow-sm" style="width: fit-content;">
                <button class="tab-btn active" id="tabInfo">Personal Info</button>
                <button class="tab-btn" id="tabPassword">Change Password</button>
            </div>

            <!-- Personal Info Form -->
            <div class="profile-card" id="panelInfo">
                <div class="section-title"><i class="far fa-user me-2"></i>Personal Information</div>
                <form id="profileForm" enctype="multipart/form-data">
                    <input type="file" name="image" id="profileImageInput" class="d-none" accept="image/*">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="profile-label">First Name <span class="text-danger">*</span></label>
                            <input type="text" class="profile-input" name="first_name" value="<?php echo $firstName; ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="profile-label">Middle Name</label>
                            <input type="text" class="profile-input" name="middle_name" value="<?php echo $middleName; ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="profile-label">Last Name <span class="text-danger">*</span></label>
                            <input type="text" class="profile-input" name="last_name" value="<?php echo $lastName; ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="profile-label">Extension (Jr., Sr., etc.)</label>
                            <input type="text" class="profile-input" name="ext_name" value="<?php echo $extName; ?>">
                        </div>
                        <div class="col-md-8">
                            <label class="profile-label">Email Address <span class="text-danger">*</span></label>
                            <input type="email" class="profile-input" name="email" value="<?php echo $email; ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="profile-label">Phone Number</label>
                            <input type="text" class="profile-input" name="phone" value="<?php echo $phone; ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="profile-label">Username</label>
                            <input type="text" class="profile-input" value="<?php echo $username; ?>" disabled>
                        </div>
                    </div>
                    <div class="mt-4 d-flex justify-content-end">
                        <button type="submit" class="btn-save">
                            <i class="fas fa-check me-2"></i>Save Changes
                        </button>
                    </div>
                </form>
            </div>

            <!-- Change Password Form -->
            <div class="profile-card d-none" id="panelPassword">
                <div class="section-title"><i class="fas fa-shield-alt me-2"></i>Change Password</div>
                <form id="passwordForm">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="profile-label">Current Password</label>
                            <div class="position-relative">
                                <input type="password" class="profile-input" name="current_password" id="currentPass" placeholder="Enter current password">
                                <i class="fas fa-eye pass-eye" onclick="togglePass('currentPass', this)"></i>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="profile-label">New Password</label>
                            <div class="position-relative">
                                <input type="password" class="profile-input" name="new_password" id="newPass" placeholder="At least 6 characters">
                                <i class="fas fa-eye pass-eye" onclick="togglePass('newPass', this)"></i>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="profile-label">Confirm New Password</label>
                            <div class="position-relative">
                                <input type="password" class="profile-input" name="confirm_password" id="confirmPass" placeholder="Repeat new password">
                                <i class="fas fa-eye pass-eye" onclick="togglePass('confirmPass', this)"></i>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4 d-flex justify-content-end">
                        <button type="submit" class="btn-password">
                            <i class="fas fa-lock me-2"></i>Update Password
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Right: Account Details -->
        <div class="col-lg-4">
            <div class="profile-card">
                <div class="section-title"><i class="fas fa-id-badge me-2"></i>Account Details</div>
                <div class="info-row">
                    <div class="info-icon bg-primary bg-opacity-10 text-primary"><i class="fas fa-fingerprint"></i></div>
                    <div>
                        <div class="extra-small text-muted fw-700">System ID</div>
                        <div class="fw-800 small"><?php echo $uniqueId ?: '—'; ?></div>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-icon bg-success bg-opacity-10 text-success"><i class="fas fa-user-tag"></i></div>
                    <div>
                        <div class="extra-small text-muted fw-700">Role</div>
                        <div class="fw-800 small"><?php echo $role; ?></div>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-icon bg-warning bg-opacity-10 text-warning"><i class="fas fa-circle"></i></div>
                    <div>
                        <div class="extra-small text-muted fw-700">Status</div>
                        <div class="fw-800 small"><?php echo $status; ?></div>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-icon bg-info bg-opacity-10 text-info"><i class="fas fa-clock"></i></div>
                    <div>
                        <div class="extra-small text-muted fw-700">Last Login</div>
                        <div class="fw-800 small"><?php echo $lastLogin; ?></div>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-icon bg-secondary bg-opacity-10 text-secondary"><i class="fas fa-map-marker-alt"></i></div>
                    <div>
                        <div class="extra-small text-muted fw-700">Last IP Address</div>
                        <div class="fw-800 small font-monospace"><?php echo $lastIp; ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const URLROOT = '<?php echo URLROOT; ?>';

// Tab toggle
$('#tabInfo').on('click', function() {
    $('#panelInfo').removeClass('d-none');
    $('#panelPassword').addClass('d-none');
    $('#tabInfo').addClass('active');
    $('#tabPassword').removeClass('active');
});
$('#tabPassword').on('click', function() {
    $('#panelPassword').removeClass('d-none');
    $('#panelInfo').addClass('d-none');
    $('#tabPassword').addClass('active');
    $('#tabInfo').removeClass('active');
});

// Toggle password visibility
function togglePass(id, icon) {
    const input = document.getElementById(id);
    const isHidden = input.type === 'password';
    input.type = isHidden ? 'text' : 'password';
    $(icon).toggleClass('fa-eye fa-eye-slash');
}

// Image Preview
$('#profileImageInput').on('change', function() {
    const file = this.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            $('#heroAvatar').fadeOut(200, function() {
                $(this).attr('src', e.target.result).fadeIn(200);
            });
        }
        reader.readAsDataURL(file);
    }
});

// Update Profile
$('#profileForm').on('submit', function(e) {
    e.preventDefault();
    const btn = $(this).find('button[type="submit"]');
    btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Saving...');

    const formData = new FormData(this);

    $.ajax({
        url: URLROOT + '/profile/update',
        type: 'POST',
        data: formData,
        dataType: 'json',
        contentType: false,
        processData: false,
        success: function(res) {
            btn.prop('disabled', false).html('<i class="fas fa-check me-2"></i>Save Changes');
            if (res.success) {
                showNotification('success', 'Profile Updated', res.message);
                
                // Update All Name Displays
                if (res.name) {
                    $('#heroName').text(res.name);
                    $('.user-name').text(res.name); 
                }
                
                // Update All Email Displays
                const newEmail = $('#profileForm input[name="email"]').val();
                if (newEmail) {
                    $('.user-email').text(newEmail);
                }

                // Update All Avatar Images (Header & Dropdown)
                if (res.image_url) {
                    const cacheBuster = '?t=' + new Date().getTime();
                    $('.user-avatar, .rounded-pill, #heroAvatar').attr('src', res.image_url + cacheBuster);
                }

                // Clear file input so next change detects same file
                $('#profileImageInput').val('');
            } else {
                showNotification('error', 'Update Failed', res.message);
            }
        },
        error: function() {
            btn.prop('disabled', false).html('<i class="fas fa-check me-2"></i>Save Changes');
            showNotification('error', 'Error', 'Something went wrong. Try again.');
        }
    });
});

// Change Password
$('#passwordForm').on('submit', function(e) {
    e.preventDefault();
    const btn = $(this).find('button[type="submit"]');
    btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Updating...');

    $.ajax({
        url: URLROOT + '/profile/changePassword',
        type: 'POST',
        data: $(this).serialize(),
        dataType: 'json',
        success: function(res) {
            btn.prop('disabled', false).html('<i class="fas fa-lock me-2"></i>Update Password');
            if (res.success) {
                showNotification('success', 'Password Changed', res.message);
                $('#passwordForm')[0].reset();
            } else {
                showNotification('error', 'Failed', res.message);
            }
        },
        error: function() {
            btn.prop('disabled', false).html('<i class="fas fa-lock me-2"></i>Update Password');
            showNotification('error', 'Error', 'Something went wrong. Try again.');
        }
    });
});
</script>

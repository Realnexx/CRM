<!-- User Form Modal -->
<div class="modal fade" id="userModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-2xl" style="border-radius:24px; overflow:hidden;">
            <!-- Modal Header with Accent -->
            <div style="height:6px; background: linear-gradient(90deg, var(--primary), var(--primary-stop));"></div>
            <div class="modal-header border-0 px-4 pt-4 pb-0">
                <div class="d-flex align-items-center gap-3">
                    <div class="icon-box-sm bg-primary bg-opacity-10 text-primary" style="width:48px; height:48px; border-radius:14px; font-size:1.4rem;">
                        <i id="modalHeaderIcon" class="fas fa-user-plus"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-800 text-dark mb-0" id="userModalLabel">Add New User</h5>
                        <p class="text-muted extra-small fw-600 mb-0" id="userModalSubtitle">Set up a new system account</p>
                    </div>
                </div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" style="background-color:#F1F5F9; border-radius:10px; padding:0.8rem;"></button>
            </div>

            <form id="userForm" novalidate>
                <input type="hidden" id="userId" name="user_id" value="">
                <div class="modal-body px-4 py-4" style="background: #ffffff;">
                    <div class="alert alert-danger d-none border-0 rounded-4 small fw-700 mb-4 animate-shake" id="userFormError"></div>
                    
                    <div class="row g-4">
                        <!-- Left Column: Profile -->
                        <div class="col-md-7">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-2">1</span>
                                    <h6 class="fw-800 text-dark m-0 uppercase small letter-spacing-1">Profile Details</h6>
                                </div>
                            </div>
                            
                            <!-- Profile Header -->
                            <div class="d-flex align-items-center gap-4 p-3 mb-3 position-relative" style="background:#F8FAFC; border-radius:20px; border:1px solid #F1F5F9;">
                                <div class="position-relative">
                                    <div class="user-avatar-circle shadow-sm" id="modalAvatar" style="width:72px; height:72px; font-size:1.6rem; background: var(--primary); overflow:hidden; border:3px solid #fff;">?</div>
                                    <button type="button" class="btn btn-primary rounded-circle position-absolute bottom-0 end-0 d-flex align-items-center justify-content-center p-0 shadow-sm" id="triggerImageUpload" style="width:28px; height:28px; border:2px solid #fff; font-size:0.7rem;">
                                        <i class="fas fa-camera"></i>
                                    </button>
                                    <input type="file" id="userImageInput" name="image" class="d-none" accept="image/*">
                                </div>
                                <div class="flex-grow-1">
                                    <div class="extra-small text-muted fw-800 uppercase mb-1">Account Display</div>
                                    <div id="modalStatusBadge" class="mb-2"></div>
                                    <p class="extra-small text-muted mb-0 fw-600"><i class="fas fa-info-circle me-1"></i> Click camera to change photo</p>
                                </div>
                            </div>

                            <div class="bg-light p-3 rounded-4 border border-white shadow-sm">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label extra-small fw-800 text-muted uppercase">First Name</label>
                                        <input type="text" class="form-control custom-input" id="userFirstName" name="first_name" placeholder="John" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label extra-small fw-800 text-muted uppercase">Middle Name</label>
                                        <input type="text" class="form-control custom-input" id="userMiddleName" name="middle_name" placeholder="Quency">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label extra-small fw-800 text-muted uppercase">Last Name</label>
                                        <input type="text" class="form-control custom-input" id="userLastName" name="last_name" placeholder="Doe" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label extra-small fw-800 text-muted uppercase">Extension</label>
                                        <input type="text" class="form-control custom-input" id="userExtName" name="ext_name" placeholder="Jr., III">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label extra-small fw-800 text-muted uppercase">Contact Phone</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-white border-end-0 pe-0" style="border-radius:12px 0 0 12px;"><i class="fas fa-phone-alt text-muted extra-small"></i></span>
                                            <input type="text" class="form-control custom-input border-start-0" id="userPhone" name="phone" placeholder="09XX XXX XXXX">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Right Column: Account -->
                        <div class="col-md-5">
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-2">2</span>
                                <h6 class="fw-800 text-dark m-0 uppercase small letter-spacing-1">Authentication</h6>
                            </div>
                            <div class="bg-light p-3 rounded-4 border border-white shadow-sm h-100">
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label class="form-label extra-small fw-800 text-muted uppercase">System ID (Auto)</label>
                                        <input type="text" class="form-control custom-input bg-white text-primary fw-800" id="userUniqueId" name="unique_id" placeholder="GENERATING..." readonly>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label extra-small fw-800 text-muted uppercase">Username</label>
                                        <input type="text" class="form-control custom-input" id="userUsername" name="username" placeholder="jdoe24" required>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label extra-small fw-800 text-muted uppercase">Primary Email</label>
                                        <input type="email" class="form-control custom-input" id="userEmail" name="email" placeholder="email@example.com" required>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label extra-small fw-800 text-muted uppercase">Global Access Role</label>
                                        <select class="form-select custom-input fw-600" id="userRole" name="role_id">
                                            <option value="">— Select Role —</option>
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label extra-small fw-800 text-muted uppercase">Member Status</label>
                                        <select class="form-select custom-input fw-600" id="userStatus" name="status">
                                            <option value="active">Active</option>
                                            <option value="suspended">Suspended</option>
                                            <option value="inactive">Inactive</option>
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label extra-small fw-800 text-muted uppercase">Account Password <span class="text-danger" id="pwRequired">*</span></label>
                                        <div class="input-group">
                                            <input type="password" class="form-control custom-input border-end-0" id="userPassword" name="password" style="border-radius:12px 0 0 12px;">
                                            <button type="button" class="btn btn-outline-light border-start-0" id="togglePassword" style="border-radius:0 12px 12px 0; border:1px solid #dee2e6; color:#64748B;">
                                                <i class="far fa-eye" id="pwEyeIcon"></i>
                                            </button>
                                        </div>
                                        <div class="extra-small text-muted mt-2 fw-600" id="pwHint" style="display:none;"><i class="fas fa-magic me-1"></i> Keep blank if no change.</div>
                                        <div class="extra-small text-primary mt-2 fw-700" id="pwAddNote" style="display:none;">
                                            <i class="fas fa-info-circle me-1"></i> Default: <span class="text-dark">username<?php echo date('Y'); ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer px-4 py-4" style="background: #F8FAFC; border-top: 1px solid #F1F5F9; gap: 10px; border-radius: 0 0 24px 24px;">
                    <div class="me-auto">
                        <p class="extra-small text-muted fw-600 mb-0"><i class="fas fa-lock me-1"></i> Data is encrypted and secure.</p>
                    </div>
                    <button type="button" class="btn btn-light px-4 fw-800 uppercase" data-bs-dismiss="modal" style="border-radius:12px; font-size:0.7rem; letter-spacing:1px; background:#fff; border:1px solid #E2E8F0; color:#64748B;">Discard</button>
                    <button type="submit" class="btn btn-primary px-5 fw-800 uppercase" id="userSubmitBtn" style="border-radius:12px; font-size:0.75rem; letter-spacing:1px; background:linear-gradient(135deg, var(--primary), var(--primary-stop)); border:none; box-shadow:0 8px 20px rgba(14, 165, 233, 0.25);">
                        Save Profile
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:400px;">
        <div class="modal-content border-0 shadow-2xl" style="border-radius:24px;">
            <div class="modal-body p-4 text-center">
                <div class="icon-box-lg bg-danger bg-opacity-10 text-danger mx-auto mb-4" style="width:80px; height:80px; border-radius:24px; font-size:2rem; display:flex; align-items:center; justify-content:center;">
                    <i class="fas fa-user-minus"></i>
                </div>
                <h5 class="fw-800 text-dark mb-2">Remove Account?</h5>
                <p class="text-muted small fw-600 px-3" id="deleteConfirmText">Are you sure you want to delete this user? This action cannot be undone.</p>
                
                <div class="d-flex gap-3 mt-4">
                    <button type="button" class="btn btn-light w-100 fw-800 uppercase py-3" data-bs-dismiss="modal" style="border-radius:16px; font-size:0.75rem; letter-spacing:1px; background:#F1F5F9; border:none; color:#64748B;">Cancel</button>
                    <button type="button" class="btn btn-danger w-100 fw-800 uppercase py-3" id="confirmDeleteBtn" style="border-radius:16px; font-size:0.75rem; letter-spacing:1px; box-shadow:0 8px 20px rgba(239, 68, 68, 0.2);">Delete</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- View User Modal -->
<div class="modal fade" id="viewUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-2xl" style="border-radius:24px; overflow:hidden;">
            <!-- Header Banner -->
            <div id="viewUserBanner" style="height:120px; background: linear-gradient(135deg, var(--primary), var(--primary-stop)); position:relative;">
                <div class="position-absolute w-100 text-end p-3" style="z-index:2;">
                    <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal"></button>
                </div>
            </div>
            
            <div class="modal-body p-0">
                <!-- Profile Section -->
                <div class="text-center" style="margin-top:-50px; position:relative; z-index:1;">
                    <div id="viewUserAvatar" class="user-avatar-circle mx-auto shadow-lg" style="width:100px; height:100px; font-size:2.5rem; border:4px solid #fff; background:var(--primary); overflow:hidden;">?</div>
                    <h4 class="fw-800 text-dark mt-3 mb-1" id="viewUserName">---</h4>
                    <div class="extra-small fw-800 text-primary uppercase letter-spacing-1 mb-2" id="viewUserUsername">@username</div>
                    <div id="viewUserBadge"></div>
                </div>

                <!-- Info Grid -->
                <div class="p-4">
                    <div class="row g-4">
                        <div class="col-12">
                            <div class="d-flex align-items-center gap-3 p-3 rounded-4 border border-light bg-light bg-opacity-50">
                                <div class="icon-box-sm bg-white shadow-sm text-primary"><i class="fas fa-envelope"></i></div>
                                <div>
                                    <div class="extra-small text-muted fw-800 uppercase">Email Address</div>
                                    <div class="fw-700 text-dark" id="viewUserEmail">---</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex align-items-center gap-3 p-3 rounded-4 border border-light bg-light bg-opacity-50">
                                <div class="icon-box-sm bg-white shadow-sm text-primary"><i class="fas fa-phone"></i></div>
                                <div>
                                    <div class="extra-small text-muted fw-800 uppercase">Phone</div>
                                    <div class="fw-700 text-dark" id="viewUserPhone">---</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex align-items-center gap-3 p-3 rounded-4 border border-light bg-light bg-opacity-50">
                                <div class="icon-box-sm bg-white shadow-sm text-primary"><i class="fas fa-shield-alt"></i></div>
                                <div>
                                    <div class="extra-small text-muted fw-800 uppercase">Role Access</div>
                                    <div class="fw-700 text-dark" id="viewUserRole">---</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Meta Info -->
                    <div class="mt-4 pt-4 border-top border-light">
                        <div class="row g-3">
                            <div class="col-6">
                                <div class="extra-small text-muted fw-700 uppercase mb-1">Created At</div>
                                <div class="small fw-600 text-muted" id="viewUserCreated">---</div>
                            </div>
                            <div class="col-6">
                                <div class="extra-small text-muted fw-700 uppercase mb-1">Last Updated</div>
                                <div class="small fw-600 text-muted" id="viewUserUpdated">---</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer border-0 p-4 pt-0">
                <button type="button" class="btn btn-light w-100 fw-800 uppercase py-3" data-bs-dismiss="modal" style="border-radius:12px; background:#F1F5F9; color:#64748B;">Close Profile</button>
            </div>
        </div>
    </div>
</div>
<!-- Success Add Modal -->
<div class="modal fade" id="successAddModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:450px;">
        <div class="modal-content border-0 shadow-2xl" style="border-radius:24px; overflow:hidden;">
            <div style="height:6px; background: #10B981;"></div>
            <div class="modal-body p-4 text-center">
                <div class="icon-box-lg bg-success bg-opacity-10 text-success mx-auto mb-4" style="width:80px; height:80px; border-radius:24px; font-size:2.5rem; display:flex; align-items:center; justify-content:center;">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h4 class="fw-800 text-dark mb-1">User Added Successfully!</h4>
                <p class="text-muted small fw-600 mb-4 text-center">The account has been created with the following transient credentials:</p>
                
                <div class="bg-light p-4 rounded-4 border border-dashed border-success border-opacity-25 mb-4 text-start">
                    <div class="mb-3">
                        <label class="extra-small fw-800 text-muted uppercase d-block mb-1">Assigned Username</label>
                        <div class="fw-800 text-dark fs-5" id="successUsername">---</div>
                    </div>
                    <div>
                        <label class="extra-small fw-800 text-muted uppercase d-block mb-1">Default Password</label>
                        <div class="d-flex align-items-center justify-content-between p-2 bg-white rounded-3 border">
                            <span class="fw-800 text-primary font-monospace pe-2" id="successPassword">---</span>
                            <button class="btn btn-sm btn-light py-1 px-2 border-0" onclick="copyToClipboard('#successPassword')" title="Copy password">
                                <i class="far fa-copy text-muted"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="alert alert-warning border-0 rounded-4 small text-start py-3 px-3 mb-4">
                    <div class="d-flex gap-3">
                        <i class="fas fa-exclamation-triangle mt-1"></i>
                        <div>
                            <span class="fw-800 d-block">Security Required</span>
                            <span class="extra-small opacity-75 fw-600">Please provide these credentials to the user immediately.</span>
                        </div>
                    </div>
                </div>

                <button type="button" class="btn btn-primary w-100 fw-800 uppercase py-3" data-bs-dismiss="modal" style="border-radius:16px; font-size:0.75rem; letter-spacing:1px; box-shadow:0 8px 20px rgba(16, 185, 129, 0.2);">Got it, Thanks!</button>
            </div>
        </div>
    </div>
</div>

<script>
function copyToClipboard(element) {
    const text = $(element).text();
    navigator.clipboard.writeText(text).then(() => {
        const btn = $(element).next('button');
        const icon = btn.find('i');
        icon.removeClass('far fa-copy').addClass('fas fa-check text-success');
        setTimeout(() => icon.removeClass('fas fa-check text-success').addClass('far fa-copy text-muted'), 2000);
    });
}
</script>

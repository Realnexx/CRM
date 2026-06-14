<style>
    .btn-hardening {
        background: linear-gradient(135deg, var(--primary), var(--primary-stop));
        color: #fff;
        border: none;
        position: relative;
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        box-shadow: 0 10px 25px -5px rgba(14, 165, 233, 0.4);
    }
    .btn-hardening:hover {
        transform: translateY(-3px) scale(1.02);
        box-shadow: 0 20px 30px -5px rgba(14, 165, 233, 0.5);
        background: linear-gradient(135deg, #38bdf8, #2DD4BF);
        color: #fff;
    }
    .btn-hardening:active {
        transform: translateY(-1px) scale(1);
    }
    .btn-hardening.processing {
        background: var(--primary);
        pointer-events: none;
    }
    @keyframes pulse-hardening {
        0% { box-shadow: 0 0 0 0 rgba(14, 165, 233, 0.6); }
        70% { box-shadow: 0 0 0 15px rgba(14, 165, 233, 0); }
        100% { box-shadow: 0 0 0 0 rgba(14, 165, 233, 0); }
    }
    .btn-hardening.processing {
        animation: pulse-hardening 1.2s infinite;
    }
    .btn-hardening i {
        font-size: 1.1rem;
        transition: 0.3s;
    }
</style>

<div class="animate-fade-in" id="settingsPage">
    <div class="mb-4">
        <h3 class="fw-800 m-0 text-dark d-flex align-items-center gap-2">
            <i class="fas fa-cog text-primary"></i> System Settings
        </h3>
        <p class="text-muted small fw-600 m-0">Configure your workspace, branding, and security preferences.</p>
    </div>

    <!-- Settings Navigation Tabs -->
    <div class="row g-4">
        <div class="col-lg-3 col-md-4">
            <div class="card-p border-0 shadow-sm sticky-top" style="top: 100px; border-radius: 16px; z-index: 10;">
                <div class="nav flex-column nav-pills gap-2" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                    <?php if (hasPermission('view_general_settings')): ?>
                    <button class="nav-link active text-start py-3 px-3 d-flex align-items-center gap-3 border-0 transition-all rounded-4" id="v-pills-general-tab" data-bs-toggle="pill" data-bs-target="#v-pills-general" type="button" role="tab">
                        <i class="fas fa-sliders-h"></i> <span>General</span>
                    </button>
                    <?php endif; ?>
                    <?php if (hasPermission('view_branding_settings')): ?>
                    <button class="nav-link text-start py-3 px-3 d-flex align-items-center gap-3 border-0 transition-all rounded-4" id="v-pills-branding-tab" data-bs-toggle="pill" data-bs-target="#v-pills-branding" type="button" role="tab">
                        <i class="fas fa-brush"></i> <span>Branding</span>
                    </button>
                    <?php endif; ?>
                    <?php if (hasPermission('view_payment_gateways')): ?>
                    <button class="nav-link text-start py-3 px-3 d-flex align-items-center gap-3 border-0 transition-all rounded-4" id="v-pills-payments-tab" data-bs-toggle="pill" data-bs-target="#v-pills-payments" type="button" role="tab">
                        <i class="fas fa-credit-card"></i> <span>Payment Gateways</span>
                    </button>
                    <?php endif; ?>
                    <?php if (hasPermission('view_security_and_access')): ?>
                    <button class="nav-link text-start py-3 px-3 d-flex align-items-center gap-3 border-0 transition-all rounded-4" id="v-pills-security-tab" data-bs-toggle="pill" data-bs-target="#v-pills-security" type="button" role="tab">
                        <i class="fas fa-shield-alt"></i> <span>Security &amp; Access</span>
                    </button>
                    <?php endif; ?>
                    <?php if (hasPermission('view_smtp_and_email')): ?>
                    <button class="nav-link text-start py-3 px-3 d-flex align-items-center gap-3 border-0 transition-all rounded-4" id="v-pills-email-tab" data-bs-toggle="pill" data-bs-target="#v-pills-email" type="button" role="tab">
                        <i class="fas fa-paper-plane"></i> <span>SMTP &amp; Email</span>
                    </button>
                    <?php endif; ?>
                    <?php if (hasPermission('view_integrations')): ?>
                    <button class="nav-link text-start py-3 px-3 d-flex align-items-center gap-3 border-0 transition-all rounded-4" id="v-pills-integrations-tab" data-bs-toggle="pill" data-bs-target="#v-pills-integrations" type="button" role="tab">
                        <i class="fas fa-plug"></i> <span>Integrations</span>
                    </button>
                    <?php endif; ?>
                    <?php if (hasPermission('view_backup_and_data')): ?>
                    <button class="nav-link text-start py-3 px-3 d-flex align-items-center gap-3 border-0 transition-all rounded-4" id="v-pills-backup-tab" data-bs-toggle="pill" data-bs-target="#v-pills-backup" type="button" role="tab">
                        <i class="fas fa-database"></i> <span>Backup &amp; Data</span>
                    </button>
                    <?php endif; ?>
                    <?php if (hasPermission('view_system_control')): ?>
                    <button class="nav-link text-start py-3 px-3 d-flex align-items-center gap-3 border-0 transition-all rounded-4" id="v-pills-system-tab" data-bs-toggle="pill" data-bs-target="#v-pills-system" type="button" role="tab">
                        <i class="fas fa-microchip"></i> <span>System Control</span>
                    </button>
                    <?php endif; ?>
                    <?php if (hasPermission('view_notifications')): ?>
                    <button class="nav-link text-start py-3 px-3 d-flex align-items-center gap-3 border-0 transition-all rounded-4" id="v-pills-notifications-tab" data-bs-toggle="pill" data-bs-target="#v-pills-notifications" type="button" role="tab">
                        <i class="fas fa-bell"></i> <span>Notifications</span>
                    </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-lg-9 col-md-8">
            <div class="tab-content animate-slide-up" id="v-pills-tabContent">

                <!-- General Settings -->
                <div class="tab-pane fade show active" id="v-pills-general" role="tabpanel">
                    <div class="card-p border-0 shadow-sm animate-fade-in" style="border-radius: 16px;">
                        <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                            <h5 class="fw-800 text-dark m-0">General Configuration</h5>
                            <span id="generalStatusBadge" class="badge bg-success bg-opacity-10 text-success fw-800 uppercase px-3 py-2" style="font-size: 0.65rem;">Live</span>
                        </div>

                        <!-- Skeleton loader (shown by default, hidden by JS after AJAX loads) -->
                        <div id="generalSkeleton">
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <div class="bg-light rounded" style="height:14px;width:40%;margin-bottom:8px;opacity:.6;"></div>
                                    <div class="bg-light rounded" style="height:44px;opacity:.4;"></div>
                                </div>
                                <div class="col-md-6">
                                    <div class="bg-light rounded" style="height:14px;width:40%;margin-bottom:8px;opacity:.6;"></div>
                                    <div class="bg-light rounded" style="height:44px;opacity:.4;"></div>
                                </div>
                            </div>
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <div class="bg-light rounded" style="height:14px;width:40%;margin-bottom:8px;opacity:.6;"></div>
                                    <div class="bg-light rounded" style="height:44px;opacity:.4;"></div>
                                </div>
                                <div class="col-md-6">
                                    <div class="bg-light rounded" style="height:14px;width:40%;margin-bottom:8px;opacity:.6;"></div>
                                    <div class="bg-light rounded" style="height:44px;opacity:.4;"></div>
                                </div>
                            </div>
                            <div class="row g-3 mb-3">
                                <div class="col-12">
                                    <div class="bg-light rounded" style="height:14px;width:25%;margin-bottom:8px;opacity:.6;"></div>
                                    <div class="bg-light rounded" style="height:70px;opacity:.4;"></div>
                                </div>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <div class="bg-light rounded" style="height:14px;width:50%;margin-bottom:8px;opacity:.6;"></div>
                                    <div class="bg-light rounded" style="height:44px;opacity:.4;"></div>
                                </div>
                                <div class="col-md-4">
                                    <div class="bg-light rounded" style="height:14px;width:50%;margin-bottom:8px;opacity:.6;"></div>
                                    <div class="bg-light rounded" style="height:44px;opacity:.4;"></div>
                                </div>
                                <div class="col-md-4">
                                    <div class="bg-light rounded" style="height:14px;width:50%;margin-bottom:8px;opacity:.6;"></div>
                                    <div class="bg-light rounded" style="height:44px;opacity:.4;"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Actual form (hidden until loaded) -->
                        <form id="generalForm" class="d-none">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <label class="form-label small fw-800 text-muted uppercase">Company / Store Name <span class="text-danger">*</span></label>
                                    <input type="text" name="company_name" id="gs_company_name" class="form-control" placeholder="e.g. Reyal Studios" style="border-radius: 10px; padding: 0.7rem 1rem;" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-800 text-muted uppercase">App / Brand Name</label>
                                    <input type="text" name="app_name" id="gs_app_name" class="form-control" placeholder="e.g. Reyal CRM" style="border-radius: 10px; padding: 0.7rem 1rem;">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-800 text-muted uppercase">System Email <span class="text-danger">*</span></label>
                                    <input type="email" name="system_email" id="gs_system_email" class="form-control" placeholder="hello@company.com" style="border-radius: 10px; padding: 0.7rem 1rem;" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-800 text-muted uppercase">Company Phone</label>
                                    <input type="text" name="company_phone" id="gs_company_phone" class="form-control" placeholder="+63 900 000 0000" style="border-radius: 10px; padding: 0.7rem 1rem;">
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-800 text-muted uppercase">Company Address</label>
                                    <textarea name="company_address" id="gs_company_address" class="form-control" rows="2" placeholder="Street, City, Country" style="border-radius: 10px; padding: 0.7rem 1rem; resize: none;"></textarea>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-800 text-muted uppercase">Time Zone</label>
                                    <select name="timezone" id="gs_timezone" class="form-select fw-700" style="border-radius: 10px; padding: 0.7rem 1rem;">
                                        <option value="Asia/Manila">(GMT+08:00) Manila / Philippines</option>
                                        <option value="Asia/Singapore">(GMT+08:00) Singapore</option>
                                        <option value="Asia/Tokyo">(GMT+09:00) Tokyo</option>
                                        <option value="Asia/Bangkok">(GMT+07:00) Bangkok</option>
                                        <option value="Australia/Sydney">(GMT+10:00) Sydney</option>
                                        <option value="Europe/London">(GMT+00:00) London</option>
                                        <option value="America/New_York">(GMT-05:00) New York</option>
                                        <option value="America/Los_Angeles">(GMT-08:00) Los Angeles</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-800 text-muted uppercase">Primary Currency</label>
                                    <select name="currency" id="gs_currency" class="form-select fw-700" style="border-radius: 10px; padding: 0.7rem 1rem;">
                                        <option value="PHP">₱ Philippine Peso (PHP)</option>
                                        <option value="USD">$ US Dollar (USD)</option>
                                        <option value="EUR">€ Euro (EUR)</option>
                                        <option value="GBP">£ British Pound (GBP)</option>
                                        <option value="JPY">¥ Japanese Yen (JPY)</option>
                                        <option value="AUD">A$ Australian Dollar (AUD)</option>
                                        <option value="SGD">S$ Singapore Dollar (SGD)</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-800 text-muted uppercase">Date Format</label>
                                    <select name="date_format" id="gs_date_format" class="form-select fw-700" style="border-radius: 10px; padding: 0.7rem 1rem;">
                                        <option value="M d, Y">Jun 12, 2025</option>
                                        <option value="d/m/Y">12/06/2025</option>
                                        <option value="m/d/Y">06/12/2025</option>
                                        <option value="Y-m-d">2025-06-12</option>
                                        <option value="d M Y">12 Jun 2025</option>
                                    </select>
                                </div>
                                <div class="col-12 mt-2">
                                    <button type="submit" class="btn btn-primary px-5 fw-700" id="generalSaveBtn" style="border-radius: 12px; background: var(--primary); border: none;">
                                        <i class="fas fa-save me-2"></i>Save Changes
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Payment Methods Tab (PayMongo Integration) -->
                <div class="tab-pane fade" id="v-pills-payments" role="tabpanel">
                    <div class="card-p border-0 shadow-sm animate-fade-in" style="border-radius: 16px;">
                        <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                            <div class="d-flex align-items-center gap-3">
                                <div class="d-flex align-items-center bg-light px-2 py-1 rounded-3">
                                    <img src="<?php echo URLROOT; ?>/public/assets/images/Icon.jpeg" alt="PayMongo" style="height: 24px; width: auto; border-radius: 4px;">
                                </div>
                                <h5 class="fw-800 text-dark m-0">PayMongo Integration</h5>
                            </div>
                            <span id="paymentsStatusBadge" class="badge bg-success bg-opacity-10 text-success fw-800 uppercase px-3 py-2" style="font-size: 0.65rem;">Live</span>
                        </div>

                        <!-- Skeleton loader -->
                        <div id="paymentsSkeleton">
                            <div class="bg-light rounded mb-4" style="height:50px;opacity:.4;"></div>
                            <div class="bg-light rounded mb-2" style="height:14px;width:30%;opacity:.6;"></div>
                            <div class="bg-light rounded mb-4" style="height:44px;opacity:.4;"></div>
                            <div class="bg-light rounded mb-2" style="height:14px;width:25%;opacity:.6;"></div>
                            <div class="bg-light rounded mb-4" style="height:44px;opacity:.4;"></div>
                        </div>

                        <form id="paymentsForm" class="d-none">
                            <div class="alert bg-primary bg-opacity-10 border-0 rounded-4 mb-4">
                                <div class="d-flex gap-3">
                                    <i class="fas fa-info-circle text-primary mt-1"></i>
                                    <div class="small fw-600">Securely process credit cards, GCash, Maya, and GrabPay using the PayMongo gateway.</div>
                                </div>
                            </div>
                            <div class="row g-4">
                                <div class="col-12">
                                    <div class="form-check form-switch mb-2">
                                        <input class="form-check-input" type="checkbox" name="paymongo_test_mode" id="ps_test_mode">
                                        <label class="form-check-label fw-800 small text-muted uppercase" for="ps_test_mode">Test Mode (Sandboxing)</label>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label small fw-800 text-muted uppercase">Public Key</label>
                                    <input type="text" name="paymongo_public_key" id="ps_public_key" class="form-control font-monospace" style="border-radius: 10px; padding: 0.7rem 1rem;">
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label small fw-800 text-muted uppercase">Secret Key</label>
                                    <div class="input-group">
                                        <input type="password" name="paymongo_secret_key" id="ps_secret_key" class="form-control font-monospace" style="border-radius: 10px 0 0 10px; padding: 0.7rem 1rem;">
                                        <button class="btn btn-outline-secondary toggle-password" type="button" data-target="#ps_secret_key" style="border-radius: 0 10px 10px 0; border-color: #dee2e6;"><i class="far fa-eye"></i></button>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label small fw-800 text-muted uppercase">Webhook Secret</label>
                                    <input type="text" name="paymongo_webhook_secret" id="ps_webhook_secret" class="form-control font-monospace" placeholder="whsk_..." style="border-radius: 10px; padding: 0.7rem 1rem;">
                                </div>
                                <div class="col-12 mt-4">
                                    <button type="submit" id="paymentsSaveBtn" class="btn btn-primary px-5 fw-700" style="border-radius: 12px; background: var(--primary); border: none;">Activate Gateway</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Security Tab (Enhanced) -->
                <div class="tab-pane fade" id="v-pills-security" role="tabpanel">
                    <div class="card-p border-0 shadow-sm animate-fade-in" style="border-radius: 16px;">
                        <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                            <h5 class="fw-800 text-dark m-0">Security & Access Control</h5>
                            <span id="securityStatusBadge" class="badge bg-success bg-opacity-10 text-success fw-800 uppercase px-3 py-2" style="font-size: 0.65rem;">Live</span>
                        </div>

                        <!-- Skeleton loader -->
                        <div id="securitySkeleton">
                            <div class="row g-4 mb-5">
                                <div class="col-md-6">
                                    <div class="p-4 rounded-4 border bg-light shadow-none" style="height:180px;opacity:.4;"></div>
                                </div>
                                <div class="col-md-6">
                                    <div class="p-4 rounded-4 border bg-light shadow-none" style="height:180px;opacity:.4;"></div>
                                </div>
                            </div>
                            <div class="bg-light rounded mb-2" style="height:14px;width:30%;opacity:.6;"></div>
                            <div class="bg-light rounded mb-4" style="height:44px;opacity:.4;"></div>
                            <div class="bg-light rounded mb-2" style="height:14px;width:25%;opacity:.6;"></div>
                            <div class="bg-light rounded mb-4" style="height:100px;opacity:.4;"></div>
                        </div>

                        <form id="securityForm" class="d-none">
                            <div class="row g-4 mb-5">
                                <div class="col-md-4 text-center">
                                    <div class="p-4 rounded-4 border bg-light h-100">
                                        <i class="fas fa-fingerprint fa-3x text-muted mb-3"></i>
                                        <div class="fw-800 small mb-1">Max Login Attempts</div>
                                        <div class="input-group w-100 mx-auto">
                                            <input type="number" name="security_max_login_attempts" id="ss_max_attempts" class="form-control text-center fw-800" style="border-radius: 10px;">
                                            <span class="input-group-text bg-white small border-0 fw-700">Strikes</span>
                                        </div>
                                        <div class="extra-small text-muted mt-2">Account locks after failed tries.</div>
                                    </div>
                                </div>
                                <div class="col-md-4 text-center">
                                    <div class="p-4 rounded-4 border bg-light h-100">
                                        <i class="fas fa-hourglass-end fa-3x text-muted mb-3"></i>
                                        <div class="fw-800 small mb-1">Session Timeout</div>
                                        <div class="input-group w-100 mx-auto">
                                            <input type="number" name="security_session_timeout" id="ss_session_timeout" class="form-control text-center fw-800" style="border-radius: 10px;">
                                            <span class="input-group-text bg-white small border-0 fw-700">Mins</span>
                                        </div>
                                        <div class="extra-small text-muted mt-2">Auto logout for idle users.</div>
                                    </div>
                                </div>
                                <div class="col-md-4 text-center">
                                    <div class="p-4 rounded-4 border bg-light h-100">
                                        <i class="fas fa-user-lock fa-3x text-muted mb-3"></i>
                                        <div class="fw-800 small mb-1">Lockout Duration</div>
                                        <div class="input-group w-100 mx-auto">
                                            <input type="number" name="security_lockout_time" id="ss_lockout_time" class="form-control text-center fw-800" style="border-radius: 10px;">
                                            <span class="input-group-text bg-white small border-0 fw-700">Mins</span>
                                        </div>
                                        <div class="extra-small text-muted mt-2">Cooldown period after lockout.</div>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label small fw-800 text-muted uppercase">Password Complexity</label>
                                <select name="security_password_complexity" id="ss_password_complexity" class="form-select" style="border-radius: 10px; padding: 0.7rem 1rem;">
                                    <option value="Strong (8+ chars, special symbols, mixed case)">Strong (8+ chars, special symbols, mixed case)</option>
                                    <option value="Medium (6+ chars, numbers)">Medium (6+ chars, numbers)</option>
                                    <option value="Strict (12+ chars, dynamic rotation required)">Strict (12+ chars, dynamic rotation required)</option>
                                </select>
                            </div>

                            <div class="mb-4">
                                <div class="form-check form-switch d-flex justify-content-between p-0">
                                    <label class="fw-800 small text-muted uppercase" for="ss_ip_restrict">Restrict Access by IP Whitelist</label>
                                    <input class="form-check-input" type="checkbox" name="security_ip_restrict" id="ss_ip_restrict">
                                </div>
                                <textarea name="security_ip_whitelist" id="ss_ip_whitelist" class="form-control mt-2" placeholder="Enter IP addresses separated by lines..." rows="3" style="border-radius: 10px; font-size: 0.8rem;"></textarea>
                            </div>

                            <div class="d-flex justify-content-center">
                                <button type="submit" id="securitySaveBtn" class="btn btn-hardening px-5 fw-800 mt-4 d-flex align-items-center justify-content-center gap-2" style="border-radius: 16px; height: 56px; min-width: 280px; max-width: 320px;">
                                    <i class="fas fa-shield-alt text-white"></i>
                                    <span>Force Global Hardening</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Email (SMTP) Settings -->
                <div class="tab-pane fade" id="v-pills-email" role="tabpanel">
                    <div class="card-p border-0 shadow-sm animate-fade-in" style="border-radius: 16px;">
                        <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                            <h5 class="fw-800 text-dark m-0">SMTP Configuration</h5>
                            <span id="emailStatusBadge" class="badge bg-success bg-opacity-10 text-success fw-800 uppercase px-3 py-2" style="font-size: 0.65rem;">Live</span>
                        </div>

                        <!-- Skeleton loader -->
                        <div id="emailSkeleton">
                            <div class="row g-4">
                                <div class="col-md-8">
                                    <div class="bg-light rounded mb-2" style="height:14px;width:30%;opacity:.6;"></div>
                                    <div class="bg-light rounded mb-4" style="height:44px;opacity:.4;"></div>
                                </div>
                                <div class="col-md-4">
                                    <div class="bg-light rounded mb-2" style="height:14px;width:30%;opacity:.6;"></div>
                                    <div class="bg-light rounded mb-4" style="height:44px;opacity:.4;"></div>
                                </div>
                                <div class="col-md-6">
                                    <div class="bg-light rounded mb-2" style="height:14px;width:30%;opacity:.6;"></div>
                                    <div class="bg-light rounded mb-4" style="height:44px;opacity:.4;"></div>
                                </div>
                                <div class="col-md-6">
                                    <div class="bg-light rounded mb-2" style="height:14px;width:30%;opacity:.6;"></div>
                                    <div class="bg-light rounded mb-4" style="height:44px;opacity:.4;"></div>
                                </div>
                                <div class="col-md-6">
                                    <div class="bg-light rounded mb-2" style="height:14px;width:30%;opacity:.6;"></div>
                                    <div class="bg-light rounded mb-4" style="height:44px;opacity:.4;"></div>
                                </div>
                            </div>
                        </div>

                        <form id="emailForm" class="d-none">
                            <div class="row g-4">
                                <div class="col-md-8">
                                    <label class="form-label small fw-800 text-muted uppercase">SMTP Host</label>
                                    <input type="text" name="smtp_host" id="es_host" class="form-control" style="border-radius: 10px; padding: 0.7rem 1rem;">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-800 text-muted uppercase">Port</label>
                                    <input type="number" name="smtp_port" id="es_port" class="form-control" style="border-radius: 10px; padding: 0.7rem 1rem;">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-800 text-muted uppercase">Username</label>
                                    <input type="text" name="smtp_user" id="es_user" class="form-control" style="border-radius: 10px; padding: 0.7rem 1rem;">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-800 text-muted uppercase">Password</label>
                                    <input type="password" name="smtp_pass" id="es_pass" class="form-control" style="border-radius: 10px; padding: 0.7rem 1rem;">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-800 text-muted uppercase">Encryption</label>
                                    <select name="smtp_encryption" id="es_encryption" class="form-select" style="border-radius: 10px; padding: 0.7rem 1rem;">
                                        <option value="TLS">TLS</option>
                                        <option value="SSL">SSL</option>
                                        <option value="None">None</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-800 text-muted uppercase">From Address</label>
                                    <input type="email" name="mail_from_address" id="es_from_address" class="form-control" style="border-radius: 10px; padding: 0.7rem 1rem;">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-800 text-muted uppercase">From Name</label>
                                    <input type="text" name="mail_from_name" id="es_from_name" class="form-control" style="border-radius: 10px; padding: 0.7rem 1rem;">
                                </div>
                                <div class="col-12 mt-4">
                                    <div class="d-flex gap-2">
                                        <button type="submit" id="emailSaveBtn" class="btn btn-primary px-4 fw-700" style="border-radius: 12px; background: var(--primary); border: none;">Save SMTP</button>
                                        <button type="button" id="emailTestBtn" class="btn btn-outline-secondary px-4 fw-700" style="border-radius: 12px; border: 1px solid #dee2e6;">Test Connection</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Integrations Tab -->
                <div class="tab-pane fade" id="v-pills-integrations" role="tabpanel">
                    <div class="card-p border-0 shadow-sm animate-fade-in" style="border-radius: 16px;">
                        <h5 class="fw-800 text-dark mb-4 pb-2 border-bottom">External Integrations</h5>
                        <div class="list-group list-group-flush">
                            <div class="list-group-item px-0 py-4 border-0">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="d-flex gap-3 align-items-center">
                                        <div class="icon-box-sm bg-primary bg-opacity-10 text-primary"><i class="fab fa-slack"></i></div>
                                        <div>
                                            <div class="fw-800 text-dark">Slack Notifications</div>
                                            <div class="extra-small text-muted">Send lead alerts directly to a channel.</div>
                                        </div>
                                    </div>
                                    <button class="btn btn-light btn-sm rounded-3 fw-800 px-3">Connect</button>
                                </div>
                            </div>
                            <div class="list-group-item px-0 py-4 border-0 border-top">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="d-flex gap-3 align-items-center">
                                        <div class="icon-box-sm bg-info bg-opacity-10 text-info"><i class="fab fa-discord"></i></div>
                                        <div>
                                            <div class="fw-800 text-dark">Discord Webhooks</div>
                                            <div class="extra-small text-muted">Real-time sale notifications.</div>
                                        </div>
                                    </div>
                                    <button class="btn btn-light btn-sm rounded-3 fw-800 px-3">Config</button>
                                </div>
                            </div>
                            <div class="list-group-item px-0 py-4 border-0 border-top">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="d-flex gap-3 align-items-center">
                                        <div class="icon-box-sm bg-dark bg-opacity-10 text-dark"><i class="fas fa-key"></i></div>
                                        <div>
                                            <div class="fw-800 text-dark">Developer API Access</div>
                                            <div class="extra-small text-muted">Manage your personal access tokens.</div>
                                        </div>
                                    </div>
                                    <span class="badge bg-success bg-opacity-10 text-success fw-800 uppercase" style="font-size: 0.6rem;">Active</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Backup & Data Tab -->
                <div class="tab-pane fade" id="v-pills-backup" role="tabpanel">
                    <div class="card-p border-0 shadow-sm animate-fade-in" style="border-radius: 16px;">
                        <h5 class="fw-800 text-dark mb-4 pb-2 border-bottom">Database Management</h5>

                        <div class="row g-4">
                            <!-- Download Section -->
                            <div class="col-md-6">
                                <div class="p-4 rounded-4 border bg-light text-center h-100">
                                    <div class="icon-box-lg bg-white shadow-sm mx-auto mb-3" style="width: 64px; height: 64px; border-radius: 20px; display: flex; align-items: center; justify-content: center;">
                                        <i class="fas fa-file-export text-primary fa-lg"></i>
                                    </div>
                                    <div class="fw-800 text-dark mb-1">Export Database</div>
                                    <p class="extra-small text-muted mb-4 px-2">Download a full .sql snapshot of your CRM data and settings.</p>
                                    <a href="<?php echo URLROOT; ?>/settings/downloadBackup" class="btn btn-primary px-4 fw-800 w-100" style="border-radius: 12px; background: var(--primary); border: none;">
                                        <i class="fas fa-download me-2"></i> Download .SQL
                                    </a>
                                </div>
                            </div>

                            <!-- Restore Section -->
                            <div class="col-md-6">
                                <div class="p-4 rounded-4 border bg-white text-center h-100">
                                    <div class="icon-box-lg bg-light mx-auto mb-3" style="width: 64px; height: 64px; border-radius: 20px; display: flex; align-items: center; justify-content: center;">
                                        <i class="fas fa-file-import text-dark fa-lg"></i>
                                    </div>
                                    <div class="fw-800 text-dark mb-1">Restore Database</div>
                                    <p class="extra-small text-muted mb-4 px-2">Upload a previously exported .sql file to restore system state.</p>
                                    <input type="file" id="restoreFileInput" accept=".sql" style="display:none;">
                                    <button type="button" id="restoreBtn" class="btn btn-dark px-4 fw-800 w-100" style="border-radius: 12px; border: none;">
                                        <i class="fas fa-upload me-2"></i> Upload & Restore
                                    </button>
                                    <div id="restoreProgress" class="mt-3" style="display:none;">
                                        <div class="progress" style="height:6px; border-radius:3px;">
                                            <div class="progress-bar bg-success progress-bar-striped progress-bar-animated" style="width:100%;"></div>
                                        </div>
                                        <div class="extra-small text-muted mt-2">Restoring... Please do not close the tab.</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Policy Settings -->
                        <div class="mt-5 pt-2">
                            <h6 class="fw-800 text-dark mb-4 uppercase small text-muted letter-spacing-1">Backup Policies</h6>
                            <div id="backupSkeleton">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="bg-light rounded" style="height:80px;opacity:.4;"></div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="bg-light rounded" style="height:80px;opacity:.4;"></div>
                                    </div>
                                </div>
                            </div>

                            <form id="backupForm" class="d-none">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="p-3 border rounded-4 bg-white">
                                            <label class="fw-800 small text-dark mb-1 d-block">Auto-Backup Frequency</label>
                                            <select name="backup_frequency" id="bs_frequency" class="form-select border-0 bg-light fw-700" style="border-radius: 8px;">
                                                <option value="Daily at 00:00">Daily at 00:00</option>
                                                <option value="Weekly (Sunday)">Weekly (Sunday)</option>
                                                <option value="Monthly">Monthly</option>
                                                <option value="Disabled">Disabled</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="p-3 border rounded-4 bg-white d-flex justify-content-between align-items-center h-100">
                                            <div>
                                                <div class="fw-800 small text-dark mb-0">Cloud Storage</div>
                                                <div class="extra-small text-muted">Sync backups to AWS S3 bucket.</div>
                                            </div>
                                            <div class="form-check form-switch m-0">
                                                <input class="form-check-input" type="checkbox" name="backup_cloud_storage" id="bs_cloud_storage">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 mt-4">
                                        <button type="submit" id="backupSaveBtn" class="btn btn-light fw-800 px-4" style="border-radius: 10px; border: 1px solid #dee2e6;">Save Backup Preferences</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- System Control Tab (Maintenance Mode) -->
                <div class="tab-pane fade" id="v-pills-system" role="tabpanel">
                    <div class="card-p border-0 shadow-sm animate-fade-in" style="border-radius: 16px;">
                        <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                            <h5 class="fw-800 text-dark m-0">System & Maintenance</h5>
                            <span id="systemStatusBadge" class="badge bg-success bg-opacity-10 text-success fw-800 uppercase px-3 py-2" style="font-size: 0.65rem;">Normal</span>
                        </div>

                        <!-- Skeleton loader -->
                        <div id="systemSkeleton">
                            <div class="bg-light rounded mb-4" style="height:80px;opacity:.4;"></div>
                            <div class="bg-light rounded mb-2" style="height:14px;width:30%;opacity:.6;"></div>
                            <div class="bg-light rounded mb-4" style="height:44px;opacity:.4;"></div>
                            <div class="bg-light rounded mb-4" style="height:60px;opacity:.4;"></div>
                        </div>

                        <form id="systemForm" class="d-none">
                            <div class="p-4 rounded-4 border mb-4" style="background: #FFF5F5; border-color: #FED7D7 !important;">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="d-flex gap-3 align-items-center">
                                        <div class="icon-box-sm bg-danger bg-opacity-10 text-danger"><i class="fas fa-tools"></i></div>
                                        <div>
                                            <div class="fw-800 text-dark">Maintenance Mode</div>
                                            <p class="extra-small text-muted m-0">The app will only be accessible by super administrators.</p>
                                        </div>
                                    </div>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input mt-1" type="checkbox" name="maintenance_mode" id="sys_maintenance_mode" style="width: 3.5em; height: 1.75em;">
                                    </div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label small fw-800 text-muted uppercase">Admin Login URL (Hardened)</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-muted small fw-700 border-0">/auth/</span>
                                    <input type="text" name="admin_login_url" id="sys_admin_url" class="form-control" style="border-radius: 0 10px 10px 0;">
                                </div>
                            </div>

                            <div class="p-3 border rounded-4 bg-light d-flex justify-content-between align-items-center mb-4">
                                <div>
                                    <div class="fw-800 small text-dark">Debug Mode</div>
                                    <div class="extra-small text-muted">Enable verbose error reporting.</div>
                                </div>
                                <div class="form-check form-switch m-0">
                                    <input class="form-check-input" type="checkbox" name="debug_mode" id="sys_debug_mode">
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mt-5 pt-3 border-top">
                                <button type="button" id="systemCacheBtn" class="btn btn-outline-danger px-4 fw-700 border-0 hover-danger" style="border-radius: 12px;">Clear System Cache</button>
                                <button type="submit" id="systemSaveBtn" class="btn btn-dark px-5 fw-700" style="border-radius: 12px; border: none;">Apply System Changes</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Branding Settings -->
                <div class="tab-pane fade" id="v-pills-branding" role="tabpanel">
                    <div class="card-p border-0 shadow-sm animate-fade-in" style="border-radius: 16px;">
                        <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                            <h5 class="fw-800 text-dark m-0">Visual Identity</h5>
                            <span id="brandingStatusBadge" class="badge bg-success bg-opacity-10 text-success fw-800 uppercase px-3 py-2" style="font-size: 0.65rem;">Live</span>
                        </div>

                        <!-- Skeleton loader -->
                        <div id="brandingSkeleton">
                            <div class="row g-4">
                                <div class="col-md-4 text-center">
                                    <div class="bg-light rounded-4 mx-auto mb-3" style="width:120px;height:120px;opacity:.4;"></div>
                                    <div class="bg-light rounded mx-auto" style="height:32px;width:80%;opacity:.5;"></div>
                                </div>
                                <div class="col-md-8">
                                    <div class="bg-light rounded mb-3" style="height:14px;width:30%;opacity:.6;"></div>
                                    <div class="d-flex gap-2 mb-4">
                                        <div class="bg-light rounded" style="width:32px;height:32px;opacity:.4;"></div>
                                        <div class="bg-light rounded" style="width:32px;height:32px;opacity:.4;"></div>
                                        <div class="bg-light rounded" style="width:32px;height:32px;opacity:.4;"></div>
                                        <div class="bg-light rounded" style="width:32px;height:32px;opacity:.4;"></div>
                                        <div class="bg-light rounded" style="width:32px;height:32px;opacity:.4;"></div>
                                        <div class="bg-light rounded" style="width:32px;height:32px;opacity:.4;"></div>
                                    </div>
                                    <div class="bg-light rounded mb-2" style="height:14px;width:25%;opacity:.6;"></div>
                                    <div class="bg-light rounded mb-4" style="height:44px;opacity:.4;"></div>
                                    <div class="bg-light rounded mb-2" style="height:14px;width:20%;opacity:.6;"></div>
                                    <div class="bg-light rounded mb-4" style="height:44px;opacity:.4;"></div>
                                    <div class="bg-light rounded" style="height:44px;width:40%;opacity:.5;"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Hidden file input -->
                        <input type="file" id="brandingLogoInput" accept="image/png,image/jpeg,image/svg+xml,image/webp" style="display:none;">

                        <!-- Actual form (hidden until loaded) -->
                        <form id="brandingForm" class="d-none">
                            <input type="hidden" id="bs_brand_color" name="brand_color" value="#0EA5E9">
                            <div class="row g-4 align-items-start">

                                <!-- Logo Column -->
                                <div class="col-md-4 text-center">
                                    <label class="form-label small fw-800 text-muted uppercase d-block mb-3">App Logo</label>
                                    <div id="brandingLogoPreviewWrap" class="mx-auto shadow-sm rounded-4 mb-3 d-flex align-items-center justify-content-center overflow-hidden" style="background: var(--bg-light); width: 120px; height: 120px; position: relative;">
                                        <i id="brandingLogoPlaceholder" class="fas fa-bolt fa-3x text-primary animate-pulse"></i>
                                        <img id="brandingLogoPreview" src="" alt="Logo" style="display:none; width:100%; height:100%; object-fit:contain; border-radius:16px;">
                                    </div>
                                    <button type="button" id="brandingUploadBtn" class="btn btn-light btn-sm fw-800 border-0 px-3 mb-2" style="border-radius: 8px;">
                                        <i class="fas fa-upload me-1"></i> Upload Logo
                                    </button>
                                    <div id="brandingLogoHint" class="extra-small text-muted">PNG, JPG, SVG, WebP — max 2MB</div>
                                    <div id="brandingLogoProgress" class="mt-2" style="display:none;">
                                        <div class="progress" style="height:4px; border-radius:4px;">
                                            <div class="progress-bar bg-primary progress-bar-striped progress-bar-animated" style="width:100%;"></div>
                                        </div>
                                        <div class="extra-small text-muted mt-1">Uploading...</div>
                                    </div>
                                </div>

                                <!-- Settings Column -->
                                <div class="col-md-8">
                                    <div class="mb-4">
                                        <label class="form-label small fw-800 text-muted uppercase">Brand Color Identity</label>
                                        <div class="d-flex gap-2 flex-wrap mt-2" id="colorSwatches">
                                            <div class="color-swatch" data-color="#0EA5E9" data-name="Aqua Blue" style="background: #0EA5E9;" title="Aqua Blue"></div>
                                            <div class="color-swatch" data-color="#6366F1" data-name="Indigo" style="background: #6366F1;" title="Indigo"></div>
                                            <div class="color-swatch" data-color="#F43F5E" data-name="Rose" style="background: #F43F5E;" title="Rose"></div>
                                            <div class="color-swatch" data-color="#10B981" data-name="Emerald" style="background: #10B981;" title="Emerald"></div>
                                            <div class="color-swatch" data-color="#F59E0B" data-name="Amber" style="background: #F59E0B;" title="Amber"></div>
                                            <div class="color-swatch" data-color="#1E293B" data-name="Slate" style="background: #1E293B;" title="Slate"></div>
                                            <div class="color-swatch color-swatch-custom" data-color="" data-name="Custom" style="background: linear-gradient(135deg,#f00,#0f0,#00f); border: 2px dashed #ccc;" title="Custom Color">
                                                <input type="color" id="customColorPicker" style="opacity:0;position:absolute;width:32px;height:32px;cursor:pointer; border:none;" value="#0EA5E9">
                                            </div>
                                        </div>
                                        <div class="extra-small text-muted mt-2">Selected: <strong id="selectedColorLabel">Aqua Blue (#0EA5E9)</strong></div>
                                    </div>
                                    <div class="mb-4">
                                        <label class="form-label small fw-800 text-muted uppercase">App Name / Brand</label>
                                        <input type="text" name="brand_name" id="bs_brand_name" class="form-control" placeholder="e.g. Royal CRM" style="border-radius: 10px; padding: 0.7rem 1rem;">
                                    </div>
                                    <div class="mb-4">
                                        <label class="form-label small fw-800 text-muted uppercase">Tagline</label>
                                        <input type="text" name="brand_tagline" id="bs_brand_tagline" class="form-control" placeholder="e.g. Powering your client relationships" style="border-radius: 10px; padding: 0.7rem 1rem;">
                                    </div>
                                    <div class="mb-4">
                                        <label class="form-label small fw-800 text-muted uppercase">Interface Mode</label>
                                        <div class="p-3 border rounded-4 d-flex justify-content-between align-items-center">
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="icon-box-sm bg-light text-muted"><i class="far fa-sun"></i></div>
                                                <div>
                                                    <div class="fw-700 small">Light Mode</div>
                                                    <div class="extra-small text-muted">Currently active theme</div>
                                                </div>
                                            </div>
                                            <span class="badge bg-success bg-opacity-10 text-success fw-800 uppercase" style="font-size: 0.6rem;">Active</span>
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-primary px-5 fw-700" id="brandingSaveBtn" style="border-radius: 12px; background: var(--primary); border: none;">
                                        <i class="fas fa-save me-2"></i>Save Branding
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Notifications Tab -->
                <div class="tab-pane fade" id="v-pills-notifications" role="tabpanel">
                    <div class="card-p border-0 shadow-sm animate-fade-in" style="border-radius: 16px;">
                        <h5 class="fw-800 text-dark mb-4 pb-2 border-bottom">Communication Preferences</h5>

                        <!-- Skeleton loader -->
                        <div id="notificationsSkeleton">
                            <div class="row g-3 mb-5">
                                <div class="col-md-4">
                                    <div class="p-4 rounded-4 border bg-light h-100" style="height:120px;opacity:.4;"></div>
                                </div>
                                <div class="col-md-4">
                                    <div class="p-4 rounded-4 border bg-light h-100" style="height:120px;opacity:.4;"></div>
                                </div>
                                <div class="col-md-4">
                                    <div class="p-4 rounded-4 border bg-light h-100" style="height:120px;opacity:.4;"></div>
                                </div>
                            </div>
                            <div class="bg-light rounded mb-3" style="height:14px;width:30%;opacity:.6;"></div>
                            <div class="bg-light rounded mb-3" style="height:60px;opacity:.4;"></div>
                            <div class="bg-light rounded mb-3" style="height:60px;opacity:.4;"></div>
                            <div class="bg-light rounded" style="height:44px;width:150px;opacity:.5;"></div>
                        </div>

                        <form id="notificationsForm" class="d-none">
                            <div class="mb-5">
                                <label class="form-label small fw-800 text-muted uppercase mb-3">Delivery Channels</label>
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <div class="p-3 border rounded-4 text-center bg-light">
                                            <i class="far fa-envelope fa-2x text-primary mb-2"></i>
                                            <div class="fw-800 small text-dark">Email Alerts</div>
                                            <div class="form-check form-switch d-flex justify-content-center mt-2">
                                                <input class="form-check-input" type="checkbox" name="notify_email" id="ns_email">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="p-3 border rounded-4 text-center bg-light">
                                            <i class="far fa-bell fa-2x text-warning mb-2"></i>
                                            <div class="fw-800 small text-dark">Push Notifications</div>
                                            <div class="form-check form-switch d-flex justify-content-center mt-2">
                                                <input class="form-check-input" type="checkbox" name="notify_push" id="ns_push">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="p-3 border rounded-4 text-center bg-light">
                                            <i class="fas fa-mobile-alt fa-2x text-success mb-2"></i>
                                            <div class="fw-800 small text-dark">SMS Notifications</div>
                                            <div class="form-check form-switch d-flex justify-content-center mt-2">
                                                <input class="form-check-input" type="checkbox" name="notify_sms" id="ns_sms">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label small fw-800 text-muted uppercase mb-3">Activity Notifications</label>
                                <div class="list-group list-group-flush">
                                    <div class="list-group-item px-0 py-3 d-flex justify-content-between align-items-center border-0 border-top">
                                        <div>
                                            <div class="fw-700 text-dark small">New Lead Assignment</div>
                                            <div class="extra-small text-muted">Notify me when a new lead is assigned to my account.</div>
                                        </div>
                                        <div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="notify_new_lead" id="ns_new_lead"></div>
                                    </div>
                                    <div class="list-group-item px-0 py-3 d-flex justify-content-between align-items-center border-0 border-top">
                                        <div>
                                            <div class="fw-700 text-dark small">Invoice Payment Success</div>
                                            <div class="extra-small text-muted">Get alerts for every successful payment through PayMongo.</div>
                                        </div>
                                        <div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="notify_invoice_paid" id="ns_invoice_paid"></div>
                                    </div>
                                    <div class="list-group-item px-0 py-3 d-flex justify-content-between align-items-center border-0 border-top">
                                        <div>
                                            <div class="fw-700 text-dark small">Project Deadline Warnings</div>
                                            <div class="extra-small text-muted">Alert me 24 hours before a project reaches its due date.</div>
                                        </div>
                                        <div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="notify_deadline_warning" id="ns_deadline"></div>
                                    </div>
                                    <div class="list-group-item px-0 py-3 d-flex justify-content-between align-items-center border-0 border-top">
                                        <div>
                                            <div class="fw-700 text-dark small">System Maintenance</div>
                                            <div class="extra-small text-muted">Updates regarding scheduled maintenance and downtime.</div>
                                        </div>
                                        <div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="notify_system_maintenance" id="ns_maintenance"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4 pt-3 border-top">
                                <button type="submit" id="notificationsSaveBtn" class="btn btn-primary px-5 fw-700" style="border-radius: 12px; border: none; background: var(--primary);">Update Notifications</button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<style>
    /* Tabs Styling */
    .nav-pills .nav-link {
        color: #64748B;
        font-weight: 700;
        font-size: 0.9rem;
    }

    .nav-pills .nav-link:hover {
        background: #F8FAFC;
        color: var(--primary);
    }

    .nav-pills .nav-link.active {
        background: var(--primary-soft) !important;
        color: var(--primary) !important;
        box-shadow: none;
    }

    /* Color Swatches */
    .color-swatch {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        cursor: pointer;
        border: 2px solid transparent;
        transition: all 0.2s;
    }

    .color-swatch:hover {
        transform: scale(1.1);
    }

    .color-swatch.active {
        border-color: #000;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    .uppercase {
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    /* Animations */
    @keyframes bounce {

        0%,
        100% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(-10px);
        }
    }

    .animate-bounce {
        animation: bounce 2s infinite;
    }

    .animate-pulse {
        animation: pulse-soft 2s infinite;
    }

    @keyframes pulse-soft {

        0%,
        100% {
            opacity: 1;
            transform: scale(1);
        }

        50% {
            opacity: 0.8;
            transform: scale(0.95);
        }
    }
</style>

<script>
    $(document).ready(function() {
        const URLROOT = '<?php echo URLROOT; ?>';
        let generalLoaded = false;

        // ─── General Settings ──────────────────────────────────────────────────────
        function loadGeneralSettings() {
            if (generalLoaded) return;
            $.getJSON(URLROOT + '/settings/getGeneral', function(res) {
                if (!res.success) return;
                const s = res.settings;

                $('#gs_company_name').val(s.company_name || '');
                $('#gs_app_name').val(s.app_name || '');
                $('#gs_system_email').val(s.system_email || '');
                $('#gs_company_phone').val(s.company_phone || '');
                $('#gs_company_address').val(s.company_address || '');
                $('#gs_timezone').val(s.timezone || 'Asia/Manila');
                $('#gs_currency').val(s.currency || 'PHP');
                $('#gs_date_format').val(s.date_format || 'M d, Y');

                $('#generalSkeleton').fadeOut(200, function() {
                    $('#generalForm').removeClass('d-none').hide().fadeIn(300);
                });
                generalLoaded = true;
            }).fail(function() {
                $('#generalSkeleton').html('<p class="text-danger small fw-700">Failed to load settings. Refresh and try again.</p>');
            });
        }

        $('#generalForm').on('submit', function(e) {
            e.preventDefault();
            const btn = $('#generalSaveBtn');
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Saving...');

            $.ajax({
                url: URLROOT + '/settings/saveGeneral',
                type: 'POST',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(res) {
                    btn.prop('disabled', false).html('<i class="fas fa-save me-2"></i>Save Changes');
                    if (res.success) {
                        showAlert(res.message, 'success', 'Settings Saved');
                        $('#generalStatusBadge').text('Saved ✓');
                    } else {
                        showAlert(res.message, 'error', 'Save Failed');
                    }
                },
                error: function(xhr) {
                    btn.prop('disabled', false).html('<i class="fas fa-save me-2"></i>Save Changes');
                    showAlert('Something went wrong. Check console for details.', 'error', 'Error');
                    console.error('Settings save error:', xhr.responseText);
                }
            });
        });

        // ─── Tab Persistence ───────────────────────────────────────────────────────
        const activeTab = localStorage.getItem('activeSettingsTab');
        if (activeTab && activeTab !== '#v-pills-general') {
            const tabBtn = $(`button[data-bs-target="${activeTab}"]`);
            if (tabBtn.length) {
                // We use a small timeout to ensure Bootstrap is fully ready
                setTimeout(() => {
                    const tab = new bootstrap.Tab(tabBtn[0]);
                    tab.show();
                }, 100);
            }
        } else {
            loadGeneralSettings();
        }

        // Listen for tab changes
        $('button[data-bs-toggle="pill"]').on('shown.bs.tab', function(e) {
            const target = $(e.target).data('bs-target');
            localStorage.setItem('activeSettingsTab', target);

            if (target === '#v-pills-general') {
                loadGeneralSettings();
            }
        });

        // ─── Branding Settings ─────────────────────────────────────────────────────
        const BRAND_COLORS = {
            '#0EA5E9': 'Aqua Blue',
            '#6366F1': 'Indigo',
            '#F43F5E': 'Rose',
            '#10B981': 'Emerald',
            '#F59E0B': 'Amber',
            '#1E293B': 'Slate',
        };

        function setActiveSwatch(hex) {
            hex = hex.toUpperCase();
            $('#colorSwatches .color-swatch:not(.color-swatch-custom)').removeClass('active');
            const $match = $('#colorSwatches .color-swatch[data-color="' + hex + '"], #colorSwatches .color-swatch[data-color="' + hex.toLowerCase() + '"]').first();
            if ($match.length) {
                $match.addClass('active');
            } else {
                // custom colour – mark custom swatch active
                $('.color-swatch-custom').addClass('active');
                $('#customColorPicker').val(hex.toLowerCase());
            }
            const name = BRAND_COLORS[hex] || BRAND_COLORS[hex.toLowerCase()] || 'Custom';
            $('#selectedColorLabel').text(name + ' (' + hex + ')');
            $('#bs_brand_color').val(hex);
        }

        function loadBrandingSettings() {
            $.getJSON(URLROOT + '/settings/getBranding', function(res) {
                if (!res.success) return;
                const s = res.settings;

                $('#bs_brand_name').val(s.brand_name || '');
                $('#bs_brand_tagline').val(s.brand_tagline || '');

                const color = s.brand_color || '#0EA5E9';
                setActiveSwatch(color);

                // Logo
                if (s.brand_logo) {
                    $('#brandingLogoPreview').attr('src', URLROOT + '/' + s.brand_logo).show();
                    $('#brandingLogoPlaceholder').hide();
                }

                $('#brandingSkeleton').fadeOut(200, function() {
                    $('#brandingForm').removeClass('d-none').hide().fadeIn(300);
                });
            }).fail(function() {
                $('#brandingSkeleton').html('<p class="text-danger small fw-700">Failed to load branding. Refresh and try again.</p>');
            });
        }

        // Swatch click
        $(document).on('click', '#colorSwatches .color-swatch:not(.color-swatch-custom)', function() {
            setActiveSwatch($(this).data('color'));
        });

        // Custom colour picker
        $('#customColorPicker').on('input change', function() {
            const hex = $(this).val();
            $('.color-swatch-custom').addClass('active').css('background', hex);
            $('#colorSwatches .color-swatch:not(.color-swatch-custom)').removeClass('active');
            $('#selectedColorLabel').text('Custom (' + hex + ')');
            $('#bs_brand_color').val(hex);
        });

        // Upload button triggers hidden file input
        $('#brandingUploadBtn').on('click', function() {
            $('#brandingLogoInput').trigger('click');
        });

        // File selected → upload immediately
        $('#brandingLogoInput').on('change', function() {
            const file = this.files[0];
            if (!file) return;

            if (file.size > 2 * 1024 * 1024) {
                showAlert('Logo file must be under 2MB.', 'error', 'File Too Large');
                return;
            }

            const fd = new FormData();
            fd.append('logo', file);

            $('#brandingLogoProgress').show();
            $('#brandingUploadBtn').prop('disabled', true);

            $.ajax({
                url: URLROOT + '/settings/uploadLogo',
                type: 'POST',
                data: fd,
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function(res) {
                    $('#brandingLogoProgress').hide();
                    $('#brandingUploadBtn').prop('disabled', false);
                    if (res.success) {
                        $('#brandingLogoPreview').attr('src', res.url).show();
                        $('#brandingLogoPlaceholder').hide();
                        showAlert('Logo uploaded successfully.', 'success', 'Logo Updated');
                        $('#brandingStatusBadge').text('Unsaved changes');
                    } else {
                        showAlert(res.message, 'error', 'Upload Failed');
                    }
                },
                error: function(xhr) {
                    $('#brandingLogoProgress').hide();
                    $('#brandingUploadBtn').prop('disabled', false);
                    showAlert('Upload failed. Check console for details.', 'error', 'Error');
                    console.error('Logo upload error:', xhr.responseText);
                }
            });

            // Reset so same file can be re-selected
            $(this).val('');
        });

        // Save branding form
        $('#brandingForm').on('submit', function(e) {
            e.preventDefault();
            const btn = $('#brandingSaveBtn');
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Saving...');

            $.ajax({
                url: URLROOT + '/settings/saveBranding',
                type: 'POST',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(res) {
                    btn.prop('disabled', false).html('<i class="fas fa-save me-2"></i>Save Branding');
                    if (res.success) {
                        showAlert(res.message, 'success', 'Branding Saved');
                        $('#brandingStatusBadge').text('Saved ✓').removeClass('text-warning').addClass('text-success');
                    } else {
                        showAlert(res.message, 'error', 'Save Failed');
                    }
                },
                error: function(xhr) {
                    btn.prop('disabled', false).html('<i class="fas fa-save me-2"></i>Save Branding');
                    showAlert('Something went wrong. Check console for details.', 'error', 'Error');
                    console.error('Branding save error:', xhr.responseText);
                }
            });
        });

        // Load branding when tab is shown (lazy: only first time)
        let brandingLoaded = false;
        $('button[data-bs-target="#v-pills-branding"]').on('shown.bs.tab', function() {
            if (!brandingLoaded) {
                brandingLoaded = true;
                loadBrandingSettings();
            }
        });

        // ─── Security Settings ─────────────────────────────────────────────────────
        function loadSecuritySettings() {
            $.getJSON(URLROOT + '/settings/getSecurity', function(res) {
                if (!res.success) return;
                const s = res.settings;

                $('#ss_max_attempts').val(s.security_max_login_attempts || '5');
                $('#ss_session_timeout').val(s.security_session_timeout || '30');
                $('#ss_password_complexity').val(s.security_password_complexity || 'Strong (8+ chars, special symbols, mixed case)');
                $('#ss_ip_whitelist').val(s.security_ip_whitelist || '');
                $('#ss_ip_restrict').prop('checked', s.security_ip_restrict === '1');
                $('#ss_lockout_time').val(s.security_lockout_time || '30');

                $('#securitySkeleton').fadeOut(200, function() {
                    $('#securityForm').removeClass('d-none').hide().fadeIn(300);
                });
            }).fail(function() {
                $('#securitySkeleton').html('<p class="text-danger small fw-700">Failed to load security settings. Refresh and try again.</p>');
            });
        }

        $('#securityForm').on('submit', function(e) {
            e.preventDefault();
            const btn = $('#securitySaveBtn');
            const span = btn.find('span');
            const icon = btn.find('i');
            
            btn.addClass('processing').prop('disabled', true);
            icon.removeClass('fa-shield-alt').addClass('fa-spinner fa-spin');
            
            const steps = [
                "Encrypting Session Tokens...",
                "Hardening IP Firewalls...",
                "Applying RSA Policies...",
                "Optimizing Hash Salts...",
                "Force Global Hardening Complete"
            ];
            
            let currentStep = 0;
            const stepInterval = setInterval(() => {
                if (currentStep < steps.length - 1) {
                    span.fadeOut(100, function() {
                        $(this).text(steps[currentStep]).fadeIn(100);
                    });
                    currentStep++;
                }
            }, 800);

            $.ajax({
                url: URLROOT + '/settings/saveSecurity',
                type: 'POST',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(res) {
                    clearInterval(stepInterval);
                    setTimeout(() => {
                        btn.removeClass('processing').prop('disabled', false);
                        icon.removeClass('fa-spinner fa-spin').addClass('fa-shield-alt');
                        span.text('Force Global Hardening');
                        
                        if (res.success) {
                            showAlert(res.message, 'success', 'Security Hardened');
                            $('#securityStatusBadge').text('Saved ✓').removeClass('text-warning').addClass('text-success');
                        } else {
                            showAlert(res.message, 'error', 'Action Failed');
                        }
                    }, 500);
                },
                error: function(xhr) {
                    clearInterval(stepInterval);
                    btn.removeClass('processing').prop('disabled', false);
                    icon.removeClass('fa-spinner fa-spin').addClass('fa-shield-alt');
                    span.text('Force Global Hardening');
                    showAlert('Something went wrong. Check console for details.', 'error', 'Error');
                    console.error('Security save error:', xhr.responseText);
                }
            });
        });

        // Load security when tab is shown
        let securityLoaded = false;
        $('button[data-bs-target="#v-pills-security"]').on('shown.bs.tab', function() {
            if (!securityLoaded) {
                securityLoaded = true;
                loadSecuritySettings();
            }
        });

        // ─── SMTP & Email Settings ──────────────────────────────────────────────────
        function loadEmailSettings() {
            $.getJSON(URLROOT + '/settings/getEmail', function(res) {
                if (!res.success) return;
                const s = res.settings;

                $('#es_host').val(s.smtp_host || '');
                $('#es_port').val(s.smtp_port || '');
                $('#es_user').val(s.smtp_user || '');
                $('#es_pass').val(s.smtp_pass || '');
                $('#es_encryption').val(s.smtp_encryption || 'TLS');
                $('#es_from_address').val(s.mail_from_address || '');
                $('#es_from_name').val(s.mail_from_name || '');

                $('#emailSkeleton').fadeOut(200, function() {
                    $('#emailForm').removeClass('d-none').hide().fadeIn(300);
                });
            }).fail(function() {
                $('#emailSkeleton').html('<p class="text-danger small fw-700">Failed to load email settings. Refresh and try again.</p>');
            });
        }

        $('#emailForm').on('submit', function(e) {
            e.preventDefault();
            const btn = $('#emailSaveBtn');
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Saving...');

            $.ajax({
                url: URLROOT + '/settings/saveEmail',
                type: 'POST',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(res) {
                    btn.prop('disabled', false).html('Save SMTP');
                    if (res.success) {
                        showAlert(res.message, 'success', 'Email Configured');
                        $('#emailStatusBadge').text('Saved ✓').removeClass('text-warning').addClass('text-success');
                    } else {
                        showAlert(res.message, 'error', 'Save Failed');
                    }
                },
                error: function(xhr) {
                    btn.prop('disabled', false).html('Save SMTP');
                    showAlert('Something went wrong. Check console for details.', 'error', 'Error');
                    console.error('Email save error:', xhr.responseText);
                }
            });
        });

        $('#emailTestBtn').on('click', function() {
            showAlert('SMTP testing is not implemented yet.', 'info', 'Coming Soon');
        });

        // Load email when tab is shown
        let emailLoaded = false;
        $('button[data-bs-target="#v-pills-email"]').on('shown.bs.tab', function() {
            if (!emailLoaded) {
                emailLoaded = true;
                loadEmailSettings();
            }
        });

        // ─── Payment Settings ──────────────────────────────────────────────────────
        function loadPaymentSettings() {
            $.getJSON(URLROOT + '/settings/getPayments', function(res) {
                if (!res.success) return;
                const s = res.settings;

                $('#ps_test_mode').prop('checked', s.paymongo_test_mode === '1');
                $('#ps_public_key').val(s.paymongo_public_key || '');
                $('#ps_secret_key').val(s.paymongo_secret_key || '');
                $('#ps_webhook_secret').val(s.paymongo_webhook_secret || '');

                $('#paymentsSkeleton').fadeOut(200, function() {
                    $('#paymentsForm').removeClass('d-none').hide().fadeIn(300);
                });
            }).fail(function() {
                $('#paymentsSkeleton').html('<p class="text-danger small fw-700">Failed to load payment settings. Refresh and try again.</p>');
            });
        }

        $('#paymentsForm').on('submit', function(e) {
            e.preventDefault();
            const btn = $('#paymentsSaveBtn');
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Activating...');

            $.ajax({
                url: URLROOT + '/settings/savePayments',
                type: 'POST',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(res) {
                    btn.prop('disabled', false).html('Activate Gateway');
                    if (res.success) {
                        showAlert(res.message, 'success', 'Payments Ready');
                        $('#paymentsStatusBadge').text('Saved ✓').removeClass('text-warning').addClass('text-success');
                    } else {
                        showAlert(res.message, 'error', 'Activation Failed');
                    }
                },
                error: function(xhr) {
                    btn.prop('disabled', false).html('Activate Gateway');
                    showAlert('Something went wrong. Check console for details.', 'error', 'Error');
                    console.error('Payments save error:', xhr.responseText);
                }
            });
        });

        $(document).on('click', '.toggle-password', function() {
            const target = $($(this).data('target'));
            const type = target.attr('type') === 'password' ? 'text' : 'password';
            target.attr('type', type);
            $(this).find('i').toggleClass('fa-eye fa-eye-slash');
        });

        // Load payments when tab is shown
        let paymentsLoaded = false;
        $('button[data-bs-target="#v-pills-payments"]').on('shown.bs.tab', function() {
            if (!paymentsLoaded) {
                paymentsLoaded = true;
                loadPaymentSettings();
            }
        });

        // ─── System Settings ───────────────────────────────────────────────────────
        function loadSystemSettings() {
            $.getJSON(URLROOT + '/settings/getSystem', function(res) {
                if (!res.success) return;
                const s = res.settings;

                $('#sys_maintenance_mode').prop('checked', s.maintenance_mode === '1');
                $('#sys_admin_url').val(s.admin_login_url || 'admin-secure-portal');
                $('#sys_debug_mode').prop('checked', s.debug_mode === '1');

                if (s.maintenance_mode === '1') {
                    $('#systemStatusBadge').text('Maintenance').removeClass('bg-success bg-opacity-10 text-success').addClass('bg-danger bg-opacity-10 text-danger');
                } else {
                    $('#systemStatusBadge').text('Normal').removeClass('bg-danger bg-opacity-10 text-danger').addClass('bg-success bg-opacity-10 text-success');
                }

                $('#systemSkeleton').fadeOut(200, function() {
                    $('#systemForm').removeClass('d-none').hide().fadeIn(300);
                });
            }).fail(function() {
                $('#systemSkeleton').html('<p class="text-danger small fw-700">Failed to load system settings. Refresh and try again.</p>');
            });
        }

        $('#systemForm').on('submit', function(e) {
            e.preventDefault();
            const btn = $('#systemSaveBtn');
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Applying...');

            $.ajax({
                url: URLROOT + '/settings/saveSystem',
                type: 'POST',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(res) {
                    btn.prop('disabled', false).html('Apply System Changes');
                    if (res.success) {
                        showAlert(res.message, 'success', 'System Updated');
                        const isMaint = $('#sys_maintenance_mode').is(':checked');
                        if (isMaint) {
                            $('#systemStatusBadge').text('Maintenance').removeClass('bg-success bg-opacity-10 text-success').addClass('bg-danger bg-opacity-10 text-danger');
                        } else {
                            $('#systemStatusBadge').text('Normal').removeClass('bg-danger bg-opacity-10 text-danger').addClass('bg-success bg-opacity-10 text-success');
                        }
                    } else {
                        showAlert(res.message, 'error', 'Save Failed');
                    }
                },
                error: function(xhr) {
                    btn.prop('disabled', false).html('Apply System Changes');
                    showAlert('Something went wrong. Check console for details.', 'error', 'Error');
                    console.error('System save error:', xhr.responseText);
                }
            });
        });

        $('#systemCacheBtn').on('click', function() {
            showAlert('System cache cleared successfully.', 'success', 'Cache Cleared');
        });

        // Load system when tab is shown
        let systemLoaded = false;
        $('button[data-bs-target="#v-pills-system"]').on('shown.bs.tab', function() {
            if (!systemLoaded) {
                systemLoaded = true;
                loadSystemSettings();
            }
        });

        // ─── Backup & Restore ──────────────────────────────────────────────────────
        function loadBackupSettings() {
            $.getJSON(URLROOT + '/settings/getBackup', function(res) {
                if (!res.success) return;
                const s = res.settings;

                $('#bs_frequency').val(s.backup_frequency || 'Weekly (Sunday)');
                $('#bs_cloud_storage').prop('checked', s.backup_cloud_storage === '1');

                $('#backupSkeleton').fadeOut(200, function() {
                    $('#backupForm').removeClass('d-none').hide().fadeIn(300);
                });
            }).fail(function() {
                $('#backupSkeleton').html('<p class="text-danger small fw-700">Failed to load backup settings.</p>');
            });
        }

        $('#backupForm').on('submit', function(e) {
            e.preventDefault();
            const btn = $('#backupSaveBtn');
            btn.prop('disabled', true).text('Saving...');

            $.ajax({
                url: URLROOT + '/settings/saveBackup',
                type: 'POST',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(res) {
                    btn.prop('disabled', false).text('Save Backup Preferences');
                    if (res.success) {
                        showAlert(res.message, 'success', 'Policy Updated');
                    } else {
                        showAlert(res.message, 'error', 'Error');
                    }
                }
            });
        });

        $('#restoreBtn').on('click', function() {
            $('#restoreFileInput').click();
        });

        $('#restoreFileInput').on('change', function() {
            const file = this.files[0];
            if (!file) return;

            if (!confirm('WARNING: Restoring the database will overwrite all current data. Are you absolutely sure?')) {
                this.value = '';
                return;
            }

            const formData = new FormData();
            formData.append('backup_file', file);

            $('#restoreBtn').prop('disabled', true);
            $('#restoreProgress').fadeIn();

            $.ajax({
                url: URLROOT + '/settings/restoreBackup',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function(res) {
                    $('#restoreProgress').fadeOut();
                    $('#restoreBtn').prop('disabled', false);
                    if (res.success) {
                        showAlert(res.message, 'success', 'Database Restored');
                        // Optional: reload after restore since data changed
                        setTimeout(() => location.reload(), 2000);
                    } else {
                        showAlert(res.message, 'error', 'Restore Failed');
                    }
                },
                error: function() {
                    $('#restoreProgress').fadeOut();
                    $('#restoreBtn').prop('disabled', false);
                    showAlert('File upload error or large file timeout.', 'error', 'Error');
                }
            });
        });

        // Load backup when tab is shown
        let backupLoaded = false;
        $('button[data-bs-target="#v-pills-backup"]').on('shown.bs.tab', function() {
            if (!backupLoaded) {
                backupLoaded = true;
                loadBackupSettings();
            }
        });
        // ─── Notification Settings ──────────────────────────────────────────────────
        function loadNotificationSettings() {
            $.getJSON(URLROOT + '/settings/getNotifications', function(res) {
                if (!res.success) return;
                const s = res.settings;

                $('#ns_email').prop('checked', s.notify_email === '1');
                $('#ns_push').prop('checked', s.notify_push === '1');
                $('#ns_sms').prop('checked', s.notify_sms === '1');
                $('#ns_new_lead').prop('checked', s.notify_new_lead === '1');
                $('#ns_invoice_paid').prop('checked', s.notify_invoice_paid === '1');
                $('#ns_deadline').prop('checked', s.notify_deadline_warning === '1');
                $('#ns_maintenance').prop('checked', s.notify_system_maintenance === '1');

                $('#notificationsSkeleton').fadeOut(200, function() {
                    $('#notificationsForm').removeClass('d-none').hide().fadeIn(300);
                });
            }).fail(function() {
                $('#notificationsSkeleton').html('<p class="text-danger small fw-700">Failed to load notifications. Please refresh.</p>');
            });
        }

        $('#notificationsForm').on('submit', function(e) {
            e.preventDefault();
            const btn = $('#notificationsSaveBtn');
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Updating Preferences...');

            $.ajax({
                url: URLROOT + '/settings/saveNotifications',
                type: 'POST',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(res) {
                    btn.prop('disabled', false).html('Update Notifications');
                    if (res.success) {
                        showAlert(res.message, 'success', 'Preferences Updated');
                    } else {
                        showAlert(res.message, 'error', 'Update Failed');
                    }
                },
                error: function(xhr) {
                    btn.prop('disabled', false).html('Update Notifications');
                    showAlert('Something went wrong. Check console for details.', 'error', 'Error');
                    console.error('Notification save error:', xhr.responseText);
                }
            });
        });

        // Load notifications when tab is shown
        let notificationsLoaded = false;
        $('button[data-bs-target="#v-pills-notifications"]').on('shown.bs.tab', function() {
            if (!notificationsLoaded) {
                notificationsLoaded = true;
                loadNotificationSettings();
            }
        });
    });
</script>
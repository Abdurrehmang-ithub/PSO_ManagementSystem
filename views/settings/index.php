<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<style>
    .nav-tabs .nav-link {
        color: #495057;
        font-weight: 500;
        border-radius: 0;
    }
    .nav-tabs .nav-link.active {
        color: #0d6efd;
        font-weight: bold;
        border-bottom: 3px solid #0d6efd;
    }
</style>

<div class="row">
    <div class="col-md-12">
        <div class="card rounded-0 border-0 shadow-sm mb-4">
            <div class="card-header bg-dark text-white rounded-0 fw-bold">
                <i class="fas fa-cogs me-2"></i> Admin Settings
            </div>
            <div class="card-body bg-light p-0">
                <!-- Nav Tabs -->
                <ul class="nav nav-tabs px-3 pt-3" id="settingsTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="general-tab" data-bs-toggle="tab" data-bs-target="#general" type="button" role="tab">General Settings</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="backup-tab" data-bs-toggle="tab" data-bs-target="#backup" type="button" role="tab">Backup & Restore</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="logs-tab" data-bs-toggle="tab" data-bs-target="#logs" type="button" role="tab">Activity Logs</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link text-danger" id="system-tab" data-bs-toggle="tab" data-bs-target="#system" type="button" role="tab"><i class="fas fa-exclamation-triangle"></i> Factory Reset</button>
                    </li>
                </ul>

                <!-- Tab Contents -->
                <div class="tab-content p-4" id="settingsTabsContent">
                    
                    <!-- TAB 1: GENERAL -->
                    <div class="tab-pane fade show active" id="general" role="tabpanel">
                        <div class="row">
                            <!-- Company Settings -->
                            <div class="col-md-6 mb-4">
                                <div class="card rounded-0">
                                    <div class="card-header bg-primary text-white rounded-0 fw-bold">Company Settings</div>
                                    <div class="card-body">
                                        <form id="companyForm">
                                            <div class="mb-3">
                                                <label class="form-label small fw-bold">Company Name</label>
                                                <input type="text" name="company_name" class="form-control rounded-0" value="<?php echo htmlspecialchars($company['company_name'] ?? ''); ?>" required>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <label class="form-label small fw-bold">Financial Year</label>
                                                    <input type="text" name="financial_year" class="form-control rounded-0" value="<?php echo htmlspecialchars($company['financial_year'] ?? ''); ?>">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label small fw-bold">Currency</label>
                                                    <input type="text" name="currency" class="form-control rounded-0" value="<?php echo htmlspecialchars($company['currency'] ?? 'Rs'); ?>">
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label small fw-bold">Address</label>
                                                <input type="text" name="address" class="form-control rounded-0" value="<?php echo htmlspecialchars($company['address'] ?? ''); ?>">
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <label class="form-label small fw-bold">Phone</label>
                                                    <input type="text" name="phone" class="form-control rounded-0" value="<?php echo htmlspecialchars($company['phone'] ?? ''); ?>">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label small fw-bold">Email</label>
                                                    <input type="email" name="email" class="form-control rounded-0" value="<?php echo htmlspecialchars($company['email'] ?? ''); ?>">
                                                </div>
                                            </div>
                                            <button type="submit" class="btn btn-primary rounded-0 w-100">Save Company Settings</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Admin Profile & Password -->
                            <div class="col-md-6 mb-4">
                                <div class="card rounded-0 mb-4">
                                    <div class="card-header bg-success text-white rounded-0 fw-bold">Admin Profile</div>
                                    <div class="card-body">
                                        <form id="profileForm">
                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <label class="form-label small fw-bold">Username</label>
                                                    <input type="text" class="form-control rounded-0 bg-light" value="<?php echo htmlspecialchars($user['username']); ?>" readonly>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label small fw-bold">Full Name</label>
                                                    <input type="text" name="name" class="form-control rounded-0" value="<?php echo htmlspecialchars($user['name'] ?? ''); ?>">
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <label class="form-label small fw-bold">Email</label>
                                                    <input type="email" name="email" class="form-control rounded-0" value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label small fw-bold">Mobile</label>
                                                    <input type="text" name="mobile" class="form-control rounded-0" value="<?php echo htmlspecialchars($user['mobile'] ?? ''); ?>">
                                                </div>
                                            </div>
                                            <button type="submit" class="btn btn-success rounded-0 w-100">Update Profile</button>
                                        </form>
                                    </div>
                                </div>
                                
                                <div class="card rounded-0">
                                    <div class="card-header bg-danger text-white rounded-0 fw-bold">Change Password</div>
                                    <div class="card-body">
                                        <form id="passwordForm">
                                            <div class="mb-2">
                                                <input type="password" name="current_password" class="form-control rounded-0" placeholder="Current Password" required>
                                            </div>
                                            <div class="mb-2">
                                                <input type="password" name="new_password" id="new_pwd" class="form-control rounded-0" placeholder="New Password" required minlength="6">
                                            </div>
                                            <div class="mb-3">
                                                <input type="password" id="confirm_pwd" class="form-control rounded-0" placeholder="Confirm New Password" required minlength="6">
                                                <small class="text-danger d-none" id="pwd_error">Passwords do not match!</small>
                                            </div>
                                            <button type="submit" class="btn btn-danger rounded-0 w-100">Change Password</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- TAB 2: BACKUPS -->
                    <div class="tab-pane fade" id="backup" role="tabpanel">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card rounded-0 mb-4 border-primary">
                                    <div class="card-body text-center py-5">
                                        <i class="fas fa-database fa-4x text-primary mb-3"></i>
                                        <h4>Local Database Backup</h4>
                                        <p class="text-muted">Download a complete .sql backup of your entire ERP database.</p>
                                        <a href="<?php echo BASE_URL; ?>/settings/backup_sql" class="btn btn-primary rounded-0 px-4" target="_blank"><i class="fas fa-download"></i> Download SQL Backup</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card rounded-0 mb-4 border-success">
                                    <div class="card-body text-center py-5">
                                        <i class="fab fa-google-drive fa-4x text-success mb-3"></i>
                                        <h4>Google Drive Integration</h4>
                                        <p class="text-muted">Automatic cloud backups. (Requires Google API Keys).</p>
                                        <button class="btn btn-success rounded-0 px-4" onclick="alert('Google API Keys required to activate this feature.')"><i class="fas fa-sync"></i> Connect Google Drive</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- TAB 3: LOGS -->
                    <div class="tab-pane fade" id="logs" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered table-striped" style="font-size: 0.9rem;">
                                <thead class="bg-dark text-white">
                                    <tr>
                                        <th>Date & Time</th>
                                        <th>Admin</th>
                                        <th>Action</th>
                                        <th>Description</th>
                                        <th>IP Address</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(empty($logs)): ?>
                                        <tr><td colspan="5" class="text-center">No logs found.</td></tr>
                                    <?php else: ?>
                                        <?php foreach($logs as $log): ?>
                                            <tr>
                                                <td><?php echo date('d-M-Y H:i:s', strtotime($log['created_at'])); ?></td>
                                                <td><?php echo htmlspecialchars($log['admin_username']); ?></td>
                                                <td><span class="badge bg-secondary"><?php echo htmlspecialchars($log['action_type']); ?></span></td>
                                                <td><?php echo htmlspecialchars($log['description']); ?></td>
                                                <td><small><?php echo htmlspecialchars($log['ip_address']); ?></small></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <!-- TAB 4: SYSTEM & FACTORY RESET -->
                    <div class="tab-pane fade" id="system" role="tabpanel">
                        <div class="row justify-content-center">
                            <div class="col-md-8">
                                <div class="card rounded-0 border-danger border-2">
                                    <div class="card-header bg-danger text-white rounded-0 fw-bold text-center">
                                        <i class="fas fa-exclamation-triangle"></i> DANGER ZONE: FACTORY RESET
                                    </div>
                                    <div class="card-body text-center py-5">
                                        <h4 class="text-danger fw-bold">Clear All Transactional Data</h4>
                                        <p class="text-muted px-4">
                                            This action will permanently delete all records from Daily Readings, Cash Book, Customer Ledgers, Vendor Ledgers, Bank Ledgers, and Supply Orders. It will reset all balances back to their opening states. 
                                            <br><br><strong>Master Data (Customers, Products, Banks, etc.) and Settings will NOT be deleted.</strong>
                                        </p>
                                        <button class="btn btn-danger btn-lg rounded-0 px-5 fw-bold mt-3" id="btn-factory-reset">
                                            <i class="fas fa-skull-crossbones"></i> INITIATE FACTORY RESET
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="<?php echo BASE_URL; ?>/assets/js/settings.js"></script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

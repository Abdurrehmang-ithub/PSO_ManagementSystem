<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<!-- Select2 CSS for searchable dropdown -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    /* Match Select2 to Bootstrap 5 style */
    .select2-container .select2-selection--single {
        height: 31px;
        border-radius: 0;
        border: 1px solid #ced4da;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 31px;
    }
</style>

<div class="row">
    <!-- Left Column: Filter, Account Details, Form and Table -->
    <div class="col-md-9">
        <div class="card rounded-0 border-0 shadow-sm mb-4">
            <div class="card-header bg-dark text-white rounded-0 fw-bold d-flex justify-content-between align-items-center">
                <span>
                    <i class="fas fa-book-open me-2"></i> Customer / Vendor Account Ledger <br>
                    <small class="text-light fw-normal">PAF BASE RAFIQUI SHORKOT CANTT.</small>
                </span>
                <div class="d-flex align-items-center">
                    <!-- Add New Account Button -->
                    <button class="btn btn-sm btn-success rounded-0 me-3" data-bs-toggle="modal" data-bs-target="#addAccountModal">
                        <i class="fas fa-user-plus"></i> Add Account
                    </button>
                    
                    <button class="btn btn-sm btn-outline-light rounded-0 me-1" onclick="window.print()"><i class="fas fa-print"></i> Print</button>
                    <button class="btn btn-sm btn-outline-danger rounded-0 me-1" onclick="alert('PDF Export (Requires FPDF/DOMPDF in background)')"><i class="fas fa-file-pdf"></i> PDF</button>
                    <button class="btn btn-sm btn-outline-success rounded-0" onclick="alert('Excel Export (Requires PhpSpreadsheet in background)')"><i class="fas fa-file-excel"></i> Excel</button>
                </div>
            </div>
            
            <!-- Account Selection -->
            <div class="card-body bg-light border-bottom py-2">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <label class="fw-bold small mb-1">Select Account (Customer/Vendor):</label>
                        <select id="accountSelect" class="form-control select2" style="width: 100%;">
                            <option value="">-- Search and Select Account --</option>
                            <?php foreach($accounts as $acc): ?>
                                <option value="<?php echo $acc['id']; ?>">
                                    <?php echo htmlspecialchars($acc['account_name'] . ' (' . $acc['account_type'] . ')'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6 text-end">
                        <div id="accountDetails" class="d-none">
                            <strong>Phone:</strong> <span id="accPhone"></span> | 
                            <strong>Address:</strong> <span id="accAddress"></span><br>
                            <strong>Opening Bal:</strong> <span id="accOpening"></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Transaction Form -->
            <div class="card-body bg-light border-bottom d-none" id="transactionFormContainer">
                <form id="ledgerForm" class="row g-2 align-items-end">
                    <input type="hidden" id="tx_id" name="id" value="">
                    <input type="hidden" id="form_account_id" name="account_id" value="">
                    
                    <div class="col-md-2">
                        <label class="form-label small fw-bold">Transaction Date</label>
                        <input type="date" id="transaction_date" name="transaction_date" class="form-control form-control-sm rounded-0" required value="<?php echo date('Y-m-d'); ?>">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-bold">Ref No</label>
                        <input type="text" id="reference_no" name="reference_no" class="form-control form-control-sm rounded-0">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Description / Particulars</label>
                        <input type="text" id="description" name="description" class="form-control form-control-sm rounded-0" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-bold text-danger">Debit (Dr.)</label>
                        <input type="number" step="0.01" id="debit" name="debit" class="form-control form-control-sm rounded-0" placeholder="0.00">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-bold text-success">Credit (Cr.)</label>
                        <input type="number" step="0.01" id="credit" name="credit" class="form-control form-control-sm rounded-0" placeholder="0.00">
                    </div>
                    <div class="col-md-1">
                        <label class="form-label small fw-bold">&nbsp;</label>
                        <button type="submit" class="btn btn-sm btn-primary w-100 rounded-0" id="btn-save"><i class="fas fa-save"></i> Save</button>
                    </div>
                    <div class="col-md-12 mt-2 d-flex">
                        <div class="flex-grow-1 me-2">
                            <label class="form-label small fw-bold">Remarks</label>
                            <input type="text" id="remarks" name="remarks" class="form-control form-control-sm rounded-0">
                        </div>
                        <div class="align-self-end text-end" style="min-width: 250px;">
                            <button type="button" class="btn btn-sm btn-secondary rounded-0 me-1" id="btn-clear"><i class="fas fa-eraser"></i> Clear</button>
                            <button type="button" class="btn btn-sm btn-danger rounded-0 me-1 d-none" id="btn-delete"><i class="fas fa-trash"></i> Delete</button>
                            <button type="button" class="btn btn-sm btn-warning rounded-0 d-none" id="btn-update"><i class="fas fa-edit"></i> Update</button>
                        </div>
                    </div>
                </form>
            </div>
            
            <div class="card-body p-0" style="overflow-x: auto;">
                <table class="table excel-table mb-0" id="ledgerTable">
                    <thead>
                        <tr>
                            <th style="width: 10%;">Date</th>
                            <th style="width: 25%;">Particulars / Description</th>
                            <th style="width: 10%;">Ref No.</th>
                            <th style="width: 12%;">Debit (Dr.)</th>
                            <th style="width: 12%;">Credit (Cr.)</th>
                            <th style="width: 5%;">Dr/Cr</th>
                            <th style="width: 12%;">Running Balance</th>
                            <th style="width: 14%;">Remarks</th>
                        </tr>
                    </thead>
                    <tbody id="ledgerTbody">
                        <tr><td colspan="8" class="text-center text-muted py-4">Please select an account to view ledger.</td></tr>
                    </tbody>
                    <tfoot id="ledgerTfoot">
                        <!-- AJAX Footer -->
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Right Column: Balance Panel -->
    <div class="col-md-3">
        <div class="card rounded-0 border-0 shadow-sm" style="position: sticky; top: 20px;">
            <div class="card-header bg-primary text-white rounded-0 fw-bold text-center">
                CURRENT BALANCE
            </div>
            <div class="card-body text-center py-5 bg-light" id="balancePanel">
                <h6 class="text-muted mb-2">Select an account</h6>
                <h2 class="fw-bold text-secondary" id="liveCurrentBalance">-</h2>
                <hr>
                <div class="d-flex justify-content-between mt-3">
                    <small class="fw-bold text-danger">Total Debit:</small>
                    <small class="text-danger" id="liveTotalDebit">Rs 0.00</small>
                </div>
                <div class="d-flex justify-content-between mt-2">
                    <small class="fw-bold text-success">Total Credit:</small>
                    <small class="text-success" id="liveTotalCredit">Rs 0.00</small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal for Adding Account -->
<div class="modal fade" id="addAccountModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content rounded-0">
            <div class="modal-header bg-dark text-white rounded-0">
                <h5 class="modal-title">Add New Account</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="addAccountForm">
                    <div class="mb-3">
                        <label class="form-label">Account Type</label>
                        <select class="form-select rounded-0" name="account_type" required>
                            <option value="Customer">Customer</option>
                            <option value="Vendor">Vendor</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Account Name / Company</label>
                        <input type="text" class="form-control rounded-0" name="account_name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone Number</label>
                        <input type="text" class="form-control rounded-0" name="phone">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <input type="text" class="form-control rounded-0" name="address">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Opening Balance (Rs)</label>
                        <input type="number" step="0.01" class="form-control rounded-0" name="opening_balance" value="0.00">
                        <small class="text-muted">Positive = Debit (Receivable), Negative = Credit (Payable)</small>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 rounded-0">Save Account</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="<?php echo BASE_URL; ?>/assets/js/ledger.js"></script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row">
    <!-- Left Column: Form and Table -->
    <div class="col-md-9">
        <div class="card rounded-0 border-0 shadow-sm mb-4">
            <div class="card-header bg-dark text-white rounded-0 fw-bold d-flex justify-content-between align-items-center">
                <span>
                    <i class="fas fa-wallet me-2"></i> Cash Book - Income Receipts <br>
                    <small class="text-light fw-normal">PAF BASE RAFIQUI SHORKOT CANTT. | FY: <?php echo $_SESSION['company_name'] ?? '2024-2025'; ?> | <?php echo date('d-M-Y'); ?></small>
                </span>
                <div class="d-flex align-items-center">
                    <input type="month" id="monthFilter" class="form-control form-control-sm rounded-0 me-2" value="<?php echo date('Y-m'); ?>">
                    <button class="btn btn-sm btn-outline-light rounded-0 me-1" onclick="window.print()"><i class="fas fa-print"></i> Print</button>
                    <button class="btn btn-sm btn-outline-danger rounded-0 me-1" onclick="alert('PDF Export (Requires FPDF/DOMPDF in background)')"><i class="fas fa-file-pdf"></i> PDF</button>
                    <button class="btn btn-sm btn-outline-success rounded-0" onclick="alert('Excel Export (Requires PhpSpreadsheet in background)')"><i class="fas fa-file-excel"></i> Excel</button>
                </div>
            </div>
            
            <div class="card-body bg-light border-bottom">
                <form id="cashBookForm" class="row g-2 align-items-end">
                    <input type="hidden" id="tx_id" name="id" value="">
                    
                    <div class="col-md-2">
                        <label class="form-label small fw-bold">Transaction Date</label>
                        <input type="date" id="transaction_date" name="transaction_date" class="form-control form-control-sm rounded-0" required value="<?php echo date('Y-m-d'); ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Description of Income / Receipts</label>
                        <input type="text" id="description" name="description" class="form-control form-control-sm rounded-0" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-bold">Ref Page</label>
                        <input type="text" id="reference_page" name="reference_page" class="form-control form-control-sm rounded-0">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-bold text-success">Debit (Income)</label>
                        <input type="number" step="0.01" id="debit" name="debit" class="form-control form-control-sm rounded-0" placeholder="0.00">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-bold text-danger">Credit (Expense)</label>
                        <input type="number" step="0.01" id="credit" name="credit" class="form-control form-control-sm rounded-0" placeholder="0.00">
                    </div>
                    <div class="col-md-12 mt-2">
                        <label class="form-label small fw-bold">Remarks</label>
                        <input type="text" id="remarks" name="remarks" class="form-control form-control-sm rounded-0">
                    </div>
                    
                    <div class="col-md-12 mt-3 text-end">
                        <button type="button" class="btn btn-sm btn-secondary rounded-0 me-1" id="btn-clear"><i class="fas fa-eraser"></i> Clear</button>
                        <button type="button" class="btn btn-sm btn-danger rounded-0 me-1 d-none" id="btn-delete"><i class="fas fa-trash"></i> Delete</button>
                        <button type="button" class="btn btn-sm btn-warning rounded-0 me-1 d-none" id="btn-update"><i class="fas fa-edit"></i> Update</button>
                        <button type="submit" class="btn btn-sm btn-primary rounded-0" id="btn-save"><i class="fas fa-save"></i> Save</button>
                    </div>
                </form>
            </div>
            
            <div class="card-body p-0" style="overflow-x: auto;">
                <table class="table excel-table mb-0" id="cashBookTable">
                    <thead>
                        <tr>
                            <th style="width: 10%;">Date</th>
                            <th style="width: 25%;">Description of Income / Receipts</th>
                            <th style="width: 10%;">Page / Ref</th>
                            <th style="width: 15%;">Debit Amount (Income)</th>
                            <th style="width: 15%;">Credit Amount (Expense)</th>
                            <th style="width: 15%;">Running Balance</th>
                            <th style="width: 10%;">Remarks</th>
                        </tr>
                    </thead>
                    <tbody id="cashBookTbody">
                        <!-- AJAX Content -->
                    </tbody>
                    <tfoot id="cashBookTfoot">
                        <!-- AJAX Footer -->
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Right Column: Total Balance Panel -->
    <div class="col-md-3">
        <div class="card rounded-0 border-0 shadow-sm" style="position: sticky; top: 20px;">
            <div class="card-header bg-primary text-white rounded-0 fw-bold text-center">
                TOTAL BALANCE
            </div>
            <div class="card-body text-center py-5 bg-light">
                <h5 class="text-muted mb-3">Current Total Balance</h5>
                <h2 class="fw-bold text-primary" id="liveTotalBalance">Rs 0.00</h2>
                <hr>
                <div class="d-flex justify-content-between mt-3">
                    <small class="fw-bold text-success">Total Debit:</small>
                    <small class="text-success" id="liveTotalDebit">Rs 0.00</small>
                </div>
                <div class="d-flex justify-content-between mt-2">
                    <small class="fw-bold text-danger">Total Credit:</small>
                    <small class="text-danger" id="liveTotalCredit">Rs 0.00</small>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="<?php echo BASE_URL; ?>/assets/js/cashbook.js"></script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

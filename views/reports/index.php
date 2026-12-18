<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">

<style>
    .report-card {
        cursor: pointer;
        transition: transform 0.2s, box-shadow 0.2s;
        border-left: 4px solid #0d6efd;
    }
    .report-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        background-color: #f8f9fa;
    }
    .report-card.active {
        background-color: #e9ecef;
        border-left: 4px solid #198754;
    }
    .excel-table th {
        background-color: #08295a !important; /* Dark Blue */
        color: white !important;
    }
    .dt-buttons .btn {
        border-radius: 0;
        margin-right: 5px;
    }
</style>

<div class="row mb-4">
    <!-- Sidebar / Report Selector -->
    <div class="col-md-3">
        <div class="card rounded-0 border-0 shadow-sm">
            <div class="card-header bg-dark text-white rounded-0 fw-bold">
                <i class="fas fa-chart-pie me-2"></i> Report Center
            </div>
            <div class="card-body p-2" style="max-height: 80vh; overflow-y: auto;">
                
                <h6 class="fw-bold text-muted mt-2 mb-2"><i class="fas fa-gas-pump"></i> Sales & Inventory</h6>
                <div class="card report-card mb-2 active" data-report="daily_sales">
                    <div class="card-body p-2"><small class="fw-bold">Daily Sales Report</small></div>
                </div>
                <div class="card report-card mb-2" data-report="monthly_sales">
                    <div class="card-body p-2"><small class="fw-bold">Monthly Sales Report</small></div>
                </div>

                <h6 class="fw-bold text-muted mt-3 mb-2"><i class="fas fa-book"></i> Financial Ledgers</h6>
                <div class="card report-card mb-2" data-report="cashbook">
                    <div class="card-body p-2"><small class="fw-bold">Cash Book Report</small></div>
                </div>
                <div class="card report-card mb-2" data-report="bank_ledger">
                    <div class="card-body p-2"><small class="fw-bold">Bank Ledger Report</small></div>
                </div>

                <h6 class="fw-bold text-muted mt-3 mb-2"><i class="fas fa-truck"></i> Suppliers & Customers</h6>
                <div class="card report-card mb-2" data-report="supplier_report">
                    <div class="card-body p-2"><small class="fw-bold">Supply Orders Report</small></div>
                </div>
                
                <div class="alert alert-warning p-2 mt-3 mb-0 small">
                    <i class="fas fa-tools"></i> More reports (P&L, Expense, Closing) are being built in the next batch!
                </div>
            </div>
        </div>
    </div>

    <!-- Main Report View -->
    <div class="col-md-9">
        <div class="card rounded-0 border-0 shadow-sm">
            <div class="card-header bg-dark text-white rounded-0 fw-bold d-flex justify-content-between align-items-center">
                <span id="reportTitleHeader">Daily Sales Report</span>
                <span class="badge bg-success">PAF BASE RAFIQUI SHORKOT CANTT</span>
            </div>
            
            <!-- Universal Filters -->
            <div class="card-body bg-light border-bottom p-3">
                <form id="filterForm" class="row g-2 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Start Date</label>
                        <input type="date" id="start_date" name="start_date" class="form-control form-control-sm rounded-0" value="<?php echo date('Y-m-d'); ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">End Date</label>
                        <input type="date" id="end_date" name="end_date" class="form-control form-control-sm rounded-0" value="<?php echo date('Y-m-d'); ?>">
                    </div>
                    
                    <!-- Dynamic filters based on report -->
                    <div class="col-md-3 d-none" id="bankFilterDiv">
                        <label class="form-label small fw-bold">Select Bank</label>
                        <select id="bank_id" name="bank_id" class="form-select form-select-sm rounded-0">
                            <option value="">All Banks</option>
                            <?php foreach($banks as $b): ?>
                                <option value="<?php echo $b['id']; ?>"><?php echo htmlspecialchars($b['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <button type="submit" class="btn btn-sm btn-primary w-100 rounded-0 fw-bold"><i class="fas fa-filter"></i> Generate Report</button>
                    </div>
                </form>
            </div>
            
            <!-- Report Table Container -->
            <div class="card-body p-3">
                <div class="d-none" id="reportHeaderPrint">
                    <div class="text-center mb-4">
                        <h3 class="fw-bold">PAF BASE RAFIQUI SHORKOT CANTT.</h3>
                        <h4 id="printReportTitle" class="text-decoration-underline">Report</h4>
                        <p class="mb-1"><strong>Date Range:</strong> <span id="printDateRange"></span></p>
                        <p class="mb-0"><small><strong>Generated On:</strong> <?php echo date('d-m-Y H:i:s'); ?> | <strong>By:</strong> <?php echo $_SESSION['admin_username'] ?? 'Admin'; ?></small></p>
                    </div>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-bordered table-striped excel-table w-100" id="reportTable">
                        <thead id="reportThead">
                            <!-- Columns injected via JS -->
                        </thead>
                        <tbody id="reportTbody">
                            <!-- Data injected via JS -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- DataTables JS -->
<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<!-- DataTables Export Buttons -->
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>

<script src="<?php echo BASE_URL; ?>/assets/js/reports.js"></script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

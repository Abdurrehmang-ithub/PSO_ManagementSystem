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
    .excel-table td, .excel-table th {
        border-color: #a0a0a0;
        vertical-align: middle;
    }
</style>

<div class="row">
    <!-- Left Column: Data Entry Form -->
    <div class="col-md-9">
        <div class="card rounded-0 border-0 shadow-sm mb-4">
            <div class="card-header bg-dark text-white rounded-0 fw-bold d-flex justify-content-between align-items-center">
                <span>
                    <i class="fas fa-truck me-2"></i> PSO Supply Order & Party Credit Book <br>
                    <small class="text-light fw-normal">PAF BASE RAFIQUI SHORKOT CANTT. | FY: 2024-2025</small>
                </span>
                <div class="d-flex align-items-center">
                    <input type="month" id="monthFilter" class="form-control form-control-sm rounded-0 me-2" value="<?php echo date('Y-m'); ?>">
                    <button class="btn btn-sm btn-outline-light rounded-0 me-1" onclick="window.print()"><i class="fas fa-print"></i> Print</button>
                    <button class="btn btn-sm btn-outline-danger rounded-0 me-1" onclick="alert('PDF Export')"><i class="fas fa-file-pdf"></i> PDF</button>
                    <button class="btn btn-sm btn-outline-success rounded-0" onclick="alert('Excel Export')"><i class="fas fa-file-excel"></i> Excel</button>
                </div>
            </div>
            
            <div class="card-body bg-light border-bottom">
                <form id="orderForm" class="row g-2 align-items-end">
                    <input type="hidden" id="order_id" name="id" value="">
                    
                    <div class="col-md-2">
                        <label class="form-label small fw-bold">Order Number</label>
                        <input type="text" id="order_number" name="order_number" class="form-control form-control-sm rounded-0 fw-bold text-primary" value="<?php echo $new_order_no; ?>" readonly>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-bold">Order Date</label>
                        <input type="date" id="order_date" name="order_date" class="form-control form-control-sm rounded-0" required value="<?php echo date('Y-m-d'); ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Supplier</label>
                        <select id="vendor_id" name="vendor_id" class="form-control select2" required>
                            <?php foreach($vendors as $v): ?>
                                <option value="<?php echo $v['id']; ?>" <?php echo (strpos(strtolower($v['name']), 'pso') !== false) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($v['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-bold">Product</label>
                        <select id="product_id" name="product_id" class="form-select form-select-sm rounded-0" required>
                            <?php foreach($products as $p): ?>
                                <option value="<?php echo $p['id']; ?>"><?php echo htmlspecialchars($p['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Target Party / Destination</label>
                        <input type="text" id="target_party" name="target_party" class="form-control form-control-sm rounded-0" placeholder="e.g. Pump Stock">
                    </div>
                    
                    <div class="col-md-2">
                        <label class="form-label small fw-bold">Order Qty (Liters)</label>
                        <input type="number" step="0.01" id="order_liters" name="order_liters" class="form-control form-control-sm rounded-0" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-bold">Fuel Rate</label>
                        <input type="number" step="0.01" id="fuel_rate" name="fuel_rate" class="form-control form-control-sm rounded-0" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-bold text-danger">Total Cost</label>
                        <input type="text" id="total_cost" class="form-control form-control-sm rounded-0 text-danger fw-bold" readonly value="0.00">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-bold">Due Date</label>
                        <input type="date" id="due_date" name="due_date" class="form-control form-control-sm rounded-0" required value="<?php echo date('Y-m-d', strtotime('+3 days')); ?>">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-bold">Invoice / Ref No.</label>
                        <input type="text" id="invoice_number" name="invoice_number" class="form-control form-control-sm rounded-0">
                    </div>
                    
                    <div class="col-md-2">
                        <label class="form-label small fw-bold">Vehicle Number</label>
                        <input type="text" id="vehicle_number" name="vehicle_number" class="form-control form-control-sm rounded-0">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-bold">Driver Name</label>
                        <input type="text" id="driver_name" name="driver_name" class="form-control form-control-sm rounded-0">
                    </div>
                    <div class="col-md-5">
                        <label class="form-label small fw-bold">Remarks</label>
                        <input type="text" id="remarks" name="remarks" class="form-control form-control-sm rounded-0">
                    </div>
                    
                    <div class="col-md-3 mt-3 d-flex align-items-end">
                        <button type="button" class="btn btn-sm btn-secondary rounded-0 me-1 w-100" id="btn-clear"><i class="fas fa-eraser"></i> Clear</button>
                        <button type="submit" class="btn btn-sm btn-primary rounded-0 w-100 fw-bold" id="btn-save"><i class="fas fa-save"></i> Save Order</button>
                        <button type="button" class="btn btn-sm btn-warning rounded-0 w-100 fw-bold d-none" id="btn-update"><i class="fas fa-edit"></i> Update Order</button>
                        <button type="button" class="btn btn-sm btn-danger rounded-0 ms-1 d-none px-3" id="btn-delete"><i class="fas fa-trash"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Right Column: Summary Panel -->
    <div class="col-md-3">
        <div class="card rounded-0 border-0 shadow-sm" style="position: sticky; top: 20px;">
            <div class="card-header bg-primary text-white rounded-0 fw-bold text-center">
                MONTHLY SUMMARY
            </div>
            <div class="card-body bg-light">
                <div class="d-flex justify-content-between border-bottom pb-2 mb-2">
                    <span class="fw-bold small">Total Orders:</span>
                    <span class="fw-bold text-primary" id="sumOrders">0</span>
                </div>
                <div class="d-flex justify-content-between border-bottom pb-2 mb-2">
                    <span class="fw-bold small">Total Liters:</span>
                    <span class="fw-bold" id="sumLiters">0</span>
                </div>
                <div class="d-flex justify-content-between border-bottom pb-2 mb-2">
                    <span class="fw-bold small">Total Cost:</span>
                    <span class="fw-bold text-danger" id="sumCost">Rs 0.00</span>
                </div>
                <div class="d-flex justify-content-between border-bottom pb-2 mb-2">
                    <span class="fw-bold small">Total Paid:</span>
                    <span class="fw-bold text-success" id="sumPaid">Rs 0.00</span>
                </div>
                <div class="d-flex justify-content-between pb-2 mb-3 bg-white p-2 border">
                    <span class="fw-bold">Outstanding Balance:</span>
                    <span class="fw-bold text-danger fs-5" id="sumOutstanding">Rs 0.00</span>
                </div>
                
                <h6 class="fw-bold text-muted border-bottom pb-1">Due Alerts (This Month)</h6>
                <div class="d-flex justify-content-between mb-1">
                    <small class="text-danger fw-bold"><i class="fas fa-exclamation-circle"></i> Overdue Orders:</small>
                    <span class="badge bg-danger rounded-pill" id="sumOverdue">0</span>
                </div>
                <div class="d-flex justify-content-between">
                    <small class="text-warning fw-bold text-dark"><i class="fas fa-clock"></i> Pending Orders:</small>
                    <span class="badge bg-warning text-dark rounded-pill" id="sumPending">0</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card rounded-0 border-0 shadow-sm mb-4">
            <div class="card-header bg-dark text-white rounded-0 fw-bold">
                <i class="fas fa-list me-2"></i> Supply Orders Register
            </div>
            <div class="card-body p-0" style="overflow-x: auto;">
                <table class="table excel-table table-hover mb-0" id="ordersTable" style="min-width: 1400px;">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th>Order No</th>
                            <th>Date</th>
                            <th>Supplier</th>
                            <th>Product</th>
                            <th>Liters</th>
                            <th>Total Cost</th>
                            <th>Paid Amount</th>
                            <th>Remaining Bal</th>
                            <th>Payment Status</th>
                            <th>Due Date</th>
                            <th>Alert Status</th>
                            <th>Target / Invoice</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody id="ordersTbody">
                        <tr><td colspan="13" class="text-center py-4 text-muted">Loading orders...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal for Adding Payment -->
<div class="modal fade" id="paymentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content rounded-0">
            <div class="modal-header bg-success text-white rounded-0">
                <h5 class="modal-title"><i class="fas fa-money-bill-wave"></i> Add Payment</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body bg-light">
                <div class="alert alert-info py-2 rounded-0 small">
                    <i class="fas fa-info-circle"></i> <strong>Note:</strong> Cash payments will automatically update the Cash Book. Bank payments will update the selected Bank Ledger.
                </div>
                <form id="paymentForm">
                    <input type="hidden" id="pay_order_id" name="supply_order_id">
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Order Number / Outstanding</label>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text rounded-0" id="pay_order_num_lbl">SO-XXX</span>
                            <input type="text" class="form-control rounded-0 text-danger fw-bold" id="pay_outstanding_lbl" readonly>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small">Payment Date</label>
                            <input type="date" class="form-control form-control-sm rounded-0" name="payment_date" required value="<?php echo date('Y-m-d'); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small">Payment Method</label>
                            <select class="form-select form-select-sm rounded-0" name="payment_method" id="pay_method" required>
                                <option value="Cash">Cash</option>
                                <option value="Bank">Bank (Online/Cheque)</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3 d-none" id="bank_selection_div">
                        <label class="form-label fw-bold small">Select Bank Account</label>
                        <select class="form-select form-select-sm rounded-0" name="bank_id" id="pay_bank_id">
                            <option value="">-- Select Bank --</option>
                            <?php foreach($banks as $b): ?>
                                <option value="<?php echo $b['id']; ?>"><?php echo htmlspecialchars($b['name'] . ' (' . $b['account_number'] . ')'); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small text-success">Paid Amount</label>
                            <input type="number" step="0.01" class="form-control form-control-sm rounded-0 fw-bold" name="paid_amount" id="pay_amount" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small">Ref / Cheque No.</label>
                            <input type="text" class="form-control form-control-sm rounded-0" name="reference_number">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Remarks</label>
                        <input type="text" class="form-control form-control-sm rounded-0" name="remarks">
                    </div>
                    
                    <button type="submit" class="btn btn-success w-100 rounded-0 fw-bold">Submit Payment</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="<?php echo BASE_URL; ?>/assets/js/supply_orders.js"></script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<?php if(isset($_SESSION['success'])): ?>
    <div class="alert alert-success rounded-0"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
<?php endif; ?>
<?php if(isset($_SESSION['error'])): ?>
    <div class="alert alert-danger rounded-0"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
<?php endif; ?>

<div class="card rounded-0 border-0 shadow-sm mb-4">
    <div class="card-header bg-dark text-white rounded-0 fw-bold d-flex justify-content-between align-items-center">
        <span><i class="fas fa-book me-2"></i> Customer Credit Book</span>
        <form method="GET" action="<?php echo BASE_URL; ?>/customer_credit" class="d-flex align-items-center">
            <select name="customer_id" class="form-select form-select-sm rounded-0 me-2" onchange="this.form.submit()">
                <option value="">-- Select Customer --</option>
                <?php foreach($customers as $c): ?>
                    <option value="<?php echo $c['id']; ?>" <?php echo ($c['id'] == $customer_id) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($c['name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <input type="month" name="month" class="form-control form-control-sm rounded-0" value="<?php echo htmlspecialchars($month); ?>" onchange="this.form.submit()">
        </form>
    </div>
    
    <?php if($current_customer): ?>
    <div class="card-body bg-light border-bottom">
        <form action="<?php echo BASE_URL; ?>/customer_credit/store" method="POST" class="row g-2 align-items-end">
            <input type="hidden" name="customer_id" value="<?php echo $current_customer['id']; ?>">
            <div class="col-md-2">
                <label class="form-label small fw-bold">Date</label>
                <input type="date" name="date" class="form-control form-control-sm rounded-0" required value="<?php echo date('Y-m-d'); ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-bold">Chit Number</label>
                <input type="text" name="chit_number" class="form-control form-control-sm rounded-0">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-bold">Product / Details</label>
                <input type="text" name="product_details" class="form-control form-control-sm rounded-0" placeholder="e.g. Super Petrol 50L">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-bold">Type</label>
                <select name="type" class="form-select form-select-sm rounded-0">
                    <option value="debit">Sale (Debit +)</option>
                    <option value="credit">Payment Recv (Credit -)</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-bold">Amount (Rs)</label>
                <input type="number" step="0.01" name="amount" class="form-control form-control-sm rounded-0" required>
            </div>
            <div class="col-md-2 d-flex">
                <div class="me-1 flex-grow-1">
                    <label class="form-label small fw-bold">Remarks</label>
                    <input type="text" name="remarks" class="form-control form-control-sm rounded-0">
                </div>
                <div>
                    <label class="form-label small fw-bold">&nbsp;</label>
                    <button type="submit" class="btn btn-sm btn-primary w-100 rounded-0"><i class="fas fa-plus"></i></button>
                </div>
            </div>
        </form>
    </div>
    
    <div class="card-body p-0">
        <table class="table excel-table mb-0">
            <thead>
                <tr>
                    <th style="width: 10%;">Date</th>
                    <th style="width: 10%;">Chit No.</th>
                    <th style="width: 25%;">Product / Details</th>
                    <th style="width: 15%;">Debit (Sale)</th>
                    <th style="width: 15%;">Credit (Recv)</th>
                    <th style="width: 15%;">Balance</th>
                    <th style="width: 10%;">Remarks</th>
                </tr>
            </thead>
            <tbody>
                <tr class="bg-light">
                    <td colspan="3" class="text-end fw-bold">Opening Balance:</td>
                    <td></td>
                    <td></td>
                    <td class="fw-bold"><?php echo number_format($opening_balance, 2); ?></td>
                    <td></td>
                </tr>
                <?php 
                $running_balance = $opening_balance;
                $total_debit = 0;
                $total_credit = 0;
                
                if(!empty($transactions)):
                    foreach($transactions as $tx): 
                        if ($tx['type'] == 'debit') {
                            $running_balance += $tx['amount'];
                            $total_debit += $tx['amount'];
                        } else {
                            $running_balance -= $tx['amount'];
                            $total_credit += $tx['amount'];
                        }
                ?>
                <tr>
                    <td><?php echo date('d-M-Y', strtotime($tx['date'])); ?></td>
                    <td><?php echo htmlspecialchars($tx['chit_number']); ?></td>
                    <td><?php echo htmlspecialchars($tx['product_details']); ?></td>
                    <td class="text-danger"><?php echo $tx['type'] == 'debit' ? number_format($tx['amount'], 2) : '-'; ?></td>
                    <td class="text-success"><?php echo $tx['type'] == 'credit' ? number_format($tx['amount'], 2) : '-'; ?></td>
                    <td class="fw-bold text-primary"><?php echo number_format($running_balance, 2); ?></td>
                    <td><small><?php echo htmlspecialchars($tx['remarks']); ?></small></td>
                </tr>
                <?php 
                    endforeach; 
                else:
                ?>
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">No transactions recorded for this month.</td>
                </tr>
                <?php endif; ?>
            </tbody>
            <tfoot>
                <tr class="bg-light">
                    <td colspan="3" class="text-end fw-bold">Monthly Totals:</td>
                    <td class="fw-bold text-danger"><?php echo number_format($total_debit, 2); ?></td>
                    <td class="fw-bold text-success"><?php echo number_format($total_credit, 2); ?></td>
                    <td class="fw-bold text-primary"><?php echo number_format($running_balance, 2); ?></td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
    </div>
    <?php else: ?>
    <div class="card-body text-center py-5">
        <h5 class="text-muted">No Customers Found</h5>
        <p>Please add a customer in the Master Data section first.</p>
        <a href="<?php echo BASE_URL; ?>/master_data" class="btn btn-primary rounded-0">Go to Master Data</a>
    </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

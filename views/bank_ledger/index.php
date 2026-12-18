<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<?php if(isset($_SESSION['success'])): ?>
    <div class="alert alert-success rounded-0"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
<?php endif; ?>
<?php if(isset($_SESSION['error'])): ?>
    <div class="alert alert-danger rounded-0"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
<?php endif; ?>

<div class="card rounded-0 border-0 shadow-sm mb-4">
    <div class="card-header bg-dark text-white rounded-0 fw-bold d-flex justify-content-between align-items-center">
        <span><i class="fas fa-university me-2"></i> Bank Ledger</span>
        <form method="GET" action="<?php echo BASE_URL; ?>/bank_ledger" class="d-flex align-items-center">
            <select name="bank_id" class="form-select form-select-sm rounded-0 me-2" onchange="this.form.submit()">
                <option value="">-- Select Bank --</option>
                <?php foreach($banks as $b): ?>
                    <option value="<?php echo $b['id']; ?>" <?php echo ($b['id'] == $bank_id) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($b['name'] . ' (' . $b['account_number'] . ')'); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <input type="month" name="month" class="form-control form-control-sm rounded-0" value="<?php echo htmlspecialchars($month); ?>" onchange="this.form.submit()">
        </form>
    </div>
    
    <?php if($current_bank): ?>
    <div class="card-body bg-light border-bottom">
        <form action="<?php echo BASE_URL; ?>/bank_ledger/store" method="POST" class="row g-2 align-items-end">
            <input type="hidden" name="bank_id" value="<?php echo $current_bank['id']; ?>">
            <div class="col-md-2">
                <label class="form-label small fw-bold">Date</label>
                <input type="date" name="date" class="form-control form-control-sm rounded-0" required value="<?php echo date('Y-m-d'); ?>">
            </div>
            <div class="col-md-5">
                <label class="form-label small fw-bold">Transaction Details</label>
                <input type="text" name="details" class="form-control form-control-sm rounded-0" required placeholder="e.g. Cheque Deposit, Bank Charges">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-bold text-success">Deposit (+)</label>
                <input type="number" step="0.01" name="deposit" class="form-control form-control-sm rounded-0" placeholder="0.00">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-bold text-danger">Withdrawal (-)</label>
                <input type="number" step="0.01" name="withdrawal" class="form-control form-control-sm rounded-0" placeholder="0.00">
            </div>
            <div class="col-md-1">
                <button type="submit" class="btn btn-sm btn-primary w-100 rounded-0"><i class="fas fa-plus"></i> Add</button>
            </div>
        </form>
    </div>
    
    <div class="card-body p-0">
        <table class="table excel-table mb-0">
            <thead>
                <tr>
                    <th style="width: 12%;">Date</th>
                    <th style="width: 43%;">Transaction Details</th>
                    <th style="width: 15%;">Deposit (+)</th>
                    <th style="width: 15%;">Withdrawal (-)</th>
                    <th style="width: 15%;">Current Balance</th>
                </tr>
            </thead>
            <tbody>
                <tr class="bg-light">
                    <td colspan="2" class="text-end fw-bold">Opening Balance:</td>
                    <td></td>
                    <td></td>
                    <td class="fw-bold"><?php echo number_format($opening_balance, 2); ?></td>
                </tr>
                <?php 
                $running_balance = $opening_balance;
                $total_deposit = 0;
                $total_withdrawal = 0;
                
                if(!empty($transactions)):
                    foreach($transactions as $tx): 
                        $running_balance += $tx['deposit'] - $tx['withdrawal'];
                        $total_deposit += $tx['deposit'];
                        $total_withdrawal += $tx['withdrawal'];
                ?>
                <tr>
                    <td><?php echo date('d-M-Y', strtotime($tx['date'])); ?></td>
                    <td><?php echo htmlspecialchars($tx['transaction_details']); ?></td>
                    <td class="text-success"><?php echo $tx['deposit'] > 0 ? number_format($tx['deposit'], 2) : '-'; ?></td>
                    <td class="text-danger"><?php echo $tx['withdrawal'] > 0 ? number_format($tx['withdrawal'], 2) : '-'; ?></td>
                    <td class="fw-bold text-primary"><?php echo number_format($running_balance, 2); ?></td>
                </tr>
                <?php 
                    endforeach; 
                else:
                ?>
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">No transactions recorded for this month.</td>
                </tr>
                <?php endif; ?>
            </tbody>
            <tfoot>
                <tr class="bg-light">
                    <td colspan="2" class="text-end fw-bold">Monthly Totals:</td>
                    <td class="fw-bold text-success"><?php echo number_format($total_deposit, 2); ?></td>
                    <td class="fw-bold text-danger"><?php echo number_format($total_withdrawal, 2); ?></td>
                    <td class="fw-bold text-primary"><?php echo number_format($running_balance, 2); ?></td>
                </tr>
            </tfoot>
        </table>
    </div>
    <?php else: ?>
    <div class="card-body text-center py-5">
        <h5 class="text-muted">No Banks Found</h5>
        <p>Please add a bank in the Master Data section first.</p>
        <a href="<?php echo BASE_URL; ?>/master_data" class="btn btn-primary rounded-0">Go to Master Data</a>
    </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

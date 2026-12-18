<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<!-- Quick Navigation Buttons -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="btn-group w-100 shadow-sm" role="group">
            <a href="<?php echo BASE_URL; ?>/daily_readings" class="btn btn-primary"><i class="fas fa-clipboard-list me-1"></i> Daily Register</a>
            <a href="<?php echo BASE_URL; ?>/customer_credit" class="btn btn-secondary"><i class="fas fa-book me-1"></i> Customer Credit</a>
            <a href="<?php echo BASE_URL; ?>/cash_book" class="btn btn-primary"><i class="fas fa-wallet me-1"></i> Cash Book</a>
            <a href="<?php echo BASE_URL; ?>/supply_orders" class="btn btn-secondary"><i class="fas fa-truck me-1"></i> Supply Orders</a>
        </div>
    </div>
</div>

<!-- Key Metrics Row -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="summary-box h-100">
            <div class="title">Today's Fuel Sale</div>
            <div class="value">Rs <?php echo number_format($today_sale, 2); ?></div>
            <small class="text-muted"><?php echo number_format($today_liters, 2); ?> Liters</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="summary-box h-100">
            <div class="title">Today's Cash In</div>
            <div class="value text-success">Rs <?php echo number_format($today_cash, 2); ?></div>
            <small class="text-muted">Recorded in Cash Book</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="summary-box h-100">
            <div class="title">Total Bank Balance</div>
            <div class="value text-primary">Rs <?php echo number_format($total_bank_balance, 2); ?></div>
            <small class="text-muted">Across all accounts</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="summary-box h-100">
            <div class="title">Customer Receivable</div>
            <div class="value text-danger">Rs <?php echo number_format($total_receivable, 2); ?></div>
            <small class="text-muted">Total outstanding dues</small>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm rounded-0">
            <div class="card-header bg-dark text-white rounded-0 fw-bold">
                <i class="fas fa-list-alt me-2"></i> Latest Transactions (Cash Book)
            </div>
            <div class="card-body p-0">
                <table class="table excel-table mb-0">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Description</th>
                            <th>Debit (In)</th>
                            <th>Credit (Out)</th>
                            <th>Balance</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($latest_transactions)): ?>
                            <?php foreach($latest_transactions as $tx): ?>
                                <tr>
                                    <td><?php echo date('d-M-Y', strtotime($tx['transaction_date'])); ?></td>
                                    <td><?php echo htmlspecialchars($tx['description']); ?></td>
                                    <td class="text-success"><?php echo $tx['debit'] > 0 ? number_format($tx['debit'], 2) : '-'; ?></td>
                                    <td class="text-danger"><?php echo $tx['credit'] > 0 ? number_format($tx['credit'], 2) : '-'; ?></td>
                                    <td class="fw-bold"><?php echo number_format($tx['running_balance'], 2); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted">No transactions found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-0">
            <div class="card-header <?php echo ($overdue_supplies > 0) ? 'bg-danger' : 'bg-success'; ?> text-white rounded-0 fw-bold">
                <i class="fas fa-exclamation-circle me-2"></i> Supply Order Alerts
            </div>
            <div class="card-body">
                <?php if($overdue_supplies > 0): ?>
                    <h5 class="text-danger fw-bold"><i class="fas fa-exclamation-triangle"></i> <?php echo $overdue_supplies; ?> Overdue Order(s)</h5>
                    <p class="text-muted">Please check the Supply Order Register immediately to clear pending balances.</p>
                    <a href="<?php echo BASE_URL; ?>/supply_orders" class="btn btn-sm btn-outline-danger w-100 rounded-0">View Supply Orders</a>
                <?php else: ?>
                    <div class="text-center py-4">
                        <i class="fas fa-check-circle text-success" style="font-size: 3rem;"></i>
                        <h5 class="mt-3 text-success fw-bold">All Good</h5>
                        <p class="text-muted mb-0">No overdue supply orders.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Profit and Loss Card -->
        <div class="card border-0 shadow-sm rounded-0 mt-4">
            <div class="card-header bg-dark text-white rounded-0 fw-bold">
                <i class="fas fa-chart-line me-2"></i> Profit & Loss (This Month)
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Total Sales:</span>
                    <span class="fw-bold">Rs <?php echo number_format($m_sales, 2); ?></span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Total Purchases:</span>
                    <span class="fw-bold text-danger">- Rs <?php echo number_format($m_purchases, 2); ?></span>
                </div>
                <div class="d-flex justify-content-between mb-3 pb-2 border-bottom">
                    <span class="text-muted">Total Expenses:</span>
                    <span class="fw-bold text-danger">- Rs <?php echo number_format($m_expenses, 2); ?></span>
                </div>
                <div class="d-flex justify-content-between">
                    <strong class="fs-5">Net P&L:</strong>
                    <strong class="fs-5 <?php echo $net_profit >= 0 ? 'text-success' : 'text-danger'; ?>">
                        Rs <?php echo number_format($net_profit, 2); ?>
                    </strong>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

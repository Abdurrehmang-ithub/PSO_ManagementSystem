<!-- views/layouts/sidebar.php -->
<div id="sidebar">
    <div class="brand">
        <i class="fas fa-gas-pump me-2 text-success"></i> <?php echo APP_NAME; ?>
    </div>
    <ul>
        <li><a href="<?php echo BASE_URL; ?>/dashboard" class="<?php echo ($route == '/dashboard') ? 'active' : ''; ?>"><i class="fas fa-tachometer-alt fa-fw me-2"></i> Dashboard</a></li>
        <li><a href="<?php echo BASE_URL; ?>/daily_readings" class="<?php echo ($route == '/daily_readings') ? 'active' : ''; ?>"><i class="fas fa-clipboard-list fa-fw me-2"></i> Daily Nozzle Register</a></li>
        <li><a href="<?php echo BASE_URL; ?>/customer_credit" class="<?php echo ($route == '/customer_credit') ? 'active' : ''; ?>"><i class="fas fa-book fa-fw me-2"></i> Customer Credit Book</a></li>
        <li><a href="<?php echo BASE_URL; ?>/account_ledger" class="<?php echo ($route == '/account_ledger') ? 'active' : ''; ?>"><i class="fas fa-file-invoice-dollar fa-fw me-2"></i> Account Ledger</a></li>
        <li><a href="<?php echo BASE_URL; ?>/cash_book" class="<?php echo ($route == '/cash_book') ? 'active' : ''; ?>"><i class="fas fa-wallet fa-fw me-2"></i> Cash Book</a></li>
        <li><a href="<?php echo BASE_URL; ?>/bank_ledger" class="<?php echo ($route == '/bank_ledger') ? 'active' : ''; ?>"><i class="fas fa-university fa-fw me-2"></i> Bank Ledger</a></li>
        <li><a href="<?php echo BASE_URL; ?>/supply_orders" class="<?php echo ($route == '/supply_orders') ? 'active' : ''; ?>"><i class="fas fa-truck fa-fw me-2"></i> Supply Orders</a></li>
        <li><a href="<?php echo BASE_URL; ?>/reports" class="<?php echo ($route == '/reports') ? 'active' : ''; ?>"><i class="fas fa-chart-line fa-fw me-2"></i> Reports</a></li>
        <li><a href="<?php echo BASE_URL; ?>/master_data" class="<?php echo ($route == '/master_data') ? 'active' : ''; ?>"><i class="fas fa-database fa-fw me-2"></i> Master Data</a></li>
        <li><a href="<?php echo BASE_URL; ?>/settings" class="<?php echo ($route == '/settings') ? 'active' : ''; ?>"><i class="fas fa-cog fa-fw me-2"></i> Admin Settings</a></li>
    </ul>
</div>

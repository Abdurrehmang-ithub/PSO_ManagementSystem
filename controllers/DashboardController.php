<?php
// controllers/DashboardController.php

require_once __DIR__ . '/../config/database.php';

class DashboardController {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function index() {
        global $route; // Required for sidebar active link
        $page_title = "Home Dashboard";

        // Fetch metrics for the dashboard
        $today = date('Y-m-d');

        // Today's Fuel Sale (Amount)
        $stmt = $this->conn->prepare("SELECT SUM(sale_amount) as total_sale, SUM(net_sale_liters) as total_liters FROM daily_readings WHERE reading_date = :today");
        $stmt->execute([':today' => $today]);
        $sale_data = $stmt->fetch();
        $today_sale = $sale_data['total_sale'] ?? 0;
        $today_liters = $sale_data['total_liters'] ?? 0;

        // Today's Cash In (from Cash Book)
        $stmt = $this->conn->prepare("SELECT SUM(debit) as cash_in FROM cash_book WHERE transaction_date = :today");
        $stmt->execute([':today' => $today]);
        $cash_data = $stmt->fetch();
        $today_cash = $cash_data['cash_in'] ?? 0;

        // Current Bank Balance (Sum of all banks)
        $stmt = $this->conn->query("SELECT SUM(current_balance) as total_bank FROM banks");
        $bank_data = $stmt->fetch();
        $total_bank_balance = $bank_data['total_bank'] ?? 0;

        // Current Customer Receivable (Sum of all customer debit balances)
        $stmt = $this->conn->query("SELECT SUM(current_balance) as total_receivable FROM customers WHERE current_balance > 0");
        $receivable_data = $stmt->fetch();
        $total_receivable = $receivable_data['total_receivable'] ?? 0;

        // Pending/Overdue Supply Orders
        $stmt = $this->conn->prepare("SELECT COUNT(*) as overdue_count FROM supply_orders WHERE status = 'Overdue' AND balance > 0");
        $stmt->execute();
        $supply_data = $stmt->fetch();
        $overdue_supplies = $supply_data['overdue_count'] ?? 0;

        // Latest Transactions (from cash book)
        $stmt = $this->conn->query("SELECT * FROM cash_book ORDER BY id DESC LIMIT 5");
        $latest_transactions = $stmt->fetchAll();

        // This Month Profit & Loss Calculation
        $first_day = date('Y-m-01');
        
        $stmt = $this->conn->prepare("SELECT SUM(sale_amount) as m_sales FROM daily_readings WHERE reading_date >= :first_day");
        $stmt->execute([':first_day' => $first_day]);
        $m_sales = $stmt->fetch()['m_sales'] ?? 0;

        $stmt = $this->conn->prepare("SELECT SUM(total_cost) as m_purchases FROM supply_orders WHERE order_date >= :first_day");
        $stmt->execute([':first_day' => $first_day]);
        $m_purchases = $stmt->fetch()['m_purchases'] ?? 0;

        $stmt = $this->conn->prepare("SELECT SUM(amount) as m_expenses FROM expenses WHERE date >= :first_day");
        $stmt->execute([':first_day' => $first_day]);
        $m_expenses = $stmt->fetch()['m_expenses'] ?? 0;

        $net_profit = $m_sales - $m_purchases - $m_expenses;

        require_once __DIR__ . '/../views/dashboard/index.php';
    }
}
?>

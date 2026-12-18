<?php
// controllers/BankLedgerController.php

require_once __DIR__ . '/../config/database.php';

class BankLedgerController {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function index() {
        global $route;
        $page_title = "Bank Ledger";
        
        $bank_id = $_GET['bank_id'] ?? null;
        $month = $_GET['month'] ?? date('Y-m');
        $start_date = $month . '-01';
        $end_date = date('Y-m-t', strtotime($start_date));
        
        // Fetch all banks for dropdown
        $banks = $this->conn->query("SELECT * FROM banks")->fetchAll();
        
        // Default to first bank if none selected and banks exist
        if (!$bank_id && count($banks) > 0) {
            $bank_id = $banks[0]['id'];
        }

        $opening_balance = 0;
        $transactions = [];
        $current_bank = null;
        
        if ($bank_id) {
            // Get current bank details
            $stmt = $this->conn->prepare("SELECT * FROM banks WHERE id = ?");
            $stmt->execute([$bank_id]);
            $current_bank = $stmt->fetch();

            // Calculate opening balance up to start_date
            $stmt_open = $this->conn->prepare("SELECT SUM(deposit) - SUM(withdrawal) as opening_balance FROM bank_ledger WHERE bank_id = ? AND date < ?");
            $stmt_open->execute([$bank_id, $start_date]);
            $open_res = $stmt_open->fetch();
            $opening_balance = floatval($current_bank['opening_balance']) + floatval($open_res['opening_balance']);

            // Fetch transactions for selected month
            $stmt_tx = $this->conn->prepare("SELECT * FROM bank_ledger WHERE bank_id = ? AND date BETWEEN ? AND ? ORDER BY date ASC, id ASC");
            $stmt_tx->execute([$bank_id, $start_date, $end_date]);
            $transactions = $stmt_tx->fetchAll();
        }

        require_once __DIR__ . '/../views/bank_ledger/index.php';
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('/bank_ledger');
        
        $bank_id = $_POST['bank_id'];
        $date = $_POST['date'];
        $details = $_POST['details'];
        $deposit = floatval($_POST['deposit'] ?? 0);
        $withdrawal = floatval($_POST['withdrawal'] ?? 0);
        
        try {
            $this->conn->beginTransaction();

            // Get last balance
            $stmt_last = $this->conn->prepare("SELECT balance FROM bank_ledger WHERE bank_id = ? ORDER BY id DESC LIMIT 1");
            $stmt_last->execute([$bank_id]);
            $last_res = $stmt_last->fetch();
            
            if ($last_res) {
                $last_balance = floatval($last_res['balance']);
            } else {
                // If no transactions yet, fetch opening balance from banks table
                $stmt_bank = $this->conn->prepare("SELECT opening_balance FROM banks WHERE id = ?");
                $stmt_bank->execute([$bank_id]);
                $bank = $stmt_bank->fetch();
                $last_balance = floatval($bank['opening_balance']);
            }
            
            $new_balance = $last_balance + $deposit - $withdrawal;
            
            // Insert transaction
            $stmt = $this->conn->prepare("INSERT INTO bank_ledger (date, bank_id, transaction_details, deposit, withdrawal, balance) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$date, $bank_id, $details, $deposit, $withdrawal, $new_balance]);
            
            // Update current balance in banks table
            $stmt_update = $this->conn->prepare("UPDATE banks SET current_balance = ? WHERE id = ?");
            $stmt_update->execute([$new_balance, $bank_id]);

            $this->conn->commit();
            $_SESSION['success'] = "Bank transaction saved!";
        } catch(PDOException $e) {
            $this->conn->rollBack();
            $_SESSION['error'] = "Database Error: " . $e->getMessage();
        }
        
        redirect('/bank_ledger?bank_id=' . $bank_id . '&month=' . substr($date, 0, 7));
    }
}
?>

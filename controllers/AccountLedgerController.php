<?php
// controllers/AccountLedgerController.php

require_once __DIR__ . '/../config/database.php';

class AccountLedgerController {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function index() {
        global $route;
        $page_title = "Customer / Vendor Account Ledger";
        
        $accounts = $this->conn->query("SELECT * FROM accounts ORDER BY account_name ASC")->fetchAll();
        
        require_once __DIR__ . '/../views/account_ledger/index.php';
    }

    public function fetchLedger() {
        if (!isset($_GET['account_id']) || empty($_GET['account_id'])) {
            echo json_encode(['status' => 'error', 'message' => 'No account specified']);
            exit;
        }
        
        $account_id = $_GET['account_id'];
        
        $stmt_acc = $this->conn->prepare("SELECT * FROM accounts WHERE id = ?");
        $stmt_acc->execute([$account_id]);
        $account = $stmt_acc->fetch();
        
        if (!$account) {
            echo json_encode(['status' => 'error', 'message' => 'Account not found']);
            exit;
        }

        $stmt = $this->conn->prepare("SELECT * FROM account_ledger WHERE account_id = ? ORDER BY transaction_date ASC, id ASC");
        $stmt->execute([$account_id]);
        $transactions = $stmt->fetchAll();

        // Recalculate running balance
        $result = [];
        $running_balance = floatval($account['opening_balance']);
        $total_debit = 0;
        $total_credit = 0;

        foreach ($transactions as $tx) {
            $running_balance += $tx['debit'] - $tx['credit'];
            $total_debit += $tx['debit'];
            $total_credit += $tx['credit'];
            
            $tx['dynamic_balance'] = $running_balance;
            $tx['balance_status'] = $running_balance > 0 ? 'Dr' : ($running_balance < 0 ? 'Cr' : '');
            
            // We should also update the db running_balance if it was out of sync, but for now we just return dynamic.
            
            $result[] = $tx;
        }
        
        $closing_status = $running_balance > 0 ? 'Dr' : ($running_balance < 0 ? 'Cr' : '');

        echo json_encode([
            'status' => 'success',
            'account' => $account,
            'opening_balance' => floatval($account['opening_balance']),
            'transactions' => $result,
            'total_debit' => $total_debit,
            'total_credit' => $total_credit,
            'closing_balance' => $running_balance,
            'closing_status' => $closing_status
        ]);
        exit;
    }

    public function saveTransaction() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') exit;
        
        $account_id = $_POST['account_id'];
        $date = $_POST['transaction_date'];
        $ref = $_POST['reference_no'];
        $desc = $_POST['description'];
        $debit = floatval($_POST['debit'] ?? 0);
        $credit = floatval($_POST['credit'] ?? 0);
        $remarks = $_POST['remarks'] ?? '';
        
        try {
            $this->conn->beginTransaction();
            
            $stmt = $this->conn->prepare("INSERT INTO account_ledger (account_id, transaction_date, reference_no, description, debit, credit, remarks, running_balance, balance_status) VALUES (?, ?, ?, ?, ?, ?, ?, 0, '')");
            $stmt->execute([$account_id, $date, $ref, $desc, $debit, $credit, $remarks]);
            
            // We could recalculate and update all running_balances here, but we'll do it dynamically on fetch
            // Let's at least update current_balance in accounts table
            
            $this->recalculateAccountBalance($account_id);
            
            $this->conn->commit();
            echo json_encode(['status' => 'success', 'message' => 'Transaction added successfully.']);
        } catch(Exception $e) {
            $this->conn->rollBack();
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
        exit;
    }

    public function updateTransaction() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') exit;
        
        $id = $_POST['id'];
        $account_id = $_POST['account_id'];
        $date = $_POST['transaction_date'];
        $ref = $_POST['reference_no'];
        $desc = $_POST['description'];
        $debit = floatval($_POST['debit'] ?? 0);
        $credit = floatval($_POST['credit'] ?? 0);
        $remarks = $_POST['remarks'] ?? '';
        
        try {
            $this->conn->beginTransaction();
            
            $stmt = $this->conn->prepare("UPDATE account_ledger SET transaction_date=?, reference_no=?, description=?, debit=?, credit=?, remarks=? WHERE id=?");
            $stmt->execute([$date, $ref, $desc, $debit, $credit, $remarks, $id]);
            
            $this->recalculateAccountBalance($account_id);
            
            $this->conn->commit();
            echo json_encode(['status' => 'success', 'message' => 'Transaction updated successfully.']);
        } catch(Exception $e) {
            $this->conn->rollBack();
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
        exit;
    }

    public function deleteTransaction() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') exit;
        
        $id = $_POST['id'];
        $account_id = $_POST['account_id'];
        
        try {
            $this->conn->beginTransaction();
            
            $stmt = $this->conn->prepare("DELETE FROM account_ledger WHERE id=?");
            $stmt->execute([$id]);
            
            $this->recalculateAccountBalance($account_id);
            
            $this->conn->commit();
            echo json_encode(['status' => 'success', 'message' => 'Transaction deleted successfully.']);
        } catch(Exception $e) {
            $this->conn->rollBack();
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
        exit;
    }
    
    private function recalculateAccountBalance($account_id) {
        // Recalculates and updates the current_balance on the accounts table
        $stmt_acc = $this->conn->prepare("SELECT opening_balance FROM accounts WHERE id = ?");
        $stmt_acc->execute([$account_id]);
        $acc = $stmt_acc->fetch();
        
        $stmt_tx = $this->conn->prepare("SELECT SUM(debit) as tot_deb, SUM(credit) as tot_cred FROM account_ledger WHERE account_id = ?");
        $stmt_tx->execute([$account_id]);
        $txs = $stmt_tx->fetch();
        
        $new_bal = floatval($acc['opening_balance']) + floatval($txs['tot_deb']) - floatval($txs['tot_cred']);
        
        $stmt_upd = $this->conn->prepare("UPDATE accounts SET current_balance = ? WHERE id = ?");
        $stmt_upd->execute([$new_bal, $account_id]);
    }
    
    // Additional endpoints for adding accounts
    public function saveAccount() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') exit;
        
        $type = $_POST['account_type'];
        $name = $_POST['account_name'];
        $phone = $_POST['phone'] ?? '';
        $address = $_POST['address'] ?? '';
        $open_bal = floatval($_POST['opening_balance'] ?? 0);
        
        try {
            $stmt = $this->conn->prepare("INSERT INTO accounts (account_type, account_name, phone, address, opening_balance, current_balance) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$type, $name, $phone, $address, $open_bal, $open_bal]);
            
            echo json_encode(['status' => 'success', 'message' => 'Account created successfully.']);
        } catch(Exception $e) {
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
        exit;
    }
}
?>

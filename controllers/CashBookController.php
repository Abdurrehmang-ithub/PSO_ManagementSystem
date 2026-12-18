<?php
// controllers/CashBookController.php

require_once __DIR__ . '/../config/database.php';

class CashBookController {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function index() {
        global $route;
        $page_title = "Cash Book - Income Receipts";
        
        // Just load the view, data will be fetched via AJAX
        require_once __DIR__ . '/../views/cash_book/index.php';
    }

    public function fetchTransactions() {
        $month = $_GET['month'] ?? date('Y-m');
        $start_date = $month . '-01';
        $end_date = date('Y-m-t', strtotime($start_date));
        
        $stmt_open = $this->conn->prepare("SELECT SUM(debit) - SUM(credit) as opening_balance FROM cash_book WHERE transaction_date < ?");
        $stmt_open->execute([$start_date]);
        $open_res = $stmt_open->fetch();
        $opening_balance = floatval($open_res['opening_balance']);
        
        $stmt = $this->conn->prepare("SELECT * FROM cash_book WHERE transaction_date BETWEEN ? AND ? ORDER BY transaction_date ASC, id ASC");
        $stmt->execute([$start_date, $end_date]);
        $transactions = $stmt->fetchAll();

        // Recalculate running balance dynamically
        $result = [];
        $running_balance = $opening_balance;
        $total_debit = 0;
        $total_credit = 0;

        foreach ($transactions as $tx) {
            $running_balance += $tx['debit'] - $tx['credit'];
            $total_debit += $tx['debit'];
            $total_credit += $tx['credit'];
            $tx['dynamic_balance'] = $running_balance; // Add dynamically calculated balance
            $result[] = $tx;
        }

        echo json_encode([
            'status' => 'success',
            'opening_balance' => $opening_balance,
            'transactions' => $result,
            'total_debit' => $total_debit,
            'total_credit' => $total_credit,
            'closing_balance' => $running_balance
        ]);
        exit;
    }

    public function saveTransaction() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') exit;
        
        $date = $_POST['transaction_date'];
        $desc = $_POST['description'];
        $ref = $_POST['reference_page'];
        $debit = floatval($_POST['debit'] ?? 0);
        $credit = floatval($_POST['credit'] ?? 0);
        $remarks = $_POST['remarks'] ?? '';
        
        try {
            // We just store a placeholder 0 for running_balance and recalculate it during fetch.
            // Or we calculate it here based on previous transactions. Since transactions can be inserted out of order, 
            // the most robust way is to just let the fetch logic calculate the true running balance, but we'll try to keep DB consistent.
            
            $stmt = $this->conn->prepare("INSERT INTO cash_book (transaction_date, description, reference_page, debit, credit, remarks, running_balance) VALUES (?, ?, ?, ?, ?, ?, 0)");
            $stmt->execute([$date, $desc, $ref, $debit, $credit, $remarks]);
            
            echo json_encode(['status' => 'success', 'message' => 'Transaction added successfully.']);
        } catch(PDOException $e) {
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
        exit;
    }

    public function updateTransaction() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') exit;
        
        $id = $_POST['id'];
        $date = $_POST['transaction_date'];
        $desc = $_POST['description'];
        $ref = $_POST['reference_page'];
        $debit = floatval($_POST['debit'] ?? 0);
        $credit = floatval($_POST['credit'] ?? 0);
        $remarks = $_POST['remarks'] ?? '';
        
        try {
            $stmt = $this->conn->prepare("UPDATE cash_book SET transaction_date=?, description=?, reference_page=?, debit=?, credit=?, remarks=? WHERE id=?");
            $stmt->execute([$date, $desc, $ref, $debit, $credit, $remarks, $id]);
            
            echo json_encode(['status' => 'success', 'message' => 'Transaction updated successfully.']);
        } catch(PDOException $e) {
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
        exit;
    }

    public function deleteTransaction() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') exit;
        
        $id = $_POST['id'];
        
        try {
            $stmt = $this->conn->prepare("DELETE FROM cash_book WHERE id=?");
            $stmt->execute([$id]);
            
            echo json_encode(['status' => 'success', 'message' => 'Transaction deleted successfully.']);
        } catch(PDOException $e) {
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
        exit;
    }
}
?>

<?php
// controllers/CustomerCreditController.php

require_once __DIR__ . '/../config/database.php';

class CustomerCreditController {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function index() {
        global $route;
        $page_title = "Customer Credit Book";
        
        $customer_id = $_GET['customer_id'] ?? null;
        $month = $_GET['month'] ?? date('Y-m');
        $start_date = $month . '-01';
        $end_date = date('Y-m-t', strtotime($start_date));
        
        // Fetch all customers for dropdown
        $customers = $this->conn->query("SELECT * FROM customers")->fetchAll();
        
        if (!$customer_id && count($customers) > 0) {
            $customer_id = $customers[0]['id'];
        }

        $opening_balance = 0;
        $transactions = [];
        $current_customer = null;
        
        if ($customer_id) {
            $stmt = $this->conn->prepare("SELECT * FROM customers WHERE id = ?");
            $stmt->execute([$customer_id]);
            $current_customer = $stmt->fetch();

            // Calculate opening balance before this month (type debit adds to balance, credit reduces)
            $stmt_open = $this->conn->prepare("SELECT SUM(CASE WHEN type='debit' THEN amount ELSE -amount END) as opening_balance FROM customer_transactions WHERE customer_id = ? AND date < ?");
            $stmt_open->execute([$customer_id, $start_date]);
            $open_res = $stmt_open->fetch();
            $opening_balance = floatval($current_customer['opening_balance']) + floatval($open_res['opening_balance']);

            $stmt_tx = $this->conn->prepare("SELECT * FROM customer_transactions WHERE customer_id = ? AND date BETWEEN ? AND ? ORDER BY date ASC, id ASC");
            $stmt_tx->execute([$customer_id, $start_date, $end_date]);
            $transactions = $stmt_tx->fetchAll();
        }

        require_once __DIR__ . '/../views/customer_credit/index.php';
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('/customer_credit');
        
        $customer_id = $_POST['customer_id'];
        $date = $_POST['date'];
        $chit_number = $_POST['chit_number'];
        $product_details = $_POST['product_details'];
        $type = $_POST['type']; // 'debit' (sale) or 'credit' (payment received)
        $amount = floatval($_POST['amount'] ?? 0);
        $remarks = $_POST['remarks'];
        
        try {
            $this->conn->beginTransaction();

            $stmt_last = $this->conn->prepare("SELECT running_balance FROM customer_transactions WHERE customer_id = ? ORDER BY id DESC LIMIT 1");
            $stmt_last->execute([$customer_id]);
            $last_res = $stmt_last->fetch();
            
            if ($last_res) {
                $last_balance = floatval($last_res['running_balance']);
            } else {
                $stmt_cust = $this->conn->prepare("SELECT opening_balance FROM customers WHERE id = ?");
                $stmt_cust->execute([$customer_id]);
                $cust = $stmt_cust->fetch();
                $last_balance = floatval($cust['opening_balance']);
            }
            
            $new_balance = $type === 'debit' ? $last_balance + $amount : $last_balance - $amount;
            
            $stmt = $this->conn->prepare("INSERT INTO customer_transactions (date, customer_id, chit_number, type, product_details, amount, remarks, running_balance) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$date, $customer_id, $chit_number, $type, $product_details, $amount, $remarks, $new_balance]);
            
            $stmt_update = $this->conn->prepare("UPDATE customers SET current_balance = ? WHERE id = ?");
            $stmt_update->execute([$new_balance, $customer_id]);

            $this->conn->commit();
            $_SESSION['success'] = "Transaction saved!";
        } catch(PDOException $e) {
            $this->conn->rollBack();
            $_SESSION['error'] = "Database Error: " . $e->getMessage();
        }
        
        redirect('/customer_credit?customer_id=' . $customer_id . '&month=' . substr($date, 0, 7));
    }
}
?>

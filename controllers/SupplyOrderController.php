<?php
// controllers/SupplyOrderController.php

require_once __DIR__ . '/../config/database.php';

class SupplyOrderController {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function index() {
        global $route;
        $page_title = "PSO Supply Order & Party Credit Book";
        
        $vendors = $this->conn->query("SELECT * FROM vendors ORDER BY name ASC")->fetchAll();
        $products = $this->conn->query("SELECT * FROM products WHERE category = 'Fuel' ORDER BY name ASC")->fetchAll();
        $banks = $this->conn->query("SELECT * FROM banks ORDER BY name ASC")->fetchAll();
        
        // Generate a new order number based on total orders today
        $stmt_count = $this->conn->prepare("SELECT COUNT(*) as cnt FROM supply_orders WHERE order_date = ?");
        $stmt_count->execute([date('Y-m-d')]);
        $count = $stmt_count->fetch()['cnt'];
        $new_order_no = "SO-" . date('Ymd') . "-" . str_pad($count + 1, 3, '0', STR_PAD_LEFT);

        require_once __DIR__ . '/../views/supply_orders/index.php';
    }

    public function fetchOrders() {
        $month = $_GET['month'] ?? date('Y-m');
        $start_date = $month . '-01';
        $end_date = date('Y-m-t', strtotime($start_date));
        
        $stmt = $this->conn->prepare("
            SELECT s.*, v.name as vendor_name, p.name as product_name,
            DATEDIFF(s.due_date, CURDATE()) as days_remaining
            FROM supply_orders s
            LEFT JOIN vendors v ON s.vendor_id = v.id
            LEFT JOIN products p ON s.product_id = p.id
            WHERE s.order_date BETWEEN ? AND ?
            ORDER BY s.order_date DESC, s.id DESC
        ");
        $stmt->execute([$start_date, $end_date]);
        $orders = $stmt->fetchAll();

        // Calculate summaries
        $summary = [
            'total_orders' => count($orders),
            'pending_orders' => 0,
            'overdue_orders' => 0,
            'total_liters' => 0,
            'total_cost' => 0,
            'total_paid' => 0,
            'outstanding_balance' => 0
        ];

        $result = [];
        foreach ($orders as $order) {
            $summary['total_liters'] += $order['order_liters'];
            $summary['total_cost'] += $order['total_cost'];
            $summary['total_paid'] += $order['paid_amount'];
            $summary['outstanding_balance'] += $order['remaining_amount'];
            
            if ($order['payment_status'] === 'Unpaid' || $order['payment_status'] === 'Partially Paid') {
                $summary['pending_orders']++;
                if ($order['days_remaining'] < 0) {
                    $summary['overdue_orders']++;
                }
            }
            
            $result[] = $order;
        }

        echo json_encode([
            'status' => 'success',
            'orders' => $result,
            'summary' => $summary
        ]);
        exit;
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') exit;
        
        $order_number = $_POST['order_number'];
        $order_date = $_POST['order_date'];
        $vendor_id = $_POST['vendor_id'];
        $product_id = $_POST['product_id'];
        $order_liters = floatval($_POST['order_liters'] ?? 0);
        $fuel_rate = floatval($_POST['fuel_rate'] ?? 0);
        $total_cost = $order_liters * $fuel_rate;
        $target_party = $_POST['target_party'];
        $invoice_number = $_POST['invoice_number'];
        $vehicle_number = $_POST['vehicle_number'];
        $driver_name = $_POST['driver_name'];
        $due_date = $_POST['due_date'];
        $remarks = $_POST['remarks'] ?? '';
        
        try {
            $stmt = $this->conn->prepare("
                INSERT INTO supply_orders 
                (order_number, order_date, vendor_id, product_id, order_liters, fuel_rate, total_cost, remaining_amount, payment_status, target_party, invoice_number, vehicle_number, driver_name, due_date, remarks) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Unpaid', ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $order_number, $order_date, $vendor_id, $product_id, $order_liters, $fuel_rate, $total_cost, $total_cost, 
                $target_party, $invoice_number, $vehicle_number, $driver_name, $due_date, $remarks
            ]);
            
            echo json_encode(['status' => 'success', 'message' => 'Supply order saved successfully.']);
        } catch(PDOException $e) {
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
        exit;
    }

    public function update() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') exit;
        
        $id = $_POST['id'];
        $order_date = $_POST['order_date'];
        $vendor_id = $_POST['vendor_id'];
        $product_id = $_POST['product_id'];
        $order_liters = floatval($_POST['order_liters'] ?? 0);
        $fuel_rate = floatval($_POST['fuel_rate'] ?? 0);
        $total_cost = $order_liters * $fuel_rate;
        $target_party = $_POST['target_party'];
        $invoice_number = $_POST['invoice_number'];
        $vehicle_number = $_POST['vehicle_number'];
        $driver_name = $_POST['driver_name'];
        $due_date = $_POST['due_date'];
        $remarks = $_POST['remarks'] ?? '';
        
        try {
            // Must fetch current paid_amount to recalculate remaining_amount properly
            $stmt_old = $this->conn->prepare("SELECT paid_amount FROM supply_orders WHERE id = ?");
            $stmt_old->execute([$id]);
            $old = $stmt_old->fetch();
            $paid = floatval($old['paid_amount']);
            
            $remaining = $total_cost - $paid;
            $status = 'Unpaid';
            if ($paid > 0) $status = 'Partially Paid';
            if ($remaining <= 0) $status = 'Paid';
            
            $stmt = $this->conn->prepare("
                UPDATE supply_orders SET 
                order_date=?, vendor_id=?, product_id=?, order_liters=?, fuel_rate=?, total_cost=?, remaining_amount=?, payment_status=?, target_party=?, invoice_number=?, vehicle_number=?, driver_name=?, due_date=?, remarks=? 
                WHERE id=?
            ");
            $stmt->execute([
                $order_date, $vendor_id, $product_id, $order_liters, $fuel_rate, $total_cost, $remaining, $status, 
                $target_party, $invoice_number, $vehicle_number, $driver_name, $due_date, $remarks, $id
            ]);
            
            echo json_encode(['status' => 'success', 'message' => 'Supply order updated.']);
        } catch(PDOException $e) {
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
        exit;
    }

    public function delete() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') exit;
        
        $id = $_POST['id'];
        
        try {
            $stmt = $this->conn->prepare("DELETE FROM supply_orders WHERE id=?");
            $stmt->execute([$id]);
            
            echo json_encode(['status' => 'success', 'message' => 'Order deleted successfully.']);
        } catch(PDOException $e) {
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
        exit;
    }

    public function addPayment() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') exit;
        
        $order_id = $_POST['supply_order_id'];
        $date = $_POST['payment_date'];
        $method = $_POST['payment_method'];
        $bank_id = !empty($_POST['bank_id']) ? $_POST['bank_id'] : null;
        $ref_num = $_POST['reference_number'] ?? '';
        $amount = floatval($_POST['paid_amount'] ?? 0);
        $remarks = $_POST['remarks'] ?? '';
        
        try {
            $this->conn->beginTransaction();
            
            // 1. Insert Payment
            $stmt_pay = $this->conn->prepare("INSERT INTO supply_payments (supply_order_id, payment_date, payment_method, bank_id, reference_number, paid_amount, remarks) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt_pay->execute([$order_id, $date, $method, $bank_id, $ref_num, $amount, $remarks]);
            
            // 2. Update Order
            $stmt_order = $this->conn->prepare("SELECT total_cost, paid_amount, order_number FROM supply_orders WHERE id = ?");
            $stmt_order->execute([$order_id]);
            $order = $stmt_order->fetch();
            
            $new_paid = floatval($order['paid_amount']) + $amount;
            $new_rem = floatval($order['total_cost']) - $new_paid;
            
            $status = 'Unpaid';
            if ($new_paid > 0) $status = 'Partially Paid';
            if ($new_rem <= 0) $status = 'Paid';
            
            $stmt_upd = $this->conn->prepare("UPDATE supply_orders SET paid_amount = ?, remaining_amount = ?, payment_status = ? WHERE id = ?");
            $stmt_upd->execute([$new_paid, $new_rem, $status, $order_id]);
            
            // 3. Automatic Cross-Module Ledger Integration
            $desc = "Payment for Supply Order " . $order['order_number'];
            if ($method === 'Cash') {
                // Cash Book (Credit / Expense)
                // Need to calculate running_balance
                $stmt_cb_last = $this->conn->query("SELECT running_balance FROM cash_book ORDER BY id DESC LIMIT 1");
                $cb_last = $stmt_cb_last->fetch();
                $cb_bal = $cb_last ? floatval($cb_last['running_balance']) : 0;
                $cb_new_bal = $cb_bal - $amount; // Expense decreases balance
                
                $stmt_cb = $this->conn->prepare("INSERT INTO cash_book (transaction_date, description, reference_page, debit, credit, running_balance, remarks) VALUES (?, ?, ?, 0, ?, ?, ?)");
                $stmt_cb->execute([$date, $desc, $order['order_number'], $amount, $cb_new_bal, 'Auto-generated from Supply Orders']);
            } 
            elseif ($method === 'Bank' && $bank_id) {
                // Bank Ledger (Withdrawal)
                $stmt_bk_last = $this->conn->prepare("SELECT balance FROM bank_ledger WHERE bank_id = ? ORDER BY id DESC LIMIT 1");
                $stmt_bk_last->execute([$bank_id]);
                $bk_last = $stmt_bk_last->fetch();
                
                if ($bk_last) {
                    $bk_bal = floatval($bk_last['balance']);
                } else {
                    $stmt_bk_init = $this->conn->prepare("SELECT opening_balance FROM banks WHERE id = ?");
                    $stmt_bk_init->execute([$bank_id]);
                    $bk_bal = floatval($stmt_bk_init->fetch()['opening_balance']);
                }
                
                $bk_new_bal = $bk_bal - $amount;
                
                $stmt_bk = $this->conn->prepare("INSERT INTO bank_ledger (date, bank_id, transaction_details, deposit, withdrawal, balance) VALUES (?, ?, ?, 0, ?, ?)");
                $stmt_bk->execute([$date, $bank_id, $desc, $amount, $bk_new_bal]);
                
                // Update banks current_balance
                $stmt_bk_upd = $this->conn->prepare("UPDATE banks SET current_balance = ? WHERE id = ?");
                $stmt_bk_upd->execute([$bk_new_bal, $bank_id]);
            }

            $this->conn->commit();
            echo json_encode(['status' => 'success', 'message' => 'Payment added and ledgers updated successfully!']);
        } catch(Exception $e) {
            $this->conn->rollBack();
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
        exit;
    }
}
?>

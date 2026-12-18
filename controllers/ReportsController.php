<?php
// controllers/ReportsController.php

require_once __DIR__ . '/../config/database.php';

class ReportsController {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function index() {
        global $route;
        $page_title = "Reports Center";
        
        $products = $this->conn->query("SELECT * FROM products ORDER BY name ASC")->fetchAll();
        $nozzles = $this->conn->query("SELECT * FROM nozzles ORDER BY name ASC")->fetchAll();
        $customers = $this->conn->query("SELECT * FROM customers ORDER BY name ASC")->fetchAll();
        $suppliers = $this->conn->query("SELECT * FROM vendors ORDER BY name ASC")->fetchAll();
        $banks = $this->conn->query("SELECT * FROM banks ORDER BY name ASC")->fetchAll();

        require_once __DIR__ . '/../views/reports/index.php';
    }

    public function fetchReport() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') exit;
        
        $type = $_POST['report_type'];
        $start_date = $_POST['start_date'] ?? date('Y-m-d');
        $end_date = $_POST['end_date'] ?? date('Y-m-d');
        
        $data = [];
        $columns = [];
        $title = "Report";
        
        try {
            switch ($type) {
                case 'daily_sales':
                    $title = "Daily Sales Report";
                    $columns = ['Date', 'Nozzle Name', 'Product', 'Prev Reading', 'Today Reading', 'Net Sale (Liters)', 'Fuel Rate', 'Sale Amount'];
                    
                    $stmt = $this->conn->prepare("
                        SELECT dr.reading_date, n.name as nozzle_name, p.name as product_name, 
                               dr.previous_reading, dr.today_reading, dr.net_sale_liters, dr.fuel_rate, dr.sale_amount
                        FROM daily_readings dr
                        JOIN nozzles n ON dr.nozzle_id = n.id
                        JOIN products p ON n.product_id = p.id
                        WHERE dr.reading_date BETWEEN ? AND ?
                        ORDER BY dr.reading_date DESC, n.id ASC
                    ");
                    $stmt->execute([$start_date, $end_date]);
                    
                    foreach($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
                        $data[] = [
                            date('d-M-Y', strtotime($row['reading_date'])),
                            $row['nozzle_name'],
                            $row['product_name'],
                            number_format($row['previous_reading'], 2),
                            number_format($row['today_reading'], 2),
                            number_format($row['net_sale_liters'], 2),
                            number_format($row['fuel_rate'], 2),
                            number_format($row['sale_amount'], 2)
                        ];
                    }
                    break;
                    
                case 'monthly_sales':
                    $title = "Monthly Sales Report";
                    $columns = ['Month', 'Total PMG (Liters)', 'Total HSD (Liters)', 'Total Liters', 'Total Revenue'];
                    
                    $stmt = $this->conn->prepare("
                        SELECT DATE_FORMAT(dr.reading_date, '%Y-%m') as month,
                               SUM(CASE WHEN p.name LIKE '%PMG%' OR p.name LIKE '%Petrol%' THEN dr.net_sale_liters ELSE 0 END) as pmg_liters,
                               SUM(CASE WHEN p.name LIKE '%HSD%' OR p.name LIKE '%Diesel%' THEN dr.net_sale_liters ELSE 0 END) as hsd_liters,
                               SUM(dr.net_sale_liters) as total_liters,
                               SUM(dr.sale_amount) as total_revenue
                        FROM daily_readings dr
                        JOIN products p ON n.product_id = p.id
                        JOIN nozzles n ON dr.nozzle_id = n.id
                        WHERE dr.reading_date BETWEEN ? AND ?
                        GROUP BY month
                        ORDER BY month DESC
                    ");
                    $stmt->execute([$start_date, $end_date]);
                    
                    foreach($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
                        $data[] = [
                            $row['month'],
                            number_format($row['pmg_liters'], 2),
                            number_format($row['hsd_liters'], 2),
                            number_format($row['total_liters'], 2),
                            number_format($row['total_revenue'], 2)
                        ];
                    }
                    break;

                case 'cashbook':
                    $title = "Cash Book Report";
                    $columns = ['Date', 'Description', 'Reference', 'Debit (In)', 'Credit (Out)', 'Running Balance'];
                    
                    $stmt = $this->conn->prepare("
                        SELECT transaction_date, description, reference_page, debit, credit, running_balance
                        FROM cash_book
                        WHERE transaction_date BETWEEN ? AND ?
                        ORDER BY transaction_date ASC, id ASC
                    ");
                    $stmt->execute([$start_date, $end_date]);
                    
                    foreach($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
                        $data[] = [
                            date('d-M-Y', strtotime($row['transaction_date'])),
                            $row['description'],
                            $row['reference_page'],
                            number_format($row['debit'], 2),
                            number_format($row['credit'], 2),
                            number_format($row['running_balance'], 2)
                        ];
                    }
                    break;

                case 'bank_ledger':
                    $title = "Bank Ledger Report";
                    $columns = ['Date', 'Bank Name', 'Transaction Details', 'Deposit', 'Withdrawal', 'Running Balance'];
                    
                    $bank_filter = !empty($_POST['bank_id']) ? "AND bl.bank_id = " . intval($_POST['bank_id']) : "";
                    
                    $stmt = $this->conn->prepare("
                        SELECT bl.date, b.name as bank_name, bl.transaction_details, bl.deposit, bl.withdrawal, bl.balance
                        FROM bank_ledger bl
                        JOIN banks b ON bl.bank_id = b.id
                        WHERE bl.date BETWEEN ? AND ? $bank_filter
                        ORDER BY bl.date ASC, bl.id ASC
                    ");
                    $stmt->execute([$start_date, $end_date]);
                    
                    foreach($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
                        $data[] = [
                            date('d-M-Y', strtotime($row['date'])),
                            $row['bank_name'],
                            $row['transaction_details'],
                            number_format($row['deposit'], 2),
                            number_format($row['withdrawal'], 2),
                            number_format($row['balance'], 2)
                        ];
                    }
                    break;
                    
                case 'supplier_report':
                    $title = "Supply Order Report";
                    $columns = ['Order No', 'Date', 'Supplier', 'Product', 'Order Liters', 'Total Cost', 'Paid', 'Remaining', 'Status', 'Due Date'];
                    
                    $stmt = $this->conn->prepare("
                        SELECT s.order_number, s.order_date, v.name as supplier, p.name as product, 
                               s.order_liters, s.total_cost, s.paid_amount, s.remaining_amount, s.payment_status, s.due_date
                        FROM supply_orders s
                        LEFT JOIN vendors v ON s.vendor_id = v.id
                        LEFT JOIN products p ON s.product_id = p.id
                        WHERE s.order_date BETWEEN ? AND ?
                        ORDER BY s.order_date DESC
                    ");
                    $stmt->execute([$start_date, $end_date]);
                    
                    foreach($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
                        $data[] = [
                            $row['order_number'],
                            date('d-M-Y', strtotime($row['order_date'])),
                            $row['supplier'],
                            $row['product'],
                            number_format($row['order_liters'], 2),
                            number_format($row['total_cost'], 2),
                            number_format($row['paid_amount'], 2),
                            number_format($row['remaining_amount'], 2),
                            $row['payment_status'],
                            date('d-M-Y', strtotime($row['due_date']))
                        ];
                    }
                    break;
                    
                default:
                    throw new Exception("Report type '$type' is currently under development in the next batch.");
            }
            
            echo json_encode([
                'status' => 'success',
                'title' => $title,
                'columns' => $columns,
                'data' => $data
            ]);
            
        } catch(Exception $e) {
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
        exit;
    }
}
?>

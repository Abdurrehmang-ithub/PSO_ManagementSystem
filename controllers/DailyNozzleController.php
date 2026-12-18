<?php
// controllers/DailyNozzleController.php

require_once __DIR__ . '/../config/database.php';

class DailyNozzleController {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function index() {
        global $route;
        $page_title = "Daily Nozzle Reading & Fuel Sales Register";
        
        require_once __DIR__ . '/../views/daily_readings/index.php';
    }

    public function fetchReadings() {
        $month = $_GET['month'] ?? date('Y-m');
        $start_date = $month . '-01';
        $end_date = date('Y-m-t', strtotime($start_date));
        
        // Fetch nozzles
        $stmt_nozzles = $this->conn->query("SELECT n.*, p.name as product_name, p.current_rate, p.category FROM nozzles n JOIN products p ON n.product_id = p.id WHERE p.category = 'Fuel' ORDER BY n.id ASC");
        $nozzles = $stmt_nozzles->fetchAll();
        
        // Fetch all readings for the month
        $stmt_readings = $this->conn->prepare("SELECT * FROM daily_readings WHERE reading_date BETWEEN ? AND ? ORDER BY reading_date DESC");
        $stmt_readings->execute([$start_date, $end_date]);
        $raw_readings = $stmt_readings->fetchAll();
        
        // Pivot readings by date
        $readings_by_date = [];
        foreach($raw_readings as $r) {
            $date = $r['reading_date'];
            if (!isset($readings_by_date[$date])) {
                $readings_by_date[$date] = [];
            }
            $readings_by_date[$date][$r['nozzle_id']] = $r;
        }

        echo json_encode([
            'status' => 'success',
            'nozzles' => $nozzles,
            'readings' => $readings_by_date
        ]);
        exit;
    }
    
    public function getPreviousReadings() {
        $date = $_GET['date'] ?? date('Y-m-d');
        
        // Get all active nozzles
        $stmt_nozzles = $this->conn->query("SELECT n.*, p.name as product_name, p.current_rate FROM nozzles n JOIN products p ON n.product_id = p.id WHERE p.category = 'Fuel' ORDER BY n.id ASC");
        $nozzles = $stmt_nozzles->fetchAll();
        
        $data = [];
        foreach ($nozzles as $n) {
            // Check if reading exists for selected date
            $stmt_check = $this->conn->prepare("SELECT * FROM daily_readings WHERE reading_date = ? AND nozzle_id = ?");
            $stmt_check->execute([$date, $n['id']]);
            $existing = $stmt_check->fetch();
            
            if ($existing) {
                // Return existing record for editing
                $data[$n['id']] = [
                    'id' => $existing['id'],
                    'previous_reading' => $existing['previous_reading'],
                    'today_reading' => $existing['today_reading'],
                    'net_sale' => $existing['net_sale_liters'],
                    'rate' => $existing['fuel_rate'],
                    'amount' => $existing['sale_amount'],
                    'operator_name' => $existing['operator_name']
                ];
            } else {
                // Fetch the closest reading before this date for previous reading
                $stmt_prev = $this->conn->prepare("SELECT today_reading FROM daily_readings WHERE nozzle_id = ? AND reading_date < ? ORDER BY reading_date DESC LIMIT 1");
                $stmt_prev->execute([$n['id'], $date]);
                $prev = $stmt_prev->fetch();
                
                $prev_read = $prev ? $prev['today_reading'] : $n['opening_reading']; // fallback to opening if no readings yet
                
                $data[$n['id']] = [
                    'id' => '',
                    'previous_reading' => $prev_read,
                    'today_reading' => '',
                    'net_sale' => 0,
                    'rate' => $n['current_rate'],
                    'amount' => 0,
                    'operator_name' => ''
                ];
            }
        }
        
        echo json_encode(['status' => 'success', 'data' => $data]);
        exit;
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') exit;
        
        $date = $_POST['reading_date'];
        
        try {
            $this->conn->beginTransaction();
            
            foreach ($_POST['nozzles'] as $nozzle_id => $data) {
                if (empty($data['today_reading'])) continue; 
                
                $id = $data['id'] ?? '';
                $prev = floatval($data['previous_reading']);
                $curr = floatval($data['today_reading']);
                $rate = floatval($data['rate']);
                
                if ($curr < $prev) {
                    throw new Exception("Today's reading cannot be less than previous reading for nozzle ID: $nozzle_id");
                }
                
                $net_sale = $curr - $prev;
                $amount = $net_sale * $rate;
                $operator = $data['operator_name'] ?? '';
                
                if (!empty($id)) {
                    // Update
                    $stmt = $this->conn->prepare("UPDATE daily_readings SET previous_reading=?, today_reading=?, net_sale_liters=?, fuel_rate=?, sale_amount=?, operator_name=? WHERE id=?");
                    $stmt->execute([$prev, $curr, $net_sale, $rate, $amount, $operator, $id]);
                } else {
                    // Insert
                    $stmt = $this->conn->prepare("INSERT INTO daily_readings (reading_date, nozzle_id, previous_reading, today_reading, net_sale_liters, fuel_rate, sale_amount, operator_name) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$date, $nozzle_id, $prev, $curr, $net_sale, $rate, $amount, $operator]);
                }
                
                // Update current reading in nozzles table (so the master file reflects the latest)
                // Note: Only update if this is the most recent date entry
                $stmt_check_latest = $this->conn->prepare("SELECT COUNT(*) as newer FROM daily_readings WHERE nozzle_id = ? AND reading_date > ?");
                $stmt_check_latest->execute([$nozzle_id, $date]);
                $is_latest = $stmt_check_latest->fetch()['newer'] == 0;
                
                if($is_latest) {
                    $stmt2 = $this->conn->prepare("UPDATE nozzles SET current_reading = ? WHERE id = ?");
                    $stmt2->execute([$curr, $nozzle_id]);
                }
            }
            
            $this->conn->commit();
            echo json_encode(['status' => 'success', 'message' => 'Readings saved successfully!']);
        } catch(Exception $e) {
            $this->conn->rollBack();
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
        exit;
    }
}
?>

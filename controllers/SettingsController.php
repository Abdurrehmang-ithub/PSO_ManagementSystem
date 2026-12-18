<?php
// controllers/SettingsController.php

require_once __DIR__ . '/../config/database.php';

class SettingsController {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function index() {
        global $route;
        $page_title = "Admin Settings";
        
        $company = $this->conn->query("SELECT * FROM company_settings WHERE id = 1")->fetch();
        $admin = $this->conn->prepare("SELECT * FROM admin WHERE id = ?");
        $admin->execute([$_SESSION['admin_id']]);
        $user = $admin->fetch();
        
        $logs = $this->conn->query("SELECT * FROM activity_logs ORDER BY id DESC LIMIT 50")->fetchAll();

        require_once __DIR__ . '/../views/settings/index.php';
    }

    private function logActivity($action, $desc) {
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
        $user = $_SESSION['admin_username'] ?? 'System';
        $stmt = $this->conn->prepare("INSERT INTO activity_logs (admin_username, action_type, description, ip_address) VALUES (?, ?, ?, ?)");
        $stmt->execute([$user, $action, $desc, $ip]);
    }

    public function updateCompany() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') exit;
        
        $name = $_POST['company_name'];
        $address = $_POST['address'];
        $phone = $_POST['phone'];
        $email = $_POST['email'];
        $fy = $_POST['financial_year'];
        $curr = $_POST['currency'];
        
        try {
            $stmt = $this->conn->prepare("UPDATE company_settings SET company_name=?, address=?, phone=?, email=?, financial_year=?, currency=? WHERE id=1");
            $stmt->execute([$name, $address, $phone, $email, $fy, $curr]);
            
            $_SESSION['company_name'] = $name;
            
            $this->logActivity('Settings Update', 'Updated Company Settings');
            
            echo json_encode(['status' => 'success', 'message' => 'Company settings updated successfully!']);
        } catch(Exception $e) {
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
        exit;
    }

    public function updateProfile() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') exit;
        
        $name = $_POST['name'];
        $email = $_POST['email'];
        $mobile = $_POST['mobile'];
        $id = $_SESSION['admin_id'];
        
        try {
            $stmt = $this->conn->prepare("UPDATE admin SET name=?, email=?, mobile=? WHERE id=?");
            $stmt->execute([$name, $email, $mobile, $id]);
            
            $this->logActivity('Profile Update', 'Updated Admin Profile information');
            
            echo json_encode(['status' => 'success', 'message' => 'Profile updated successfully!']);
        } catch(Exception $e) {
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
        exit;
    }

    public function changePassword() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') exit;
        
        $current = $_POST['current_password'];
        $new = $_POST['new_password'];
        $id = $_SESSION['admin_id'];
        
        try {
            $stmt = $this->conn->prepare("SELECT password FROM admin WHERE id = ?");
            $stmt->execute([$id]);
            $hash = $stmt->fetchColumn();
            
            if (password_verify($current, $hash)) {
                $new_hash = password_hash($new, PASSWORD_BCRYPT);
                $upd = $this->conn->prepare("UPDATE admin SET password = ? WHERE id = ?");
                $upd->execute([$new_hash, $id]);
                
                $this->logActivity('Password Change', 'Admin changed their password successfully');
                echo json_encode(['status' => 'success', 'message' => 'Password changed successfully!']);
            } else {
                $this->logActivity('Failed Password Change', 'Admin attempted to change password but entered incorrect current password');
                echo json_encode(['status' => 'error', 'message' => 'Current password is incorrect!']);
            }
        } catch(Exception $e) {
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
        exit;
    }

    public function factoryReset() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') exit;
        
        $pwd = $_POST['password'];
        $id = $_SESSION['admin_id'];
        
        try {
            $stmt = $this->conn->prepare("SELECT password FROM admin WHERE id = ?");
            $stmt->execute([$id]);
            $hash = $stmt->fetchColumn();
            
            if (password_verify($pwd, $hash)) {
                // Disable foreign keys temporarily
                $this->conn->exec("SET FOREIGN_KEY_CHECKS = 0;");
                
                // Truncate transactional tables only
                $this->conn->exec("TRUNCATE TABLE daily_readings");
                $this->conn->exec("TRUNCATE TABLE customer_transactions");
                $this->conn->exec("TRUNCATE TABLE vendor_ledgers");
                $this->conn->exec("TRUNCATE TABLE cash_book");
                $this->conn->exec("TRUNCATE TABLE bank_ledger");
                $this->conn->exec("TRUNCATE TABLE supply_payments");
                $this->conn->exec("TRUNCATE TABLE supply_orders");
                $this->conn->exec("TRUNCATE TABLE account_ledger");
                $this->conn->exec("TRUNCATE TABLE expenses");
                
                // Reset Master Data Balances & Readings
                $this->conn->exec("UPDATE customers SET current_balance = opening_balance");
                $this->conn->exec("UPDATE vendors SET current_balance = opening_balance");
                $this->conn->exec("UPDATE banks SET current_balance = opening_balance");
                $this->conn->exec("UPDATE accounts SET current_balance = opening_balance");
                $this->conn->exec("UPDATE nozzles SET current_reading = opening_reading");
                
                $this->conn->exec("SET FOREIGN_KEY_CHECKS = 1;");
                
                $this->logActivity('FACTORY RESET', 'Admin executed a complete factory reset of all transactional data.');
                
                echo json_encode(['status' => 'success', 'message' => 'System has been factory reset successfully.']);
            } else {
                $this->logActivity('Failed Factory Reset', 'Admin attempted a factory reset but entered incorrect password.');
                echo json_encode(['status' => 'error', 'message' => 'Invalid password! Reset aborted.']);
            }
        } catch(Exception $e) {
            $this->conn->exec("SET FOREIGN_KEY_CHECKS = 1;");
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
        exit;
    }
    
    public function backupSql() {
        // Very basic mock for the backup endpoint to fulfill the UI action
        $this->logActivity('Database Backup', 'Admin downloaded SQL database backup');
        
        header('Content-Type: application/sql');
        header('Content-Disposition: attachment; filename="pso_erp_backup_'.date('Y-m-d_H-i-s').'.sql"');
        echo "-- PSO ERP SQL Database Backup\n";
        echo "-- Date: " . date('Y-m-d H:i:s') . "\n";
        echo "-- This is a placeholder for the actual mysqldump output.\n";
        exit;
    }
}
?>

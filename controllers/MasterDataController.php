<?php
// controllers/MasterDataController.php

require_once __DIR__ . '/../config/database.php';

class MasterDataController {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function index() {
        global $route;
        $page_title = "Master Data Setup";
        
        // Fetch data for all master tables
        $products = $this->conn->query("SELECT * FROM products")->fetchAll();
        $nozzles = $this->conn->query("SELECT n.*, p.name as product_name FROM nozzles n LEFT JOIN products p ON n.product_id = p.id")->fetchAll();
        $customers = $this->conn->query("SELECT * FROM customers")->fetchAll();
        $vendors = $this->conn->query("SELECT * FROM vendors")->fetchAll();
        $banks = $this->conn->query("SELECT * FROM banks")->fetchAll();

        require_once __DIR__ . '/../views/master_data/index.php';
    }

    // Handles POST requests to add master data
    public function store() {
        $type = $_POST['type'] ?? '';
        
        try {
            if ($type === 'product') {
                $stmt = $this->conn->prepare("INSERT INTO products (name, category, current_rate) VALUES (?, ?, ?)");
                $stmt->execute([$_POST['name'], $_POST['category'], $_POST['rate']]);
            } 
            elseif ($type === 'nozzle') {
                $stmt = $this->conn->prepare("INSERT INTO nozzles (name, product_id, current_reading) VALUES (?, ?, ?)");
                $stmt->execute([$_POST['name'], $_POST['product_id'], $_POST['reading']]);
            }
            elseif ($type === 'customer') {
                $stmt = $this->conn->prepare("INSERT INTO customers (name, contact, opening_balance, current_balance) VALUES (?, ?, ?, ?)");
                $stmt->execute([$_POST['name'], $_POST['contact'], $_POST['balance'], $_POST['balance']]);
            }
            elseif ($type === 'vendor') {
                $stmt = $this->conn->prepare("INSERT INTO vendors (name, contact, opening_balance, current_balance) VALUES (?, ?, ?, ?)");
                $stmt->execute([$_POST['name'], $_POST['contact'], $_POST['balance'], $_POST['balance']]);
            }
            elseif ($type === 'bank') {
                $stmt = $this->conn->prepare("INSERT INTO banks (name, account_number, opening_balance, current_balance) VALUES (?, ?, ?, ?)");
                $stmt->execute([$_POST['name'], $_POST['account_number'], $_POST['balance'], $_POST['balance']]);
            }
            
            $_SESSION['success'] = "Record added successfully!";
        } catch(PDOException $e) {
            $_SESSION['error'] = "Error adding record: " . $e->getMessage();
        }

        redirect('/master_data');
    }

    // Handles POST requests to update master data
    public function update() {
        $type = $_POST['edit_type'] ?? '';
        $id = $_POST['edit_id'] ?? '';
        
        try {
            if ($type === 'product') {
                $stmt = $this->conn->prepare("UPDATE products SET name=?, category=?, current_rate=? WHERE id=?");
                $stmt->execute([$_POST['edit_name'], $_POST['edit_category'], $_POST['edit_rate'], $id]);
            } 
            elseif ($type === 'nozzle') {
                $stmt = $this->conn->prepare("UPDATE nozzles SET name=?, product_id=?, current_reading=? WHERE id=?");
                $stmt->execute([$_POST['edit_name'], $_POST['edit_product_id'], $_POST['edit_reading'], $id]);
            }
            elseif ($type === 'customer') {
                $stmt = $this->conn->prepare("UPDATE customers SET name=?, contact=?, current_balance=? WHERE id=?");
                $stmt->execute([$_POST['edit_name'], $_POST['edit_contact'], $_POST['edit_balance'], $id]);
            }
            elseif ($type === 'vendor') {
                $stmt = $this->conn->prepare("UPDATE vendors SET name=?, contact=?, current_balance=? WHERE id=?");
                $stmt->execute([$_POST['edit_name'], $_POST['edit_contact'], $_POST['edit_balance'], $id]);
            }
            elseif ($type === 'bank') {
                $stmt = $this->conn->prepare("UPDATE banks SET name=?, account_number=?, current_balance=? WHERE id=?");
                $stmt->execute([$_POST['edit_name'], $_POST['edit_account_number'], $_POST['edit_balance'], $id]);
            }
            
            $_SESSION['success'] = "Record updated successfully!";
        } catch(PDOException $e) {
            $_SESSION['error'] = "Error updating record: " . $e->getMessage();
        }

        redirect('/master_data');
    }

    // Handles POST requests to delete master data
    public function delete() {
        $type = $_POST['type'] ?? '';
        $id = $_POST['id'] ?? '';
        
        try {
            $table = '';
            if ($type === 'product') $table = 'products';
            elseif ($type === 'nozzle') $table = 'nozzles';
            elseif ($type === 'customer') $table = 'customers';
            elseif ($type === 'vendor') $table = 'vendors';
            elseif ($type === 'bank') $table = 'banks';
            
            if ($table) {
                $stmt = $this->conn->prepare("DELETE FROM $table WHERE id=?");
                $stmt->execute([$id]);
                $_SESSION['success'] = "Record deleted successfully!";
            } else {
                $_SESSION['error'] = "Invalid type for deletion.";
            }
            
        } catch(PDOException $e) {
            $_SESSION['error'] = "Error deleting record (it may be linked to existing transactions): " . $e->getMessage();
        }

        redirect('/master_data');
    }
}
?>

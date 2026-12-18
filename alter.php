<?php
require_once __DIR__ . '/config/database.php';
$db = new Database();
$conn = $db->getConnection();
try {
    $conn->exec("ALTER TABLE daily_readings ADD COLUMN operator_name VARCHAR(100) DEFAULT NULL");
    echo "Column added";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>

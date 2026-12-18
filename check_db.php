<?php
require_once __DIR__ . '/config/database.php';
$db = new Database();
$conn = $db->getConnection();
echo "--- SUPPLY ORDERS ---\n";
print_r($conn->query("DESCRIBE supply_orders")->fetchAll(PDO::FETCH_ASSOC));
echo "\n--- EXPENSES ---\n";
print_r($conn->query("DESCRIBE expenses")->fetchAll(PDO::FETCH_ASSOC));
?>

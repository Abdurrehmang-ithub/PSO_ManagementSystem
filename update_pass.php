<?php
require 'config/database.php';
$db = new Database();
$conn = $db->getConnection();
$hash = '$2y$10$gct34nLTcgweK.vGXVwjxukqaP9UsP3fjm43JSbFVVvnbSKuNBDr6';
$stmt = $conn->prepare("UPDATE admin SET password = :hash WHERE username = 'admin'");
$stmt->execute([':hash' => $hash]);
echo "Password updated successfully.";
?>

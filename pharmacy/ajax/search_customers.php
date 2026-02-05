<?php
/**
 * AJAX Customer Search for Debts
 */
require_once '../config/Database.php';
require_once '../config/app.php';
require_once '../classes/User.php';

use Classes\User;

User::check(); // Ensure user is logged in

$term = $_GET['term'] ?? '';
$db = Database::getInstance()->getConnection();

$query = "SELECT id, customer_name, customer_phone, total_debt FROM customer_debts 
          WHERE customer_name LIKE ? OR customer_phone LIKE ? 
          LIMIT 10";
$stmt = $db->prepare($query);
$stmt->execute(["%$term%", "%$term%"]);
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($results);
?>

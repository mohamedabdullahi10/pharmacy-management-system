<?php
/**
 * AJAX Sales Processing
 */
require_once '../config/app.php';
require_once '../config/Database.php';
require_once '../classes/User.php';

use Classes\Sale;
use Classes\User;

User::check(); // Ensure user is logged in

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!$data) {
        echo json_encode(['success' => false, 'message' => 'Invalid data provided.']);
        exit();
    }

    $saleObj = new Sale();
    $result = $saleObj->processSale($data);
    echo json_encode($result);
}
?>

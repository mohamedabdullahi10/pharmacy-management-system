<?php
/**
 * AJAX Medicine Search
 */
require_once '../config/Database.php';
require_once '../config/app.php';
require_once '../classes/User.php';

use Classes\Medicine;
use Classes\User;

User::check(); // Ensure user is logged in

$term = $_GET['term'] ?? '';
$medObj = new Medicine();
$results = $medObj->searchMedicines($term);
echo json_encode($results);
?>

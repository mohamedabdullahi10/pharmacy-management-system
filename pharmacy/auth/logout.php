<?php
/**
 * Logout Script
 */
require_once '../config/app.php';
require_once '../config/Database.php';
require_once '../classes/AuditLog.php';
require_once '../classes/User.php';

use Classes\User;



$userObj = new User();
$userObj->logout();

header("Location: ../auth/login.php");
exit();
?>

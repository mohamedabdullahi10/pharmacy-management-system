<?php
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/Database.php';

try {
    $db = Database::getInstance()->getConnection();
    // Reset login attempts and last_failed_login for all users to clear the lockout
    $stmt = $db->prepare("UPDATE users SET login_attempts = 0, last_failed_login = NULL");
    $stmt->execute();
    echo "Successfully reset login attempts for all users.";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>

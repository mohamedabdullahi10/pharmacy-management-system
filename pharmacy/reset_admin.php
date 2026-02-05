<?php
/**
 * Emergency Admin Reset Script
 * Run this by visiting http://localhost/pharmacy/reset_admin.php
 */
require_once 'config/app.php';
require_once 'config/Database.php';

try {
    $db = Database::getInstance()->getConnection();
    
    // 1. Ensure the admin role exists
    $db->exec("INSERT IGNORE INTO roles (id, role_name) VALUES (1, 'Admin')");
    
    // 2. Clear any existing admin with this email to avoid conflicts
    $email = 'admin@pharmacy.com';
    $db->prepare("DELETE FROM users WHERE email = :email")->execute([':email' => $email]);
    
    // 3. Insert fresh admin account
    $password = 'password123';
    $hashed = password_hash($password, PASSWORD_DEFAULT);
    
    $query = "INSERT INTO users (role_id, full_name, email, password, status, created_at) 
              VALUES (1, 'System Administrator', :email, :password, 'active', NOW())";
    
    $stmt = $db->prepare($query);
    $stmt->execute([
        ':email' => $email,
        ':password' => $hashed
    ]);

    echo "<h3>✅ Admin Account Reset Successfully</h3>";
    echo "<strong>Email:</strong> " . $email . "<br>";
    echo "<strong>Password:</strong> " . $password . "<br><br>";
    echo "<a href='auth/login.php' style='padding:10px 20px; background:#0d6efd; color:#fff; text-decoration:none; border-radius:5px;'>Go to Login Page</a>";

} catch (Exception $e) {
    echo "<h3>❌ Error Resetting Admin</h3>";
    echo "Message: " . $e->getMessage();
}
?>

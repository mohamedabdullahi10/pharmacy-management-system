<?php
/**
 * Database Migration Script
 * Run this file once to add the profile_image column to users table
 */

require_once '../config/Database.php';

try {
    $db = Database::getInstance()->getConnection();
    
    // Check if column already exists
    $check = $db->query("SHOW COLUMNS FROM users LIKE 'profile_image'");
    
    if ($check->rowCount() > 0) {
        echo "✅ Column 'profile_image' already exists in users table. No migration needed.";
    } else {
        // Add the column
        $sql = "ALTER TABLE users ADD COLUMN profile_image VARCHAR(255) NULL AFTER phone";
        $db->exec($sql);
        
        echo "✅ SUCCESS! Column 'profile_image' has been added to the users table.<br>";
        echo "You can now use the profile image upload feature!";
    }
    
} catch (PDOException $e) {
    echo "❌ ERROR: " . $e->getMessage();
}
?>

<?php
require_once __DIR__ . '/config/Database.php';

try {
    $db = Database::getInstance()->getConnection();
    $sql = file_get_contents(__DIR__ . '/migrations/fix_user_deletion.sql');
    
    // Split by semicolon to execute multiple statements if PDO doesn't support multiple at once perfectly
    // But for ALTER TABLE usually it's fine. Let's try executing one by one just in case.
    $statements = array_filter(array_map('trim', explode(';', $sql)));

    foreach ($statements as $stmt) {
        if (!empty($stmt)) {
            $db->exec($stmt);
            echo "Executed: " . substr($stmt, 0, 50) . "...\n";
        }
    }
    
    echo "Migration completed successfully! You can now delete users.\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>

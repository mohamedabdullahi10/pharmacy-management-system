<?php
echo "<h3>PDO Diagnostic Tool</h3>";
if (class_exists('\PDO')) {
    echo "✅ PDO class is available.<br>";
    echo "Checking constants (Numeric values):<br>";
    echo "ATTR_ERR_MODE: " . (defined('\PDO::ATTR_ERR_MODE') ? \PDO::ATTR_ERR_MODE : "UNDEFINED") . "<br>";
    echo "ERR_MODE_EXCEPTION: " . (defined('\PDO::ERR_MODE_EXCEPTION') ? \PDO::ERR_MODE_EXCEPTION : "UNDEFINED") . "<br>";
    echo "FETCH_ASSOC: " . (defined('\PDO::FETCH_ASSOC') ? \PDO::FETCH_ASSOC : "UNDEFINED") . "<br>";
} else {
    echo "❌ PDO class is MISSING.<br>";
}

echo "<h4>Loaded Extensions:</h4>";
echo "<pre>";
print_r(get_loaded_extensions());
echo "</pre>";
?>

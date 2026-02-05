<?php
/**
 * Application Constants and Helper Functions
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Simple Autoloader for Classes namespace
spl_autoload_register(function ($class) {
    $prefix = 'Classes\\';
    $base_dir = __DIR__ . '/../classes/';
    
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    
    if (file_exists($file)) {
        require_once $file;
    }
});

define('APP_NAME', 'Kulan Pharmacy');
// Auto-detect URL (Localhost or IP address)
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
$host = $_SERVER['HTTP_HOST'];
define('BASE_URL', $protocol . "://" . $host . "/pharmacy/");
define('CURRENCY', '$');
define('LOGIN_LOCKOUT_TIME', 30); // Seconds to lock the account
define('MAX_LOGIN_ATTEMPTS', 3);  // Attempts before lockout

// Alert settings
define('NEAR_EXPIRY_DAYS', 30); // Number of days to consider medicine as "near expiry"

/**
 * Clean user input
 */
function cleanInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

/**
 * Validate that string contains only letters and spaces
 */
function validateName($name) {
    return preg_match("/^[a-zA-Z\s]+$/", $name);
}

/**
 * Validate that string is a number (integer or float)
 */
function validateNumber($number, $allowDecimal = false) {
    if ($allowDecimal) {
        return is_numeric($number);
    }
    return ctype_digit(strval($number));
}

/**
 * Redirect convenience function
 */
function redirect($url) {
    header("Location: " . BASE_URL . $url);
    exit();
}

/**
 * Format currency
 */
function formatCurrency($amount) {
    return CURRENCY . number_format($amount, 2);
}

/**
 * Flash messages
 */
function setFlash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function displayFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        echo "<div class='alert alert-{$flash['type']} alert-dismissible fade show' role='alert'>
                {$flash['message']}
                <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
              </div>";
        unset($_SESSION['flash']);
    }
}
?>

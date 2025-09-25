<?php
session_start();

// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'shai_rcm_calculator1');
define('DB_USER', 'root');
define('DB_PASS', '');

// Application settings
define('DEFAULT_COST_OF_CAPITAL', 0.08); // 8% annually

// Connect to database
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    error_log("Database connection failed: " . $e->getMessage());
    die("Database connection failed. Please try again later.");
}

// Get industry defaults
function getIndustryDefaults($pdo) {
    $stmt = $pdo->query("SELECT parameter_name, default_value FROM industry_defaults");
    $defaults = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $defaults[$row['parameter_name']] = $row['default_value'];
    }
    return $defaults;
}

$industryDefaults = getIndustryDefaults($pdo);
?>
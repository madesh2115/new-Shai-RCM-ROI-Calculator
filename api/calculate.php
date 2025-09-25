<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../includes/config.php';
require_once '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    
    if ($input) {
        try {
            $results = calculateSavings($input, $industryDefaults);
            
            // Generate session ID if not exists
            $sessionId = $_POST['session_id'] ?? session_id();
            
            // Save calculation session
            saveCalculationSession($pdo, $sessionId, $input, $results);
            
            echo json_encode([
                'success' => true,
                'session_id' => $sessionId,
                'data' => $results,
                'used_defaults' => array_keys(array_filter($input, function($v) { return $v === '' || $v === null; }))
            ]);
        } catch (Exception $e) {
            error_log("Calculation error: " . $e->getMessage());
            echo json_encode(['success' => false, 'error' => 'Calculation failed']);
        }
    } else {
        echo json_encode(['success' => false, 'error' => 'Invalid input']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
}
?>
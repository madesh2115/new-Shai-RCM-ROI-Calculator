<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../includes/config.php';
require_once '../includes/validation.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    
    if ($input) {
        try {
            $stmt = $pdo->prepare("INSERT INTO leads (session_id, name, email, phone, title, organization, results_data, contact_consent) 
                                  VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            
            $success = $stmt->execute([
                $input['session_id'] ?? '',
                sanitizeInput($input['name'] ?? ''),
                sanitizeInput($input['email'] ?? ''),
                sanitizeInput($input['phone'] ?? ''),
                sanitizeInput($input['title'] ?? ''),
                sanitizeInput($input['organization'] ?? ''),
                json_encode($input['results_data'] ?? getCalculationSession($pdo, $input['session_id'])['results'] ?? []),
                !empty($input['contact_consent']) ? 1 : 0
            ]);
            
            if ($success) {
                echo json_encode(['success' => true, 'message' => 'Thank you! We will contact you soon.']);
            } else {
                echo json_encode(['success' => false, 'error' => 'Failed to save lead']);
            }
        } catch (Exception $e) {
            error_log("Lead save error: " . $e->getMessage());
            echo json_encode(['success' => false, 'error' => 'Failed to save information']);
        }
    } else {
        echo json_encode(['success' => false, 'error' => 'Invalid input']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
}
?>

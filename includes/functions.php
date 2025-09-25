<?php
require_once 'validation.php';

function calculateSavings($input, $defaults) {
    // Validate all inputs
    $patients_per_month = validateInput($input['patients_per_month'] ?? '', 'patients_per_month', $defaults);
    $rcm_cost_per_patient = validateInput($input['rcm_cost_per_patient'] ?? '', 'rcm_cost_per_patient', $defaults);
    $denial_rate = validateInput($input['denial_rate'] ?? '', 'denial_rate', $defaults) / 100;
    $write_off_rate = validateInput($input['write_off_rate'] ?? '', 'write_off_rate', $defaults) / 100;
    $ar_days = validateInput($input['ar_days'] ?? '', 'ar_days', $defaults);
    $reimbursement_rate = validateInput($input['reimbursement_rate'] ?? '', 'reimbursement_rate', $defaults) / 100;
    $staffing_cost = validateInput($input['staffing_cost'] ?? '', 'staffing_cost', $defaults);
    
    // Shai improvements
    $shai_denial_improvement = validateInput($input['shai_denial_improvement'] ?? '', 'shai_denial_improvement', $defaults) / 100;
    $shai_writeoff_reduction = validateInput($input['shai_writeoff_reduction'] ?? '', 'shai_writeoff_reduction', $defaults) / 100;
    $shai_ar_reduction = validateInput($input['shai_ar_reduction'] ?? '', 'shai_ar_reduction', $defaults);
    $shai_staffing_reduction = validateInput($input['shai_staffing_reduction'] ?? '', 'shai_staffing_reduction', $defaults) / 100;
    
    // Cost of capital (annual)
    $cost_of_capital = DEFAULT_COST_OF_CAPITAL;
    
    // Step 1: Calculate baseline metrics
    
    // Total Monthly Charges (TMC) - Estimate based on RCM cost and reimbursement rate
    $monthly_rcm_cost = $patients_per_month * $rcm_cost_per_patient;
    $tmc = $reimbursement_rate > 0 ? $monthly_rcm_cost / $reimbursement_rate : 0;
    
    // Baseline costs
    $denials_cost = $tmc * $denial_rate;
    $write_offs_cost = $tmc * $write_off_rate;
    
    // Delayed payment cost (monthly)
    $daily_revenue = $tmc / 30; // Simplified daily revenue
    $delayed_payment_cost = ($daily_revenue * $ar_days) * ($cost_of_capital / 12);
    
    // Step 2: Calculate improved metrics with Shai
    $improved_denial_rate = max(0, $denial_rate - $shai_denial_improvement);
    $improved_writeoff_rate = max(0, $write_off_rate - $shai_writeoff_reduction);
    $improved_ar_days = max(0, $ar_days - $shai_ar_reduction);
    $improved_staffing_cost = $staffing_cost * (1 - $shai_staffing_reduction);
    
    // Step 3: Calculate new costs with Shai
    $new_denials_cost = $tmc * $improved_denial_rate;
    $new_write_offs_cost = $tmc * $improved_writeoff_rate;
    $new_delayed_payment_cost = ($daily_revenue * $improved_ar_days) * ($cost_of_capital / 12);
    $new_staffing_cost = $improved_staffing_cost;
    
    // Step 4: Calculate monthly savings
    $denial_savings = $denials_cost - $new_denials_cost;
    $writeoff_savings = $write_offs_cost - $new_write_offs_cost;
    $ar_savings = $delayed_payment_cost - $new_delayed_payment_cost;
    $staffing_savings = $staffing_cost - $new_staffing_cost;
    
    $total_monthly_savings = $denial_savings + $writeoff_savings + $ar_savings + $staffing_savings;
    $total_annual_savings = $total_monthly_savings * 12;
    
    return [
        'baseline' => [
            'total_monthly_charges' => round($tmc, 2),
            'denials_cost' => round($denials_cost, 2),
            'write_offs_cost' => round($write_offs_cost, 2),
            'delayed_payment_cost' => round($delayed_payment_cost, 2),
            'staffing_cost' => round($staffing_cost, 2),
            'total_monthly_cost' => round($denials_cost + $write_offs_cost + $delayed_payment_cost + $staffing_cost, 2)
        ],
        'improved' => [
            'denials_cost' => round($new_denials_cost, 2),
            'write_offs_cost' => round($new_write_offs_cost, 2),
            'delayed_payment_cost' => round($new_delayed_payment_cost, 2),
            'staffing_cost' => round($new_staffing_cost, 2),
            'total_monthly_cost' => round($new_denials_cost + $new_write_offs_cost + $new_delayed_payment_cost + $new_staffing_cost, 2)
        ],
        'savings' => [
            'denial_savings' => round($denial_savings, 2),
            'writeoff_savings' => round($writeoff_savings, 2),
            'ar_savings' => round($ar_savings, 2),
            'staffing_savings' => round($staffing_savings, 2),
            'total_monthly_savings' => round($total_monthly_savings, 2),
            'total_annual_savings' => round($total_annual_savings, 2)
        ],
        'improvement_rates' => [
            'denial_rate_improvement' => round($shai_denial_improvement * 100, 1),
            'writeoff_rate_improvement' => round($shai_writeoff_reduction * 100, 1),
            'ar_days_improvement' => round($shai_ar_reduction, 1),
            'staffing_cost_improvement' => round($shai_staffing_reduction * 100, 1)
        ]
    ];
}

function saveCalculationSession($pdo, $sessionId, $input, $results) {
    $stmt = $pdo->prepare("INSERT INTO calculator_sessions (session_id, input_data, results) VALUES (?, ?, ?) 
                          ON DUPLICATE KEY UPDATE input_data = ?, results = ?, updated_at = CURRENT_TIMESTAMP");
    $inputJson = json_encode($input);
    $resultsJson = json_encode($results);
    return $stmt->execute([$sessionId, $inputJson, $resultsJson, $inputJson, $resultsJson]);
}

function getCalculationSession($pdo, $sessionId) {
    $stmt = $pdo->prepare("SELECT input_data, results FROM calculator_sessions WHERE session_id = ?");
    $stmt->execute([$sessionId]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
?>
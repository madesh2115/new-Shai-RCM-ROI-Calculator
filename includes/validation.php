<?php
function validateInput($input, $field, $defaults) {
    $value = trim($input);
    
    if ($value === '' || $value === null) {
        return $defaults[$field] ?? 0;
    }
    
    // Convert to float
    $value = floatval($value);
    
    // Validate ranges based on field type
    switch($field) {
        case 'denial_rate':
        case 'write_off_rate':
        case 'reimbursement_rate':
        case 'shai_denial_improvement':
        case 'shai_writeoff_reduction':
        case 'shai_staffing_reduction':
            if ($value < 0 || $value > 100) {
                return $defaults[$field] ?? 0;
            }
            break;
            
        case 'patients_per_month':
        case 'ar_days':
        case 'shai_ar_reduction':
            if ($value < 0) {
                return $defaults[$field] ?? 0;
            }
            break;
            
        case 'rcm_cost_per_patient':
        case 'staffing_cost':
            if ($value < 0) {
                return $defaults[$field] ?? 0;
            }
            break;
    }
    
    return $value;
}

function sanitizeInput($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}
?>
CREATE DATABASE IF NOT EXISTS shai_rcm_calculator;
USE shai_rcm_calculator;

CREATE TABLE calculator_sessions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    session_id VARCHAR(64) UNIQUE,
    input_data JSON,
    results JSON,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE leads (
    id INT AUTO_INCREMENT PRIMARY KEY,
    session_id VARCHAR(64),
    name VARCHAR(255),
    email VARCHAR(255),
    phone VARCHAR(50),
    title VARCHAR(100),
    organization VARCHAR(255),
    results_data JSON,
    contact_consent BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (session_id) REFERENCES calculator_sessions(session_id) ON DELETE SET NULL
);

CREATE TABLE industry_defaults (
    id INT AUTO_INCREMENT PRIMARY KEY,
    parameter_name VARCHAR(100) UNIQUE,
    default_value DECIMAL(10,2),
    description TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert default values
INSERT INTO industry_defaults (parameter_name, default_value, description) VALUES
('patients_per_month', 1000, 'Default number of patients per month'),
('rcm_cost_per_patient', 50, 'Default RCM cost per patient in USD'),
('denial_rate', 10, 'Default denial rate percentage'),
('write_off_rate', 5, 'Default write-off rate percentage'),
('ar_days', 45, 'Default accounts receivable days'),
('reimbursement_rate', 85, 'Default reimbursement rate percentage'),
('staffing_cost', 20000, 'Default monthly staffing cost in USD'),
('cost_of_capital', 8, 'Annual cost of capital percentage'),
('shai_denial_improvement', 3, 'Default Shai denial rate improvement'),
('shai_writeoff_reduction', 2, 'Default Shai write-off reduction'),
('shai_ar_reduction', 10, 'Default Shai AR days reduction'),
('shai_staffing_reduction', 15, 'Default Shai staffing cost reduction');
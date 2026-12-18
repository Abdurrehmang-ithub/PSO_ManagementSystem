CREATE TABLE IF NOT EXISTS company_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    company_name VARCHAR(255) NOT NULL,
    address TEXT,
    phone VARCHAR(50),
    email VARCHAR(100),
    receipt_footer TEXT,
    financial_year VARCHAR(20),
    currency VARCHAR(10) DEFAULT 'Rs',
    logo_path VARCHAR(255),
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert default row if not exists
INSERT INTO company_settings (company_name, financial_year)
SELECT * FROM (SELECT 'PAF BASE RAFIQUI SHORKOT CANTT.', '2024-2025') AS tmp
WHERE NOT EXISTS (
    SELECT id FROM company_settings WHERE id = 1
) LIMIT 1;

CREATE TABLE IF NOT EXISTS activity_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_username VARCHAR(100) NOT NULL,
    action_type VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    ip_address VARCHAR(45) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Ensure admin table has necessary fields
ALTER TABLE admin ADD COLUMN IF NOT EXISTS name VARCHAR(100) AFTER username;
ALTER TABLE admin ADD COLUMN IF NOT EXISTS email VARCHAR(100) AFTER name;
ALTER TABLE admin ADD COLUMN IF NOT EXISTS mobile VARCHAR(50) AFTER email;
ALTER TABLE admin ADD COLUMN IF NOT EXISTS profile_photo VARCHAR(255) AFTER mobile;

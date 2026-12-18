CREATE TABLE IF NOT EXISTS supply_orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_number VARCHAR(50) NOT NULL,
    order_date DATE NOT NULL,
    vendor_id INT NOT NULL,
    product_id INT NOT NULL,
    order_liters DECIMAL(12,2) DEFAULT 0.00,
    fuel_rate DECIMAL(12,2) DEFAULT 0.00,
    total_cost DECIMAL(12,2) DEFAULT 0.00,
    paid_amount DECIMAL(12,2) DEFAULT 0.00,
    remaining_amount DECIMAL(12,2) DEFAULT 0.00,
    payment_status VARCHAR(20) DEFAULT 'Unpaid',
    target_party VARCHAR(100),
    invoice_number VARCHAR(50),
    vehicle_number VARCHAR(50),
    driver_name VARCHAR(100),
    due_date DATE NOT NULL,
    remarks VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT
);

CREATE TABLE IF NOT EXISTS supply_payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    supply_order_id INT NOT NULL,
    payment_date DATE NOT NULL,
    payment_method VARCHAR(50) NOT NULL,
    bank_id INT DEFAULT NULL,
    reference_number VARCHAR(100),
    paid_amount DECIMAL(12,2) NOT NULL,
    remarks VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (supply_order_id) REFERENCES supply_orders(id) ON DELETE CASCADE,
    FOREIGN KEY (bank_id) REFERENCES banks(id) ON DELETE SET NULL
);

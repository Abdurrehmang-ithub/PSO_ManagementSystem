-- PSO Filling Station Management System (ERP) Database Schema

CREATE DATABASE IF NOT EXISTS pso_erp CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE pso_erp;

-- Admin Settings & Configuration
CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    company_name VARCHAR(255) DEFAULT 'PSO Filling Station',
    logo VARCHAR(255) DEFAULT NULL,
    financial_year VARCHAR(20) DEFAULT '2024-2025'
);

-- Master Data: Products
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL, -- e.g., 'Fuel', 'Lubricant'
    current_rate DECIMAL(10,2) NOT NULL DEFAULT 0.00
);

-- Fuel Rates History
CREATE TABLE IF NOT EXISTS fuel_rates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    rate DECIMAL(10,2) NOT NULL,
    effective_date DATE NOT NULL,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Master Data: Nozzles
CREATE TABLE IF NOT EXISTS nozzles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL, -- e.g., 'PMG Nozzle 1'
    product_id INT NOT NULL,
    current_reading DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Module 1: Daily Nozzle Reading Register
CREATE TABLE IF NOT EXISTS daily_readings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    date DATE NOT NULL,
    nozzle_id INT NOT NULL,
    previous_reading DECIMAL(12,2) NOT NULL,
    current_reading DECIMAL(12,2) NOT NULL,
    net_sale DECIMAL(10,2) NOT NULL,
    rate DECIMAL(10,2) NOT NULL,
    amount DECIMAL(12,2) NOT NULL,
    FOREIGN KEY (nozzle_id) REFERENCES nozzles(id) ON DELETE CASCADE
);

-- Master Data: Customers
CREATE TABLE IF NOT EXISTS customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    contact VARCHAR(50),
    opening_balance DECIMAL(12,2) DEFAULT 0.00, -- Positive means they owe us (Debit)
    current_balance DECIMAL(12,2) DEFAULT 0.00
);

-- Module 2: Customer Credit Book & Ledger (Transactions)
CREATE TABLE IF NOT EXISTS customer_transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    date DATE NOT NULL,
    customer_id INT NOT NULL,
    chit_number VARCHAR(50),
    product_details VARCHAR(255), -- Storing details like 'Super Petrol', 'Mobil Oil'
    type ENUM('debit', 'credit') NOT NULL, -- Debit = Sales to customer, Credit = Payment from customer
    amount DECIMAL(12,2) NOT NULL,
    remarks VARCHAR(255),
    running_balance DECIMAL(12,2) NOT NULL,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE
);

-- Master Data: Vendors
CREATE TABLE IF NOT EXISTS vendors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    contact VARCHAR(50),
    opening_balance DECIMAL(12,2) DEFAULT 0.00, -- Positive means we owe them (Credit)
    current_balance DECIMAL(12,2) DEFAULT 0.00
);

-- Module 3: Vendor Ledgers
CREATE TABLE IF NOT EXISTS vendor_ledgers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    date DATE NOT NULL,
    vendor_id INT NOT NULL,
    description VARCHAR(255),
    reference VARCHAR(100),
    debit DECIMAL(12,2) DEFAULT 0.00, -- Payment to vendor
    credit DECIMAL(12,2) DEFAULT 0.00, -- Bill from vendor
    balance DECIMAL(12,2) NOT NULL,
    FOREIGN KEY (vendor_id) REFERENCES vendors(id) ON DELETE CASCADE
);

-- Master Data: Banks
CREATE TABLE IF NOT EXISTS banks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    account_number VARCHAR(50) NOT NULL,
    opening_balance DECIMAL(12,2) DEFAULT 0.00,
    current_balance DECIMAL(12,2) DEFAULT 0.00
);

-- Module 5: Bank Ledger
CREATE TABLE IF NOT EXISTS bank_ledger (
    id INT AUTO_INCREMENT PRIMARY KEY,
    date DATE NOT NULL,
    bank_id INT NOT NULL,
    transaction_details VARCHAR(255),
    deposit DECIMAL(12,2) DEFAULT 0.00,
    withdrawal DECIMAL(12,2) DEFAULT 0.00,
    balance DECIMAL(12,2) NOT NULL,
    FOREIGN KEY (bank_id) REFERENCES banks(id) ON DELETE CASCADE
);

-- Module 4: Cash Book
CREATE TABLE IF NOT EXISTS cash_book (
    id INT AUTO_INCREMENT PRIMARY KEY,
    date DATE NOT NULL,
    description VARCHAR(255),
    page_ref VARCHAR(50),
    debit DECIMAL(12,2) DEFAULT 0.00, -- Income / Cash In
    credit DECIMAL(12,2) DEFAULT 0.00, -- Expense / Cash Out
    balance DECIMAL(12,2) NOT NULL
);

-- Module 6: Supply Order Register
CREATE TABLE IF NOT EXISTS supply_orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_date DATE NOT NULL,
    product_id INT NOT NULL,
    liters DECIMAL(10,2) NOT NULL,
    category VARCHAR(50),
    total_cost DECIMAL(12,2) NOT NULL,
    paid DECIMAL(12,2) DEFAULT 0.00,
    balance DECIMAL(12,2) NOT NULL,
    target_party INT NOT NULL, -- References vendors table
    due_date DATE NOT NULL,
    status ENUM('Safe', 'Close', 'Overdue') DEFAULT 'Safe',
    FOREIGN KEY (product_id) REFERENCES products(id),
    FOREIGN KEY (target_party) REFERENCES vendors(id)
);

-- Expenses (General expenses not in vendor ledgers, or linked to cashbook)
CREATE TABLE IF NOT EXISTS expenses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    date DATE NOT NULL,
    category VARCHAR(100) NOT NULL,
    amount DECIMAL(12,2) NOT NULL,
    description VARCHAR(255)
);

-- System Logs (Security and Auditing)
CREATE TABLE IF NOT EXISTS system_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    date DATETIME DEFAULT CURRENT_TIMESTAMP,
    action VARCHAR(100) NOT NULL,
    details TEXT
);

-- Insert Default Admin (Password: admin123 hashed with BCRYPT)
INSERT INTO admin (username, password, company_name) 
VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'PSO Filling Station') 
ON DUPLICATE KEY UPDATE id=id;

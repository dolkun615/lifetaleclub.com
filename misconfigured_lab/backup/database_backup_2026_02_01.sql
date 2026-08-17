-- misconfigured_lab/backup/database_backup_2026-02-01.sql
-- MISCONFIGURATION: Database backup accessible via web

-- SecureBank Database Backup
-- Created: 2026-02-01 03:00:00

CREATE DATABASE IF NOT EXISTS securebank;
USE securebank;

-- Users table
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL,
    balance DECIMAL(10,2) DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- SENSITIVE DATA EXPOSED!
INSERT INTO users (username, password, email, balance) VALUES
('admin', '$2y$10$hashedpassword1', 'admin@securebank.com', 999999.00),
('john_doe', '$2y$10$hashedpassword2', 'john@email.com', 5420.50),
('jane_smith', '$2y$10$hashedpassword3', 'jane@email.com', 12350.75),
('bob_wilson', '$2y$10$hashedpassword4', 'bob@email.com', 890.25);

-- API Keys table (VERY SENSITIVE!)
CREATE TABLE api_keys (
    id INT PRIMARY KEY AUTO_INCREMENT,
    service_name VARCHAR(50),
    api_key VARCHAR(255)
);

INSERT INTO api_keys (service_name, api_key) VALUES
('stripe', 'sk_live_51ABC123DEF456GHI789'),
('sendgrid', 'SG.abcdef123456.xyz789'),
('aws', 'AKIAIOSFODNN7EXAMPLE');

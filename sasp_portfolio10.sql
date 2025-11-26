-- Create database
CREATE DATABASE IF NOT EXISTS sasp_portfolio10
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE sasp_portfolio10;

-- 1) Students (registration)
CREATE TABLE IF NOT EXISTS students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id VARCHAR(20) NOT NULL,
  full_name VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL,
  course VARCHAR(50) NOT NULL,
  semester VARCHAR(50) NOT NULL,
  elective_preference VARCHAR(50),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uniq_student_email (email)
);

-- 2) FAQ / contact requests (for “auto email / FAQ” part)
CREATE TABLE IF NOT EXISTS faq_requests (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_email VARCHAR(120) NOT NULL,
  subject VARCHAR(150) NOT NULL,
  message TEXT NOT NULL,
  auto_reply_text TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3) Payments (for PayPal section – we will simulate record)
CREATE TABLE IF NOT EXISTS payments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_email VARCHAR(120) NOT NULL,
  amount DECIMAL(10,2) NOT NULL,
  currency VARCHAR(10) DEFAULT 'AUD',
  payment_status VARCHAR(30) DEFAULT 'PENDING',
  paypal_txn_id VARCHAR(100),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

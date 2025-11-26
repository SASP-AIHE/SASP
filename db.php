<?php
// db.php - Railway MySQL connection for SASP / Portfolio 10

$host   = "interchange.proxy.rlwy.net";
$port   = 25265;
$user   = "root";
$pass   = "QwmBncMhUsemjfWDmOinZCoPKRTjrlzb";
$dbname = "railway";

$conn = new mysqli($host, $user, $pass, $dbname, $port);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

// ----- auto-create tables if they don't exist -----
$schema = [
"CREATE TABLE IF NOT EXISTS students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id VARCHAR(20) NOT NULL,
  full_name VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL,
  course VARCHAR(50) NOT NULL,
  semester VARCHAR(50) NOT NULL,
  elective_preference VARCHAR(50),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uniq_student_email (email)
)",
"CREATE TABLE IF NOT EXISTS faq_requests (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_email VARCHAR(120) NOT NULL,
  subject VARCHAR(150) NOT NULL,
  message TEXT NOT NULL,
  auto_reply_text TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)",
"CREATE TABLE IF NOT EXISTS payments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_email VARCHAR(120) NOT NULL,
  amount DECIMAL(10,2) NOT NULL,
  currency VARCHAR(10) DEFAULT 'AUD',
  payment_status VARCHAR(30) DEFAULT 'PENDING',
  paypal_txn_id VARCHAR(100),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)"
];

foreach ($schema as $sql) {
    if (!$conn->query($sql)) {
        die("Schema error: " . $conn->error);
    }
}
?>

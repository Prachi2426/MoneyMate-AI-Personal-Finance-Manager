<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "wallet_db";
$port = 3307;

$conn = new mysqli($servername, $username, $password, "", $port);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

try {
    $conn->select_db($dbname);
} catch (mysqli_sql_exception $e) {
    $conn->query("CREATE DATABASE IF NOT EXISTS $dbname");
    $conn->select_db($dbname);
}

$conn->set_charset("utf8mb4");

$conn->query("CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL,
    password VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$conn->query("CREATE TABLE IF NOT EXISTS transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    type ENUM('Income', 'Expense') NOT NULL,
    category VARCHAR(50) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id)
)");

$conn->query("CREATE TABLE IF NOT EXISTS wallet (
    user_id INT PRIMARY KEY,
    balance DECIMAL(10,2) DEFAULT 0.00,
    monthly_budget DECIMAL(10,2) DEFAULT 10000.00,
    FOREIGN KEY (user_id) REFERENCES users(user_id)
)");

$conn->query("CREATE TABLE IF NOT EXISTS recurring_transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    type ENUM('Income', 'Expense') NOT NULL,
    category VARCHAR(50) NOT NULL,
    description TEXT,
    recurrence_type ENUM('Daily', 'Weekly', 'Monthly', 'Yearly') NOT NULL,
    next_due_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id)
)");

$columnCheck = $conn->query("SHOW COLUMNS FROM wallet LIKE 'monthly_budget'");
if ($columnCheck && $columnCheck->num_rows === 0) {
    $conn->query("ALTER TABLE wallet ADD COLUMN monthly_budget DECIMAL(10,2) DEFAULT 10000.00");
}

$conn->query("INSERT IGNORE INTO users (user_id, username, email) VALUES (1, 'Default User', 'user@example.com')");
$conn->query("INSERT IGNORE INTO wallet (user_id, balance, monthly_budget) VALUES (1, 0.00, 10000.00)");
?>


<?php
include 'database_connection.php';

// Create database if it doesn't exist
$conn->query("CREATE DATABASE IF NOT EXISTS wallet_db");
$conn->select_db("wallet_db");

// Create users table (simplified, auth)
$conn->query("CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// Create transactions table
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

// Create wallet table for balance (optional, but referenced in auto_debit)
$conn->query("CREATE TABLE IF NOT EXISTS wallet (
    user_id INT PRIMARY KEY,
    balance DECIMAL(10,2) DEFAULT 0.00,
    FOREIGN KEY (user_id) REFERENCES users(user_id)
)");

// Insert a default user
$conn->query("INSERT IGNORE INTO users (user_id, username, email) VALUES (1, 'Default User', 'user@example.com')");
$conn->query("INSERT IGNORE INTO wallet (user_id, balance) VALUES (1, 0.00)");

echo "Database setup complete!";
$conn->close();
?>
<?php
// Database Setup Script
$servername = "localhost";
$username = "root";
$password = "";

// Create connection
$conn = new mysqli($servername, $username, $password);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS flowx_db";
if ($conn->query($sql) === TRUE) {
    echo "Database created successfully<br>";
} else {
    echo "Error creating database: " . $conn->error . "<br>";
}

// Select database
$conn->select_db("flowx_db");

// Create Users Table
$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    full_name VARCHAR(100),
    account_balance DECIMAL(10, 2) DEFAULT 0.00,
    account_type ENUM('personal', 'business') DEFAULT 'personal',
    status ENUM('active', 'suspended', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "Users table created successfully<br>";
} else {
    echo "Error creating users table: " . $conn->error . "<br>";
}

// Create Transactions Table
$sql = "CREATE TABLE IF NOT EXISTS transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    transaction_type ENUM('transfer', 'airtime', 'bundle', 'withdrawal') NOT NULL,
    sender_network VARCHAR(50),
    receiver_network VARCHAR(50),
    amount DECIMAL(10, 2) NOT NULL,
    recipient_phone VARCHAR(20),
    recipient_name VARCHAR(100),
    description TEXT,
    status ENUM('pending', 'completed', 'failed', 'cancelled') DEFAULT 'pending',
    reference_number VARCHAR(50) UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
)";

if ($conn->query($sql) === TRUE) {
    echo "Transactions table created successfully<br>";
} else {
    echo "Error creating transactions table: " . $conn->error . "<br>";
}

// Create Bundles Table
$sql = "CREATE TABLE IF NOT EXISTS bundles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    network VARCHAR(50) NOT NULL,
    bundle_name VARCHAR(100) NOT NULL,
    data_volume VARCHAR(50),
    validity VARCHAR(50),
    price DECIMAL(10, 2) NOT NULL,
    description TEXT,
    category ENUM('month', 'week', 'day', 'good_deal') DEFAULT 'month',
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "Bundles table created successfully<br>";
} else {
    echo "Error creating bundles table: " . $conn->error . "<br>";
}

// Create Airtime Table
$sql = "CREATE TABLE IF NOT EXISTS airtime (
    id INT AUTO_INCREMENT PRIMARY KEY,
    network VARCHAR(50) NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "Airtime table created successfully<br>";
} else {
    echo "Error creating airtime table: " . $conn->error . "<br>";
}

echo "<br><strong>Database setup completed successfully!</strong>";
$conn->close();
?>

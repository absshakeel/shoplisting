<?php
/**
 * Run this file once to set up the database and admin account.
 * Delete it after setup for security.
 */

$host = 'localhost';
$user = 'root';
$pass = '';

$conn = new mysqli($host, $user, $pass);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->query("CREATE DATABASE IF NOT EXISTS shoplisting");
$conn->select_db("shoplisting");

$queries = [
    "CREATE TABLE IF NOT EXISTS admins (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",
    "CREATE TABLE IF NOT EXISTS shops (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(150) NOT NULL,
        slug VARCHAR(150) NOT NULL UNIQUE,
        description TEXT,
        address VARCHAR(255),
        phone VARCHAR(30),
        email VARCHAR(100),
        image VARCHAR(255) DEFAULT NULL,
        status TINYINT(1) DEFAULT 1,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )",
    "CREATE TABLE IF NOT EXISTS products (
        id INT AUTO_INCREMENT PRIMARY KEY,
        shop_id INT NOT NULL,
        name VARCHAR(200) NOT NULL,
        description TEXT,
        price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
        image VARCHAR(255) DEFAULT NULL,
        status TINYINT(1) DEFAULT 1,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (shop_id) REFERENCES shops(id) ON DELETE CASCADE
    )"
];

$success = true;
foreach ($queries as $sql) {
    if (!$conn->query($sql)) {
        echo "Error: " . $conn->error . "<br>";
        $success = false;
    }
}

$adminPassword = password_hash('admin123', PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT IGNORE INTO admins (username, password) VALUES (?, ?)");
$stmt->bind_param("ss", $username, $adminPassword);
$username = "admin";
$stmt->execute();
$stmt->close();

$conn->close();

if ($success) {
    echo "<div style='font-family:Inter,sans-serif;max-width:500px;margin:80px auto;padding:40px;background:#f0fdf4;border:1px solid #86efac;border-radius:12px;text-align:center;'>";
    echo "<h1 style='color:#16a34a;'>Setup Complete!</h1>";
    echo "<p style='color:#333;font-size:16px;'>Database and tables created successfully.</p>";
    echo "<hr style='border-color:#86efac;margin:20px 0;'>";
    echo "<p><strong>Admin Login:</strong></p>";
    echo "<p>Username: <code>admin</code></p>";
    echo "<p>Password: <code>admin123</code></p>";
    echo "<br><a href='admin/login.php' style='background:#2563eb;color:#fff;padding:10px 24px;border-radius:8px;text-decoration:none;'>Go to Admin Login</a>";
    echo "<br><br><p style='color:#dc2626;font-size:13px;'>Delete this file (setup.php) after setup!</p>";
    echo "</div>";
}

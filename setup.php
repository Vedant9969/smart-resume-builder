<?php
/**
 * Smart Resume Builder - Setup Script
 * Run this script to set up the database and demo data
 */

// Database configuration
$host = "localhost";
$user = "root";
$pass = "";
$db = "resume_builder";

echo "<h1>Smart Resume Builder - Setup</h1>";
echo "<p>Setting up database and demo data...</p>";

try {
    // Connect to MySQL server
    $conn = new mysqli($host, $user, $pass);
    
    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }
    
    echo "<p>✓ Connected to MySQL server</p>";
    
    // Create database
    $sql = "CREATE DATABASE IF NOT EXISTS $db";
    if ($conn->query($sql) === TRUE) {
        echo "<p>✓ Database '$db' created successfully</p>";
    } else {
        echo "<p>⚠ Database might already exist: " . $conn->error . "</p>";
    }
    
    // Select database
    $conn->select_db($db);
    
    // Read and execute database.sql
    $db_sql = file_get_contents('database.sql');
    if ($db_sql) {
        $conn->multi_query($db_sql);
        echo "<p>✓ Database schema created</p>";
    }
    
    // Read and execute demo_data.sql
    $demo_sql = file_get_contents('demo_data.sql');
    if ($demo_sql) {
        $conn->multi_query($demo_sql);
        echo "<p>✓ Demo data inserted</p>";
    }
    
    echo "<h2>Setup Complete!</h2>";
    echo "<p><strong>Demo Credentials:</strong></p>";
    echo "<ul>";
    echo "<li>Email: demo@smartresume.com</li>";
    echo "<li>Password: password</li>";
    echo "</ul>";
    echo "<p><a href='login.php'>Go to Login Page</a></p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
    echo "<p>Please check your database configuration in db_connect.php</p>";
}

$conn->close();
?>

<style>
body {
    font-family: Arial, sans-serif;
    max-width: 600px;
    margin: 50px auto;
    padding: 20px;
    background: #f5f5f5;
}
h1, h2 {
    color: #333;
}
p {
    margin: 10px 0;
}
ul {
    background: #e8f4f8;
    padding: 15px;
    border-radius: 5px;
}
a {
    display: inline-block;
    background: #667eea;
    color: white;
    padding: 10px 20px;
    text-decoration: none;
    border-radius: 5px;
    margin-top: 20px;
}
a:hover {
    background: #5a67d8;
}
</style>

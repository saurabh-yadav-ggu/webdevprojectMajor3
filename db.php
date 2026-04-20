<?php
$host     = "localhost";
$user     = "root";
$password = "";           // your MySQL password
$database = "student_db";

// Connect to MySQL server without selecting a database first
$conn = mysqli_connect($host, $user, $password);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Create database if it doesn't exist
$sql_db = "CREATE DATABASE IF NOT EXISTS $database";
if (mysqli_query($conn, $sql_db)) {
    // Select the database
    mysqli_select_db($conn, $database);
    
    // Create the users table if it doesn't exist
    $sql_table = "CREATE TABLE IF NOT EXISTS users (
        id          INT AUTO_INCREMENT PRIMARY KEY,
        full_name   VARCHAR(100),
        class       VARCHAR(50),
        semester    VARCHAR(20),
        roll_number VARCHAR(20),
        email       VARCHAR(100) UNIQUE,
        password    VARCHAR(255)
    )";
    mysqli_query($conn, $sql_table);
} else {
    die("Error creating database: " . mysqli_error($conn));
}
?>

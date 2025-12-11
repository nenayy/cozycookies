<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "dbcozycookies";

// Create connection to MySQL server
$conn_server = new mysqli($servername, $username, $password);

// Check server connection
if ($conn_server->connect_error) {
  die("Server connection failed: " . $conn_server->connect_error);
}

// Create database if it doesn't exist
$conn_server->query("CREATE DATABASE IF NOT EXISTS $dbname");

// Close the initial server connection
$conn_server->close();

// Create connection to the specific database
$conn = new mysqli($servername, $username, $password, $dbname);

// Check database connection
if ($conn->connect_error) {
  die("Database connection failed: " . $conn->connect_error);
}

// Set charset to prevent charset-related vulnerabilities
$conn->set_charset("utf8mb4");
?>
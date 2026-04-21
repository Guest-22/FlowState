<?php
// Database connection settings.
$host = "localhost";
$user = "root";
$password = "";
$database = "water_billing_db";

// Create connection.
$conn = new mysqli($host, $user, $password, $database);

// Check connection.
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
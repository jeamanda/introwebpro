<?php
$servername = "localhost";
$username = "root";
$password = "";

// Create connection
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Create database
$sql = "CREATE DATABASE introwebpro";
if ($conn->query($sql) === TRUE) {
  echo "Database webproDB created successfully";
} else {
  echo "Error creating database webproDB: " . $conn->error;
}

// Close connection
$conn->close();
?>
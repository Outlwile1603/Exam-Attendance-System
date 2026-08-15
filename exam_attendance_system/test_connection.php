<?php
$servername = "localhost";
$username = "root";
$password = ""; // Use your MySQL password if you have set one
$dbname = "exam_attendance_system";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} else {
    echo "Connected successfully!";
}

// Close connection
$conn->close();
?>

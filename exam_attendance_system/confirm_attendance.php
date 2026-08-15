<?php
// Database connection details
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "exam_attendance_system"; // Replace with your actual database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get the student number from the form
$student_number = $_POST['student_number'];

// Update attendance confirmed status
$sql = "UPDATE students SET attendance_confirmed = 1 WHERE student_number = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Query failed: " . $conn->error);
}

$stmt->bind_param("s", $student_number);
$stmt->execute();

// Redirect back to mark_attendance.php with a success message
header("Location: mark_attendance.php?success=1&student_number=" . urlencode($student_number));
exit();

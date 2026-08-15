<?php
// Connect to the database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "exam_attendance_system";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get the student number from the form
$student_number = $_POST['student_number'];

// Prepare the SQL query to fetch student details
$sql = "SELECT name, surname, exam_subject FROM students WHERE student_number = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $student_number);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Display the student's details
    while ($row = $result->fetch_assoc()) {
        echo "<h1>Student Details</h1>";
        echo "<p><strong>Name:</strong> " . $row['name'] . "</p>";
        echo "<p><strong>Surname:</strong> " . $row['surname'] . "</p>";
        echo "<p><strong>Exam Writing:</strong> " . $row['exam_subject'] . "</p>";
    }
} else {
    // If no student is found
    echo "<p>No student found with the entered student number.</p>";
}

// Close the connection
$conn->close();
?>

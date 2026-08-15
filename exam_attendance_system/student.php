<?php
// Display errors for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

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

// Check if form data is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['student_number'])) {
    // Get the student number from the form
    $student_number = $_POST['student_number'];

    // Display the received student number
    echo "<p>Received Student Number: " . htmlspecialchars($student_number) . "</p>";

    // Prepare the SQL query to fetch student details
    $sql = "SELECT name, surname, exa_subject FROM students WHERE student_number = ?";
    $stmt = $conn->prepare($sql);

    // Check if the statement was prepared successfully
    if (!$stmt) {
        die("Query failed: " . $conn->error);
    }

    $stmt->bind_param("s", $student_number);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Display the student's details
        echo "<h1>Student Details</h1>";
        while ($row = $result->fetch_assoc()) {
            echo "<p><strong>Name:</strong> " . htmlspecialchars($row['name']) . "</p>";
            echo "<p><strong>Surname:</strong> " . htmlspecialchars($row['surname']) . "</p>";
            echo "<p><strong>Exam Subject:</strong> " . htmlspecialchars($row['exa_subject']) . "</p>";
        }
    } else {
        echo "<p>No student found with the entered student number.</p>";
    }

    // Close the statement
    $stmt->close();
} else {
    echo "<p>Please enter a student number.</p>";
}

// Close the connection
$conn->close();
?>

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

// Prepare the SQL query to fetch student details
$sql = "SELECT student_number, module, initials, surname, exam_venue, seat_number FROM students WHERE student_number = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Query failed: " . $conn->error);
}

$stmt->bind_param("s", $student_number);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mark Attendance</title>
    <!-- Link to the CSS file -->
    <link rel="stylesheet" href="review11.css">
</head>
<body>

<div class="container">
    <?php
    // Check if the student exists
    if ($result->num_rows > 0) {
        // Fetch the student's details
        $student = $result->fetch_assoc();

        // Display student details
        echo "<div class='student-details'>";
        echo "<h2>Student Details</h2>";
        echo "<p><span>Module:</span> " . htmlspecialchars($student['module']) . "</p>";
        echo "<p><span>Initials:</span> " . htmlspecialchars($student['initials']) . "</p>";
        echo "<p><span>Surname:</span> " . htmlspecialchars($student['surname']) . "</p>";
        echo "<p><span>Exam Venue:</span> " . htmlspecialchars($student['exam_venue']) . "</p>";
        echo "<p><span>Seat Number:</span> " . htmlspecialchars($student['seat_number']) . "</p>";
        echo "</div>";

        // Include the Confirm Attendance button
        echo '<form action="confirm_attendance.php" method="post">';
        echo '<input type="hidden" name="student_number" value="' . htmlspecialchars($student['student_number']) . '">';
        echo '<button type="submit" class="btn-confirm">Confirm Attendance</button>';
        echo '</form>';
    } else {
        echo "<p>No student found with the entered student number.</p>";
    }

    // Close the connection
    $conn->close();
    ?>
</div>

</body>
</html>

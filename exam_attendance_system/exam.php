<?php
// Connect to the database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "exam_attendance_system";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get the employee number and password from the form
$employee_number = $_POST['employee_number'];
$password = $_POST['password'];

// Prepare and execute a query to check the employee's credentials
$sql = "SELECT * FROM employees WHERE employee_number = ? AND password = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $employee_number, $password);
$stmt->execute();
$result = $stmt->get_result();

// Check if a matching employee was found
if ($result->num_rows > 0) {
    // Start a session and store user information
    session_start();
    $_SESSION['employee_number'] = $employee_number;

    // Redirect to the attendance page
    header("Location: attendance.php");
    exit();
} else {
    // Redirect with error message
    header("Location: index.html?message=" . urlencode("Invalid employee number or password!"));
    exit();
}

// Close the connection
$stmt->close();
$conn->close();
?>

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

$exam_session = "";
$students = [];

// Check if an exam session was selected
if (isset($_GET['exam_session'])) {
    $exam_session = $_GET['exam_session'];

    // Fetch students with confirmed attendance for the selected exam session
    $sql = "SELECT student_number, initials, surname, module, exam_venue, seat_number FROM students WHERE module = ? AND attendance_confirmed = 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $exam_session);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Fetch the result into an array
        while ($row = $result->fetch_assoc()) {
            $students[] = $row;
        }
    } else {
        $error = "No confirmed attendance for the selected session.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Review - Exam Attendance System</title>
    <link rel="stylesheet" href="review.css">
</head>
<body>
    <div class="review-container">
        <h2>Attendance Review</h2>
        <form action="view_attendance.php" method="get">
            <label for="exam-session">Select Exam Session:</label>
            <select id="exam-session" name="exam_session" required>
                <option value="INFS224">INFS224</option>
                <option value="INFS223">INFS223</option>
                <option value="WVES121">WVES121</option>
                <option value="ACFS121">ACFS121</option>
            </select>
            <button type="submit">View Attendance</button>
        </form>

        <!-- This section will display the list of students who attended -->
        <div id="attendance-list">
            <?php if (!empty($students)) { ?>
                <table>
                    <thead>
                        <tr>
                            <th>Student Number</th>
                            <th>Initials</th>
                            <th>Surname</th>
                            <th>Module</th>
                            <th>Exam Venue</th>
                            <th>Seat Number</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $student) { ?>
                            <tr>
                                <td><?php echo htmlspecialchars($student['student_number']); ?></td>
                                <td><?php echo htmlspecialchars($student['initials']); ?></td>
                                <td><?php echo htmlspecialchars($student['surname']); ?></td>
                                <td><?php echo htmlspecialchars($student['module']); ?></td>
                                <td><?php echo htmlspecialchars($student['exam_venue']); ?></td>
                                <td><?php echo htmlspecialchars($student['seat_number']); ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            <?php } else if (isset($error)) { ?>
                <p style="color:red;"><?php echo $error; ?></p>
            <?php } ?>
        </div>
    </div>
</body>
</html>

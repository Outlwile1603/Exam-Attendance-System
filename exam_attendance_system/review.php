<?php
// Connect to the database
$host = 'localhost';
$db = 'exam_attendance_system'; // Your database name
$user = 'root'; // Your username
$pass = ''; // Your password

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve attendance records based on the selected exam session
$exam_session = $_GET['exam_session'];

$sql = "SELECT student_number, initials, surname, module, exam_venue, seat_number 
        FROM attendance_records WHERE module = '$exam_session'";

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo '<table>';
    echo '<thead>
            <tr>
                <th>Student Number</th>
                <th>Initials</th>
                <th>Surname</th>
                <th>Module</th>
                <th>Exam Venue</th>
                <th>Seat Number</th>
            </tr>
          </thead>';
    echo '<tbody>';
    while($row = $result->fetch_assoc()) {
        echo '<tr>';
        echo '<td>' . $row['student_number'] . '</td>';
        echo '<td>' . $row['initials'] . '</td>';
        echo '<td>' . $row['surname'] . '</td>';
        echo '<td>' . $row['module'] . '</td>';
        echo '<td>' . $row['exam_venue'] . '</td>';
        echo '<td>' . $row['seat_number'] . '</td>';
        echo '</tr>';
    }
    echo '</tbody>';
    echo '</table>';
} else {
    echo "No attendance records found for this session.";
}

$conn->close();
?>

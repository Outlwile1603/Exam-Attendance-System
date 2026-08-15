<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mark Attendance - Exam Attendance System</title>
    <link rel="stylesheet" href="att.css"> <!-- Updated link -->
</head>
<body>
    <div class="attendance-container">
        <h2>Mark Attendance</h2>
        <form action="mark_attendance.php" method="post">
            <label for="student-number">Student Number:</label>
            <input type="text" id="student-number" name="student_number" required>
            
            <button type="submit">Retrieve Details</button>
        </form>
        
        <!-- This section will be dynamically populated with student details after retrieval -->
        <div id="student-details">
            <p><strong>Module:</strong> <span id="module">-</span></p>
            <p><strong>Initials:</strong> <span id="initials">-</span></p>
            <p><strong>Surname:</strong> <span id="surname">-</span></p>
            <p><strong>Exam Venue:</strong> <span id="venue">-</span></p>
            <p><strong>Seat Number:</strong> <span id="seat-number">-</span></p>
            
            <button id="confirm-button">Confirm Attendance</button>
        </div>
    </div>
</body>
</html>

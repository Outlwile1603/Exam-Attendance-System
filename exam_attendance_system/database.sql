CREATE DATABASE IF NOT EXISTS student_management;
USE student_management;


CREATE TABLE IF NOT EXISTS students (
    student_id INT AUTO_INCREMENT PRIMARY KEY,
    student_number VARCHAR(20) NOT NULL,
    module VARCHAR(10) NOT NULL,
    initials VARCHAR(10) NOT NULL,
    surname VARCHAR(50) NOT NULL,
    exam_venue VARCHAR(100) NOT NULL,
    seat_number INT NOT NULL,
    attendance_confirmed BOOLEAN DEFAULT 0
);


CREATE TABLE IF NOT EXISTS exam_sessions (
    session_id INT AUTO_INCREMENT PRIMARY KEY,
    session_name VARCHAR(50) NOT NULL
);



CREATE TABLE IF NOT EXISTS attendance (
    attendance_id INT AUTO_INCREMENT PRIMARY KEY,
    student_number VARCHAR(20),
    session_id INT,
    attendance_status BOOLEAN DEFAULT 0,
    attendance_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_number) REFERENCES students(student_number),
    FOREIGN KEY (session_id) REFERENCES exam_sessions(session_id)
);



INSERT INTO exam_sessions (session_name)
VALUES
('INFS224'),
('INFS223'),
('WVES121'),
('ACFS121');

UPDATE students
SET attendance_confirmed = 1
WHERE student_number = 'student_number_value';



INSERT INTO students (student_number, module, initials, surname, exam_venue, seat_number)
VALUES
('202312345', 'INFS224', 'J.', 'Smith', 'Room A', 15),
('202312346', 'INFS223', 'A.', 'Johnson', 'Room B', 20),
('202312347', 'WVES121', 'D.', 'Williams', 'Room C', 30),
('202312348', 'ACFS121', 'E.', 'Brown', 'Room D', 25);

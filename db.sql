CREATE DATABASE smart_campus;
USE smart_campus;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    role VARCHAR(10),
    username VARCHAR(50),
    password VARCHAR(50)
);

INSERT INTO users VALUES
(1,'student','harshitha','12345'),
(2,'teacher','teacher1','admin123'),
(3,'admin','admin','admin123');
  


CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    branch VARCHAR(20)
);
INSERT INTO students (username, branch) VALUES
('harshitha', 'AIDS'),
('student2', 'CSE');

CREATE TABLE class_schedule (
    id INT AUTO_INCREMENT PRIMARY KEY,
    branch VARCHAR(20),
    day VARCHAR(10),
    subject VARCHAR(50),
    time_slot VARCHAR(20),
    faculty VARCHAR(50)
);

INSERT INTO class_schedule 
(branch, day, subject, time_slot, faculty)
VALUES
('AIDS','Monday','Data Structures','9:00 - 10:00','Dr. Rao'),
('AIDS','Monday','DBMS','10:00 - 11:00','Dr. Kumar'),
('CSE','Monday','Operating Systems','9:00 - 10:00','Dr. Mehta');


CREATE TABLE exam_timetable (
    id INT AUTO_INCREMENT PRIMARY KEY,
    branch VARCHAR(20),
    subject VARCHAR(50),
    exam_date DATE,
    exam_time VARCHAR(20)
);

INSERT INTO exam_timetable 
(branch, subject, exam_date, exam_time)
VALUES
('AIDS','Data Structures','2025-03-15','9:30 - 12:30'),
('CSE','Operating Systems','2025-03-16','2:00 - 5:00');


INSERT INTO notices (title, description, posted_on) VALUES
('Semester Exams', 'Mid exams start from March 15.', CURDATE()),
('Holiday Notice', 'College will be closed on Friday.', CURDATE());


CREATE TABLE events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_name VARCHAR(100),
    event_date DATE,
    venue VARCHAR(100),
    description TEXT
);

INSERT INTO events (event_name, event_date, venue, description) VALUES
('Hackathon 2025', '2025-02-20', 'Main Auditorium', '24-hour coding event'),
('AI Workshop', '2025-03-05', 'Seminar Hall', 'Hands-on AI session');

CREATE TABLE assignments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    subject VARCHAR(50),
    title VARCHAR(100),
    description TEXT,
    deadline DATE,
    uploaded_on DATETIME DEFAULT CURRENT_TIMESTAMP
);


CREATE TABLE assignment_submissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    assignment_id INT,
    student_username VARCHAR(50),
    file_name VARCHAR(200),
    submitted_on DATETIME DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE marks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_username VARCHAR(50),
    subject VARCHAR(50),
    marks INT,
    total INT,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE notes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    subject VARCHAR(50),
    title VARCHAR(100),
    file_name VARCHAR(200),
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE notices (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100),
    message TEXT,
    posted_by VARCHAR(50),
    posted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE teacher_timetable (
    id INT AUTO_INCREMENT PRIMARY KEY,
    teacher_username VARCHAR(50),
    day VARCHAR(20),
    subject VARCHAR(50),
    time_slot VARCHAR(30),
    class VARCHAR(50)
);

CREATE TABLE queries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_username VARCHAR(50),
    question TEXT,
    answer TEXT,
    asked_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    answered_at TIMESTAMP NULL
);

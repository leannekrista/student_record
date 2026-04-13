CREATE DATABASE IF NOT EXISTS school_db;
USE school_db;

CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_no VARCHAR(50) NOT NULL UNIQUE,
    full_name VARCHAR(120) NOT NULL,
    course VARCHAR(100) NOT NULL,
    year_level VARCHAR(20) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO students (student_no, full_name, course, year_level, email)
VALUES
('2024-0001', 'Juan Dela Cruz', 'BS Information Technology', '1st Year', 'juan.delacruz@example.com'),
('2024-0002', 'Maria Santos', 'BS Computer Science', '2nd Year', 'maria.santos@example.com');

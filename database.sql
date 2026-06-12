CREATE DATABASE IF NOT EXISTS attendance_db;
USE attendance_db;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'staff', 'student') NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    photo VARCHAR(255) DEFAULT 'default.png',
    subject VARCHAR(100) DEFAULT NULL
);

CREATE TABLE IF NOT EXISTS attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    staff_id INT NOT NULL,
    attendance_date DATE NOT NULL,
    status ENUM('Present', 'Absent') NOT NULL,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (staff_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Insert default users
INSERT INTO users (username, password, role, full_name) VALUES ('admin', 'admin123', 'admin', 'System Administrator');
INSERT INTO users (username, password, role, full_name, subject) VALUES ('staff', 'staff123', 'staff', 'Jane Doe', 'Mathematics');
INSERT INTO users (username, password, role, full_name) VALUES ('student', 'student123', 'student', 'Bob Smith');

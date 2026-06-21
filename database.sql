-- បង្កើត Database (ប្រសិនបើអ្នកមិនទាន់មាន)
CREATE DATABASE IF NOT EXISTS school_db;
USE school_db;

-- 1. Create Faculties Table
CREATE TABLE Faculties (
    faculty_id INT PRIMARY KEY AUTO_INCREMENT,
    faculty_name VARCHAR(150) NOT NULL UNIQUE,
    office_location VARCHAR(100)
);

-- 2. Create Major Table
CREATE TABLE Major (
    major_id INT PRIMARY KEY AUTO_INCREMENT,
    major_name VARCHAR(150) NOT NULL,
    faculty_id INT,
    FOREIGN KEY (faculty_id) REFERENCES Faculties(faculty_id) ON DELETE SET NULL
);

-- 3. Create Users Table
CREATE TABLE Users (
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) DEFAULT 'Student'
);

-- 4. Create Students Table
CREATE TABLE Students (
    student_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT UNIQUE,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    major_id INT,
    enrollment_year INT NOT NULL, -- បានកែសម្រួលពី INTNOT NULL
    FOREIGN KEY (user_id) REFERENCES Users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (major_id) REFERENCES Major(major_id) ON DELETE RESTRICT
);

-- 5. Create Enrollments Table
CREATE TABLE Enrollments (
    enrollment_id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    semester VARCHAR(20) NOT NULL,
    status VARCHAR(20) DEFAULT 'Active',
    FOREIGN KEY (student_id) REFERENCES Students(student_id) ON DELETE CASCADE
);
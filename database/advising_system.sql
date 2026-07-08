CREATE DATABASE advising_system;
USE advising_system;

CREATE TABLE users (
id INT AUTO_INCREMENT PRIMARY KEY,
username VARCHAR(50),
password VARCHAR(50)
);

CREATE TABLE students (
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(100),
email VARCHAR(100),
gender VARCHAR(10),
level VARCHAR(20),
department_id INT,
advisor_id INT
);

CREATE TABLE advisors (
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(100),
email VARCHAR(100),
department_id INT
);

CREATE TABLE departments (
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(100),
code VARCHAR(20)
);

CREATE TABLE courses (
id INT AUTO_INCREMENT PRIMARY KEY,
code VARCHAR(20),
name VARCHAR(100),
credit_hours INT,
department_id INT
);

CREATE TABLE registrations (
id INT AUTO_INCREMENT PRIMARY KEY,
student_id INT,
course_id INT,
semester VARCHAR(20),
academic_year VARCHAR(20)
);

CREATE TABLE sessions (
id INT AUTO_INCREMENT PRIMARY KEY,
student_id INT,
advisor_id INT,
session_date DATE,
session_time TIME,
notes TEXT
);
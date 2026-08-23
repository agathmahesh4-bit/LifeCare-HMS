-- ============================================================
-- Hospital Management System - Database
-- Project: BCA Semester-5
-- Database: hospital_db
-- ============================================================

-- Create and use database
CREATE DATABASE IF NOT EXISTS hospital_db;
USE hospital_db;

-- ============================================================
-- Table: admin
-- Stores admin login credentials
-- ============================================================
CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================================
-- Table: doctors
-- Stores doctor details
-- ============================================================
CREATE TABLE IF NOT EXISTS doctors (
    doctor_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    department VARCHAR(100) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    email VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================================
-- Table: patients
-- Stores patient details
-- ============================================================
CREATE TABLE IF NOT EXISTS patients (
    patient_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    age INT NOT NULL,
    gender ENUM('Male', 'Female', 'Other') NOT NULL,
    phone VARCHAR(15) NOT NULL,
    address TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================================
-- Table: appointments
-- Stores appointment bookings
-- ============================================================
CREATE TABLE IF NOT EXISTS appointments (
    appointment_id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    doctor_id INT NOT NULL,
    appointment_date DATE NOT NULL,
    appointment_time TIME NOT NULL,
    status ENUM('Pending', 'Confirmed', 'Cancelled') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(patient_id) ON DELETE CASCADE,
    FOREIGN KEY (doctor_id) REFERENCES doctors(doctor_id) ON DELETE CASCADE
);

-- ============================================================
-- Seed Data: Default Admin User
-- Username: admin | Password: admin123
-- ============================================================
INSERT INTO admin (username, password) VALUES ('admin', MD5('admin123'));

-- ============================================================
-- Seed Data: Sample Doctors
-- ============================================================
INSERT INTO doctors (name, department, phone, email) VALUES
('Dr. Rajesh Sharma', 'Cardiology', '9876543210', 'rajesh@hospital.com'),
('Dr. Priya Mehta', 'Neurology', '9876543211', 'priya@hospital.com'),
('Dr. Anil Kumar', 'Orthopedics', '9876543212', 'anil@hospital.com'),
('Dr. Sunita Singh', 'Pediatrics', '9876543213', 'sunita@hospital.com'),
('Dr. Vikram Patel', 'General Medicine', '9876543214', 'vikram@hospital.com');

-- ============================================================
-- Seed Data: Sample Patients
-- ============================================================
INSERT INTO patients (name, age, gender, phone, address) VALUES
('Ramesh Gupta', 45, 'Male', '9123456780', '12 MG Road, Delhi'),
('Sunita Devi', 32, 'Female', '9123456781', '45 Park Street, Mumbai'),
('Arjun Nair', 28, 'Male', '9123456782', '78 Brigade Road, Bangalore'),
('Kavita Joshi', 55, 'Female', '9123456783', '23 Civil Lines, Jaipur');

-- ============================================================
-- Seed Data: Sample Appointments
-- ============================================================
INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, status) VALUES
(1, 1, '2026-07-20', '10:00:00', 'Confirmed'),
(2, 2, '2026-07-20', '11:30:00', 'Pending'),
(3, 3, '2026-07-21', '09:00:00', 'Pending'),
(4, 4, '2026-07-21', '14:00:00', 'Confirmed');

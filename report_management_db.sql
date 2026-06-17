-- SQL to create the database and table for your report management tool

CREATE DATABASE IF NOT EXISTS report_management_db;
USE report_management_db;

CREATE TABLE IF NOT EXISTS reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_name VARCHAR(255) NOT NULL,
    reporter_name VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    event_date DATE NOT NULL,
    event_time TIME NOT NULL,
    image_path VARCHAR(255) NOT NULL
    custom_fields TEXT;
);

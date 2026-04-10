-- Event Management System Database Schema
-- Run this in phpMyAdmin or MySQL command line

CREATE DATABASE IF NOT EXISTS event_management;
USE event_management;

-- Users table (both organizers and attendees)
CREATE TABLE IF NOT EXISTS users (
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('organizer', 'attendee') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Venues table
CREATE TABLE IF NOT EXISTS venues (
    venue_id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    address TEXT NOT NULL,
    capacity INT NOT NULL,
    contact_info VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Events table
CREATE TABLE IF NOT EXISTS events (
    event_id INT PRIMARY KEY AUTO_INCREMENT,
    organizer_id INT NOT NULL,
    venue_id INT,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    event_date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    max_attendees INT NOT NULL,
    status ENUM('active', 'cancelled', 'completed') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (organizer_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (venue_id) REFERENCES venues(venue_id) ON DELETE SET NULL
);

-- Tickets table (registrations)
CREATE TABLE IF NOT EXISTS tickets (
    ticket_id INT PRIMARY KEY AUTO_INCREMENT,
    event_id INT NOT NULL,
    attendee_id INT NOT NULL,
    ticket_code VARCHAR(50) UNIQUE NOT NULL,
    purchase_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    registration_status ENUM('pending', 'approved', 'rejected', 'cancelled') DEFAULT 'pending',
    approved_at TIMESTAMP NULL,
    status ENUM('active', 'cancelled', 'used') DEFAULT 'active',
    FOREIGN KEY (event_id) REFERENCES events(event_id) ON DELETE CASCADE,
    FOREIGN KEY (attendee_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- Insert sample venues
INSERT INTO venues (name, address, capacity, contact_info) VALUES
('Grand Convention Center', '123 Main St, City', 500, 'contact@grandcenter.com'),
('City Hall Auditorium', '456 Oak Ave, City', 300, 'events@cityhall.com'),
('Tech Hub Co-working', '789 Pine Rd, City', 150, 'space@techhub.com');

-- Insert sample organizer (password: password123)
INSERT INTO users (name, email, password_hash, role) VALUES
('John Organizer', 'organizer@event.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'organizer');

-- Insert sample attendee (password: password123)
INSERT INTO users (name, email, password_hash, role) VALUES
('Jane Attendee', 'attendee@event.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'attendee');

-- Insert sample events
INSERT INTO events (organizer_id, venue_id, title, description, event_date, start_time, end_time, max_attendees) VALUES
(1, 1, 'Tech Conference 2024', 'Annual technology conference with workshops', '2024-12-15', '09:00:00', '18:00:00', 200),
(1, 2, 'Music Festival', 'Live performances from local artists', '2024-12-20', '14:00:00', '23:00:00', 300),
(1, 3, 'Startup Workshop', 'Learn how to launch your startup', '2025-01-10', '10:00:00', '16:00:00', 50);

-- =====================================================
-- EVENT MANAGEMENT SYSTEM - DATABASE SCHEMA
-- For: Tubigon, Bohol and Nearby Towns
-- =====================================================

-- Drop existing database if you want a fresh start (optional)
-- DROP DATABASE IF EXISTS event_management;

-- Create database
CREATE DATABASE IF NOT EXISTS event_management;
USE event_management;

-- =====================================================
-- TABLE: users
-- Stores all system users (Organizers and Attendees)
-- =====================================================
-- Relationships:
--   - One-to-Many with events (as organizer_id)
--   - One-to-Many with tickets (as attendee_id)
-- =====================================================
CREATE TABLE IF NOT EXISTS users (
    user_id INT PRIMARY KEY AUTO_INCREMENT COMMENT 'Unique user identifier',
    name VARCHAR(100) NOT NULL COMMENT 'Full name of the user',
    email VARCHAR(100) UNIQUE NOT NULL COMMENT 'User email address (used for login)',
    password_hash VARCHAR(255) NOT NULL COMMENT 'Hashed password using bcrypt',
    role ENUM('organizer', 'attendee') NOT NULL COMMENT 'User role: organizer creates events, attendee joins events',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Account creation timestamp'
);

-- =====================================================
-- TABLE: venues
-- Stores event locations in Tubigon and nearby towns
-- =====================================================
-- Relationships:
--   - One-to-Many with events (each event is held at one venue)
-- =====================================================
CREATE TABLE IF NOT EXISTS venues (
    venue_id INT PRIMARY KEY AUTO_INCREMENT COMMENT 'Unique venue identifier',
    name VARCHAR(100) NOT NULL COMMENT 'Venue name (e.g., Tubigon Cultural Center)',
    address TEXT NOT NULL COMMENT 'Complete address of the venue',
    capacity INT NOT NULL COMMENT 'Maximum number of people the venue can hold',
    contact_info VARCHAR(100) COMMENT 'Phone number or email of venue contact',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'When the venue was added to the system'
);

-- =====================================================
-- TABLE: events
-- Stores all events created by organizers
-- =====================================================
-- Relationships:
--   - Many-to-One with users (organizer_id) - each event has one organizer
--   - Many-to-One with venues (venue_id) - each event is at one venue
--   - One-to-Many with tickets (each event can have multiple registrations)
-- =====================================================
CREATE TABLE IF NOT EXISTS events (
    event_id INT PRIMARY KEY AUTO_INCREMENT COMMENT 'Unique event identifier',
    organizer_id INT NOT NULL COMMENT 'Foreign key to users table (who created this event)',
    venue_id INT COMMENT 'Foreign key to venues table (where this event takes place)',
    title VARCHAR(200) NOT NULL COMMENT 'Event title/name',
    description TEXT COMMENT 'Detailed description of the event',
    event_date DATE NOT NULL COMMENT 'Date when the event occurs',
    start_time TIME NOT NULL COMMENT 'Start time of the event',
    end_time TIME NOT NULL COMMENT 'End time of the event',
    max_attendees INT NOT NULL COMMENT 'Maximum number of attendees allowed',
    status ENUM('active', 'cancelled', 'completed') DEFAULT 'active' COMMENT 'Event status: active, cancelled, or completed',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'When the event was created',
    FOREIGN KEY (organizer_id) REFERENCES users(user_id) ON DELETE CASCADE COMMENT 'If organizer deleted, their events are also deleted',
    FOREIGN KEY (venue_id) REFERENCES venues(venue_id) ON DELETE SET NULL COMMENT 'If venue deleted, event venue becomes NULL'
);

-- =====================================================
-- TABLE: tickets
-- Stores event registrations (tickets purchased by attendees)
-- =====================================================
-- Relationships:
--   - Many-to-One with events (each ticket belongs to one event)
--   - Many-to-One with users (each ticket belongs to one attendee)
-- =====================================================
CREATE TABLE IF NOT EXISTS tickets (
    ticket_id INT PRIMARY KEY AUTO_INCREMENT COMMENT 'Unique ticket identifier',
    event_id INT NOT NULL COMMENT 'Foreign key to events table (which event this ticket is for)',
    attendee_id INT NOT NULL COMMENT 'Foreign key to users table (who registered)',
    ticket_code VARCHAR(50) UNIQUE NOT NULL COMMENT 'Unique ticket code for verification',
    purchase_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'When the registration was made',
    registration_status ENUM('pending', 'approved', 'rejected', 'cancelled') DEFAULT 'pending' COMMENT 'Registration status: pending approval, approved, rejected, or cancelled by user',
    approved_at TIMESTAMP NULL COMMENT 'When the organizer approved this registration',
    status ENUM('active', 'cancelled', 'used') DEFAULT 'active' COMMENT 'Ticket status: active, cancelled, or used',
    FOREIGN KEY (event_id) REFERENCES events(event_id) ON DELETE CASCADE COMMENT 'If event deleted, all its tickets are deleted',
    FOREIGN KEY (attendee_id) REFERENCES users(user_id) ON DELETE CASCADE COMMENT 'If user deleted, their tickets are deleted'
);

-- =====================================================
-- TABLE RELATIONSHIPS DIAGRAM:
-- =====================================================
--
--                    ┌─────────────┐
--                    │    users    │
--                    │ (organizer) │
--                    └──────┬──────┘
--                           │ 1
--                           │
--                           │ has many
--                           │
--                           ▼ M
--     ┌─────────────┐     ┌─────────────┐     ┌─────────────┐
--     │   venues    │────▶│   events    │◀────│   tickets   │
--     └─────────────┘     └─────────────┘     └─────────────┘
--            │                   │                    │
--            │ M                 │ 1                  │ M
--            │                   │                    │
--            ▼                   ▼                    ▼
--     each event has         each event has       each ticket belongs
--     one venue              one organizer        to one attendee
--
-- =====================================================

-- =====================================================
-- SEED DATA: Users (4 users)
-- Password for all users is: password123
-- =====================================================
-- Note: The password_hash below is for 'password123' using bcrypt
-- To generate new hashes: password_hash('yourpassword', PASSWORD_DEFAULT)
-- =====================================================
INSERT INTO users (name, email, password_hash, role) VALUES
('Maria Santos', 'organizer@event.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'organizer'),
('Juan Dela Cruz', 'attendee@event.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'attendee'),
('Tubigon Tourism Office', 'tourism@tubigon.gov.ph', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'organizer'),
('Bohol Event Planners', 'boholevents@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'organizer');

-- =====================================================
-- SEED DATA: Venues (10 venues in Tubigon and nearby towns)
-- =====================================================
INSERT INTO venues (name, address, capacity, contact_info) VALUES
('Tubigon Cultural Center', 'Poblacion, Tubigon, Bohol', 500, 'tcc@tubigon.gov.ph'),
('Tubigon Municipal Plaza', 'Municipal Grounds, Tubigon, Bohol', 1000, 'municipal@tubigon.gov.ph'),
('Tubigon Port Terminal', 'Barangay Centro, Tubigon, Bohol', 800, 'port@tubicontainer.com'),
('San Isidro Beach Resort', 'Barangay San Isidro, Tubigon, Bohol', 300, 'info@sanisidroresort.com'),
('Tubigon Gymnasium', 'Barangay Tinangnan, Tubigon, Bohol', 600, 'gym@tubigon.gov.ph'),
('Clarin Municipal Hall', 'Poblacion, Clarin, Bohol', 250, 'clarin@bohol.gov.ph'),
('Inabanga Sports Complex', 'Poblacion, Inabanga, Bohol', 400, 'inabanga.sports@gmail.com'),
('Sagbayan Peak Event Center', 'Sagbayan, Bohol', 350, 'events@sagbayanpeak.com'),
('Calape Cultural Center', 'Poblacion, Calape, Bohol', 300, 'calape.cc@yahoo.com'),
('Loon Civic Center', 'Poblacion, Loon, Bohol', 450, 'loon.civic@gmail.com');

-- =====================================================
-- SEED DATA: Events (10 events in Tubigon and nearby areas)
-- =====================================================
-- organizer_id 1 = Maria Santos
-- organizer_id 3 = Tubigon Tourism Office  
-- organizer_id 4 = Bohol Event Planners
-- =====================================================
INSERT INTO events (organizer_id, venue_id, title, description, event_date, start_time, end_time, max_attendees) VALUES
(1, 1, 'Tubigon Foundation Day 2024', 'Celebration of Tubigon''s founding anniversary with cultural presentations and street dancing', DATE_ADD(CURDATE(), INTERVAL 15 DAY), '08:00:00', '20:00:00', 500),
(1, 2, 'Tubigon Farmers Market Festival', 'Showcasing local agricultural products and organic farming exhibits', DATE_ADD(CURDATE(), INTERVAL 25 DAY), '09:00:00', '17:00:00', 800),
(3, 3, 'Tubigon Port Fiesta', 'Celebration of the port''s feast day with boat racing and seafood fest', DATE_ADD(CURDATE(), INTERVAL 40 DAY), '07:00:00', '22:00:00', 600),
(3, 4, 'Summer Beach Bash', 'Beach party with live bands and water sports activities', DATE_ADD(CURDATE(), INTERVAL 50 DAY), '10:00:00', '23:00:00', 300),
(4, 5, 'Tubigon Inter-Barangay Basketball League', 'Annual basketball tournament featuring all barangays in Tubigon', DATE_ADD(CURDATE(), INTERVAL 10 DAY), '09:00:00', '21:00:00', 500),
(4, 6, 'Clarin Religious Fiesta', 'Religious celebration honoring the town patron saint', DATE_ADD(CURDATE(), INTERVAL 60 DAY), '06:00:00', '19:00:00', 250),
(4, 7, 'Inabanga River Festival', 'Eco-tourism festival featuring river rafting and environmental awareness', DATE_ADD(CURDATE(), INTERVAL 35 DAY), '08:00:00', '18:00:00', 400),
(3, 8, 'Sagbayan Peak Sunset Concert', 'Acoustic concert with breathtaking sunset view', DATE_ADD(CURDATE(), INTERVAL 20 DAY), '16:00:00', '21:00:00', 300),
(1, 9, 'Calape Mangrove Planting Day', 'Environmental event focused on mangrove conservation and coastal cleanup', DATE_ADD(CURDATE(), INTERVAL 45 DAY), '07:00:00', '15:00:00', 200),
(4, 10, 'Loon Heritage Tour', 'Historical walking tour showcasing Loon''s Spanish-era churches and ancestral houses', DATE_ADD(CURDATE(), INTERVAL 55 DAY), '09:00:00', '16:00:00', 150);

-- =====================================================
-- SEED DATA: Sample Ticket Registrations (Optional)
-- Uncomment if you want pre-existing registrations
-- =====================================================
-- INSERT INTO tickets (event_id, attendee_id, ticket_code, registration_status, purchase_date) VALUES
-- (1, 2, CONCAT('TKT-', UUID()), 'approved', NOW()),
-- (2, 2, CONCAT('TKT-', UUID()), 'pending', NOW()),
-- (3, 2, CONCAT('TKT-', UUID()), 'approved', NOW());

-- =====================================================
-- DEMO LOGIN CREDENTIALS
-- =====================================================
-- Organizer:    organizer@event.com      password: password123
-- Attendee:     attendee@event.com       password: password123
-- Tourism:      tourism@tubigon.gov.ph   password: password123
-- Event Planner: boholevents@gmail.com   password: password123
-- =====================================================
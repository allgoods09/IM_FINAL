<?php
// PDO Database Configuration with Auto-Setup
$host = 'localhost';
$dbname = 'event_management';
$username = 'root';
$password = '';

try {
    // First connect without database to create it if needed
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create database if it doesn't exist
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname`");
    $pdo->exec("USE `$dbname`");
    
    // Create tables
    $sql = "
    -- Users table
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
    
    -- Tickets table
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
    ";
    
    // Execute multi-query
    $pdo->exec($sql);
    
    // Check if sample data exists
    $stmt = $pdo->query("SELECT COUNT(*) FROM users");
    $userCount = $stmt->fetchColumn();
    
    if($userCount == 0) {
        // Insert sample venues (10 real venues in Tubigon and nearby towns)
        $pdo->exec("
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
        ");
        
        // Insert sample users (password: password123)
        $hashedPassword = password_hash('password123', PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("
            INSERT INTO users (name, email, password_hash, role) VALUES
            ('Maria Santos', 'organizer@event.com', ?, 'organizer'),
            ('Juan Dela Cruz', 'attendee@event.com', ?, 'attendee'),
            ('Tubigon Tourism Office', 'tourism@tubigon.gov.ph', ?, 'organizer'),
            ('Bohol Event Planners', 'boholevents@gmail.com', ?, 'organizer');
        ");
        $stmt->execute([$hashedPassword, $hashedPassword, $hashedPassword, $hashedPassword]);
        
        // Insert sample events (10 events in Tubigon and nearby areas)
        $pdo->exec("
            INSERT INTO events (organizer_id, venue_id, title, description, event_date, start_time, end_time, max_attendees) VALUES
            (1, 1, 'Tubigon Foundation Day 2024', 'Celebration of Tubigon\'s founding anniversary with cultural presentations and street dancing', DATE_ADD(CURDATE(), INTERVAL 15 DAY), '08:00:00', '20:00:00', 500),
            (1, 2, 'Tubigon Farmers Market Festival', 'Showcasing local agricultural products and organic farming exhibits', DATE_ADD(CURDATE(), INTERVAL 25 DAY), '09:00:00', '17:00:00', 800),
            (3, 3, 'Tubigon Port Fiesta', 'Celebration of the port\'s feast day with boat racing and seafood fest', DATE_ADD(CURDATE(), INTERVAL 40 DAY), '07:00:00', '22:00:00', 600),
            (3, 4, 'Summer Beach Bash', 'Beach party with live bands and water sports activities', DATE_ADD(CURDATE(), INTERVAL 50 DAY), '10:00:00', '23:00:00', 300),
            (4, 5, 'Tubigon Inter-Barangay Basketball League', 'Annual basketball tournament featuring all barangays in Tubigon', DATE_ADD(CURDATE(), INTERVAL 10 DAY), '09:00:00', '21:00:00', 500),
            (4, 6, 'Clarin Religious Fiesta', 'Religious celebration honoring the town patron saint', DATE_ADD(CURDATE(), INTERVAL 60 DAY), '06:00:00', '19:00:00', 250),
            (4, 7, 'Inabanga River Festival', 'Eco-tourism festival featuring river rafting and environmental awareness', DATE_ADD(CURDATE(), INTERVAL 35 DAY), '08:00:00', '18:00:00', 400),
            (3, 8, 'Sagbayan Peak Sunset Concert', 'Acoustic concert with breathtaking sunset view', DATE_ADD(CURDATE(), INTERVAL 20 DAY), '16:00:00', '21:00:00', 300),
            (1, 9, 'Calape Mangrove Planting Day', 'Environmental event focused on mangrove conservation and coastal cleanup', DATE_ADD(CURDATE(), INTERVAL 45 DAY), '07:00:00', '15:00:00', 200),
            (4, 10, 'Loon Heritage Tour', 'Historical walking tour showcasing Loon\'s Spanish-era churches and ancestral houses', DATE_ADD(CURDATE(), INTERVAL 55 DAY), '09:00:00', '16:00:00', 150);
        ");
    }
    
    // Reconfigure PDO for ongoing operations
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
} catch(PDOException $e) {
    die("Setup failed: " . $e->getMessage());
}
?>
CREATE DATABASE IF NOT EXISTS rock_concert_db;
USE rock_concert_db;

CREATE TABLE venues (
    venue_id INT AUTO_INCREMENT PRIMARY KEY,
    venue_name VARCHAR(100) NOT NULL,
    city VARCHAR(50) NOT NULL,
    capacity INT NOT NULL
);

CREATE TABLE concert_attendances (
    attendance_id INT AUTO_INCREMENT PRIMARY KEY,
    concert_name VARCHAR(100) NOT NULL,
    venue_id INT,
    attendees_count INT NOT NULL,
    ticket_price DECIMAL(10, 2) NOT NULL,
    concert_date DATE NOT NULL,
    status ENUM('Scheduled', 'Sold Out', 'Postponed') DEFAULT 'Scheduled',
    CONSTRAINT fk_venue FOREIGN KEY (venue_id) REFERENCES venues(venue_id)
);

INSERT INTO venues (venue_name, city, capacity) VALUES 
('Philippine Arena', 'Bulacan', 55000),
('SM Skydome', 'Quezon City', 1500),
('Davao Convention Center', 'Davao City', 5000);

INSERT INTO concert_attendances (concert_name, venue_id, attendees_count, ticket_price, concert_date, status) VALUES 
('Summer Blast 2026', 1, 52000, 3500.00, '2026-05-20', 'Sold Out'),
('Manila Indie Rock', 2, 1100, 1200.00, '2026-06-15', 'Scheduled'),
('Davao Riffs', 3, 4800, 1500.00, '2026-07-10', 'Scheduled');
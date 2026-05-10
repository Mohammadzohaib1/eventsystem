-- ============================================================
-- Smart Event Notification System (SENS) — Database Setup
-- Database: event_db
-- ============================================================

CREATE DATABASE IF NOT EXISTS event_db;
USE event_db;

-- -------------------- Users --------------------
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'student') NOT NULL DEFAULT 'student',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- -------------------- Events --------------------
CREATE TABLE IF NOT EXISTS events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    venue VARCHAR(200) NOT NULL,
    event_date DATETIME NOT NULL,
    category ENUM('sports','seminars','workshops','cultural','exams','general') DEFAULT 'general',
    poster_path VARCHAR(255) DEFAULT NULL,
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- -------------------- RSVPs --------------------
CREATE TABLE IF NOT EXISTS rsvps (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    event_id INT NOT NULL,
    status ENUM('going','interested','not_going') NOT NULL DEFAULT 'interested',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_rsvp (user_id, event_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- -------------------- Notifications --------------------
CREATE TABLE IF NOT EXISTS notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT DEFAULT NULL,
    message VARCHAR(500) NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- Seed Data
-- ============================================================

-- Admin (password: admin123)
INSERT INTO users (full_name, email, password, role) VALUES
('Admin User', 'admin@university.edu', '$2y$10$5I0ZzxGj/hf/fkXOF.gzJehapLkeXFgpasOEuL/OMeSJ5DcSV8JRa', 'admin');

-- Students (password: student123)
INSERT INTO users (full_name, email, password, role) VALUES
('Ali Khan', 'ali@student.edu', '$2y$10$cu3YerrFPpiwuXkmSv5Dce7Wwh7tHJ6/UbbJD1PX.sT4QWXyrwg.e', 'student'),
('Sara Ahmed', 'sara@student.edu', '$2y$10$cu3YerrFPpiwuXkmSv5Dce7Wwh7tHJ6/UbbJD1PX.sT4QWXyrwg.e', 'student'),
('Usman Malik', 'usman@student.edu', '$2y$10$cu3YerrFPpiwuXkmSv5Dce7Wwh7tHJ6/UbbJD1PX.sT4QWXyrwg.e', 'student');

-- Sample Events (future dates)
INSERT INTO events (title, description, venue, event_date, category, created_by) VALUES
('Annual Sports Gala', 'University-wide sports competition featuring track, field, and team sports.', 'Main Sports Complex', '2027-03-15 09:00:00', 'sports', 1),
('AI & Machine Learning Seminar', 'Guest lecture on the latest advances in artificial intelligence.', 'Auditorium Hall A', '2027-04-10 14:00:00', 'seminars', 1),
('Web Development Workshop', 'Hands-on workshop covering HTML, CSS, JavaScript, and PHP.', 'Computer Lab 3', '2027-05-20 10:00:00', 'workshops', 1),
('Cultural Night 2027', 'Annual cultural showcase with performances, food stalls, and exhibitions.', 'Open Air Theatre', '2027-06-05 18:00:00', 'cultural', 1);

-- Sample RSVPs
INSERT INTO rsvps (user_id, event_id, status) VALUES
(2, 1, 'going'),
(2, 2, 'interested'),
(3, 1, 'going'),
(3, 3, 'going'),
(4, 1, 'interested'),
(4, 4, 'going');

-- Sample Notifications
INSERT INTO notifications (user_id, message) VALUES
(2, 'New event published: Annual Sports Gala'),
(2, 'New event published: AI & Machine Learning Seminar'),
(3, 'New event published: Annual Sports Gala'),
(3, 'New event published: Web Development Workshop'),
(4, 'New event published: Cultural Night 2027');

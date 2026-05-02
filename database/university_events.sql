CREATE DATABASE IF NOT EXISTS university_events
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE university_events;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(160) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('officer', 'staff', 'admin') NOT NULL DEFAULT 'officer',
  organization VARCHAR(160) NULL,
  status ENUM('active', 'disabled') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL UNIQUE,
  description TEXT NULL,
  color VARCHAR(24) NOT NULL DEFAULT '#6e8efb',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE events (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_id INT NULL,
  title VARCHAR(180) NOT NULL,
  description TEXT NOT NULL,
  venue VARCHAR(180) NOT NULL,
  event_date DATE NOT NULL,
  event_time TIME NOT NULL,
  cover_image VARCHAR(255) NULL,
  status ENUM('draft', 'published', 'archived') NOT NULL DEFAULT 'published',
  created_by INT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
  FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE event_proposals (
  id INT AUTO_INCREMENT PRIMARY KEY,
  officer_id INT NOT NULL,
  category_id INT NULL,
  title VARCHAR(180) NOT NULL,
  description TEXT NOT NULL,
  venue VARCHAR(180) NOT NULL,
  proposed_date DATE NOT NULL,
  proposed_time TIME NOT NULL,
  status ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'pending',
  remarks TEXT NULL,
  reviewed_by INT NULL,
  reviewed_at DATETIME NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (officer_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
  FOREIGN KEY (reviewed_by) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE announcements (
  id INT AUTO_INCREMENT PRIMARY KEY,
  officer_id INT NOT NULL,
  title VARCHAR(180) NOT NULL,
  body TEXT NOT NULL,
  status ENUM('draft', 'published') NOT NULL DEFAULT 'published',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (officer_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE event_gallery (
  id INT AUTO_INCREMENT PRIMARY KEY,
  event_id INT NOT NULL,
  uploaded_by INT NULL,
  image_path VARCHAR(255) NOT NULL,
  caption VARCHAR(180) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE,
  FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE audit_logs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  action VARCHAR(120) NOT NULL,
  details TEXT NULL,
  ip_address VARCHAR(64) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

INSERT INTO users (name, email, password, role, organization) VALUES
('System Admin', 'admin@university.test', '$2y$10$W.KYzsE4HmprCnLPn7eX4up9yT69E2UK48Q7MoZMBaX3JDLKNVr7W', 'admin', 'OSA'),
('OSA Staff', 'staff@university.test', '$2y$10$W.KYzsE4HmprCnLPn7eX4up9yT69E2UK48Q7MoZMBaX3JDLKNVr7W', 'staff', 'Office of Student Affairs'),
('Org Officer', 'officer@university.test', '$2y$10$W.KYzsE4HmprCnLPn7eX4up9yT69E2UK48Q7MoZMBaX3JDLKNVr7W', 'officer', 'Student Council');

INSERT INTO categories (name, description, color) VALUES
('Academic', 'Lectures, seminars, and research events.', '#7c9cff'),
('Culture', 'Performances, exhibits, and celebrations.', '#ff9f8a'),
('Sports', 'Competitions and wellness activities.', '#6fd6a8'),
('Leadership', 'Training, assemblies, and organization events.', '#d6a8ff');

INSERT INTO events (category_id, title, description, venue, event_date, event_time, cover_image, status, created_by) VALUES
(1, 'Research Innovation Forum', 'A showcase of student-led research projects and faculty talks on emerging technology.', 'Main Auditorium', DATE_ADD(CURDATE(), INTERVAL 7 DAY), '09:00:00', NULL, 'published', 1),
(2, 'University Arts Night', 'An evening of music, visual arts, and performances from campus organizations.', 'Cultural Center', DATE_ADD(CURDATE(), INTERVAL 14 DAY), '18:00:00', NULL, 'published', 1),
(4, 'Student Leaders Summit', 'A collaborative leadership summit for organization officers and campus volunteers.', 'Conference Hall A', DATE_ADD(CURDATE(), INTERVAL 21 DAY), '13:30:00', NULL, 'published', 1);

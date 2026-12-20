CREATE DATABASE IF NOT EXISTS developer_portfolio CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE developer_portfolio;

CREATE TABLE IF NOT EXISTS projects (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  description VARCHAR(500) NOT NULL,
  tech_stack VARCHAR(255) NOT NULL,
  project_url VARCHAR(500) DEFAULT NULL,
  image_url VARCHAR(500) DEFAULT NULL,
  is_featured TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS messages (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL,
  message TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO projects (title, description, tech_stack, project_url, image_url) VALUES
('Student Management System', 'A practical dashboard for student records, attendance and leave requests.', 'PHP · MySQL · CSS', '#', NULL),
('Society Maintenance Portal', 'A resident-focused portal concept for maintenance information and payments.', 'PHP · MySQL · JavaScript', '#', NULL),
('Creative Landing Page', 'A responsive landing page with motion, gradients and interactive elements.', 'HTML · CSS · JavaScript', '#', NULL);

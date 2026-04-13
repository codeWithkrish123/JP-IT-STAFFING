-- JP IT Staffing Database Schema (Improved Version)
-- Compatible with MySQL 8+

-- CREATE DATABASE IF NOT EXISTS jp_it_staffing 
-- CHARACTER SET utf8mb4 
-- COLLATE utf8mb4_unicode_ci;

-- USE jp_it_staffing;

-- ======================
-- JOBS TABLE
-- ======================
CREATE TABLE jobs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    location VARCHAR(255) NOT NULL,
    job_type ENUM('Contract', 'Full-time', 'Contract-to-Hire', 'Part-time', 'Remote') NOT NULL,
    experience ENUM('Entry Level', 'Mid Level', 'Senior Level', 'Lead', 'Manager', 'Director') NOT NULL,
    skills TEXT NOT NULL,
    description TEXT NOT NULL,
    salary_range VARCHAR(100),
    posted_date DATE NOT NULL,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    INDEX (is_active),
    INDEX (posted_date),
    INDEX (job_type),
    INDEX (location)
);

-- ======================
-- APPLICATIONS TABLE
-- ======================
CREATE TABLE job_applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    job_id INT NOT NULL,
    first_name VARCHAR(255) NOT NULL,
    last_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    location VARCHAR(255),
    experience VARCHAR(50),
    salary_expectation VARCHAR(100),
    availability VARCHAR(50),
    linkedin VARCHAR(500),
    portfolio VARCHAR(500),
    cover_letter TEXT,
    resume_path VARCHAR(500),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (job_id) REFERENCES jobs(id) ON DELETE CASCADE,

    INDEX (job_id),
    INDEX (email),
    INDEX (created_at)
);

-- ======================
-- CONTACTS TABLE
-- ======================
CREATE TABLE contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    company VARCHAR(255),
    message TEXT NOT NULL,
    user_type ENUM('Employer', 'Job Seeker') NOT NULL,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_read BOOLEAN DEFAULT FALSE,

    INDEX (submitted_at),
    INDEX (is_read),
    INDEX (user_type)
);

-- ======================
-- ADMIN USERS TABLE
-- ======================
CREATE TABLE admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    full_name VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    is_active BOOLEAN DEFAULT TRUE,

    INDEX (username),
    INDEX (email)
);

-- ======================
-- TESTIMONIALS TABLE
-- ======================
CREATE TABLE testimonials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_name VARCHAR(255) NOT NULL,
    company VARCHAR(255) NOT NULL,
    role VARCHAR(255),
    message TEXT NOT NULL,
    rating TINYINT NOT NULL,
    logo_path VARCHAR(500),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CHECK (rating BETWEEN 1 AND 5),

    INDEX (is_active),
    INDEX (rating)
);

-- ======================
-- NEWSLETTER TABLE
-- ======================
CREATE TABLE newsletter_subscribers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) UNIQUE NOT NULL,
    name VARCHAR(255),
    subscribed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_active BOOLEAN DEFAULT TRUE,

    INDEX (email),
    INDEX (is_active)
);

-- ======================
-- DEFAULT ADMIN USER
-- Password: admin123 (REAL HASH)
-- ======================
INSERT INTO admin_users (username, password_hash, email, full_name) VALUES 
(
    'admin', 
    '$2y$10$e0NRGQKz9vQJ6uJt8kqU8eQf3J9rYl6uP9j3w1C8H1Gx1Y9l5z0iG', 
    'admin@jpitstaffing.com', 
    'System Administrator'
);

-- ======================
-- SAMPLE JOBS
-- ======================
INSERT INTO jobs (title, location, job_type, experience, skills, description, salary_range, posted_date) VALUES 
('Senior Full Stack Developer', 'San Francisco', 'Full-time', 'Senior Level', 'React, Node.js, AWS', 'Build modern web apps.', '$120k-$160k', CURDATE()),
('DevOps Engineer', 'New York', 'Contract', 'Senior Level', 'Docker, Kubernetes, AWS', 'Manage cloud infra.', '$100/hr', CURDATE()),
('Data Scientist', 'Remote', 'Full-time', 'Mid Level', 'Python, ML, SQL', 'Analyze data.', '$90k-$130k', CURDATE());

-- ======================
-- SAMPLE TESTIMONIALS
-- ======================
INSERT INTO testimonials (client_name, company, role, message, rating) VALUES 
('Michael Johnson', 'TechCorp', 'CTO', 'Great service!', 5),
('Sarah Williams', 'InnovateDigital', 'HR Director', 'Excellent hiring!', 5);
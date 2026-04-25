-- ============================================================
-- JOB PORTAL DATABASE - Import this in phpMyAdmin
-- ============================================================

CREATE DATABASE IF NOT EXISTS jobportal;
USE jobportal;

-- Users table (both employers and job seekers)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('jobseeker','employer','admin') DEFAULT 'jobseeker',
    phone VARCHAR(20),
    avatar VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Employer profiles
CREATE TABLE employer_profiles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    company_name VARCHAR(150) NOT NULL,
    company_logo VARCHAR(255),
    industry VARCHAR(100),
    company_size VARCHAR(50),
    website VARCHAR(255),
    description TEXT,
    address VARCHAR(255),
    city VARCHAR(100),
    country VARCHAR(100),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Job seeker profiles
CREATE TABLE jobseeker_profiles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    headline VARCHAR(200),
    bio TEXT,
    skills TEXT,
    experience_years INT DEFAULT 0,
    education VARCHAR(255),
    resume VARCHAR(255),
    city VARCHAR(100),
    country VARCHAR(100),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Job categories
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    icon VARCHAR(50),
    job_count INT DEFAULT 0
);

-- Jobs table
CREATE TABLE jobs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employer_id INT NOT NULL,
    category_id INT,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    requirements TEXT,
    benefits TEXT,
    job_type ENUM('Full-time','Part-time','Remote','Contract','Internship','Freelance') DEFAULT 'Full-time',
    experience_level ENUM('Entry Level','Mid Level','Senior Level','Executive') DEFAULT 'Entry Level',
    salary_min DECIMAL(10,2),
    salary_max DECIMAL(10,2),
    salary_currency VARCHAR(10) DEFAULT 'NPR',
    location VARCHAR(200),
    city VARCHAR(100),
    country VARCHAR(100),
    deadline DATE,
    status ENUM('active','closed','draft') DEFAULT 'active',
    views INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (employer_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- Applications
CREATE TABLE applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    job_id INT NOT NULL,
    jobseeker_id INT NOT NULL,
    cover_letter TEXT,
    resume VARCHAR(255),
    status ENUM('pending','reviewed','shortlisted','rejected','hired') DEFAULT 'pending',
    applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (job_id) REFERENCES jobs(id) ON DELETE CASCADE,
    FOREIGN KEY (jobseeker_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_application (job_id, jobseeker_id)
);

-- Saved jobs
CREATE TABLE saved_jobs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    jobseeker_id INT NOT NULL,
    job_id INT NOT NULL,
    saved_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (jobseeker_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (job_id) REFERENCES jobs(id) ON DELETE CASCADE,
    UNIQUE KEY unique_saved (jobseeker_id, job_id)
);

-- Contact messages
CREATE TABLE contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    subject VARCHAR(200),
    message TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================================
-- SEED DATA
-- ============================================================

-- Admin user (password: admin123)
INSERT INTO users (name, email, password, role) VALUES
('Admin', 'admin@jobportal.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Categories
INSERT INTO categories (name, icon) VALUES
('Technology', 'fa-laptop-code'),
('Marketing', 'fa-bullhorn'),
('Design', 'fa-palette'),
('Finance', 'fa-chart-line'),
('Healthcare', 'fa-heartbeat'),
('Education', 'fa-graduation-cap'),
('Engineering', 'fa-cogs'),
('Sales', 'fa-handshake'),
('HR & Admin', 'fa-users'),
('Media', 'fa-camera');

-- Demo employer (password: password)
INSERT INTO users (name, email, password, role) VALUES
('Tech Corp Nepal', 'employer@demo.com', '$2y$10$TKh8H1.PfuA2iofU37aGaOdiuNoPuizpHhBuFJBwKqJvmMSaQj6ra', 'employer');

INSERT INTO employer_profiles (user_id, company_name, industry, company_size, description, city, country) VALUES
(2, 'Tech Corp Nepal', 'Technology', '50-200', 'Leading tech company in Nepal delivering innovative solutions.', 'Kathmandu', 'Nepal');

-- Demo jobs
INSERT INTO jobs (employer_id, category_id, title, description, requirements, job_type, experience_level, salary_min, salary_max, salary_currency, location, city, country, deadline) VALUES
(2, 1, 'Senior PHP Developer', 'We are looking for an experienced PHP Developer to join our growing team. You will be responsible for building and maintaining web applications.', 'PHP, MySQL, Laravel, 3+ years experience', 'Full-time', 'Senior Level', 80000, 150000, 'NPR', 'Kathmandu, Nepal', 'Kathmandu', 'Nepal', DATE_ADD(CURDATE(), INTERVAL 30 DAY)),
(2, 3, 'UI/UX Designer', 'Creative UI/UX Designer needed for designing beautiful and functional interfaces for our products.', 'Figma, Adobe XD, 2+ years experience', 'Full-time', 'Mid Level', 60000, 100000, 'NPR', 'Kathmandu, Nepal', 'Kathmandu', 'Nepal', DATE_ADD(CURDATE(), INTERVAL 45 DAY)),
(2, 2, 'Digital Marketing Manager', 'Lead our digital marketing efforts across SEO, social media, and content marketing.', 'SEO, Google Ads, Social Media Marketing', 'Full-time', 'Senior Level', 70000, 120000, 'NPR', 'Remote', 'Kathmandu', 'Nepal', DATE_ADD(CURDATE(), INTERVAL 20 DAY)),
(2, 1, 'React Developer', 'Join our frontend team to build modern React applications.', 'React.js, JavaScript, CSS, 2+ years', 'Remote', 'Mid Level', 75000, 130000, 'NPR', 'Remote', 'Kathmandu', 'Nepal', DATE_ADD(CURDATE(), INTERVAL 15 DAY)),
(2, 4, 'Financial Analyst', 'Analyze financial data and provide insights to support business decisions.', 'Finance degree, Excel, 3+ years', 'Full-time', 'Mid Level', 65000, 110000, 'NPR', 'Kathmandu, Nepal', 'Kathmandu', 'Nepal', DATE_ADD(CURDATE(), INTERVAL 25 DAY));

-- Update category job counts
UPDATE categories SET job_count = (SELECT COUNT(*) FROM jobs WHERE category_id = categories.id AND status = 'active');

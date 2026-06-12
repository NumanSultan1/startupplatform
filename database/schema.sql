-- StartupSync Database Schema
-- CREATE DATABASE IF NOT EXISTS startup_platform;
-- USE startup_platform;

-- Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('Founder', 'Developer', 'Designer', 'Product Manager', 'Security Engineer', 'DevOps Specialist') DEFAULT 'Developer',
    location VARCHAR(255),
    bio TEXT,
    avatar VARCHAR(255),
    skills TEXT, -- Comma separated or JSON
    is_verified BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Startups Table
CREATE TABLE IF NOT EXISTS startups (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    tagline VARCHAR(255),
    stage ENUM('Pre-Seed', 'Seed', 'Series A', 'Series B', 'Active') DEFAULT 'Seed',
    location VARCHAR(255),
    type ENUM('Web3', 'AI', 'Security', 'Infrastructure', 'Fintech') DEFAULT 'AI',
    hiring_status ENUM('Hiring', 'Closed') DEFAULT 'Hiring',
    hiring_progress INT DEFAULT 0,
    logo VARCHAR(255),
    banner VARCHAR(255),
    founder_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (founder_id) REFERENCES users(id)
);

-- Startup Members (Team)
CREATE TABLE IF NOT EXISTS startup_members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    startup_id INT,
    user_id INT,
    role VARCHAR(255),
    joined_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (startup_id) REFERENCES startups(id),
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Required Roles (Hiring)
CREATE TABLE IF NOT EXISTS startup_roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    startup_id INT,
    role_name VARCHAR(255),
    location_type ENUM('Remote', 'Hybrid', 'On-site') DEFAULT 'Remote',
    location_name VARCHAR(255),
    salary_range VARCHAR(100),
    is_hot BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (startup_id) REFERENCES startups(id)
);

-- Applications
CREATE TABLE IF NOT EXISTS applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    startup_id INT,
    startup_role_id INT,
    status ENUM('Under Review', 'Interviewing', 'Accepted', 'Closed') DEFAULT 'Under Review',
    applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (startup_id) REFERENCES startups(id),
    FOREIGN KEY (startup_role_id) REFERENCES startup_roles(id)
);

-- Notifications
CREATE TABLE IF NOT EXISTS notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    message TEXT,
    type ENUM('primary', 'tertiary', 'error') DEFAULT 'primary',
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Seed Initial Data
INSERT INTO users (name, email, password, role, location, bio, is_verified, skills) VALUES 
('Alex Rivers', 'alex@collaborator.com', 'password123', 'Developer', 'San Francisco, CA', 'Full-stack developer focused on building scalable design systems and high-performance applications.', TRUE, 'React, Tailwind, Node, TypeScript, PostgreSQL'),
('Marcus Chen', 'marcus@flowstate.com', 'password123', 'Founder', 'New York, NY', 'CTO and serial entrepreneur.', TRUE, 'Leadership, Strategy, Architecture'),
('Sarah Jenkins', 'sarah@omnisync.com', 'password123', 'Founder', 'Austin, TX', 'Passionate about smart matching.', TRUE, 'Recruiting, AI');

INSERT INTO startups (name, tagline, description, stage, location, type, hiring_progress, founder_id) VALUES
('NeuroStream AI', 'Next-gen Data Pipeline Infrastructure', 'NeuroStream is revolutionizing real-time data ingestion.', 'Series A', 'Remote', 'AI', 65, 2),
('EtherLink Labs', 'Building the next gen scaling solution', 'Focusing on L2 scalability.', 'Seed', 'Remote', 'Web3', 20, 1),
('VaultGuard AI', 'Automated penetration testing at scale', 'Cybersecurity for the AI era.', 'Series A', 'Hybrid', 'Security', 45, 3),
('Nebula AI', 'Automating infrastructure for SaaS', 'Infrastructure as code with AI.', 'Seed', 'Remote', 'Infrastructure', 10, 2),
('Flowstate', 'Collaborative whiteboarding for VR', 'Visualizing ideas in 3D.', 'Series A', 'Remote', 'AI', 80, 2);

INSERT INTO startup_roles (startup_id, role_name, location_type, location_name, salary_range, is_hot) VALUES
(1, 'Senior Backend Engineer', 'Remote', 'Global', '$160k - $220k', TRUE),
(1, 'Staff Product Designer', 'On-site', 'New York, NY', 'Equity + $140k', FALSE),
(3, 'Security Engineer', 'Hybrid', 'Austin, TX', '$150k - $200k', TRUE);

INSERT INTO applications (user_id, startup_id, startup_role_id, status) VALUES
(1, 4, 1, 'Under Review');

INSERT INTO notifications (user_id, message, type) VALUES
(1, 'New message from Alex Rivers regarding NeuroStream AI.', 'primary'),
(1, 'Your application to VaultGuard AI was viewed.', 'tertiary');

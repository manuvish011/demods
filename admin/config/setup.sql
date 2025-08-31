-- TechNest Solutions CMS Database Schema
CREATE DATABASE IF NOT EXISTS technest_cms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE technest_cms;

-- Admin users table
CREATE TABLE IF NOT EXISTS admins (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role ENUM('admin', 'editor') DEFAULT 'editor',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL
);

-- Website content table
CREATE TABLE IF NOT EXISTS site_content (
    id INT PRIMARY KEY AUTO_INCREMENT,
    section VARCHAR(50) NOT NULL,
    title VARCHAR(200),
    content TEXT,
    meta_data JSON,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    created_by INT,
    FOREIGN KEY (created_by) REFERENCES admins(id)
);

-- Services table
CREATE TABLE IF NOT EXISTS services (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(100) NOT NULL,
    description TEXT,
    icon VARCHAR(100),
    price DECIMAL(10,2),
    features JSON,
    is_active BOOLEAN DEFAULT TRUE,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Testimonials table
CREATE TABLE IF NOT EXISTS testimonials (
    id INT PRIMARY KEY AUTO_INCREMENT,
    client_name VARCHAR(100) NOT NULL,
    client_company VARCHAR(100),
    content TEXT NOT NULL,
    rating INT DEFAULT 5,
    image VARCHAR(255),
    is_active BOOLEAN DEFAULT TRUE,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Contact submissions table
CREATE TABLE IF NOT EXISTS contact_submissions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    subject VARCHAR(200),
    message TEXT NOT NULL,
    status ENUM('new', 'read', 'replied', 'archived') DEFAULT 'new',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert default admin user (password: admin123)
INSERT INTO admins (username, email, password, full_name, role) VALUES 
('admin', 'admin@technest.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin')
ON DUPLICATE KEY UPDATE username = username;

-- Insert sample services
INSERT INTO services (title, description, icon, price, features) VALUES 
('Website Development', 'Professional responsive websites built with modern technologies', 'fa-code', 15000.00, '["Responsive Design", "SEO Optimized", "Fast Loading", "Mobile Friendly"]'),
('Google Business Profile Setup', 'Complete setup and optimization of your Google Business Profile', 'fa-google', 5000.00, '["Profile Creation", "Verification", "Optimization", "Review Management"]'),
('Lifetime Hosting', 'Free lifetime hosting with essential maintenance and support', 'fa-server', 0.00, '["99.9% Uptime", "SSL Certificate", "Regular Backups", "24/7 Support"]')
ON DUPLICATE KEY UPDATE title = title;

-- Insert sample testimonials
INSERT INTO testimonials (client_name, client_company, content, rating) VALUES 
('Raj Patel', 'Patel Enterprises', 'TechNest Solutions transformed our online presence. Highly professional and reliable service!', 5),
('Priya Sharma', 'Sharma Consultancy', 'Excellent website development and the lifetime hosting is a great value. Recommended!', 5),
('Amit Kumar', 'Kumar Industries', 'Professional team that delivers quality work on time. Very satisfied with their services.', 5)
ON DUPLICATE KEY UPDATE client_name = client_name;

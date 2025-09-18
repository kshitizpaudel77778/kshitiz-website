-- database.sql
CREATE DATABASE IF NOT EXISTS kshitiz_portfolio CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE kshitiz_portfolio;

-- Users table for admin authentication
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') NOT NULL DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Portfolio items table
CREATE TABLE IF NOT EXISTS portfolio (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    image VARCHAR(255),
    technologies TEXT,
    project_url VARCHAR(255),
    github_url VARCHAR(255),
    category VARCHAR(100),
    status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Blog posts table
CREATE TABLE IF NOT EXISTS blog_posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    slug VARCHAR(200) NOT NULL UNIQUE,
    content TEXT NOT NULL,
    excerpt TEXT,
    featured_image VARCHAR(255),
    category VARCHAR(100),
    tags TEXT,
    status ENUM('published', 'draft') NOT NULL DEFAULT 'draft',
    views INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Downloads table
CREATE TABLE IF NOT EXISTS downloads (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    file_name VARCHAR(255) NOT NULL,
    file_path VARCHAR(255) NOT NULL,
    file_size BIGINT,
    file_type VARCHAR(50),
    category VARCHAR(100),
    download_count INT NOT NULL DEFAULT 0,
    status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Contact messages table
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(200),
    message TEXT NOT NULL,
    status ENUM('unread', 'read', 'replied') NOT NULL DEFAULT 'unread',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Site settings table
CREATE TABLE IF NOT EXISTS site_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert default admin user (password hashed with bcrypt)
INSERT INTO users (username, email, password, role) VALUES 
('admin', 'kshitiz.com.np@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Sample portfolio items
INSERT INTO portfolio (title, description, technologies, category) VALUES 
('E-commerce Website', 'Full-featured online store with payment integration', 'PHP, MySQL, JavaScript, Bootstrap', 'Web Development'),
('Mobile Task Manager', 'Android app for task management and productivity', 'Java, SQLite, Material Design', 'Mobile Development'),
('Business Analytics Dashboard', 'Data visualization dashboard for business insights', 'PHP, Chart.js, MySQL', 'Data Analytics');

-- Sample blog posts
INSERT INTO blog_posts (title, slug, content, excerpt, category, status) VALUES 
('Getting Started with PHP MVC', 'getting-started-php-mvc', 'Learn how to build scalable PHP applications using the MVC pattern...', 'A comprehensive guide to PHP MVC architecture', 'Web Development', 'published'),
('Modern JavaScript Best Practices', 'modern-javascript-best-practices', 'Explore the latest JavaScript features and best practices for 2024...', 'Essential JavaScript tips for modern development', 'JavaScript', 'published');

-- Sample downloads
INSERT INTO downloads (title, description, file_name, file_path, category) VALUES 
('PHP Starter Template', 'A clean PHP project template with MVC structure', 'php-starter.zip', '/uploads/downloads/php-starter.zip', 'Templates'),
('Mobile App Template', 'Android app template with modern UI components', 'android-template.apk', '/uploads/downloads/android-template.apk', 'Mobile Apps');

-- Site settings
INSERT INTO site_settings (setting_key, setting_value) VALUES 
('site_name', 'Kshitiz Paudel'),
('site_tagline', 'Turning ideas into clean code and smart solutions.'),
('facebook_url', 'https://facebook.com/kshitizpaudel'),
('youtube_url', 'https://youtube.com/@kshitizpaudel'),
('linkedin_url', 'https://linkedin.com/in/kshitizpaudel'),
('whatsapp_url', 'https://wa.me/9779876543210');

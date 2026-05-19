-- Create Database
CREATE DATABASE IF NOT EXISTS travel_india;
USE travel_india;

-- 1. Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    address TEXT DEFAULT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    profile_pic VARCHAR(255) DEFAULT 'default_user.png',
    reset_token VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Tours Table (Packages)
CREATE TABLE IF NOT EXISTS tours (
    id INT AUTO_INCREMENT PRIMARY KEY,
    location VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    duration VARCHAR(50) NOT NULL,
    image_url VARCHAR(255) NOT NULL,
    category VARCHAR(50) DEFAULT 'General',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Bookings Table (Tour History)
CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    tour_id INT NOT NULL,
    travel_date DATE NOT NULL,
    travelers INT NOT NULL DEFAULT 1,
    status ENUM('Upcoming', 'Completed', 'Cancelled') DEFAULT 'Upcoming',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (tour_id) REFERENCES tours(id) ON DELETE CASCADE
);

-- 4. Complaints/Issues Table
CREATE TABLE IF NOT EXISTS complaints (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    subject VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    status ENUM('Pending', 'In Progress', 'Resolved') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 5. CMS Pages Table
CREATE TABLE IF NOT EXISTS pages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    page_slug VARCHAR(50) UNIQUE NOT NULL,
    page_title VARCHAR(255) NOT NULL,
    content LONGTEXT NOT NULL
);

-- --------------------------------------------------------
-- SAMPLE DATA
-- --------------------------------------------------------

-- Insert Admin User (Password is 'Admin@123')
INSERT INTO users (full_name, email, password, role) 
VALUES ('System Admin', 'admin@travelindia.com', '$2y$10$DK.IW0hgePZQTBMkIFL54O2IkQlNWOJ9g2wJRJqfoujK7nf2Gq8se', 'admin');

-- Insert Sample Tours
INSERT INTO tours (location, description, price, duration, image_url) VALUES
('Goa', 'Enjoy the beautiful beaches and nightlife of Goa.', 15000, '3 Nights / 4 Days', 'goa.jpeg'),
('Kashmir', 'Experience the paradise on earth with snow-capped mountains.', 25000, '5 Nights / 6 Days', 'kashmir.jpeg'),
('Jaipur', 'Explore the rich heritage and culture of the Pink City.', 12000, '2 Nights / 3 Days', 'jaipur.jpeg');

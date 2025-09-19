-- Pet Adoption Care Guide Database Schema

-- Create database
CREATE DATABASE IF NOT EXISTS pet_adoption_db;
USE pet_adoption_db;

-- Users table (for all user types)
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    user_type ENUM('admin', 'shelter', 'adopter') NOT NULL,
    status ENUM('active', 'inactive', 'pending') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Shelters table (additional info for shelter users)
CREATE TABLE shelters (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    shelter_name VARCHAR(100) NOT NULL,
    license_number VARCHAR(50),
    capacity INT DEFAULT 50,
    website VARCHAR(100),
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Pets table
CREATE TABLE pets (
    id INT PRIMARY KEY AUTO_INCREMENT,
    shelter_id INT NOT NULL,
    name VARCHAR(50) NOT NULL,
    species ENUM('dog', 'cat', 'bird', 'rabbit', 'other') NOT NULL,
    breed VARCHAR(50),
    age INT NOT NULL,
    gender ENUM('male', 'female') NOT NULL,
    size ENUM('small', 'medium', 'large') NOT NULL,
    color VARCHAR(30),
    description TEXT,
    medical_history TEXT,
    special_needs TEXT,
    adoption_fee DECIMAL(10,2) DEFAULT 0.00,
    status ENUM('available', 'adopted', 'pending', 'medical_hold') DEFAULT 'available',
    photo VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (shelter_id) REFERENCES shelters(id) ON DELETE CASCADE
);

-- Vaccinations table
CREATE TABLE vaccinations (
    id INT PRIMARY KEY AUTO_INCREMENT,
    pet_id INT NOT NULL,
    vaccine_name VARCHAR(100) NOT NULL,
    vaccination_date DATE NOT NULL,
    next_due_date DATE,
    veterinarian VARCHAR(100),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (pet_id) REFERENCES pets(id) ON DELETE CASCADE
);

-- Adoption applications table
CREATE TABLE adoptions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    pet_id INT NOT NULL,
    adopter_id INT NOT NULL,
    application_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('pending', 'approved', 'rejected', 'completed') DEFAULT 'pending',
    experience_level ENUM('beginner', 'intermediate', 'experienced') NOT NULL,
    housing_type ENUM('apartment', 'house', 'farm') NOT NULL,
    has_yard BOOLEAN DEFAULT FALSE,
    other_pets TEXT,
    reason_for_adoption TEXT,
    references TEXT,
    admin_notes TEXT,
    approved_by INT,
    approved_date TIMESTAMP NULL,
    FOREIGN KEY (pet_id) REFERENCES pets(id) ON DELETE CASCADE,
    FOREIGN KEY (adopter_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (approved_by) REFERENCES users(id) ON DELETE SET NULL
);

-- Care guides table
CREATE TABLE care_guides (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(100) NOT NULL,
    species ENUM('dog', 'cat', 'bird', 'rabbit', 'general') NOT NULL,
    content TEXT NOT NULL,
    author_id INT NOT NULL,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Contact messages table
CREATE TABLE contact_messages (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    status ENUM('unread', 'read', 'replied') DEFAULT 'unread',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default admin user
INSERT INTO users (username, email, password, first_name, last_name, user_type) 
VALUES ('admin', 'admin@petadoption.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System', 'Administrator', 'admin');

-- Insert sample shelter
INSERT INTO users (username, email, password, first_name, last_name, phone, user_type) 
VALUES ('happypaws', 'shelter@happypaws.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Happy', 'Paws Shelter', '555-0123', 'shelter');

INSERT INTO shelters (user_id, shelter_name, license_number, capacity, description) 
VALUES (2, 'Happy Paws Animal Shelter', 'LIC-2024-001', 100, 'A loving shelter dedicated to finding homes for abandoned pets.');

-- Insert sample adopter
INSERT INTO users (username, email, password, first_name, last_name, phone, user_type) 
VALUES ('john_doe', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'John', 'Doe', '555-0456', 'adopter');

-- Insert sample care guides
INSERT INTO care_guides (title, species, content, author_id) VALUES
('Dog Care Basics', 'dog', 'Essential tips for taking care of your new dog: feeding, exercise, training, and health care.', 1),
('Cat Care Guide', 'cat', 'Everything you need to know about caring for cats: nutrition, grooming, and creating a safe environment.', 1),
('General Pet Safety', 'general', 'Important safety considerations for all pet owners to ensure a safe and happy home.', 1);
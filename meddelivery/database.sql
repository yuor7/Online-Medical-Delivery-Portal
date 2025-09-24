-- Create the database
CREATE DATABASE IF NOT EXISTS meddelivery;
USE meddelivery;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Medicines table
CREATE TABLE IF NOT EXISTS medicines (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    stock_quantity INT NOT NULL DEFAULT 0,
    image_url VARCHAR(255),
    category VARCHAR(50),
    requires_prescription BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Cart table
CREATE TABLE IF NOT EXISTS cart (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    medicine_id INT,
    quantity INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (medicine_id) REFERENCES medicines(id)
);

-- Prescriptions table
CREATE TABLE IF NOT EXISTS prescriptions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    prescription_image VARCHAR(255) NOT NULL,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Insert sample medicines with image paths
INSERT INTO medicines (name, description, price, stock_quantity, category, requires_prescription, image_url) VALUES
('Paracetamol', 'Pain relief and fever reducer', 5.99, 100, 'Pain Relief', FALSE, 'paracetamol.jpg'),
('Amoxicillin', 'Antibiotic for bacterial infections', 12.99, 50, 'Antibiotics', TRUE, 'amoxicillin.jpg'),
('Metformin', 'Diabetes medication', 15.99, 75, 'Diabetes Care', TRUE, 'metformin.jpg'),
('Vitamin C', 'Immune system support', 8.99, 200, 'Vitamins', FALSE, 'vitamin-c.jpg'),
('Aspirin', 'Pain relief and blood thinner', 6.99, 150, 'Pain Relief', FALSE, 'aspirin.jpg'),
('First Aid Kit', 'Basic medical supplies', 25.99, 30, 'First Aid', FALSE, 'first-aid-kit.jpg'); 
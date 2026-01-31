-- Vehicle Rental Management System Database

-- Users Table (for login/signup)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Vehicles Table
CREATE TABLE vehicles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    type VARCHAR(50) NOT NULL,
    brand VARCHAR(50) NOT NULL,
    rent_price DECIMAL(10,2) NOT NULL,
    available TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Bookings Table
CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    vehicle_id INT NOT NULL,
    user_id INT NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vehicle_id) REFERENCES vehicles(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Insert Admin User (password: admin123)
INSERT INTO users (name, email, password, role) VALUES 
('Admin', 'admin@admin.com', 'admin123', 'admin');

-- Insert Sample Vehicles (prices in Nepali Rupees)
INSERT INTO vehicles (name, type, brand, rent_price, available) VALUES
('Honda City', 'Car', 'Honda', 5000.00, 1),
('Toyota RAV4', 'SUV', 'Toyota', 8500.00, 1),
('Yamaha MT-15', 'Bike', 'Yamaha', 2500.00, 1),
('Honda Activa', 'Scooter', 'Honda', 1500.00, 1),
('Ford Transit', 'Van', 'Ford', 12000.00, 1),
('BMW 320i', 'Car', 'BMW', 9500.00, 1);

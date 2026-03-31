CREATE DATABASE IF NOT EXISTS tourist_nagcarlan;
USE tourist_nagcarlan;

CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE tourist_spots (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    category_id INT,
    description TEXT,
    address TEXT,
    contact_number VARCHAR(50),
    opening_time TIME,
    closing_time TIME,
    entrance_fee DECIMAL(10,2) DEFAULT 0.00,
    image VARCHAR(255),
    status ENUM('Active', 'Inactive') DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

CREATE TABLE spot_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    spot_id INT,
    image_path VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (spot_id) REFERENCES tourist_spots(id) ON DELETE CASCADE
);

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    spot_id INT,
    user_id INT NULL,
    guest_name VARCHAR(100) NULL,
    guest_email_or_contact VARCHAR(100) NULL,
    review_text TEXT,
    rating INT CHECK (rating >= 1 AND rating <= 5),
    status ENUM('Pending', 'Approved', 'Hidden') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (spot_id) REFERENCES tourist_spots(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE favorites (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    spot_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (spot_id) REFERENCES tourist_spots(id) ON DELETE CASCADE
);

-- Insert Default Admin (Password is 'admin123')
INSERT INTO admins (username, password) VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Insert Sample Categories
INSERT INTO categories (name) VALUES 
('Natural Attractions'),
('Historical Landmarks'),
('Eco-Tourism Sites'),
('Resorts / Springs'),
('Religious Sites');

-- Insert Sample Tourist Spots
INSERT INTO tourist_spots (name, category_id, description, address, contact_number, opening_time, closing_time, entrance_fee, image, status) VALUES 
('Underground Cemetery', 2, 'The Nagcarlan Underground Cemetery is a national historical landmark and museum in Barangay Bambang, Nagcarlan, Laguna.', 'Bambang, Nagcarlan, Laguna', '09123456789', '08:00:00', '16:00:00', 0.00, 'underground_cemetery.jpg', 'Active'),
('Bunga Falls', 1, 'Bunga Falls is a twin falls located in Barangay Bunga, Nagcarlan, Laguna. It is a popular destination for locals and tourists.', 'Bunga, Nagcarlan, Laguna', '09987654321', '07:00:00', '17:00:00', 10.00, 'bunga_falls.jpg', 'Active'),
('San Bartolome Apostol Parish Church', 5, 'A historic Catholic church in Nagcarlan, featuring a tiered wall of bricks and stone.', 'Poblacion, Nagcarlan, Laguna', '0491234567', '06:00:00', '18:00:00', 0.00, 'san_bartolome.jpg', 'Active');

-- Insert Sample Reviews
INSERT INTO reviews (spot_id, user_id, guest_name, review_text, rating, status) VALUES 
(1, NULL, 'Juan Dela Cruz', 'Very historical and peaceful place.', 5, 'Approved'),
(2, NULL, 'Maria Clara', 'Cold water and refreshing! Must visit.', 4, 'Approved');

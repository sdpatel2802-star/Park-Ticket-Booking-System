-- Create Database
CREATE DATABASE IF NOT EXISTS park_ticket_system;
USE park_ticket_system;

-- Drop old duplicate employees table if exists
DROP TABLE IF EXISTS employees;

-- Drop the group_members table first
DROP TABLE IF EXISTS group_members;

-- Create Tickets Table with is_group column from the start
CREATE TABLE IF NOT EXISTS tickets ( 
    id INT AUTO_INCREMENT PRIMARY KEY, 
    name VARCHAR(100) NOT NULL, 
    phone VARCHAR(15) NOT NULL, 
    adult INT NOT NULL DEFAULT 0, 
    child INT NOT NULL DEFAULT 0, 
    senior INT NOT NULL DEFAULT 0,
    visit_date DATE NOT NULL, 
    purchase_date DATETIME DEFAULT CURRENT_TIMESTAMP, 
    cancel_date DATETIME NULL DEFAULT NULL, 
    total_price DECIMAL(10,2) NOT NULL DEFAULT 0,
    discount_percentage DECIMAL(5,2) DEFAULT 0.00,
    discounted_price DECIMAL(10,2) NOT NULL DEFAULT 0,
    payment_status ENUM('Approved', 'Pending', 'Fail', 'Refunded') NOT NULL DEFAULT 'Pending', 
    status ENUM('Active', 'Cancelled') DEFAULT 'Active',
    is_group ENUM('yes', 'no') DEFAULT 'no'
); 

-- Create Ticket Prices Table with discount functionality
CREATE TABLE IF NOT EXISTS ticket_prices (
    id INT AUTO_INCREMENT PRIMARY KEY,
    adult_price DECIMAL(10,2) NOT NULL,
    child_price DECIMAL(10,2) NOT NULL,
    senior_price DECIMAL(10,2) NOT NULL,
    group_price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    group_discount_5 DECIMAL(5,2) DEFAULT 10.00,
    group_discount_10 DECIMAL(5,2) DEFAULT 15.00,
    group_discount_15 DECIMAL(5,2) DEFAULT 20.00,
    group_discount_20 DECIMAL(5,2) DEFAULT 25.00,
    monday_discount DECIMAL(5,2) DEFAULT 0,
    tuesday_discount DECIMAL(5,2) DEFAULT 0,
    wednesday_discount DECIMAL(5,2) DEFAULT 0,
    thursday_discount DECIMAL(5,2) DEFAULT 0,
    friday_discount DECIMAL(5,2) DEFAULT 0,
    saturday_discount DECIMAL(5,2) DEFAULT 0,
    sunday_discount DECIMAL(5,2) DEFAULT 0,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Now we can do the insert with group_price included
INSERT INTO ticket_prices (
    id, 
    adult_price, 
    child_price, 
    senior_price, 
    group_price,
    group_discount_5,
    group_discount_10,
    group_discount_15,
    group_discount_20,
    monday_discount,
    tuesday_discount,
    wednesday_discount,
    thursday_discount,
    friday_discount,
    saturday_discount,
    sunday_discount
) VALUES (
    1, 
    200.00, 
    100.00, 
    150.00, 
    380.00,
    10.00,
    15.00,
    20.00,
    25.00,
    0.00,
    30.00,
    0.00,
    0.00,
    0.00,
    0.00,
    0.00
) ON DUPLICATE KEY UPDATE 
    adult_price = VALUES(adult_price),
    child_price = VALUES(child_price),
    senior_price = VALUES(senior_price),
    group_price = VALUES(group_price),
    group_discount_5 = VALUES(group_discount_5),
    group_discount_10 = VALUES(group_discount_10),
    group_discount_15 = VALUES(group_discount_15),
    group_discount_20 = VALUES(group_discount_20),
    monday_discount = VALUES(monday_discount),
    tuesday_discount = VALUES(tuesday_discount),
    wednesday_discount = VALUES(wednesday_discount),
    thursday_discount = VALUES(thursday_discount),
    friday_discount = VALUES(friday_discount),
    saturday_discount = VALUES(saturday_discount),
    sunday_discount = VALUES(sunday_discount);

-- The tickets table creation and data remain unchanged
-- Remove duplicate tickets table creation and use ALTER TABLE only for new columns if needed
-- Remove this duplicate section:
-- CREATE TABLE IF NOT EXISTS tickets (...)

-- Remove duplicate ALTER TABLE statement since columns are already defined in the main CREATE TABLE
-- Remove this section:
-- ALTER TABLE tickets 
-- ADD COLUMN IF NOT EXISTS cancel_date DATETIME NULL,
-- ADD COLUMN IF NOT EXISTS purchase_date DATETIME DEFAULT CURRENT_TIMESTAMP,
-- ADD COLUMN IF NOT EXISTS total_price DECIMAL(10,2);

INSERT INTO tickets (id, name, phone, adult, child, senior, visit_date, purchase_date, cancel_date, total_price, discount_percentage, discounted_price, payment_status, status, is_group) VALUES
(1, 'ABC', '6358471290', 2, 2, 2, '2025-04-10', '2025-04-09 15:52:01', NULL, 2520.00, 0.00, 0.00, 'Pending', 'Active', 'no'),
(2, 'DEF', '6358471291', 3, 3, 3, '2025-04-11', '2025-04-09 15:53:07', NULL, 1350.00, 0.00, 0.00, 'Pending', 'Active', 'no'),
(3, 'GHI', '6358471292', 4, 4, 4, '2025-04-12', '2025-04-09 15:53:43', NULL, 1800.00, 0.00, 0.00, 'Pending', 'Active', 'no'),
(4, 'JKL', '6358471293', 5, 5, 5, '2025-04-13', '2025-04-09 15:57:15', NULL, 2250.00, 0.00, 0.00, 'Pending', 'Active', 'no'),
(5, 'MNO', '6358471294', 6, 6, 6, '2025-04-14', '2025-04-09 15:57:46', NULL, 2700.00, 0.00, 0.00, 'Pending', 'Active', 'no'),
(6, 'PQR', '6358471295', 7, 7, 7, '2025-04-15', '2025-04-09 15:58:38', NULL, 3150.00, 0.00, 0.00, 'Pending', 'Active', 'no'),
(7, 'STU', '6358471296', 8, 8, 8, '2025-04-16', '2025-04-09 16:00:01', NULL, 3600.00, 0.00, 0.00, 'Pending', 'Active', 'no'),
(8, 'VWX', '6358471297', 9, 9, 9, '2025-04-17', '2025-04-09 16:02:12', NULL, 4050.00, 0.00, 0.00, 'Pending', 'Cancelled', 'no'),
(9, 'YZ', '6358471298', 10, 10, 10, '2025-04-18', '2025-04-09 16:03:09', NULL, 4500.00, 0.00, 0.00, 'Pending', 'Active', 'no'),
(10, 'ABCD', '8974586815', 2, 2, 2, '0000-00-00', '2025-04-26 00:00:00', NULL, 900.00, 0.00, 0.00, 'Pending', 'Cancelled', 'no'),
(11, 'ABCDE', '8974586816', 3, 3, 3, '0000-00-00', '2025-04-26 00:00:00', NULL, 1350.00, 0.00, 0.00, 'Pending', 'Cancelled', 'no'),
(12, 'XYZ', '8974586820', 4, 3, 2, '0000-00-00', '2025-04-26 00:00:00', NULL, 1260.00, 0.00, 0.00, 'Pending', 'Active', 'yes'),
(13, 'PQR', '8974586819', 5, 6, 4, '0000-00-00', '2025-04-26 00:00:00', NULL, 1760.00, 0.00, 0.00, 'Pending', 'Active', 'yes'),
(14, 'STU', '8974586822', 8, 4, 3, '0000-00-00', '2025-04-26 00:00:00', NULL, 1960.00, 0.00, 0.00, 'Pending', 'Active', 'yes'),
(15, 'JSD', '8974586865', 9, 9, 9, '0000-00-00', '2025-04-26 00:00:00', NULL, 3037.50, 0.00, 0.00, 'Pending', 'Active', 'yes'),
(16, 'ABC', '8974586878', 5, 2, 3, '0000-00-00', '2025-04-26 00:00:00', NULL, 1402.50, 0.00, 0.00, 'Pending', 'Active', 'yes'),
(17, 'sadgfdgfd', '8974586878', 71, 51, 56, '0000-00-00', '2025-04-26 00:00:00', NULL, 20775.00, 0.00, 0.00, 'Pending', 'Cancelled', 'yes'),
(18, 'asfsdtgd', '8974586889', 21, 2, 3, '0000-00-00', '2025-04-26 00:00:00', NULL, 3637.50, 0.00, 0.00, 'Pending', 'Cancelled', 'yes'),
(19, 'zsfdgdf', '8849512760', 6, 6, 6, '0000-00-00', '2025-04-26 00:00:00', NULL, 2160.00, 0.00, 0.00, 'Pending', 'Cancelled', 'yes'),
(20, 'safdfs', '8745315368', 8, 8, 8, '0000-00-00', '2025-04-26 00:00:00', NULL, 2520.00, 0.00, 0.00, 'Pending', 'Cancelled', 'no');

CREATE TABLE IF NOT EXISTS ticket_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ticket_id INT NOT NULL,
    action VARCHAR(50) NOT NULL,
    performed_by VARCHAR(100) NOT NULL,
    action_date DATETIME NOT NULL,
    FOREIGN KEY (ticket_id) REFERENCES tickets(id)
);

-- Create Admin Table
CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    profile_image VARCHAR(255) DEFAULT 'uploads/default_profile.png'
);

-- Insert Default Admin Account
INSERT INTO admin (username, email, password, profile_image) 
VALUES ('admin', 'admin@gmail.com', '$2y$10$9S7UzqK4lH4y9RH7Qcby2.MpkBchbCmv2z2k8Y2VfyuDb659ZxTCa', 'uploads/1743346861_2.jpg')
ON DUPLICATE KEY UPDATE 
    email = VALUES(email),
    password = VALUES(password),
    profile_image = VALUES(profile_image);

-- Create Employee Table
CREATE TABLE IF NOT EXISTS employee (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    profile_image VARCHAR(255) NOT NULL DEFAULT 'uploads/default_profile.png',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert Default Employee Accounts
INSERT INTO employee (id, username, email, password, profile_image, created_at) VALUES
(1, 'AB', 'ab@gmail.com', '$2y$10$T2vYoaNm48uiYxVi54Xlx.UrWdJ3gZRwsHBiMbE8dnDdtQbwBO6my', 'uploads/1744248686_1.png', '2025-04-10 01:31:26'),
(2, 'CD', 'cd@gmail.com', '$2y$10$LVY5yW4YyrdXtoIOZb1/zeUXBNzEy4HAl/Vmqp34wq4Afz2jgSmCu', 'uploads/1744248739_2.jpg', '2025-04-10 01:32:19'),
(3, 'EF', 'ef@gmail.com', '$2y$10$98uTKI5gX8gUPTNQlT0Mtu2HwMixQxT1r5W9SzMve5UESZHX9gVZq', 'uploads/1744248778_3.png', '2025-04-10 01:32:58'),
(4, 'GH', 'gh@gmail.com', '$2y$10$oJWsD1xSgeS6rubwL/sDg.EaQGOgVxsz7kuYy2gLFG8kpIpps0vne', 'uploads/1744248820_1.png', '2025-04-10 01:33:41'),
(5, 'IJ', 'ij@gmail.com', '$2y$10$Wr62oPi.8oYc8.AT0kCoge3BVmv2ogfrTaRpFvAa5kdQukd0XIqqq', 'uploads/1744248866_2.jpg', '2025-04-10 01:34:26')
ON DUPLICATE KEY UPDATE 
    email = VALUES(email),
    password = VALUES(password),
    profile_image = VALUES(profile_image);

-- Create Reviews Table
CREATE TABLE IF NOT EXISTS reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    rating INT CHECK (rating BETWEEN 1 AND 5),
    comment TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO reviews (id, name, email, rating, comment, created_at) VALUES
(1, 'ABC', 'abc@gmail.com', 5, 'Perfect for weekend picnics! Clean, green, and super peaceful.', '2025-04-09 16:26:23'),
(2, 'DEF', 'def@gmail.com', 5, 'The flower beds are stunning. Ideal for a relaxing walk or photo shoot!', '2025-04-09 16:26:59'),
(3, 'GHI', 'ghi@gmail.com', 5, 'Lots of shade and benches. Great for reading or just chilling.', '2025-04-09 16:27:20'),
(4, 'JKL', 'jkl@gmail.com', 4, 'Love the walking trail along the river—calming and scenic.', '2025-04-09 16:27:49'),
(5, 'MNO', 'mno@gmail.com', 4, 'Awesome play area for kids and plenty of space for family gatherings.', '2025-04-09 16:28:36'),
(6, 'PQR', 'pqr@gmail.com', 4, 'The lake view is beautiful! Bring snacks and enjoy the breeze.', '2025-04-09 16:28:59'),
(7, 'STU', 'stu@gmail.com', 3, 'Hidden gem in the city. Quiet, clean, and full of birdsong.', '2025-04-09 16:29:34'),
(8, 'VWX', 'vwx@gmail.com', 3, 'Best place to catch the sunset. Bring a camera!', '2025-04-09 16:30:07'),
(9, 'YZ', 'yz@gmail.com', 3, 'The pond is so pretty, and the ducks are fun to watch.', '2025-04-09 16:30:29');

-- Create Suggestions Table
CREATE TABLE IF NOT EXISTS suggestions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('Pending', 'Public') DEFAULT 'Pending'
);
INSERT INTO `suggestions` (`id`, `name`, `email`, `message`, `created_at`, `status`) VALUES
(1, 'ABC', 'abc@gmail.com', 'Add More Seating Areas', '2025-04-10 08:20:34', 'Pending'),
(2, 'DEF', 'def@gmail.com', 'Create a Children’s Play Zone', '2025-04-10 08:20:48', 'Pending'),
(3, 'GHI', 'ghi@gmail.com', 'Add Walking/Jogging Track', '2025-04-10 08:21:34', 'Pending'),
(4, 'JKL', 'jkl@gmail.com', 'Add Drinking Water Area', '2025-04-10 08:22:04', 'Pending'),
(5, 'MNO', 'mno@gmail.com', 'Set Up Fitness Equipment', '2025-04-10 08:22:47', 'Pending');


-- Create Complaints Table
CREATE TABLE IF NOT EXISTS complaints (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    complaint TEXT NOT NULL,
    photo VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
INSERT INTO `complaints` (`id`, `name`, `email`, `complaint`, `photo`, `created_at`) VALUES
(1, 'ABC', 'abc@gmail.com', 'The swing is broken in the kids&#039; area. It’s dangerous for children.', 'uploads/complaint_67f77e0ab98971.22355741.jpg', '2025-04-10 08:15:06'),
(2, 'DEF', 'def@gmail.com', 'There’s too much trash near the picnic tables.', 'uploads/complaint_67f77e29661e06.78844406.jpg', '2025-04-10 08:15:37'),
(3, 'GHI', 'ghi@gmail.com', 'Water fountain is not working.', 'uploads/complaint_67f77e4d160b10.32559063.jpg', '2025-04-10 08:16:13'),
(4, 'JKL', 'jkl@gmail.com', 'Broken bench near jogging track.', 'uploads/complaint_67f77e65191016.57217565.jpg', '2025-04-10 08:16:37'),
(5, 'MNO', 'mno@gmail.com', 'No water available in the washroom taps.', 'uploads/complaint_67f77e8d005e95.28901502.jpg', '2025-04-10 08:17:17');


-- Create Transactions Table
CREATE TABLE IF NOT EXISTS transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ticket_id INT,
    email VARCHAR(100) NOT NULL,
    payment_method VARCHAR(50) NOT NULL,
    details TEXT,
    amount DECIMAL(10,2) NOT NULL,
    status ENUM('Pending', 'Success', 'Failed') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ticket_id) REFERENCES tickets(id) ON DELETE SET NULL
);

-- Remove these duplicate/conflicting statements:
-- DROP TABLE IF EXISTS group_members;
-- ALTER TABLE tickets 
-- DROP COLUMN `group`,
-- ADD COLUMN is_group ENUM('yes', 'no') DEFAULT 'no';

-- Keep only one version of the ticket_prices modifications:
ALTER TABLE ticket_prices
ADD COLUMN IF NOT EXISTS group_discount DECIMAL(5,2) DEFAULT 15.00,
ADD COLUMN IF NOT EXISTS group_member_price DECIMAL(10,2) DEFAULT NULL,
ADD COLUMN IF NOT EXISTS group_adult_price DECIMAL(10,2) AFTER senior_price,
ADD COLUMN IF NOT EXISTS group_child_price DECIMAL(10,2) AFTER group_adult_price,
ADD COLUMN IF NOT EXISTS group_senior_price DECIMAL(10,2) AFTER group_child_price;

ALTER TABLE tickets ADD ticket_type VARCHAR(50) AFTER name;

-- Create Gallery Images Table
CREATE TABLE IF NOT EXISTS gallery_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    image_path VARCHAR(255) NOT NULL,
    caption VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert Initial Gallery Images
INSERT INTO gallery_images (image_path, caption) VALUES
('assets/image/P.jpeg', 'Water Park Area'),
('assets/image/P1.jpeg', 'Adventure Zone'),
('assets/image/P6.jpeg', 'Kids Play Area'),
('assets/image/P3.jpeg', 'Garden View')
ON DUPLICATE KEY UPDATE 
    image_path = VALUES(image_path),
    caption = VALUES(caption);

-- Create website_settings table
CREATE TABLE IF NOT EXISTS website_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    site_name VARCHAR(255) NOT NULL DEFAULT 'Evergreen Park',
    site_logo VARCHAR(255) DEFAULT 'assets/image/EP.jpeg',
    about_us_title VARCHAR(255) DEFAULT 'About Evergreen Park',
    about_us_content TEXT DEFAULT 'Evergreen Park is a beautiful and serene park offering a perfect escape from the city. Enjoy lush greenery, exciting rides, and family-friendly attractions.',
    contact_email VARCHAR(255) DEFAULT 'jsdusertest18@gmail.com',
    contact_phone VARCHAR(20) DEFAULT '+91 9874563214',
    facebook_link VARCHAR(255) DEFAULT 'https://facebook.com',
    twitter_link VARCHAR(255) DEFAULT 'https://twitter.com',
    instagram_link VARCHAR(255) DEFAULT 'https://instagram.com',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert initial website settings if not exists
INSERT INTO website_settings (id, site_name, site_logo, about_us_title, about_us_content, contact_email, contact_phone, facebook_link, twitter_link, instagram_link) VALUES
(1, 'Evergreen Park', 'assets/image/EP.jpeg', 'About Evergreen Park', 'Evergreen Park is a beautiful and serene park offering a perfect escape from the city. Enjoy lush greenery, exciting rides, and family-friendly attractions.', 'jsdusertest18@gmail.com', '+91 9874563214', 'https://facebook.com', 'https://twitter.com', 'https://instagram.com')
ON DUPLICATE KEY UPDATE
    site_name = VALUES(site_name),
    site_logo = VALUES(site_logo),
    about_us_title = VALUES(about_us_title),
    about_us_content = VALUES(about_us_content),
    contact_email = VALUES(contact_email),
    contact_phone = VALUES(contact_phone),
    facebook_link = VALUES(facebook_link),
    twitter_link = VALUES(twitter_link),
    instagram_link = VALUES(instagram_link);


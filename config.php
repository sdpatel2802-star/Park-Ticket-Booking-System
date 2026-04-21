<?php
// config.php - Central Database and Settings Configuration

// Database Connection
$host = "localhost";
$username = "root";
$password = "";
$database = "park_ticket_system";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Ensure website_settings table exists
$conn->query("CREATE TABLE IF NOT EXISTS website_settings (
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
)");

// Fetch website settings
$settings_query = "SELECT * FROM website_settings WHERE id = 1";
$settings_result = $conn->query($settings_query);
$settings = $settings_result->fetch_assoc();

// Set default values if settings are not found in DB
if (!$settings) {
    $settings = [
        'site_name' => 'Evergreen Park',
        'site_logo' => 'assets/image/EP.jpeg',
        'about_us_title' => 'About Evergreen Park',
        'about_us_content' => 'Evergreen Park is a beautiful and serene park offering a perfect escape from the city. Enjoy lush greenery, exciting rides, and family-friendly attractions.',
        'contact_email' => 'jsdusertest18@gmail.com',
        'contact_phone' => '+91 9874563214',
        'facebook_link' => 'https://facebook.com',
        'twitter_link' => 'https://twitter.com',
        'instagram_link' => 'https://instagram.com'
    ];
}

// Global variable for logo path with correct relative prefix
// This helps if the file is in a subdirectory like /admin or /employee
function getLogoPath($settings, $level = 0) {
    $prefix = str_repeat("../", $level);
    return $prefix . $settings['site_logo'];
}

?>
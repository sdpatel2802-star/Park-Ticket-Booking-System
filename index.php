<?php
require_once 'config.php';

// Get current day of week (0 = Sunday, 1 = Monday, etc.)
$current_day = date('w');

// Map day number to column name
$discount_columns = [
    0 => 'sunday_discount',
    1 => 'monday_discount',
    2 => 'tuesday_discount',
    3 => 'wednesday_discount',
    4 => 'thursday_discount',
    5 => 'friday_discount',
    6 => 'saturday_discount'
];

// Get today's discount column
$today_discount_column = $discount_columns[$current_day];

// Fetch current ticket prices and today's discount
$price_query = "SELECT adult_price, child_price, senior_price, 
                $today_discount_column AS current_discount,
                group_discount_5, group_discount_10, 
                group_discount_15, group_discount_20,
                group_price
                FROM ticket_prices 
                ORDER BY id DESC LIMIT 1";
$price_result = $conn->query($price_query);
$prices = $price_result->fetch_assoc();

// Ensure gallery_images table exists
$conn->query("CREATE TABLE IF NOT EXISTS gallery_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    image_path VARCHAR(255) NOT NULL,
    caption VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// Fetch gallery images
$gallery_query = "SELECT * FROM gallery_images ORDER BY created_at DESC";
$gallery_result = $conn->query($gallery_query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- Add Favicon -->
    <link rel="icon" type="image/png" href="<?php echo htmlspecialchars($settings['site_logo']); ?>">
    <link rel="stylesheet" href="assets/css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($settings['site_name']); ?></title>
    <style>
        :root {
            --primary-color: #1b4332;    /* Deeper forest green */
            --secondary-color: #2d6a4f;   /* Medium forest green */
            --accent-color: #74c69d;      /* Light sage green */
            --text-light: #ffffff;
            --background: #f8f9fa;        /* Light background */
            --card-bg: rgba(255, 255, 255, 0.95);
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            font-family: 'Poppins', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--background);
            line-height: 1.6;
            overflow-x: hidden; /* Prevent horizontal scroll on body */
        }

        header {
            background: linear-gradient(135deg, var(--primary-color), #2b5876);
            color: var(--text-light);
            padding: 3rem 0;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg width="20" height="20" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M0 0h20v20H0z" fill="none"/><path d="M10 0l10 10-10 10L0 10z" fill="rgba(255,255,255,0.05)"/></svg>');
            opacity: 0.3;
        }

        h1 {
            margin: 0;
            font-size: 3.5rem;
            margin-bottom: 1.5rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
            font-weight: 700;
            letter-spacing: 1px;
        }

        nav {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 1rem;
            border-radius: 15px;
            margin: 0 auto;
            max-width: 90%;
            display: flex;
            justify-content: flex-start; /* Ensure left-side content is reachable when scrolling */
            align-items: center;
            flex-wrap: nowrap;
            gap: 0.5rem;
            width: 100%;
            overflow-x: auto;
            -ms-overflow-style: auto;
        }

        /* Center navigation items when not overflowing */
        @media (min-width: 992px) {
            nav {
                justify-content: center;
            }
        }

        /* Removed nav::-webkit-scrollbar display: none */
        nav::-webkit-scrollbar {
            height: 6px;
        }

        nav::-webkit-scrollbar-thumb {
            background: var(--accent-color);
            border-radius: 10px;
        }

        nav a {
            color: var(--text-light);
            text-decoration: none;
            padding: 0.8rem 1.5rem;
            border-radius: 25px;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            font-weight: 500;
            letter-spacing: 0.5px;
            white-space: nowrap;
            font-size: 0.95rem;
        }

        nav a:hover {
            background: var(--secondary-color);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 110, 64, 0.3);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .content {
            max-width: 1200px;
            margin: 3rem auto;
            padding: 3rem;
            background: linear-gradient(135deg, var(--primary-color), #2b5876);
            border-radius: 30px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .content h2 {
            color: var(--text-light);
            font-size: 2.5rem;
            margin-bottom: 2rem;
            position: relative;
            padding-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
        }

        .content h2::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: var(--accent-color);
            border-radius: 2px;
        }

        .content p {
            margin: 1.5rem 0;
            font-size: 1.1rem;
            color: var(--text-light);
        }

        .content a {
            color: var(--accent-color);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            padding: 0.5rem 1rem;
            border-radius: 6px;
        }

        .content a:hover {
            background: var(--accent-color);
            color: var(--text-light);
        }

        footer {
            background: var(--primary-color);
            color: var(--text-light);
            padding: 4rem 2rem;
            text-align: center;
        }

        footer p {
            margin: 1.5rem 0;
            font-size: 1.1rem;
        }

        footer a {
            color: var(--accent-color);
            text-decoration: none;
            transition: all 0.3s ease;
            padding: 0.4rem 1rem;
            border-radius: 6px;
        }

        footer a:hover {
            color: var(--text-light);
            background: rgba(255, 255, 255, 0.1);
        }

        .map-container {
            margin: 3rem auto;
            max-width: 1000px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .map-container iframe {
            width: 100%;
            height: 450px;
            border: none;
        }

        .park-gallery {
            margin: 4rem auto;
            padding: 2rem;
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 2.5rem;
            max-width: 1200px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        }

        .gallery-item {
            position: relative;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
            transition: all 0.4s ease;
            height: 260px;
            background: var(--background);
        }

        .gallery-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(to bottom, transparent 50%, rgba(0, 0, 0, 0.7));
            z-index: 1;
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .gallery-item:hover::before {
            opacity: 1;
        }

        .gallery-item:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
        }

        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }

        .gallery-item:hover img {
            transform: scale(1.1);
        }

        .gallery-caption {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 2rem;
            color: var(--text-light);
            z-index: 2;
            transform: translateY(100%);
            transition: transform 0.4s ease;
            text-align: center;
            font-size: 1.2rem;
            font-weight: 600;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
            background: linear-gradient(to top, rgba(0, 0, 0, 0.8), transparent);
        }

        .gallery-item:hover .gallery-caption {
            transform: translateY(0);
        }

        .park-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
            padding: 1rem;
        }

        .info-card {
            background: linear-gradient(135deg, var(--primary-color), #2b5876);
            padding: 2.5rem 2rem;
            border-radius: 20px;
            transition: all 0.4s ease;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.1);
            text-align: center;
        }

        .info-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml,<svg width="20" height="20" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M0 0h20v20H0z" fill="none"/><path d="M10 0l10 10-10 10L0 10z" fill="rgba(255,255,255,0.05)"/></svg>');
            opacity: 0.3;
        }

        .info-card::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80%;
            height: 3px;
            background: var(--accent-color);
            border-radius: 2px;
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .info-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            border-color: var(--accent-color);
        }

        .info-card:hover::before {
            opacity: 0.5;
        }

        .info-card:hover::after {
            opacity: 1;
        }

        .info-card i {
            color: var(--accent-color);
            margin-bottom: 1.5rem;
            font-size: 2.5rem;
            transition: all 0.4s ease;
            position: relative;
            z-index: 1;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
        }

        .info-card:hover i {
            transform: scale(1.1) rotate(5deg);
            color: var(--text-light);
        }

        .info-card h3 {
            color: var(--text-light);
            margin-bottom: 1rem;
            font-size: 1.4rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            position: relative;
            z-index: 1;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.2);
        }

        .info-card p {
            color: var(--text-light);
            line-height: 1.6;
            margin: 0;
            font-size: 1.1rem;
            position: relative;
            z-index: 1;
            opacity: 0.9;
            transition: opacity 0.3s ease;
        }

        .info-card:hover p {
            opacity: 1;
        }

        @media (max-width: 992px) {
            .park-gallery {
                grid-template-columns: repeat(2, 1fr);
                padding: 1.5rem;
                gap: 1.5rem;
            }

            .gallery-item {
                height: 300px;
            }
        }

        @media (max-width: 900px) {
            .park-gallery {
                margin: 3rem auto;
                padding: 1.5rem;
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
                gap: 1.5rem;
                max-width: 900px;
            }
        }

        @media (max-width: 768px) {
            h1 {
                font-size: 2rem;
                padding: 0 1rem;
                margin-bottom: 1rem;
            }

            nav {
                padding: 0.8rem;
                gap: 0.3rem;
                flex-wrap: wrap;
                justify-content: center;
            }

            nav a {
                padding: 0.6rem 1rem;
                font-size: 0.9rem;
                min-width: calc(50% - 1rem);
                text-align: center;
                margin: 0.2rem;
            }

            .content {
                margin: 1.5rem;
                padding: 1.5rem;
                border-radius: 15px;
            }

            .content h2 {
                font-size: 1.8rem;
            }

            .park-info {
                grid-template-columns: 1fr;
                gap: 1rem;
                padding: 0;
            }

            .info-card {
                padding: 1.5rem;
                margin: 0.5rem 0;
            }

            .info-card h3 {
                font-size: 1.2rem;
            }

            .info-card p {
                font-size: 0.95rem;
            }

            .park-gallery {
                grid-template-columns: 1fr;
                margin: 2rem 1rem;
                padding: 1rem;
                gap: 1rem;
            }

            .gallery-item {
                height: 200px;
            }

            .gallery-caption {
                font-size: 1rem;
                padding: 1rem;
            }

            .map-container {
                margin: 1.5rem 1rem;
            }

            .map-container iframe {
                height: 250px;
            }

            footer {
                padding: 2rem 1rem;
            }

            footer p {
                font-size: 0.9rem;
                margin: 1rem 0;
            }
        }

        /* Add additional styles for extra small devices */
        @media (max-width: 480px) {
            h1 {
                font-size: 1.5rem;
            }

            nav a {
                min-width: calc(100% - 1rem);
            }

            .content {
                margin: 1rem;
                padding: 1rem;
            }

            .info-card {
                padding: 1.2rem;
            }

            .gallery-item {
                height: 180px;
            }
        }
    </style>
</head>

<body>
    <header>
        <h1>Welcome To <?php echo htmlspecialchars($settings['site_name']); ?></h1>
        <nav>
            <a href="index.php">Home</a>
            <a href="contact.php">Contact Us</a>
            <a href="about.php">About</a>
            <a href="review.php">Review</a>
            <a href="suggestion.php">Suggestion</a>
            <a href="complaint.php">Complaint</a>
            <a href="download_ticket.php">Download Ticket</a>
            <a href="cancel_ticket.php">Cancel Ticket</a>
            <a href="select_booking_type.php">Book Ticket</a>
        </nav>
    </header>

    <div class="content">
        <h2>Enjoy Your Day at the Park!</h2>
        <div class="park-info">
            <div class="info-card">
                <i class="fas fa-clock fa-2x"></i>
                <h3>Opening Hours</h3>
                <p>Monday - Sunday: 9:00 AM - 8:00 PM</p>
            </div>
            <div class="info-card">
                <i class="fa-solid fa-ticket fa-2x"></i>
                <h3>Individual Booking Ticket Prices</h3>
                <p>
                    Adults: ₹<?php echo number_format($prices['adult_price'], 2); ?><br>
                    Children: ₹
                    <?php echo number_format($prices['child_price'], 2); ?><br>
                    Senior Citizens: ₹
                    <?php echo number_format($prices['senior_price'], 2); ?>
                </p>
            </div>
            <div class="info-card">
                <i class="fas fa-star fa-2x"></i>
                <h3>Special Offers</h3>
                <?php if (isset($prices['current_discount']) && $prices['current_discount'] > 0): ?>
                    <p style="color: #2ecc71; font-weight: bold;">Today's Special: <?php echo $prices['current_discount']; ?>% OFF! 🎉</p>
                    <p><small>*Offer is only available every Tuesday</small></p>
                <?php else: ?>
                    <p>No current discounts available</p>
                    <p><small>*Special discounts available on every Tuesdays*</small></p>
                <?php endif; ?>
            </div>
            <div class="info-card">
                <i class="fas fa-calendar-alt fa-2x"></i>
                <h3>Best Time to Visit</h3>
                <p>Weekday Mornings<br>Less Crowded & Better Experience</p>
            </div>
            <div class="info-card">
                <i class="fas fa-gift fa-2x"></i>
                <h3>Special Group Benefits</h3>
                <p>
                    • <?php echo $prices['group_discount_5']; ?>% Off (5-9 people)<br>
                    • <?php echo $prices['group_discount_10']; ?>% Off (10-14 people)<br>
                    • <?php echo $prices['group_discount_15']; ?>% Off (15-19 people)<br>
                    • <?php echo $prices['group_discount_20']; ?>% Off (20+ people)<br>
                </p>
            </div>
            <div class="info-card">
                <i class="fas fa-calculator fa-2x"></i>
                <h3>Group Booking Ticket Price</h3>
                <ul class="list-unstyled mb-0">
                    <li style="color:rgb(255, 255, 255); margin-bottom: 8px;">Adults: ₹<?php echo number_format($prices['adult_price'], 2); ?> per person</li>
                    <li style="color:rgb(255, 255, 255); margin-bottom: 8px;">Children: ₹<?php echo number_format($prices['child_price'], 2); ?> per person</li>
                    <li style="color:rgb(255, 255, 255);">Senior: ₹<?php echo number_format($prices['senior_price'], 2); ?> per person</li>
                </ul>
            </div>

        </div>
    </div>


    <div class="park-gallery">
        <?php if ($gallery_result && $gallery_result->num_rows > 0): ?>
            <?php while ($row = $gallery_result->fetch_assoc()): ?>
                <div class="gallery-item">
                    <img src="<?php echo htmlspecialchars($row['image_path']); ?>" alt="<?php echo htmlspecialchars($row['caption']); ?>">
                    <div class="gallery-caption"><?php echo htmlspecialchars($row['caption']); ?></div>
                </div>
            <?php endwhile; ?>
        <!-- <?php else: ?>
            <div class="gallery-item">
                <img src="assets/image/P.jpeg" alt="Park Attraction 1">
                <div class="gallery-caption">Water Park Area</div>
            </div>
            <div class="gallery-item">
                <img src="assets/image/P1.jpeg" alt="Park Attraction 2">
                <div class="gallery-caption">Adventure Zone</div>
            </div>
            <div class="gallery-item">
                <img src="assets/image/P6.jpeg" alt="Park Attraction 3">
                <div class="gallery-caption">Kids Play Area</div>
            </div>
            <div class="gallery-item">
                <img src="assets/image/P3.jpeg" alt="Park Attraction 4">
                <div class="gallery-caption">Garden View</div>
            </div>
        <?php endif; ?> -->
    </div>


    <footer>
        <p>&copy; <?php echo date("Y"); ?> <?php echo htmlspecialchars($settings['site_name']); ?>. All rights reserved.</p>
        <p>Contact us: <a href="mailto:<?php echo htmlspecialchars($settings['contact_email']); ?>"><?php echo htmlspecialchars($settings['contact_email']); ?></a> | Phone:
            <?php echo htmlspecialchars($settings['contact_phone']); ?></p>
        <p>Follow us on:
            <a href="<?php echo htmlspecialchars($settings['facebook_link']); ?>" target="_blank">Facebook</a> |
            <a href="<?php echo htmlspecialchars($settings['twitter_link']); ?>" target="_blank">Twitter</a> |
            <a href="<?php echo htmlspecialchars($settings['instagram_link']); ?>" target="_blank">Instagram</a>
        </p>
        <div class="map-container">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3720.990251798535!2d72.87052770242963!3d21.15278622741651!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be050222b210991%3A0x2ee5ccb7f92e3ab5!2sDindoli%20Garden%20%26%20Shantikunj!5e0!3m2!1sen!2sin!4v1739248012062!5m2!1sen!2sin"
                width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>

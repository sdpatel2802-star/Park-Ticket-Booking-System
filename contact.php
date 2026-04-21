<?php
require_once 'config.php';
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
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - <?php echo htmlspecialchars($settings['site_name']); ?></title>
    <style>
        :root {
            --primary-color: #1e3d59;    /* Deep navy blue */
            --secondary-color: #ff6e40;   /* Coral orange */
            --accent-color: #ffc13b;      /* Warm yellow */
            --text-light: #ffffff;
            --background: #f5f9ff;        /* Light blue-tinted background */
            --card-bg: rgba(255, 255, 255, 0.95);
            --card-hover: #2ecc71;        /* Green for hover effects */
            --icon-color: #00b4d8;        /* Bright blue for icons */
        }

        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: var(--background);
            line-height: 1.6;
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
            position: relative;
            z-index: 1;
        }

        nav {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 1rem;
            border-radius: 15px;
            margin: 0 auto;
            max-width: 90%;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.5rem;
            position: relative;
            z-index: 1;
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
        }

        nav a:hover {
            background: var(--secondary-color);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 110, 64, 0.3);
        }

        .content {
            max-width: 800px;
            margin: 3rem auto;
            padding: 3rem;
            background: linear-gradient(135deg, var(--primary-color), #2b5876);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .content::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg width="20" height="20" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M0 0h20v20H0z" fill="none"/><path d="M10 0l10 10-10 10L0 10z" fill="rgba(255,255,255,0.05)"/></svg>');
            opacity: 0.1;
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
            color: var(--text-light);
            margin: 1.5rem 0;
            font-size: 1.2rem;
            position: relative;
            z-index: 1;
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
            position: relative;
        }

        .map-container iframe {
            width: 100%;
            height: 450px;
            border: none;
        }

        @media (max-width: 768px) {
            h1 {
                font-size: 2rem;
            }

            nav {
                padding: 0.8rem;
                gap: 0.3rem;
            }

            nav a {
                padding: 0.6rem 1rem;
                font-size: 0.9rem;
            }

            .content {
                margin: 1.5rem;
                padding: 1.5rem;
            }

            .content h2 {
                font-size: 1.8rem;
            }

            .map-container {
                margin: 2rem 1rem;
            }

            .map-container iframe {
                height: 300px;
            }
        }
                // ... existing code ...
        .contact-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .contact-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 2rem;
            border-radius: 15px;
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.2);
            position: relative;
            z-index: 1;
        }

        .contact-card i {
            color: var(--secondary-color);
            font-size: 3rem;
            margin-bottom: 1.5rem;
            transition: all 0.3s ease;
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.2));
        }

        .contact-card:hover i {
            color: var(--accent-color);
            transform: translateY(-5px);
        }

        // ... existing code ...
    </style>
</head>

<body>
    <header>
        <h1>Contact Us</h1>
        <nav>
            <a href="index.php">Home</a>
            <a href="contact.php">Contact Us</a>
            <a href="about.php">About</a>
            <a href="review.php">Review</a>
            <a href="suggestion.php">Suggestion</a>
            <a href="complaint.php">Complaint</a>
            <a href="download_ticket.php">Download Ticket</a>
            <a href="cancel_ticket.php">Cancel Ticket</a>
            <a href="purchase_ticket.php">Book Ticket</a>
        </nav>
    </header>

    <div class="content">
        <h2>Get in Touch!</h2>
        <div class="contact-cards">
            <div class="contact-card">
                <i class="fas fa-envelope fa-3x"></i>
                <h3>Email Us</h3>
                <p>
                    <a href="mailto:<?php echo htmlspecialchars($settings['contact_email']); ?>" class="contact-link">
                        <?php echo htmlspecialchars($settings['contact_email']); ?>
                    </a>
                </p>
            </div>
            <div class="contact-card">
                <i class="fas fa-phone-alt fa-3x"></i>
                <h3>Call Us</h3>
                <p>
                    <a href="tel:<?php echo htmlspecialchars($settings['contact_phone']); ?>" class="contact-link">
                        <?php echo htmlspecialchars($settings['contact_phone']); ?>
                    </a>
                </p>
            </div>
            <div class="contact-card">
                <i class="fas fa-clock fa-3x"></i>
                <h3>Business Hours</h3>
                <p>Monday - Sunday<br>9:00 AM - 8:00 PM</p>
            </div>
        </div>
    </div>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> <?php echo htmlspecialchars($settings['site_name']); ?>. All rights reserved.</p>
        <p>Contact us: <a href="mailto:<?php echo htmlspecialchars($settings['contact_email']); ?>"><?php echo htmlspecialchars($settings['contact_email']); ?></a> | Phone: <?php echo htmlspecialchars($settings['contact_phone']); ?></p>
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
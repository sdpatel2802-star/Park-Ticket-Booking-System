<?php
require_once 'config.php';

// Fetch current ticket prices
$sql = "SELECT * FROM ticket_prices LIMIT 1";
$result = $conn->query($sql);
$prices = $result->fetch_assoc();

$conn->close();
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
    <title><?php echo htmlspecialchars($settings['about_us_title']); ?> - <?php echo htmlspecialchars($settings['site_name']); ?></title>
    <style>
        :root {
            --primary-color: #1a2a3a;
            --secondary-color: #2c5282;
            --accent-color: #4299e1;
            --text-light: #ffffff;
            --background: #f7fafc;
            --card-bg: rgba(255, 255, 255, 0.95);
            --success-color: #48bb78;
            --warning-color: #ecc94b;
            --shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: var(--background);
            line-height: 1.6;
        }

        header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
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
            opacity: 0.1;
        }

        h1 {
            margin: 0;
            font-size: 3.5rem;
            margin-bottom: 1.5rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
            font-weight: 700;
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
            flex-wrap: wrap;
            gap: 0.8rem;
            position: relative;
            z-index: 1;
            box-shadow: var(--shadow);
        }

        nav a {
            color: var(--text-light);
            text-decoration: none;
            padding: 0.8rem 1.5rem;
            border-radius: 30px;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            font-weight: 500;
        }

        nav a:hover {
            background: var(--accent-color);
            transform: translateY(-2px);
            box-shadow: var(--shadow);
        }

        .content {
            max-width: 800px;
            margin: 3rem auto;
            padding: 3rem;
            background: linear-gradient(145deg, var(--primary-color), var(--secondary-color));
            border-radius: 20px;
            box-shadow: var(--shadow);
            text-align: center;
            position: relative;
            overflow: hidden;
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
            font-size: 1.2rem;
            line-height: 1.8;
            margin: 1.5rem 0;
            opacity: 0.9;
        }

        .ticket-prices {
            max-width: 800px;
            margin: 3rem auto;
            padding: 2.5rem;
            background: linear-gradient(145deg, #2c3e50, #3498db);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
        }

        .ticket-prices h4 {
            background: linear-gradient(to right, #f1c40f, #e67e22);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            font-size: 2.2rem;
            margin-bottom: 2rem;
            text-align: center;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
            position: relative;
            padding-bottom: 1rem;
            font-weight: 700;
        }

        .ticket-prices h4::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: linear-gradient(to right, #f1c40f, #e67e22);
            border-radius: 2px;
        }

        /* Table base styles */
        .table {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            overflow: hidden;
            margin-bottom: 2rem;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: var(--shadow);
        }

        .table th {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: var(--text-light);
            padding: 1.2rem;
            font-size: 1.1rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            border: none;
        }

        .table td {
            color: var(--text-light);
            padding: 1rem;
            font-size: 1.2rem;
            border-color: rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
            font-weight: 500;
        }

        /* Group discount section */
        .group-discount {
            background: linear-gradient(145deg, #2ecc71, #27ae60);
            padding: 1.5rem;
            border-radius: 15px;
            margin-top: 2rem;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .group-discount h4 {
            color: var(--text-light);
            font-size: 1.8rem;
            margin-bottom: 1.5rem;
            text-align: center;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
            background: none;
            -webkit-background-clip: unset;
            background-clip: unset;
        }

        .group-discount .table {
            background: rgba(255, 255, 255, 0.1);
            margin-bottom: 0;
        }

        .group-discount .table th {
            background: linear-gradient(135deg, var(--accent-color), var(--secondary-color));
        }

        .group-discount .table td {
            color: var(--text-light);
            font-size: 1.2rem;
        }

        .group-discount .table td:first-child {
            color: var(--text-light);
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            text-shadow: 0 0 10px rgba(255, 255, 255, 0.5);
        }

        .group-discount .table td:first-child::before {
            content: '👥';
            font-size: 1.2rem;
            margin-right: 0.5rem;
        }

        .group-discount .table td:last-child {
            color: var(--warning-color);
            font-weight: 700;
            font-size: 1.3rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
            animation: glow 2s infinite;
        }

        @keyframes glow {
            0%, 100% {
                text-shadow: 0 0 10px rgba(255, 255, 255, 0.5);
            }
            50% {
                text-shadow: 0 0 20px rgba(255, 255, 255, 0.8);
            }
        }

        .group-discount .table tr:hover td {
            background: rgba(255, 255, 255, 0.3);
            transform: scale(1.02);
        }

        /* Group discount specific styles */
        .table tr[data-group-size] td:first-child {
            color: #e67e22;
            font-weight: 700;
            position: relative;
        }

        .table tr[data-group-size] td:first-child::before {
            content: '👥';
            margin-right: 8px;
            font-size: 1.2em;
        }

        .table tr[data-group-size] td:last-child {
            color: #f39c12;
            font-weight: 700;
            text-shadow: 0 0 10px rgba(243, 156, 18, 0.4);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                text-shadow: 0 0 10px rgba(243, 156, 18, 0.4);
            }
            50% {
                text-shadow: 0 0 20px rgba(243, 156, 18, 0.6);
            }
            100% {
                text-shadow: 0 0 10px rgba(243, 156, 18, 0.4);
            }
        }

        /* Hover effects */
        .table tr:hover td {
            background: rgba(255, 255, 255, 0.2);
            transform: scale(1.01);
            color: #fff;
            text-shadow: 0 0 10px rgba(255, 255, 255, 0.3);
        }

        /* Price column styling */
        .table td:last-child {
            color: #2ecc71;
            font-weight: 700;
            text-shadow: 0 0 10px rgba(46, 204, 113, 0.3);
            font-size: 1.3rem;
        }

        /* Category column styling */
        .table td:first-child {
            color: #3498db;
            font-weight: 600;
        }

        /* Emoji styling */
        .ticket-prices h4:first-of-type {
            background: linear-gradient(to right, #f1c40f, #e67e22);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .ticket-prices h4:last-of-type {
            background: linear-gradient(to right, #00f2fe, #4facfe);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        footer {
            background: var(--primary-color);
            color: var(--text-light);
            padding: 4rem 2rem;
            text-align: center;
            position: relative;
            box-shadow: var(--shadow);
        }

        footer a {
            color: var(--accent-color);
            text-decoration: none;
            transition: all 0.3s ease;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.1);
        }

        footer a:hover {
            color: var(--text-light);
            background: var(--accent-color);
            transform: translateY(-2px);
        }

        footer p {
            margin: 1.5rem 0;
            font-size: 1.1rem;
            opacity: 0.9;
        }

        footer a {
            color: var(--accent-color);
            text-decoration: none;
            transition: all 0.3s ease;
            padding: 0.5rem 1rem;
            border-radius: 8px;
        }

        footer a:hover {
            color: var(--text-light);
            background: rgba(66, 153, 225, 0.2);
        }

        .map-container {
            margin: 3rem auto;
            max-width: 1000px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        .map-container iframe {
            width: 100%;
            height: 450px;
            border: none;
        }

        @media (max-width: 768px) {
            h1 {
                font-size: 2.5rem;
            }

            nav {
                padding: 0.8rem;
                gap: 0.5rem;
            }

            nav a {
                padding: 0.6rem 1.2rem;
                font-size: 0.9rem;
            }

            .content, .ticket-prices {
                margin: 2rem 1rem;
                padding: 2rem;
            }

            .content h2 {
                font-size: 2rem;
            }

            .table td, .table th {
                padding: 0.8rem;
                font-size: 1rem;
            }

            .map-container {
                margin: 2rem 1rem;
            }

            .map-container iframe {
                height: 300px;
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
        <h2><?php echo htmlspecialchars($settings['site_name']); ?></h2>
        <p><?php echo htmlspecialchars($settings['about_us_content']); ?></p>
    </div>

    <!-- Separate Group Discount Section -->
    <div class="content group-section">
        <h4 style="background: linear-gradient(to right, #00f2fe, #4facfe); -webkit-background-clip: text; background-clip: text; color: transparent; font-size: 2.2rem; margin-bottom: 2rem; text-align: center; font-weight: 700;">👥 Group Discounts</h4>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Group Size</th>
                    <th>Discount</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>5-10 People</td>
                    <td><?php echo $prices['group_discount_5']; ?>% OFF</td>
                </tr>
                <tr>
                    <td>11-20 People</td>
                    <td><?php echo $prices['group_discount_10']; ?>% OFF</td>
                </tr>
                <tr>
                    <td>20+ People</td>
                    <td><?php echo $prices['group_discount_20']; ?>% OFF</td>
                </tr>
            </tbody>
        </table>
        <p class="text-light mt-3"><small>* Group discounts will be applied at checkout based on group size</small></p>
    </div>

    <!-- Ticket Prices Section -->
    <div class="ticket-prices">
        <h4 class="text-center">🎟️ Ticket Prices</h4>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Category</th>
                    <th>Price (₹)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Adult</td>
                    <td>₹<?php echo htmlspecialchars($prices['adult_price']); ?></td>
                </tr>
                <tr>
                    <td>Child</td>
                    <td>₹<?php echo htmlspecialchars($prices['child_price']); ?></td>
                </tr>
                <tr>
                    <td>Senior Citizens</td>
                    <td>₹<?php echo htmlspecialchars($prices['senior_price']); ?></td>
                </tr>
            </tbody>
        </table>

        <!-- Daily Discounts Section -->
        <h4 class="text-center mt-4">🌟 Weekly Discounts</h4>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Day</th>
                    <th>Discount</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
                foreach ($days as $day) {
                    $discount_column = strtolower($day) . '_discount';
                    if ($prices[$discount_column] > 0) {
                        echo "<tr>";
                        echo "<td>{$day}</td>";
                        echo "<td>{$prices[$discount_column]}% OFF</td>";
                        echo "</tr>";
                    }
                }
                ?>
            </tbody>
        </table>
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
                allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
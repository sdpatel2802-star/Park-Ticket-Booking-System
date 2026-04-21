<?php
require_once '../config.php';
// Admin Booking Type Selection Page
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Booking Type Selection - <?php echo htmlspecialchars($settings['site_name']); ?></title>
    <link rel="icon" type="image/png" href="../<?php echo htmlspecialchars($settings['site_logo']); ?>">
    <!-- Add Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        :root {
            --primary-color: #2d6a4f;
            --secondary-color: #40916c;
            --accent-color: #52b788;
            --background: #e8f3ec;
            --text-dark: #2d6a4f;
            --neu-shadow-dark: #b4c7be;
            --neu-shadow-light: #ffffff;
            --card-bg: #ffffff;
        }

        body {
            background: var(--background);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 20px;
        }

        .main-container {
            max-width: 800px;
            width: 100%;
            background: var(--card-bg);
            border-radius: 25px;
            box-shadow: 
                8px 8px 16px var(--neu-shadow-dark),
                -8px -8px 16px var(--neu-shadow-light);
            padding: 3rem;
            margin: 2rem auto;
        }

        h1 {
            text-align: center;
            color: var(--text-dark);
            font-weight: 600;
            margin: 0 0 3rem 0;
            position: relative;
            font-size: 2rem;
        }

        .booking-btns {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 2rem;
            margin: 0 auto 2rem auto;
            max-width: 600px;
        }

        .booking-btn {
            background: var(--card-bg);
            color: var(--text-dark);
            border: none;
            border-radius: 15px;
            padding: 2rem;
            font-size: 1.1rem;
            font-weight: 500;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            cursor: pointer;
            text-align: center;
            box-shadow: 
                8px 8px 16px var(--neu-shadow-dark),
                -8px -8px 16px var(--neu-shadow-light);
            width: 100%;
            height: 100%;
            text-decoration: none;  /* Add this line to remove underline */
        }

        .booking-btn span {
            color: var(--text-dark);
            margin-bottom: 0.2rem;
        }

        .booking-btn i {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            color: var(--primary-color);
        }

        .booking-btn .subtitle {
            font-size: 0.9rem;
            margin-top: 0.5rem;
            color: var(--secondary-color);
        }

        .booking-btn:hover {
            transform: translateY(-5px);
            background: var(--background);
        }

        .home-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            background: var(--card-bg);
            color: var(--primary-color);
            border: none;
            border-radius: 12px;
            padding: 1rem 2rem;
            font-size: 1rem;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.3s ease;
            margin: 0 auto;
            width: fit-content;
            box-shadow: 
                4px 4px 8px var(--neu-shadow-dark),
                -4px -4px 8px var(--neu-shadow-light);
        }

        .home-btn:hover {
            transform: translateY(-2px);
            background: var(--background);
            color: var(--primary-color);
        }

        @media (max-width: 768px) {
            .booking-btns {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }

            .main-container {
                padding: 2rem;
                margin: 1rem;
            }

            .booking-btn {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="main-container">
        <h1>View Tickets</h1>
        <div class="booking-btns">
            <a href="view_individual_booking.php" class="booking-btn">
                <i class="fas fa-user"></i>
                <span>Individual Tickets</span>
                <div class="subtitle">Below 5 People</div>
            </a>
            <a href="view_group_booking.php" class="booking-btn">
                <i class="fas fa-users"></i>
                <span>Group Tickets</span>
                <div class="subtitle">5+ People</div>
            </a>
        </div>
        <a href="dashboard.php" class="home-btn">
            <i class="fas fa-home"></i> Back to Dashboard
        </a>
    </div>
</body>
</html>
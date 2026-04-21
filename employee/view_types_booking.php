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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        :root {
            --secondary-color: #2d6a4f;
            --accent-color: #40916c;
            --success-color: #52b788;
            --danger-color: #d62828;
            --text-light: #f8f9fa;
            --shadow: 0 2px 10px rgba(0, 0, 0, 0.15);
            --neu-background: #e0e5ec;
            --neu-shadow-dark: #a3b1c6;
            --neu-shadow-light: #ffffff;
            --card-hover: #d1d9e6;
        }

        body {
            background: var(--neu-background);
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
            background: var(--neu-background);
            border-radius: 20px;
            padding: 3rem;
            margin: 2rem auto;
            box-shadow: 
                20px 20px 60px var(--neu-shadow-dark),
                -20px -20px 60px var(--neu-shadow-light);
        }

        h1 {
            text-align: center;
            color: var(--secondary-color);
            font-weight: 700;
            margin: 0 0 3rem 0;
            position: relative;
            font-size: 2.5rem;
            text-shadow: 2px 2px 4px var(--neu-shadow-dark);
        }

        .booking-btns {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 3rem;
            margin: 2rem 2rem 4rem 2rem;
            padding: 1rem;
        }

        .booking-btn {
            background: var(--neu-background);
            color: var(--secondary-color);
            border: none;
            border-radius: 20px;
            padding: 3rem 2.5rem;
            margin: 1rem;
            font-size: 1.3rem;
            font-weight: 600;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            cursor: pointer;
            text-align: center;
            height: 100%;
            box-shadow: 
                12px 12px 24px var(--neu-shadow-dark),
                -12px -12px 24px var(--neu-shadow-light);
        }

        .booking-btn:hover {
            background: var(--card-hover);
            box-shadow: 
                inset 8px 8px 16px var(--neu-shadow-dark),
                inset -8px -8px 16px var(--neu-shadow-light);
            transform: scale(0.98);
        }

        .booking-btn i {
            font-size: 2.5rem;
            margin-bottom: 1.5rem;
            color: var(--accent-color);
            transition: all 0.3s ease;
        }

        .booking-btn:hover i {
            transform: scale(1.1);
            color: var(--secondary-color);
        }

        .booking-btn div {
            font-size: 1rem;
            margin-top: 1rem;
            opacity: 0.8;
            color: var(--secondary-color);
        }

        .home-btn {
            display: inline-block;
            width: calc(100% - 3rem);
            background: var(--neu-background);
            color: var(--accent-color);
            border: none;
            border-radius: 12px;
            padding: 1.2rem;
            font-size: 1.2rem;
            font-weight: 600;
            text-align: center;
            text-decoration: none;
            transition: all 0.3s ease;
            margin: 1.5rem;
            box-shadow: 
                8px 8px 16px var(--neu-shadow-dark),
                -8px -8px 16px var(--neu-shadow-light);
        }

        .home-btn:hover {
            box-shadow: 
                inset 8px 8px 16px var(--neu-shadow-dark),
                inset -8px -8px 16px var(--neu-shadow-light);
            transform: scale(0.98);
            color: var(--accent-color);
        }

        .home-btn i {
            margin-right: 0.5rem;
        }

        @media (max-width: 768px) {
            .booking-btns {
                grid-template-columns: 1fr;
                gap: 2rem;
                margin: 1rem 1rem 3rem 1rem;
                padding: 0.5rem;
            }

            .booking-btn {
                padding: 2.5rem 2rem;
                margin: 0.5rem;
            }

            .main-container {
                padding: 2rem;
                margin: 1rem;
            }

            .booking-btn {
                padding: 2rem 1.5rem;
                margin: 0.25rem;
            }

            .home-btn {
                width: calc(100% - 2rem);
                margin: 1rem;
            }
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body>
    <div class="main-container">
        <h1>View Tickets</h1>
        <div class="booking-btns">
            <form action="view_individual_booking.php" method="get" style="width: 100%;">
                <button type="submit" class="booking-btn">
                    <i class="fa fa-user"></i>
                    Individual Tickets
                    <div style="font-size: 0.9rem; margin-top: 0.5rem; opacity: 0.8;">
                        Below 5 People
                    </div>
                </button>
            </form>
            <form action="view_group_booking.php" method="get" style="width: 100%;">
                <button type="submit" class="booking-btn">
                    <i class="fa fa-users"></i>
                    Group Tickets
                    <div style="font-size: 0.9rem; margin-top: 0.5rem; opacity: 0.8;">
                        5+ People
                    </div>
                </button>
            </form>
        </div>
        <a href="employee_panel.php" class="home-btn">
            <i class="fa fa-home"></i> Back to Dashboard
        </a>
    </div>
</body>
</html>

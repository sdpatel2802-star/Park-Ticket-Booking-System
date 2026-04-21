<?php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Purchase Park Tickets - <?php echo htmlspecialchars($settings['site_name']); ?></title>
    <!-- Add Favicon -->
    <link rel="icon" type="image/png" href="<?php echo htmlspecialchars($settings['site_logo']); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background: #34495e;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .booking-container {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(44, 62, 80, 0.15);
            padding: 2.5rem 2rem;
            max-width: 500px;
            width: 100%;
            text-align: center;
        }
        h1 {
            color: #2c3e50;
            margin-bottom: 1.5rem;
            font-weight: 700;
        }
        h1::after {
            content: '';
            display: block;
            margin: 0.5rem auto 0;
            width: 80px;
            height: 3px;
            background: #3498db;
            border-radius: 2px;
        }
        .booking-type-notes {
            color: #666;
            margin-bottom: 1.5rem;
            font-style: italic;
            font-size: 1rem;
        }
        .booking-type-btn {
            background: #3498db;
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 1.2rem 1rem;
            font-size: 1.1rem;
            font-weight: 600;
            margin: 0.5rem 1rem;
            min-width: 200px;
            transition: background 0.2s, transform 0.2s;
            display: inline-block;
        }
        .booking-type-btn:hover {
            background: #217dbb;
            transform: translateY(-2px);
        }
        .home-btn {
            margin-top: 1.5rem;
            background: #3498db;
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 1rem 0;
            width: 100%;
            font-size: 1.1rem;
            font-weight: 600;
            transition: background 0.2s, transform 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            text-decoration: none;
        }
        .home-btn:hover {
            background: #217dbb;
            color: #fff;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <div class="booking-container">
        <h1>Purchase Park Tickets</h1>
        <h2 style="margin-bottom: 1rem;">Select Booking Type</h2>
        <div class="booking-type-notes">
            <div><i class="fas fa-info-circle"></i> <b>Individual Booking:</b> For less than 5 people, standard rates apply.</div>
            <div><i class="fas fa-info-circle"></i> <b>Group Booking:</b> For 5 or more people, special group discounts available.</div>
        </div>
        <form method="post" action="purchase_ticket.php">
            <button type="submit" name="booking_type" value="individual" class="booking-type-btn">
                <i class="fas fa-user"></i> Individual Booking (Below 5 People)
            </button>
            <button type="submit" name="booking_type" value="group" class="booking-type-btn">
                <i class="fas fa-users"></i> Group Booking (5+ people)
            </button>
        </form>
        <a href="index.php" class="home-btn"><i class="fas fa-home"></i> Home</a>
    </div>
</body>
</html>
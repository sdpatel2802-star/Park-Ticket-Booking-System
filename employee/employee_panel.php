<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION['employee'])) {
    header("Location: login.php");
    exit();
}
$employee_name = isset($_SESSION['employee_username']) ? $_SESSION['employee_username'] : "Employee";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- Add Favicon -->
    <link rel="icon" type="image/png" href="../<?php echo htmlspecialchars($settings['site_logo']); ?>">
    <link rel="stylesheet" href="../assets/css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <title>Employee Panel - <?php echo htmlspecialchars($settings['site_name']); ?></title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        :root {
            --primary-color: #2d6a4f;      /* Deep Forest Green */
            --secondary-color: #40916c;    /* Forest Green */
            --accent-color: #52b788;       /* Fresh Leaf Green */
            --danger-color: #d62828;       /* Berry Red */
            --text-light: #f8f9fa;
            --neu-background: #e8f3ec;     /* Light Sage */
            --neu-shadow-dark: #b4c7be;    /* Muted Forest */
            --neu-shadow-light: #ffffff;   /* Pure White */
            --card-hover: #d9ebe3;         /* Soft Sage */
            --shadow: 0 2px 10px rgba(0, 0, 0, 0.15);
        }

        body {
            background: var(--neu-background);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }

        .header {
            background: var(--primary-color);
            color: var(--text-light);
            padding: 1.5rem;
            border-radius: 15px;
            margin-bottom: 2rem;
            box-shadow: 
                8px 8px 16px var(--neu-shadow-dark),
                -8px -8px 16px var(--neu-shadow-light);
            text-align: center;
        }

        .header h2 {
            margin: 0 0 1.5rem 0;
            font-size: 2rem;
            font-weight: 600;
        }

        .nav-links {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            justify-content: center;
            margin-top: 1rem;
        }

        .nav-item {
            background: rgba(255, 255, 255, 0.1);
            padding: 0.8rem 1.2rem;
            border-radius: 10px;
            color: var(--text-light);
            text-decoration: none;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .nav-item:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-3px);
        }

        .course-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            padding: 2rem;
        }

        .course-card {
            background: var(--neu-background);
            padding: 2rem;
            border-radius: 15px;
            text-align: center;
            text-decoration: none;
            color: var(--primary-color);
            transition: all 0.3s ease;
            box-shadow: 
                8px 8px 16px var(--neu-shadow-dark),
                -8px -8px 16px var(--neu-shadow-light);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1rem;
        }

        .course-card:hover {
            transform: translateY(-5px);
            background: var(--card-hover);
            box-shadow: 
                12px 12px 20px var(--neu-shadow-dark),
                -12px -12px 20px var(--neu-shadow-light);
        }

        .course-card i {
            font-size: 2.5rem;
            color: var(--secondary-color);
            transition: all 0.3s ease;
        }

        .course-card:hover i {
            transform: scale(1.1);
            color: var(--primary-color);
        }

        .course-card span {
            font-weight: 600;
            font-size: 1.1rem;
            color: var(--primary-color);
        }

        .logout-btn {
            background: rgba(214, 40, 40, 0.1) !important;
            color: var(--danger-color) !important;
        }

        .logout-btn i {
            color: var(--danger-color) !important;
        }

        .course-stats {
            padding: 2rem;
            max-width: 1400px;
            margin: 0 auto;
            text-align: center;
        }

        .course-stats h2 {
            color: var(--primary-color);
            font-size: 2rem;
            margin-bottom: 2.5rem;
            font-weight: 600;
            text-align: center;
            position: relative;
        }

        .course-stats h2::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 3px;
            background: var(--accent-color);
            border-radius: 2px;
        }

        .course-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 1.5rem;
            padding: 1rem;
            justify-content: center;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
        }

        .course-card {
            background: var(--neu-background);
            padding: 2rem;
            border-radius: 15px;
            text-align: center;
            text-decoration: none;
            color: var(--primary-color);
            transition: all 0.3s ease;
            box-shadow: 
                8px 8px 16px var(--neu-shadow-dark),
                -8px -8px 16px var(--neu-shadow-light);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1rem;
            flex: 0 1 180px;
            min-width: 180px;
        }

        @media (max-width: 768px) {
            .course-stats {
                padding: 1rem;
            }

            .course-grid {
                padding: 0.5rem;
                gap: 1rem;
            }

            .course-card {
                flex: 1 1 100%;
                min-width: unset;
            }
        }
    </style>
</head>

<body>
    <header class="header">
        <h2>Welcome, <?php echo htmlspecialchars($employee_name); ?></h2>
        <nav class="nav-links">
            <a href="view_types_booking.php" class="nav-item">
                <i class="fa-solid fa-ticket"></i> Tickets
            </a>
            <a href="employee_view_complaints.php" class="nav-item">
                <i class="fas fa-exclamation-circle"></i> Complaints
            </a>
            <a href="employee_suggestions.php" class="nav-item">
                <i class="fas fa-lightbulb"></i> Suggestions
            </a>
            <a href="employee_reviews.php" class="nav-item">
                <i class="fas fa-comments"></i> Reviews
            </a>
            <a href="add_images.php" class="nav-item">
                <i class="fas fa-images"></i> Manage Gallery
            </a>
            <a href="employee_profile.php" class="nav-item">
                <i class="fas fa-user-circle"></i> Profile
            </a>
            <a href="../index.php" class="nav-item">
                <i class="fas fa-home"></i> Website
            </a>
            <a href="logout.php" class="nav-item logout-btn">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </nav>
    </header>

    <div class="course-stats">
        <h2>Quick Access</h2>
        <div class="course-grid">
            <a href="view_types_booking.php" class="course-card">
                <i class="fa-solid fa-ticket"></i>
                <span>View Public Tickets</span>
            </a>
            <a href="employee_view_complaints.php" class="course-card">
                <i class="fas fa-exclamation-circle"></i>
                <span>View Public Complaints</span>
            </a>
            <a href="employee_suggestions.php" class="course-card">
                <i class="fas fa-lightbulb"></i>
                <span>View Public Suggestions</span>
            </a>
            <a href="employee_reviews.php" class="course-card">
                <i class="fas fa-comments"></i>
                <span>View Public Reviews</span>
            </a>
            <a href="add_images.php" class="course-card">
                <i class="fas fa-images"></i>
                <span>Manage Gallery</span>
            </a>
            <a href="employee_profile.php" class="course-card">
                <i class="fas fa-user"></i>
                <span>Employee Profile</span>
            </a>
            <a href="../index.php" class="course-card">
                <i class="fas fa-home"></i>
                <span>Public Site</span>
            </a>
            <a href="logout.php" class="course-card logout-card">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </div>
    </div>
</body>

</html>

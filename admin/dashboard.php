<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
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
    <title>Admin Dashboard - <?php echo htmlspecialchars($settings['site_name']); ?></title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- ... existing links ... -->
    <style>
        :root {
            --primary-color: #2d6a4f;
            /* Deep Forest Green */
            --secondary-color: #40916c;
            /* Forest Green */
            --accent-color: #52b788;
            /* Fresh Leaf Green */
            --danger-color: #d62828;
            /* Berry Red */
            --text-light: #f8f9fa;
            --neu-background: #e8f3ec;
            /* Light Sage */
            --neu-shadow-dark: #b4c7be;
            /* Muted Forest */
            --neu-shadow-light: #ffffff;
            /* Pure White */
            --card-hover: #d9ebe3;
            /* Soft Sage */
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

        .header nav {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            justify-content: center;
            align-items: center;
            margin-top: 1rem;
        }

        .header nav a {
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

        .header nav a:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-3px);
        }

        .dropdown {
            position: relative;
            margin-left: 1rem;
        }

        .dropdown-toggle {
            background: rgba(255, 255, 255, 0.1);
            padding: 0.8rem;
            border-radius: 10px;
            color: var(--text-light);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .dropdown-menu {
            position: absolute;
            right: 0;
            top: 100%;
            background: var(--primary-color);
            border-radius: 10px;
            padding: 0.5rem;
            min-width: 200px;
            display: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            z-index: 1000;
        }

        .dropdown:hover .dropdown-menu {
            display: block;
        }

        .dropdown-menu a,
        .dropdown-menu button {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.8rem 1rem;
            color: var(--text-light);
            text-decoration: none;
            transition: all 0.3s ease;
            border-radius: 5px;
            width: 100%;
            text-align: left;
            background: none;
            border: none;
            cursor: pointer;
        }

        .dropdown-menu a:hover,
        .dropdown-menu button:hover {
            background: rgba(255, 255, 255, 0.1);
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
            display: inline-block;
        }

        .course-stats h2::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 100%;
            height: 3px;
            background: var(--accent-color);
            border-radius: 2px;
        }

        .course-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 2rem;
            padding: 1rem;
            max-width: 1200px;
            margin: 2rem auto;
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
            gap: 1.5rem;
            aspect-ratio: 1;
        }

        .course-card:hover {
            transform: translateY(-5px);
            background: var(--card-hover);
        }

        .course-card i {
            font-size: 2.5rem;
            color: var(--secondary-color);
            transition: all 0.3s ease;
        }

        .course-card span {
            font-weight: 500;
            font-size: 1rem;
            color: var(--primary-color);
            line-height: 1.4;
        }

        @media (max-width: 1200px) {
            .course-grid {
                grid-template-columns: repeat(4, 1fr);
            }
        }

        @media (max-width: 992px) {
            .course-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 768px) {
            .course-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 1rem;
            }
        }

        @media (max-width: 480px) {
            .course-grid {
                grid-template-columns: 1fr;
            }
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

<body>
    <header class="header">
        <h1>Admin Dashboard</h1>
        <nav>
            <a href="view_types_booking.php">
                <i class="fa-solid fa-ticket"></i> View Public Ticket
            </a>
            <a href="admin_price_update.php">
                <i class="fas fa-dollar-sign"></i> Change Ticket Price
            </a>
            <a href="admin_review.php">
                <i class="fas fa-comments"></i> Public Review
            </a>
            <a href="admin_suggestions.php">
                <i class="fas fa-lightbulb"></i> Public Suggestion
            </a>
            <a href="admin_view_complaints.php">
                <i class="fas fa-exclamation-circle"></i> Public Complaint
            </a>
            <a href="add_images.php">
                <i class="fas fa-images"></i> Manage Gallery
            </a>
            <a href="website_settings.php">
                <i class="fas fa-cogs"></i> Website Settings
            </a>
            <div class="dropdown">
                <a class="dropdown-toggle">
                    <i class="fa-solid fa-user-circle"></i>
                </a>
                <div class="dropdown-menu">
                    <a href="register.php"><i class="fas fa-user-plus"></i> Register</a>
                    <a href="admin_profile.php"><i class="fas fa-user-cog"></i> Profile</a>
                    <a href="forgot.php"><i class="fas fa-key"></i> Change Password</a>
                    <form action="logout.php" method="POST">
                        <button type="submit" class="logout-btn">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </nav>
    </header>

    <div class="course-stats">
        <h2>Quick Access</h2>
        <div class="course-grid">
            <a href="register.php" class="course-card">
                <i class="fa-solid fa-ticket"></i>
                <span>Register</span>
            </a>
            <a href="view_types_booking.php" class="course-card">
                <i class="fa-solid fa-ticket"></i>
                <span>View Public Tickets</span>
            </a>
            <a href="admin_view_complaints.php" class="course-card">
                <i class="fas fa-exclamation-circle"></i>
                <span>View Public Complaints</span>
            </a>
            <a href="add_images.php" class="course-card">
                <i class="fas fa-images"></i>
                <span>Manage Gallery</span>
            </a>
            <a href="website_settings.php" class="course-card">
                <i class="fas fa-cogs"></i>
                <span>Website Settings</span>
            </a>
            <a href="admin_suggestions.php" class="course-card">
                <i class="fas fa-lightbulb"></i>
                <span>View Public Suggestions</span>
            </a>
            <a href="admin_review.php" class="course-card">
                <i class="fas fa-comments"></i>
                <span>View Public Reviews</span>
            </a>
            <a href="admin_profile.php" class="course-card">
                <i class="fas fa-user"></i>
                <span>Admin Profile</span>
            </a>
            <a href="../index.php" class="course-card">
                <i class="fas fa-home"></i>
                <span>Public Site</span>
            </a>
             <a href="admin_details.php" class="course-card">
                <i class="fas fa-users-cog"></i>
                <span>View Admin</span>
            </a>
            <a href="admin_view_employees.php" class="course-card">
                <i class="fas fa-user-tie"></i>
                <span>View Employees</span>
            </a>
            <a href="logout.php" class="course-card">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </div>
    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
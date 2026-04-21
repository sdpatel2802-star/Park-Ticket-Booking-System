<?php
session_start();
require_once '../config.php';

if (isset($_SESSION['admin'])) {
    header("Location: dashboard.php");
    exit();
} else {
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
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($settings['site_name']); ?></title>
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #34495e;
            --accent-color: #3498db;
            --success-color: #2ecc71;
            --warning-color: #f1c40f;
            --text-light: #ecf0f1;
            --shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            margin: 0;
            padding: 2rem;
            box-sizing: border-box;
        }

        header {
            background: var(--primary-color);
            padding: 2rem;
            border-radius: 15px;
            margin-bottom: 2rem;
            box-shadow: var(--shadow);
            text-align: center;
            /* Add this */
        }

        header h1 {
            color: var(--text-light);
            font-size: 2.5rem;
            margin: 0 auto;
            /* Add auto margins */
            padding-bottom: 1rem;
            position: relative;
            max-width: 800px;
            /* Optional: control maximum width */
        }

        header h1::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 3px;
            background: var(--accent-color);
            border-radius: 2px;
        }

        nav {
            margin-top: 1.5rem;
        }

        nav a {
            color: var(--text-light);
            text-decoration: none;
            padding: 0.8rem 1.5rem;
            margin: 0 0.5rem;
            border-radius: 8px;
            background: var(--secondary-color);
            transition: all 0.3s ease;
            display: inline-block;
            font-weight: 500;
        }

        nav a:hover {
            background: var(--accent-color);
            transform: translateY(-2px);
        }

        .course-stats {
            background: rgba(255, 255, 255, 0.9);
            padding: 3rem;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            margin: 2rem auto;
            max-width: 1200px;
            border: none;
            text-align: center;
            /* Add this */
        }

        .course-stats h2 {
            color: var(--primary-color);
            font-size: 2rem;
            margin: 0 auto 2rem;
            /* Modified margin */
            position: relative;
            padding-bottom: 1rem;
            max-width: 600px;
            /* Optional: control maximum width */
        }

        .course-stats h2::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background: var(--accent-color);
            border-radius: 2px;
        }

        .course-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            padding: 2rem 0;
        }

        .course-card {
            background: var(--primary-color);
            padding: 2rem;
            border-radius: 15px;
            text-align: center;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            border: none;
            box-shadow: var(--shadow);
        }

        .course-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, var(--accent-color), var(--success-color));
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .course-card:hover::before {
            opacity: 1;
        }

        .course-card:hover {
            transform: translateY(-10px);
        }

        .course-card i {
            font-size: 3rem;
            color: var(--text-light);
            position: relative;
            z-index: 1;
        }

        .course-card span {
            display: block;
            margin-top: 1rem;
            font-size: 1.2rem;
            font-weight: 500;
            color: var(--text-light);
            position: relative;
            z-index: 1;
        }

        @media (max-width: 768px) {
            body {
                padding: 1rem;
            }

            header h1 {
                font-size: 2rem;
            }

            .course-stats {
                padding: 2rem;
            }

            .course-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <header>
        <h1>Welcome To Admin Evergreen Park Panel</h1>
        <nav>
            <a href="login.php">Login</a>
            <a href="forgot.php">Forgot Password</a>
            <!-- <?php if (isset($_SESSION['admin'])): ?>
                <a href="dashboard.php" class="dashboard-btn">Dashboard</a>
            <?php endif; ?> -->
        </nav>
    </header>

    <div class="course-stats">
        <h2>Welcome to the Admin Panel</h2>
        <div class="course-grid">
            <a href="login.php" class="course-card">
                <i class="fa fa-sign-in-alt"></i>
                <span>Login</span>
            </a>
            <a href="forgot.php" class="course-card">
                <i class="fa fa-key"></i>
                <span>Forgot Password</span>
            </a>
        </div>
    </div>
    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
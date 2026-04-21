<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// Delete review if requested
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $conn->query("DELETE FROM reviews WHERE id = $delete_id");
    header("Location: admin_review.php");
    exit();
}

// Fetch all reviews
$result = $conn->query("SELECT * FROM reviews ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Add Favicon -->
    <link rel="icon" type="image/png" href="../<?php echo htmlspecialchars($settings['site_logo']); ?>">
    <link rel="stylesheet" href="../assets/css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Reviews - <?php echo htmlspecialchars($settings['site_name']); ?></title>
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #34495e;
            --accent-color: #3498db;
            --danger-color: #e74c3c;
            --text-light: #ecf0f1;
            --text-dark: #2c3e50;
            --shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            margin: 0;
            padding: 2rem;
            min-height: 100vh;
        }

        h1 {
            color: var(--primary-color);
            font-size: 2.2rem;
            margin-bottom: 2rem;
            position: relative;
            padding-bottom: 1rem;
            text-align: center;
        }

        h1::after {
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

        .review-container {
            background: white;
            padding: 1.5rem;
            border-radius: 15px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05);
            max-width: 700px;
            margin: 1.5rem auto;
            text-align: left;
            transition: var(--transition);
        }

        .review-container:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }

        .review-container h3 {
            margin: 0;
            color: var(--primary-color);
            font-size: 1.3rem;
            font-weight: 600;
        }

        .rating {
            color: #ffd700;
            font-size: 1.2rem;
            margin: 0.5rem 0;
        }

        .comment {
            margin: 1rem 0;
            color: var(--text-dark);
            line-height: 1.6;
            font-size: 1rem;
        }

        .review-time {
            font-size: 0.9rem;
            color: #718096;
            margin-bottom: 0.5rem;
        }

        .delete-btn {
            background-color: var(--danger-color);
            color: white;
            padding: 0.5rem 1rem;
            text-decoration: none;
            border-radius: 8px;
            font-size: 0.9rem;
            display: inline-block;
            margin-top: 0.5rem;
            transition: var(--transition);
        }

        .delete-btn:hover {
            background-color: #c0392b;
            color: white;
            transform: translateY(-2px);
        }

        .home-btn {
            background-color: var(--accent-color);
            color: white;
            padding: 0.8rem 1.5rem;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 500;
            transition: var(--transition);
            margin: 0;
        }

        .back-btn,
        .download-btn {
            display: inline-block;
            padding: 0.8rem 1.5rem;
            background: var(--accent-color);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 500;
            transition: var(--transition);
            margin: 0.5rem;
        }

        .back-btn:hover,
        .download-btn:hover {
            background: #2980b9;
            transform: translateY(-2px);
            color: white;
        }

        .back-btn,
        .download-btn {
            padding: 0.6rem 1.2rem;
        }

        .home-btn:hover {
            background-color: #2980b9;
            color: white;
            transform: translateY(-2px);
        }

        .no-reviews {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            text-align: center;
            color: var(--text-dark);
            max-width: 700px;
            margin: 2rem auto;
            box-shadow: var(--shadow);
        }

        @media (max-width: 768px) {
            body {
                padding: 1rem;
            }

            h1 {
                font-size: 1.8rem;
            }

            .review-container {
                margin: 1rem auto;
                padding: 1rem;
            }
        }
    </style>
</head>

<body>
    <div style="display: flex; align-items: center; margin-bottom: 1rem;">
        <a href="dashboard.php" class="back-btn" style="margin-right: auto;">🏠 Home</a>
        <h1 style="margin: 0; flex-grow: 1; text-align: center;">Admin - View Public Reviews</h1>
        <div style="width: 90px; text-align: right; color: var(--primary-color); font-weight: 500;">
            Total: <?php echo $result->num_rows; ?>
        </div>
    </div>

    <?php
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo '<div class="review-container">';
            echo '<h3>' . htmlspecialchars($row['name']) . '</h3>';
            echo '<div class="rating">' . str_repeat('★', $row['rating']) . str_repeat('☆', 5 - $row['rating']) . '</div>';
            echo '<p class="comment">' . nl2br(htmlspecialchars($row['comment'])) . '</p>';
            echo '<p class="review-time">Reviewed on: ' . date('d-m-Y H:i:s', strtotime($row['created_at'])) . '</p>';
            echo '<a href="?delete_id=' . $row['id'] . '" class="delete-btn" onclick="return confirm(\'Are you sure you want to delete this review?\');">Delete</a>';
            echo '</div>';
        }
    } else {
        echo "<p>No reviews yet.</p>";
    }

    $conn->close();
    ?>
    <!-- Remove this line -->
    <!-- <a href="dashboard.php" class="home-btn">🏠 Home</a> -->
    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
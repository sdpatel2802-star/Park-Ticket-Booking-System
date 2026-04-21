<?php
require_once 'config.php';
session_start();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $rating = intval($_POST['rating']);
    $comment = htmlspecialchars($_POST['comment']);

    if (!empty($name) && !empty($email) && !empty($comment) && ($rating >= 1 && $rating <= 5)) {
        $stmt = $conn->prepare("INSERT INTO reviews (name, email, rating, comment) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssis", $name, $email, $rating, $comment);
        if ($stmt->execute()) {
            echo "<script>alert('Review submitted successfully!');</script>";
        } else {
            echo "<script>alert('Error submitting review.');</script>";
        }
        $stmt->close();
    } else {
        echo "<script>alert('Please fill in all fields correctly.');</script>";
    }
}

// Fetch all reviews
$result = $conn->query("SELECT * FROM reviews ORDER BY created_at DESC");

// Get rating distribution
$ratingCounts = array_fill(1, 5, 0); // Initialize with 0 for 1-5 stars
$totalReviews = 0;

$ratingQuery = $conn->query("SELECT rating, COUNT(*) as count FROM reviews GROUP BY rating");
while ($row = $ratingQuery->fetch_assoc()) {
    $ratingCounts[$row['rating']] = $row['count'];
    $totalReviews += $row['count'];
}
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
    <title>Park Reviews - <?php echo htmlspecialchars($settings['site_name']); ?></title>
    <style>
        :root {
            --primary-color: #1b4332;    /* Deeper forest green */
            --secondary-color: #2d6a4f;   /* Medium forest green */
            --accent-color: #74c69d;      /* Light sage green */
            --text-light: #ffffff;
            --background: #f8f9fa;        /* Light background */
            --card-bg: rgba(255, 255, 255, 0.95);
            --star-color: #f1c40f;        /* Star rating color */
            --error-color: #e74c3c;       /* Error messages */
            --success-color: #2ecc71;     /* Success messages */
        }

        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;  /* Changed to match the image's background color */
            line-height: 1.6;
            color: #333;
        }

        /* Header Styles */
        header {
            background: linear-gradient(135deg, var(--primary-color), #2b5876);
            color: var(--text-light);
            padding: 2rem 0;
            text-align: center;
            position: relative;
            overflow: hidden;
            margin-bottom: 3rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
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
            z-index: 0;
        }

        header h1 {
            color: var(--text-light);
            font-size: 2.8rem;
            margin: 0 0 1rem 0;
            position: relative;
            z-index: 1;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
        }

        /* Navigation Styles */
        nav {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            padding: 1rem;
            border-radius: 15px;
            margin: 1rem auto;
            max-width: 90%;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        nav a {
            color: var(--text-light);
            text-decoration: none;
            padding: 0.8rem 1.5rem;
            border-radius: 25px;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.1);
            margin: 0 0.3rem;
            font-weight: 500;
            letter-spacing: 0.5px;
        }

        nav a:hover {
            background: var(--secondary-color);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        nav a.active {
            background: var(--accent-color);
            color: var(--primary-color);
            font-weight: 600;
        }

        /* Main Content Styles */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        /* Form Styles */
        form {
            background: #ffffff;  /* Changed to white */
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            max-width: 500px;
            margin: 2rem auto;
            border: none;
        }

        label {
            color: var(--secondary-color);
            font-weight: 600;
            display: block;
            margin-top: 1.5rem;
            margin-bottom: 0.5rem;
        }

        input,
        textarea {
            width: 100%;
            padding: 1rem;
            margin-top: 0.5rem;
            border: 2px solid rgba(45, 106, 79, 0.1);
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.9);
        }

        input:focus,
        textarea:focus {
            border-color: var(--accent-color);
            outline: none;
            box-shadow: 0 0 0 3px rgba(116, 198, 157, 0.2);
            transform: translateY(-2px);
        }

        input[type="submit"] {
            background: var(--accent-color);
            color: var(--text-light);
            border: none;
            padding: 1rem 2rem;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
            margin-top: 2rem;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        input[type="submit"]:hover {
            background: var(--secondary-color);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(45, 106, 79, 0.2);
        }

        /* Star Rating Styles */
        .star-rating {
            direction: rtl;
            display: inline-flex;
            margin: 1rem 0;
            gap: 0.5rem;
        }

        .star-rating input {
            display: none;
        }

        .star-rating label {
            font-size: 2.5rem;
            color: #e1e8ed;
            cursor: pointer;
            transition: all 0.3s ease;
            margin: 0;
        }

        .star-rating input:checked ~ label,
        .star-rating label:hover,
        .star-rating label:hover ~ label {
            color: var(--star-color);
            transform: scale(1.1);
            text-shadow: 0 0 10px rgba(241, 196, 15, 0.5);
        }

        /* Review Container Styles */
        .review-container {
            background: #ffffff;  /* Changed to white */
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            max-width: 700px;
            margin: 2rem auto;
            transition: all 0.3s ease;
            border: none;
        }

        .review-container:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
        }

        .review-container h3 {
            color: var(--primary-color);
            margin: 0;
            font-size: 1.4rem;
            border-bottom: 2px solid rgba(45, 106, 79, 0.1);
            padding-bottom: 0.5rem;
        }

        .rating {
            font-size: 1.5rem;
            color: var(--star-color);
            margin: 1rem 0;
            display: flex;
            align-items: center;
            gap: 0.2rem;
        }

        .comment {
            color: var(--secondary-color);
            line-height: 1.8;
            margin: 1rem 0;
            padding: 1rem;
            background: rgba(255, 255, 255, 0.5);
            border-radius: 10px;
        }

        .review-time {
            font-size: 0.9rem;
            color: #95a5a6;
            margin-top: 1rem;
            text-align: right;
            font-style: italic;
        }

        /* Progress Bar Styles */
        .progress {
            height: 1.5rem;
            background-color: rgba(45, 106, 79, 0.1);
            border-radius: 1rem;
            overflow: hidden;
            margin-top: 0.5rem;
        }

        .progress-bar {
            background: linear-gradient(45deg, var(--star-color), #f39c12);
            transition: width 0.6s ease;
            border-radius: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-light);
            font-weight: 600;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.2);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            header {
                padding: 1.5rem 0;
            }

            header h1 {
                font-size: 2rem;
            }

            nav {
                padding: 0.8rem;
                margin: 0.5rem auto;
                overflow-x: auto;
                justify-content: flex-start;
            }

            nav a {
                padding: 0.6rem 1.2rem;
                font-size: 0.9rem;
            }

            form,
            .review-container {
                margin: 1rem;
                padding: 1.5rem;
            }

            .star-rating label {
                font-size: 2rem;
            }

            input[type="submit"] {
                padding: 0.8rem 1.5rem;
                font-size: 0.9rem;
            }
        }

        /* Animation Keyframes */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .review-container {
            animation: fadeIn 0.6s ease-out;
        }
        
        /* Add these styles to your existing CSS */
h2 {
    text-align: center;
    color: var(--primary-color);
    margin: 3rem 0 2rem;
    font-size: 2rem;
}

.home-button-container {
    text-align: center;
    margin-top: 2rem;
}

.home-btn {
    display: inline-block;
    background: var(--primary-color);
    color: var(--text-light);
    padding: 0.8rem 1.5rem;
    text-decoration: none;
    border-radius: 8px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.home-btn:hover {
    background: var(--secondary-color);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(45, 106, 79, 0.2);
}

/* Update the existing h1 styles */
h1 {
    text-align: center;
    color: var(--primary-color);
    font-size: 2.5rem;
    margin: 2rem 0;
    position: relative;
}

/* Style for no reviews message */
.no-reviews {
    text-align: center;
    color: var(--secondary-color);
    font-size: 1.2rem;
    margin: 2rem 0;
}
    </style>
</head>
<body>
    <header>
        <h1>Park Reviews</h1>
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

    <h1>Park Reviews</h1>
    <p style="text-align:center; font-size:1.2rem; color: var(--secondary-color); margin-top:-1rem;">
        Total Reviews: <strong><?= $totalReviews ?></strong>
    </p>

    <?php if ($totalReviews > 0): ?>
        <div class="container mb-4" style="max-width: 700px; margin: auto;">
            <h4 style="color: var(--primary-color); margin-bottom: 1rem;">Rating Distribution</h4>
            <?php
            for ($i = 5; $i >= 1; $i--) {
                $count = $ratingCounts[$i];
                $percentage = round(($count / $totalReviews) * 100);
                echo '
            <div class="mb-2">
                <strong>' . $i . ' Star</strong>
                <div class="progress">
                    <div class="progress-bar bg-warning" role="progressbar" style="width: ' . $percentage . '%;" aria-valuenow="' . $percentage . '" aria-valuemin="0" aria-valuemax="100">
                        ' . $percentage . '%
                    </div>
                </div>
            </div>';
            }
            ?>
        </div>
    <?php endif; ?>

    <form action="review.php" method="post">
        <label for="name">Name:</label>
        <input type="text" name="name" id="name" required>

        <label for="email">Email:</label>
        <input type="email" name="email" id="email" required>

        <label for="rating">Rating:</label>
        <div class="star-rating">
            <input id="star-5" type="radio" name="rating" value="5" required />
            <label for="star-5">★</label>
            <input id="star-4" type="radio" name="rating" value="4" />
            <label for="star-4">★</label>
            <input id="star-3" type="radio" name="rating" value="3" />
            <label for="star-3">★</label>
            <input id="star-2" type="radio" name="rating" value="2" />
            <label for="star-2">★</label>
            <input id="star-1" type="radio" name="rating" value="1" />
            <label for="star-1">★</label>
        </div>

        <label for="comment">Review:</label>
        <textarea name="comment" id="comment" rows="4" required></textarea>

        <input type="submit" value="Submit Review">

        <div class="home-button-container">
            <a href="index.php" class="home-btn">🏠 Home</a>
        </div>
    </form>

    <h2>Visitor Reviews</h2>

    <?php
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo '<div class="review-container">';
            echo '<h3>' . htmlspecialchars($row['name']) . '</h3>';
            echo '<p>Email: ' . htmlspecialchars($row['email']) . '</p>';
            echo '<div class="rating">' . str_repeat('★', $row['rating']) . str_repeat('☆', 5 - $row['rating']) . '</div>';
            echo '<p class="comment">' . nl2br(htmlspecialchars($row['comment'])) . '</p>';
            echo '<p class="review-time">Reviewed on: ' . $row['created_at'] . '</p>';
            echo '</div>';
        }
    } else {
        echo '<p class="no-reviews">No reviews yet. Be the first to review!</p>';
    }

    $conn->close();
    ?>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
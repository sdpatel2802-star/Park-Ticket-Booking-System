<?php
require_once 'config.php';
session_start();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $message = trim($_POST['message']);

    if (!empty($name) && !empty($email) && !empty($message)) {
        $stmt = $conn->prepare("INSERT INTO suggestions (name, email, message) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $message);

        if ($stmt->execute()) {
            $_SESSION['success'] = "Thank you! Your suggestion has been submitted.";
        } else {
            $_SESSION['error'] = "Failed to submit your suggestion.";
        }

        $stmt->close();
    } else {
        $_SESSION['error'] = "All fields are required!";
    }

    header("Location: suggestion.php");
    exit();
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
    <title>Suggestion Box - <?php echo htmlspecialchars($settings['site_name']); ?></title>
        <style>
        :root {
            --primary-color: #2d5a27;    /* Dark forest green */
            --secondary-color: #1b4332;   /* Deep forest green */
            --accent-color: #40916c;      /* Sage green */
            --text-light: #f1f8e9;        /* Light leaf color */
            --background: #e9f5db;        /* Pale nature green */
        }

        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 2rem;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            box-sizing: border-box;
            color: #2d3748;
            position: relative;
            overflow: hidden;
        }

        /* Modify tree background for better visibility */
        body::before {
            content: '🌳';
            position: fixed;
            font-size: 20rem;
            opacity: 0.15;
            z-index: 0;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            pointer-events: none;
            filter: brightness(0.8);
        }

        .container {
            background: rgba(255, 255, 255, 0.98);
            padding: 2.5rem;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
            width: 100%;
            max-width: 500px;
            border: 2px solid var(--accent-color);
            position: relative;
            z-index: 1;
            backdrop-filter: blur(10px);
            animation: float 4s ease-in-out infinite;
        }

        @keyframes float {
            0% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-15px);
            }
            100% {
                transform: translateY(0px);
            }
        }

        /* Remove duplicate leaf class definition and keep only one */
        .leaf {
            position: fixed;
            font-size: 1.5rem;
            opacity: 0.2;
            z-index: 0;
            animation: falling 15s linear infinite;
            pointer-events: none;
            filter: brightness(0.9);
        }

        /* Rest of the existing styles remain the same */
        .container::before,
        .container::after {
            display: none;
        }

        /* Add leaf decorations */
        .leaf {
            position: fixed;
            font-size: 2rem;
            opacity: 0.3;
            z-index: 0;
            animation: falling 10s linear infinite;
            pointer-events: none;
        }

        .leaf:nth-child(1) { content: '🍃'; left: 10%; animation-delay: 0s; }
        .leaf:nth-child(2) { content: '🌿'; left: 30%; animation-delay: 2s; }
        .leaf:nth-child(3) { content: '🍂'; left: 50%; animation-delay: 4s; }
        .leaf:nth-child(4) { content: '🍃'; left: 70%; animation-delay: 6s; }
        .leaf:nth-child(5) { content: '🌿'; left: 90%; animation-delay: 8s; }

        @keyframes falling {
            0% {
                top: -10%;
                transform: translateX(0) rotate(0deg);
            }
            100% {
                top: 110%;
                transform: translateX(100px) rotate(360deg);
            }
        }

        h2 {
            color: var(--primary-color);
            font-size: 2rem;
            margin-bottom: 1.5rem;
            text-align: center;
            position: relative;
            padding-bottom: 1rem;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
        }

        h2::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: var(--accent-color);
            border-radius: 2px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .form-label {
            color: var(--secondary-color);
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .form-control {
            border: 2px solid #b7e4c7;
            border-radius: 8px;
            padding: 0.8rem;
            transition: all 0.3s ease;
            background-color: rgba(255, 255, 255, 0.9);
        }

        .form-control:focus {
            border-color: var(--accent-color);
            box-shadow: 0 0 0 3px rgba(64, 145, 108, 0.2);
            background-color: white;
        }

        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }

        .btn {
            padding: 0.8rem 1.5rem;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-primary {
            background: var(--accent-color);
            border: none;
            color: white;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .btn-primary:hover {
            background: var(--primary-color);
            transform: translateY(-2px);
            box-shadow: 0 6px 8px rgba(0, 0, 0, 0.2);
        }

        .btn-secondary {
            background: var(--secondary-color);
            border: none;
            color: var(--text-light);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .btn-secondary:hover {
            background: #15372a;
            color: var(--text-light);
            transform: translateY(-2px);
            box-shadow: 0 6px 8px rgba(0, 0, 0, 0.2);
        }

        .alert {
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1.5rem;
            border: none;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border-left: 4px solid #28a745;
        }

        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border-left: 4px solid #dc3545;
        }

        @media (max-width: 768px) {
            body {
                padding: 1rem;
            }

            .container {
                padding: 1.5rem;
            }

            h2 {
                font-size: 1.8rem;
            }
        }

        /* Add decorative elements */
        .container::before {
            content: '🌳';
            position: absolute;
            top: -20px;
            left: -20px;
            font-size: 2rem;
            opacity: 0.8;
        }

        .container::after {
            content: '🌿';
            position: absolute;
            bottom: -20px;
            right: -20px;
            font-size: 2rem;
            opacity: 0.8;
        }
    </style>
</head>

<body>
    <div class="leaf">🍃</div>
    <div class="leaf">🌿</div>
    <div class="leaf">🍂</div>
    <div class="leaf">🍃</div>
    <div class="leaf">🌿</div>

    <div class="container">
        <h2 class="text-center">Suggestion Box</h2>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?php echo $_SESSION['success']; ?></div>
            <?php unset($_SESSION['success']); ?>
        <?php elseif (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger"><?php echo $_SESSION['error']; ?></div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Name:</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email:</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Suggestion:</label>
                <textarea name="message" class="form-control" rows="4" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary w-100">Submit Suggestion</button>
        </form>

        <div class="text-center mt-3">
            <a href="index.php" class="btn btn-secondary">🏠 Home</a>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
<?php
session_start();
require_once '../config.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Fetch employee details
    $stmt = $conn->prepare("SELECT id, username, password FROM employee WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['employee'] = $row['id'];
            $_SESSION['employee_username'] = $row['username'];
            header("Location: employee_panel.php"); // Redirect after login
            exit();
        } else {
            $message = '<div class="alert alert-danger">Invalid credentials!</div>';
        }
    } else {
        $message = '<div class="alert alert-danger">User not found!</div>';
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- Add Favicon -->
    <link rel="icon" type="image/png" href="../<?php echo htmlspecialchars($settings['site_logo']); ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Login - <?php echo htmlspecialchars($settings['site_name']); ?></title>
    <style>
        :root {
            --primary-color: #1b4332;
            /* Deep forest green */
            --secondary-color: #2d6a4f;
            /* Medium forest green */
            --accent-color: #40916c;
            /* Light forest green */
            --success-color: #52b788;
            /* Mint green */
            --danger-color: #d62828;
            /* Warm red */
            --text-light: #f8f9fa;
            --shadow: 0 2px 10px rgba(0, 0, 0, 0.15);
        }

        /* Animated Background */
        body {
            font-family: 'Poppins', 'SF Pro Display', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
            background: linear-gradient(135deg, #1b4332 0%, #2d6a4f 100%);
            min-height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        /* Floating Leaves Animation */
        body::before {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            background-image:
                url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%2340916c' opacity='0.1'%3E%3Cpath d='M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5-10-5-10 5z'/%3E%3C/svg%3E");
            animation: floatingLeaves 20s linear infinite;
            pointer-events: none;
        }

        @keyframes floatingLeaves {
            0% {
                background-position: 0 0;
            }

            100% {
                background-position: 100px 100px;
            }
        }

        .container {
            width: 400px;
            background: rgba(255, 255, 255, 0.9);
            padding: 2.5rem;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            text-align: center;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            position: relative;
            overflow: hidden;
            z-index: 1;
            animation: containerFloat 3s ease-in-out infinite;
        }

        @keyframes containerFloat {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        .logo {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 50%;
            margin-bottom: 1.5rem;
            border: 3px solid var(--accent-color);
            padding: 3px;
            box-shadow: 0 0 20px rgba(64, 145, 108, 0.3);
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.9);
            position: relative;
            z-index: 2;
        }

        .logo::before {
            content: '';
            position: absolute;
            top: -5px;
            left: -5px;
            right: -5px;
            bottom: -5px;
            background: linear-gradient(45deg, var(--accent-color), var(--secondary-color));
            border-radius: 50%;
            z-index: -1;
            opacity: 0.5;
            transition: all 0.3s ease;
        }

        .logo:hover {
            transform: scale(1.05) rotate(5deg);
            box-shadow: 0 0 30px rgba(64, 145, 108, 0.4);
        }

        .logo:hover::before {
            opacity: 0.8;
            transform: scale(1.1);
        }

        .input-container {
            position: relative;
            margin-bottom: 1.5rem;
            transform-origin: center;
            transition: all 0.3s ease;
        }

        /* Enhanced Input Icons */
        .input-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--accent-color);
            font-size: 1.2rem;
            transition: all 0.3s ease;
            z-index: 2;
        }

        .input-container:hover .input-icon {
            transform: translateY(-50%) scale(1.1);
            color: var(--primary-color);
        }

        .eye-icon {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--accent-color);
            cursor: pointer;
            transition: all 0.3s ease;
            z-index: 2;
        }

        .eye-icon:hover {
            color: var(--primary-color);
            transform: translateY(-50%) scale(1.1);
        }

        /* Enhanced Additional Links */
        .additional-links {
            margin-top: 1.5rem;
            display: flex;
            justify-content: space-around;
            align-items: center;
            gap: 1rem;
        }

        .login-link {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            background: rgba(64, 145, 108, 0.1);
            transition: all 0.3s ease;
        }

        .login-link:hover {
            background: rgba(64, 145, 108, 0.2);
            transform: translateY(-2px);
        }

        .login-link i {
            font-size: 1.1rem;
            transition: all 0.3s ease;
        }

        .login-link:hover i {
            transform: rotate(15deg);
        }

        .login-container {
            width: 400px;
            background: rgba(255, 255, 255, 0.95);
            padding: 3rem;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2),
                        0 0 0 1px rgba(255, 255, 255, 0.1),
                        inset 0 0 15px rgba(255, 255, 255, 0.2);
            text-align: center;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            position: relative;
            overflow: hidden;
            z-index: 1;
            animation: containerFloat 3s ease-in-out infinite;
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.95), rgba(255, 255, 255, 0.85));
        }

        .login-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, 
                rgba(64, 145, 108, 0.1) 0%,
                rgba(255, 255, 255, 0.1) 100%);
            border-radius: 20px;
            z-index: -1;
        }

        .login-container::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            right: -50%;
            bottom: -50%;
            background: linear-gradient(
                to bottom right,
                rgba(255, 255, 255, 0.2) 0%,
                rgba(255, 255, 255, 0.05) 40%,
                transparent 100%
            );
            transform: rotate(-45deg);
            z-index: -1;
        }

        .login-container:hover {
            transform: translateY(-10px) scale(1.01);
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.3),
                        0 0 0 2px rgba(255, 255, 255, 0.2),
                        inset 0 0 20px rgba(255, 255, 255, 0.3);
        }

        /* Add these new styles for input fields */
        .form-control {
            background: rgba(255, 255, 255, 0.9);
            border: 2px solid rgba(64, 145, 108, 0.2);
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.05);
            backdrop-filter: blur(5px);
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 1);
            border-color: var(--accent-color);
            box-shadow: 0 0 15px rgba(64, 145, 108, 0.2),
                        inset 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        /* Enhanced button styles */
        .btn-login {
            background: linear-gradient(135deg, var(--accent-color), var(--secondary-color));
            border: none;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            position: relative;
            overflow: hidden;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
        }

        input {
            width: 100%;
            padding: 1rem 1.5rem 1rem 3rem;
            border: 2px solid rgba(64, 145, 108, 0.2);
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.9);
            box-sizing: border-box;
        }

        input:focus {
            border-color: var(--accent-color);
            outline: none;
            box-shadow: 0 0 15px rgba(64, 145, 108, 0.2);
            transform: translateY(-2px);
        }

        .button-group {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 1.5rem;
            gap: 1rem;
        }

        .forgot-btn, .home-btn {
            padding: 0.8rem 1.5rem;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            position: relative;
            overflow: hidden;
            flex: 1;
            text-align: center;
            justify-content: center;
        }

        .forgot-btn {
            background: rgba(64, 145, 108, 0.1);
            color: var(--accent-color);
            border: 2px solid transparent;
        }

        .home-btn {
            background: linear-gradient(135deg, var(--accent-color), var(--secondary-color));
            color: white;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .forgot-btn:hover, .home-btn:hover {
            transform: translateY(-2px);
            text-decoration: none;
        }

        .forgot-btn:hover {
            background: rgba(64, 145, 108, 0.2);
            border-color: var(--accent-color);
            color: var(--accent-color);
        }

        .home-btn:hover {
            background: linear-gradient(135deg, var(--secondary-color), var(--accent-color));
            color: white;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
        }

        .forgot-btn::before, .home-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg,
                transparent,
                rgba(255, 255, 255, 0.2),
                transparent);
            transition: 0.5s;
        }

        .forgot-btn:hover::before, .home-btn:hover::before {
            left: 100%;
        }

        button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg,
                    transparent,
                    rgba(255, 255, 255, 0.2),
                    transparent);
            transition: 0.5s;
        }

        button:hover::before {
            left: 100%;
        }

        button:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        .login-link {
            color: var(--accent-color);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            display: inline-block;
            position: relative;
        }

        .login-link::after {
            content: '';
            position: absolute;
            width: 100%;
            height: 2px;
            bottom: -2px;
            left: 0;
            background-color: var(--accent-color);
            transform: scaleX(0);
            transform-origin: right;
            transition: transform 0.3s ease;
        }

        .login-link:hover::after {
            transform: scaleX(1);
            transform-origin: left;
        }

        .alert {
            background: var(--danger-color);
            color: white;
            padding: 1rem;
            margin-bottom: 1.5rem;
            border-radius: 10px;
            font-weight: 500;
            animation: shake 0.5s ease-in-out;
        }

        @keyframes shake {

            0%,
            100% {
                transform: translateX(0);
            }

            25% {
                transform: translateX(-10px);
            }

            75% {
                transform: translateX(10px);
            }
        }

        /* Nature-themed decorative elements */
        .nature-element {
            position: absolute;
            pointer-events: none;
            opacity: 0.1;
        }

        .leaf-1 {
            top: 10%;
            left: 10%;
            animation: float 6s infinite;
        }

        .leaf-2 {
            top: 20%;
            right: 10%;
            animation: float 8s infinite;
        }

        .leaf-3 {
            bottom: 10%;
            left: 15%;
            animation: float 7s infinite;
        }

        .leaf-4 {
            bottom: 20%;
            right: 15%;
            animation: float 9s infinite;
        }

        @keyframes float {

            0%,
            100% {
                transform: translate(0, 0) rotate(0deg);
            }

            50% {
                transform: translate(10px, -10px) rotate(10deg);
            }
        }
    </style>
</head>

<body>
    <div class="login-container">
        <!-- Logo -->
        <img src="../<?php echo htmlspecialchars($settings['site_logo']); ?>" alt="Logo" class="logo">

        <h2 class="mb-3">Employee Login</h2>
        <?php echo $message; ?>
        <form method="POST" action="">
            <div class="mb-3">
                <input type="text" name="username" class="form-control" placeholder="Username" required>
            </div>
            <div class="mb-3 input-group">
                <input type="password" id="password" name="password" class="form-control" placeholder="Password"
                    required>
                <span class="input-group-text" onclick="togglePassword()">
                    <i id="eye-icon" class="fa fa-eye"></i>
                </span>
            </div>
            <button type="submit" class="btn btn-login w-100">Login</button>
        </form>
        <div class="button-group">
            <a href="forgot.php" class="forgot-btn">Forgot Password?</a>
            <a href="index.php" class="home-btn">🏠 Home</a>
        </div>
        <!-- <a href="index.php" class="home-btn">🏠 Home</a> -->
    </div>

    <script>
        function togglePassword() {
            var passField = document.getElementById("password");
            var eyeIcon = document.getElementById("eye-icon");
            if (passField.type === "password") {
                passField.type = "text";
                eyeIcon.classList.remove("fa-eye");
                eyeIcon.classList.add("fa-eye-slash");
            } else {
                passField.type = "password";
                eyeIcon.classList.remove("fa-eye-slash");
                eyeIcon.classList.add("fa-eye");
            }
        }
    </script>
</body>

</html>
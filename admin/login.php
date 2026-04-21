<?php
session_start();
require_once '../config.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT id, username, password, profile_image FROM admin WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['admin'] = $row['username'];
            $_SESSION['profile_image'] = $row['profile_image'];
            
            // Set success flag
            $_SESSION['login_success'] = true;
            
            // Return JSON response for AJAX
            echo json_encode(['success' => true, 'username' => $row['username']]);
            exit();
        } else {
            $message = '<div class="alert">Invalid credentials!</div>';
        }
    } else {
        $message = '<div class="alert">User not found!</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Montserrat:wght@600;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="icon" type="image/png" href="../<?php echo htmlspecialchars($settings['site_logo']); ?>">
    <link rel="stylesheet" href="../assets/css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - <?php echo htmlspecialchars($settings['site_name']); ?></title>
    <style>
        :root {
            --primary-color: #1b4332;    /* Deep forest green */
            --secondary-color: #2d6a4f;   /* Medium forest green */
            --accent-color: #40916c;      /* Light forest green */
            --success-color: #52b788;     /* Mint green */
            --danger-color: #d62828;      /* Warm red */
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
            0% { background-position: 0 0; }
            100% { background-position: 100px 100px; }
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
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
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
            transition: transform 0.3s ease;
        }

        .logo:hover {
            transform: scale(1.05);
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

        button {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, var(--accent-color), var(--secondary-color));
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 1rem;
            position: relative;
            overflow: hidden;
        }

        button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(
                90deg,
                transparent,
                rgba(255, 255, 255, 0.2),
                transparent
            );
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
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-10px); }
            75% { transform: translateX(10px); }
        }

        /* Nature-themed decorative elements */
        .nature-element {
            position: absolute;
            pointer-events: none;
            opacity: 0.1;
        }

        .leaf-1 { top: 10%; left: 10%; animation: float 6s infinite; }
        .leaf-2 { top: 20%; right: 10%; animation: float 8s infinite; }
        .leaf-3 { bottom: 10%; left: 15%; animation: float 7s infinite; }
        .leaf-4 { bottom: 20%; right: 15%; animation: float 9s infinite; }

        @keyframes float {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            50% { transform: translate(10px, -10px) rotate(10deg); }
        }
    </style>
</head>
<body>
    <!-- Add decorative elements -->
    <div class="nature-element leaf-1">🌿</div>
    <div class="nature-element leaf-2">🍃</div>
    <div class="nature-element leaf-3">🌱</div>
    <div class="nature-element leaf-4">🍂</div>

    <div class="container">
        <img src="../<?php echo htmlspecialchars($settings['site_logo']); ?>" alt="Admin Logo" class="logo">
        <h2>Admin Login</h2>
        <?php echo $message; ?>
        <form method="POST">
            <div class="input-container">
                <i class="fas fa-user input-icon"></i>
                <input type="text" name="username" placeholder="Username" required>
            </div>

            <div class="input-container">
                <i class="fas fa-lock input-icon"></i>
                <input type="password" id="password" name="password" placeholder="Password" required>
                <i class="fas fa-eye eye-icon" onclick="togglePassword()"></i>
            </div>

            <button type="submit">Sign In</button>
        </form>
        <div class="additional-links">
            <a class="login-link" href="forgot.php">
                <i class="fas fa-key"></i> Forgot Password
            </a>
            <a class="login-link" href="index.php">
                <i class="fas fa-home"></i> Back to Home
            </a>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.querySelector('.eye-icon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            }
        }
    </script>

    <!-- Add SweetAlert2 CSS -->
    <style>
        button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(
                90deg,
                transparent,
                rgba(255, 255, 255, 0.2),
                transparent
            );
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
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-10px); }
            75% { transform: translateX(10px); }
        }

        /* Nature-themed decorative elements */
        .nature-element {
            position: absolute;
            pointer-events: none;
            opacity: 0.1;
        }

        .leaf-1 { top: 10%; left: 10%; animation: float 6s infinite; }
        .leaf-2 { top: 20%; right: 10%; animation: float 8s infinite; }
        .leaf-3 { bottom: 10%; left: 15%; animation: float 7s infinite; }
        .leaf-4 { bottom: 20%; right: 15%; animation: float 9s infinite; }

        @keyframes float {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            50% { transform: translate(10px, -10px) rotate(10deg); }
        }
    </style>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.19/dist/sweetalert2.all.min.js"></script>
<script>
    document.querySelector('form').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        
        // Show loading state
        Swal.fire({
            title: 'Logging in...',
            text: 'Please wait while we verify your credentials',
            allowOutsideClick: false,
            showConfirmButton: false,
            didOpen: () => {
                Swal.showLoading();
            },
            background: 'rgba(255, 255, 255, 0.9)',
            backdrop: `rgba(27, 67, 50, 0.4)`
        });

        // Send AJAX request
        fetch('login.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                Swal.fire({
                    title: 'Welcome Back!',
                    text: `Successfully logged in as ${data.username}!`,
                    icon: 'success',
                    timer: 2000,
                    showConfirmButton: false,
                    background: 'rgba(255, 255, 255, 0.9)',
                    backdrop: `rgba(27, 67, 50, 0.4)`
                }).then(() => {
                    window.location.href = 'dashboard.php';
                });
            }
        })
        .catch(error => {
            Swal.fire({
                title: 'Error!',
                text: 'Invalid credentials!',
                icon: 'error',
                confirmButtonColor: '#40916c',
                background: 'rgba(255, 255, 255, 0.9)',
                backdrop: `rgba(27, 67, 50, 0.4)`
            });
        });
    });

    // Keep the existing password toggle function
    function togglePassword() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.querySelector('.eye-icon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>

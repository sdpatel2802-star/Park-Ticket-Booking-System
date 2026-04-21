<?php
require_once '../config.php';

if (isset($_POST['reset'])) {
    $email = $_POST['email'];
    $new_password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);

    // Check if email exists in employee table
    $check_query = $conn->prepare("SELECT id FROM employee WHERE email = ?");
    $check_query->bind_param("s", $email);
    $check_query->execute();
    $result = $check_query->get_result();

    if ($result->num_rows > 0) {
        // Email exists, update password
        $update_query = $conn->prepare("UPDATE employee SET password = ? WHERE email = ?");
        $update_query->bind_param("ss", $new_password, $email);

        if ($update_query->execute()) {
            echo "<div class='alert alert-success'>Password reset successful! <a href='login.php'>Login</a></div>";
        } else {
            echo "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
        }
        $update_query->close();
    } else {
        echo "<div class='alert alert-warning'>Email not found. Please check and try again.</div>";
    }

    $check_query->close();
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
    <title>Employee Forgot Password - <?php echo htmlspecialchars($settings['site_name']); ?></title>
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
        }

        body {
            font-family: 'Poppins', 'SF Pro Display', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            min-height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #1b4332 0%, #2d6a4f 100%);
            position: relative;
            overflow: hidden;
        }

        /* Animated Nature Background */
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

        .card {
            width: 100%;
            max-width: 400px;
            padding: 2.5rem;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.95);
            box-shadow:
                0 20px 40px rgba(0, 0, 0, 0.2),
                inset 0 0 100px rgba(255, 255, 255, 0.5);
            text-align: center;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            position: relative;
            overflow: hidden;
            z-index: 1;
            animation: cardFloat 3s ease-in-out infinite;
        }

        @keyframes cardFloat {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        h3 {
            font-family: 'Montserrat', sans-serif;
            color: var(--primary-color);
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 2rem;
            position: relative;
            padding-bottom: 1rem;
        }

        h3::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background: linear-gradient(to right, var(--accent-color), var(--secondary-color));
            border-radius: 3px;
        }

        .input-group {
            position: relative;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
        }

        .input-group .input-group-text {
            background: transparent;
            border: 2px solid rgba(64, 145, 108, 0.2);
            border-right: none;
            color: var(--accent-color);
            border-radius: 12px 0 0 12px;
            padding: 0.7rem 1rem;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 45px;
        }

        .input-group .input-group-text:last-child {
            border: 2px solid rgba(64, 145, 108, 0.2);
            border-left: none;
            border-radius: 0 12px 12px 0;
            cursor: pointer;
            margin: 0;
        }

        .input-group .input-group-text i {
            font-size: 1.1rem;
            line-height: 1;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .form-control {
            padding: 1rem 1.5rem 1rem 3rem;
            border: 2px solid rgba(64, 145, 108, 0.2);
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.9);
            font-family: 'Inter', sans-serif;
        }

        .form-control:focus {
            border-color: var(--accent-color);
            box-shadow: 0 0 15px rgba(64, 145, 108, 0.2);
            transform: translateY(-2px);
        }

        .input-group input {
            border-radius: 0 12px 12px 0;
        }

        .input-group input:first-of-type {
            border-radius: 0 12px 12px 0;
        }

        .input-group input:not(:last-child) {
            border-right: none;
        }

        .input-group:focus-within .input-group-text {
            border-color: var(--accent-color);
            color: var(--primary-color);
        }

        .input-group-text:hover {
            color: var(--primary-color);
            transform: translateY(-50%) scale(1.1);
        }

        .form-label {
            font-family: 'Inter', sans-serif;
            color: var(--primary-color);
            font-weight: 500;
            margin-bottom: 0.5rem;
            display: block;
            text-align: left;
        }

        .btn {
            font-family: 'Montserrat', sans-serif;
            font-weight: 600;
            letter-spacing: 0.5px;
            padding: 1rem;
            border-radius: 12px;
            transition: all 0.3s ease;
            text-transform: uppercase;
            position: relative;
            overflow: hidden;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--accent-color), var(--secondary-color));
            border: none;
            color: white;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .btn-primary::before {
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

        .btn-primary:hover::before {
            left: 100%;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        .btn-secondary {
            background: rgba(64, 145, 108, 0.1);
            border: none;
            color: var(--accent-color);
            margin-top: 1rem;
        }

        .btn-secondary:hover {
            background: rgba(64, 145, 108, 0.2);
            color: var(--primary-color);
            transform: translateY(-2px);
        }

        .alert {
            padding: 1rem 1.5rem;
            border-radius: 12px;
            font-weight: 500;
            margin: 1.5rem 0;
            animation: alertSlide 0.5s ease-out;
        }

        @keyframes alertSlide {
            from {
                transform: translateY(-20px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .alert-success {
            background: linear-gradient(to right, var(--success-color), #40916c);
            color: white;
            border: none;
        }

        .alert-danger {
            background: linear-gradient(to right, var(--danger-color), #e63946);
            color: white;
            border: none;
        }

        /* Nature Elements Animation */
        .nature-element {
            position: absolute;
            pointer-events: none;
            font-size: 2rem;
            opacity: 0.15;
            filter: blur(1px);
            z-index: 0;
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

        /* ... existing code ... */

        .container {
            width: 100%;
            max-width: 400px;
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
            margin: 2rem auto;
        }

        .container::before {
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

        .container::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            right: -50%;
            bottom: -50%;
            background: linear-gradient(to bottom right,
                    rgba(255, 255, 255, 0.2) 0%,
                    rgba(255, 255, 255, 0.05) 40%,
                    transparent 100%);
            transform: rotate(-45deg);
            z-index: -1;
        }

        .container:hover {
            transform: translateY(-5px);
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.3),
                0 0 0 2px rgba(255, 255, 255, 0.2),
                inset 0 0 20px rgba(255, 255, 255, 0.3);
        }

        h2 {
            color: var(--primary-color);
            font-size: 2.2rem;
            margin-bottom: 2rem;
            position: relative;
            padding-bottom: 1rem;
            font-weight: 700;
        }

        h2::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: linear-gradient(to right, var(--accent-color), var(--success-color));
            border-radius: 2px;
        }

        /* ... existing code ... */
    </style>
</head>

<body>
    <div class="container">
        <h2 class="text-center">Reset Employee Password</h2>
        <form method="POST">
            <div class="mb-3">
                <label for="email" class="form-label">Email:</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fas fa-envelope"></i>
                    </span>
                    <input type="email" name="email" class="form-control" required>
                </div>
            </div>
            <div class="mb-3">
                <label for="new_password" class="form-label">New Password:</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fas fa-lock"></i>
                    </span>
                    <input type="password" id="password" name="new_password" class="form-control" required>
                    <span class="input-group-text" onclick="togglePassword()">
                        <i id="eye-icon" class="fa fa-eye"></i>
                    </span>
                </div>
            </div>
            <button type="submit" name="reset" class="btn btn-primary w-100">Reset Password</button>
        </form>
        <div class="text-center mt-3">
            <a href="employee_panel.php" class="btn btn-secondary">🏠 Home</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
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
<?php
session_start();
require_once '../config.php';

if (isset($_POST['reset'])) {
    $email = trim($_POST['email']);
    $new_password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);

    // First check if email exists
    $check_email = $conn->prepare("SELECT id FROM admin WHERE email = ?");
    $check_email->bind_param("s", $email);
    $check_email->execute();
    $result = $check_email->get_result();

    if ($result->num_rows > 0) {
        // Email exists, proceed with update
        $update_stmt = $conn->prepare("UPDATE admin SET password = ? WHERE email = ?");
        $update_stmt->bind_param("ss", $new_password, $email);
        
        if ($update_stmt->execute()) {
            $_SESSION['password_reset'] = true;
        } else {
            $_SESSION['reset_error'] = "Failed to update password. Please try again.";
        }
        $update_stmt->close();
    } else {
        $_SESSION['reset_error'] = "Email address not found.";
    }
    $check_email->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Montserrat:wght@600;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="../<?php echo htmlspecialchars($settings['site_logo']); ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - <?php echo htmlspecialchars($settings['site_name']); ?></title>
    <style>
        :root {
            --primary-color: #1b4332;    /* Deep forest green */
            --secondary-color: #2d6a4f;   /* Medium forest green */
            --accent-color: #40916c;      /* Light forest green */
            --success-color: #52b788;     /* Mint green */
            --danger-color: #d62828;      /* Warm red */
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
            0% { background-position: 0 0; }
            100% { background-position: 100px 100px; }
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
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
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

        .input-group-text {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            color: var(--accent-color);
            cursor: pointer;
            transition: all 0.3s ease;
            z-index: 2;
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
            background: linear-gradient(
                90deg,
                transparent,
                rgba(255, 255, 255, 0.2),
                transparent
            );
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

        .leaf-1 { top: 10%; left: 10%; animation: float 6s infinite; }
        .leaf-2 { top: 20%; right: 10%; animation: float 8s infinite; }
        .leaf-3 { bottom: 10%; left: 15%; animation: float 7s infinite; }
        .leaf-4 { bottom: 20%; right: 15%; animation: float 9s infinite; }

        @keyframes float {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            50% { transform: translate(10px, -10px) rotate(10deg); }
        }
    </style>
    <!-- Add SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.19/dist/sweetalert2.min.css">
    <style>
        :root {
            --primary-color: #1b4332;    /* Deep forest green */
            --secondary-color: #2d6a4f;   /* Medium forest green */
            --accent-color: #40916c;      /* Light forest green */
            --success-color: #52b788;     /* Mint green */
            --danger-color: #d62828;      /* Warm red */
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
            0% { background-position: 0 0; }
            100% { background-position: 100px 100px; }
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
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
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

        .input-group-text {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            color: var(--accent-color);
            cursor: pointer;
            transition: all 0.3s ease;
            z-index: 2;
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
            background: linear-gradient(
                90deg,
                transparent,
                rgba(255, 255, 255, 0.2),
                transparent
            );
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
    <!-- Nature Elements -->
    <div class="nature-element leaf-1">🌿</div>
    <div class="nature-element leaf-2">🍃</div>
    <div class="nature-element leaf-3">🌱</div>
    <div class="nature-element leaf-4">🍂</div>

    <div class="card">
        <h3>
            <i class="fas fa-key" style="color: var(--accent-color); margin-right: 10px;"></i>
            Reset Password
        </h3>
        <form method="POST">
            <div class="mb-3">
                <label for="email" class="form-label">
                    <i class="fas fa-envelope" style="color: var(--accent-color); margin-right: 8px;"></i>
                    Email Address
                </label>
                <input type="email" id="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="new_password" class="form-label">
                    <i class="fas fa-lock" style="color: var(--accent-color); margin-right: 8px;"></i>
                    New Password
                </label>
                <div class="input-group">
                    <input type="password" id="new_password" name="new_password" class="form-control" required>
                    <span class="input-group-text" onclick="togglePassword()">
                        <i class="fas fa-eye"></i>
                    </span>
                </div>
            </div>
            <button type="submit" name="reset" class="btn btn-primary w-100">
                Reset Password
            </button>
        </form>
        <a href="login.php" class="btn btn-secondary w-100">
            <i class="fas fa-arrow-left"></i> Back to Login
        </a>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById("new_password");
            const icon = document.querySelector(".input-group-text i");
            
            if (passwordInput.type === "password") {
                passwordInput.type = "text";
                icon.classList.remove("fa-eye");
                icon.classList.add("fa-eye-slash");
            } else {
                passwordInput.type = "password";
                icon.classList.remove("fa-eye-slash");
                icon.classList.add("fa-eye");
            }
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.19/dist/sweetalert2.all.min.js"></script>
    <script>
        // Handle form submission
        document.querySelector('form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const email = document.querySelector('#email').value;
            const password = document.querySelector('#new_password').value;
            
            if (!email || !password) {
                Swal.fire({
                    title: 'Error!',
                    text: 'Please fill in all fields',
                    icon: 'error',
                    confirmButtonColor: '#40916c',
                    background: 'rgba(255, 255, 255, 0.9)',
                    backdrop: `rgba(27, 67, 50, 0.4)`
                });
                return;
            }
            
            // Show loading state
            Swal.fire({
                title: 'Processing...',
                text: 'Resetting your password',
                allowOutsideClick: false,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                },
                background: 'rgba(255, 255, 255, 0.9)',
                backdrop: `rgba(27, 67, 50, 0.4)`
            });
            
            // Submit the form
            this.submit();
        });

        // Check for password reset success
        <?php if (isset($_SESSION['password_reset']) && $_SESSION['password_reset']): ?>
        Swal.fire({
            title: 'Success!',
            text: 'Your password has been reset successfully!',
            icon: 'success',
            confirmButtonColor: '#40916c',
            background: 'rgba(255, 255, 255, 0.9)',
            backdrop: `rgba(27, 67, 50, 0.4)`
        }).then((result) => {
            window.location.href = 'login.php';
        });
        <?php unset($_SESSION['password_reset']); ?>
        <?php endif; ?>

        // Check for reset error
        <?php if (isset($_SESSION['reset_error'])): ?>
        Swal.fire({
            title: 'Error!',
            text: <?php echo json_encode($_SESSION['reset_error']); ?>,
            icon: 'error',
            confirmButtonColor: '#40916c',
            background: 'rgba(255, 255, 255, 0.9)',
            backdrop: `rgba(27, 67, 50, 0.4)`
        });
        <?php unset($_SESSION['reset_error']); ?>
        <?php endif; ?>

        // Keep the existing password toggle function
        function togglePassword() {
            const passwordInput = document.getElementById("new_password");
            const icon = document.querySelector(".input-group-text i");
            
            if (passwordInput.type === "password") {
                passwordInput.type = "text";
                icon.classList.remove("fa-eye");
                icon.classList.add("fa-eye-slash");
            } else {
                passwordInput.type = "password";
                icon.classList.remove("fa-eye-slash");
                icon.classList.add("fa-eye");
            }
        }
    </script>
</body>
</html>
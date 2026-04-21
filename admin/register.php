<?php
session_start();
require_once '../config.php';

// CSRF Token Setup
if (empty($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(32));
}

// Handle registration form submission
$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $role = $_POST['role'];
    $csrf_token = $_POST['csrf_token'];
    $image = $_FILES['profile_image'];

    if ($csrf_token !== $_SESSION['token']) {
        die("CSRF validation failed!");
    }

    if (empty($username) || empty($email) || empty($password) || empty($role)) {
        $message = '<div class="alert">All fields are required!</div>';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = '<div class="alert">Invalid email format!</div>';
    } else {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        if ($image['error'] !== 0) {
            $message = '<div class="alert">Image upload error: ' . $image['error'] . '</div>';
        } else {
            $image_name = time() . "_" . basename($image["name"]);
            $image_path = $target_dir . $image_name;
            $image_ext = strtolower(pathinfo($image_path, PATHINFO_EXTENSION));
            $allowed_exts = ["jpg", "jpeg", "png", "gif"];

            if (!in_array($image_ext, $allowed_exts)) {
                $message = '<div class="alert">Only JPG, JPEG, PNG & GIF files are allowed.</div>';
            } elseif ($image["size"] > 2 * 1024 * 1024) {
                $message = '<div class="alert">Image size must be less than 2MB.</div>';
            } elseif (!move_uploaded_file($image["tmp_name"], $image_path)) {
                $message = '<div class="alert">Failed to move uploaded image.</div>';
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $table = ($role === 'admin') ? 'admin' : 'employee';
                $check_stmt = $conn->prepare("SELECT * FROM $table WHERE email = ? OR username = ?");
                $check_stmt->bind_param("ss", $email, $username);
                $check_stmt->execute();
                $result = $check_stmt->get_result();

                if ($result->num_rows > 0) {
                    $message = '<div class="alert">Username or Email already exists!</div>';
                } else {
                    $stmt = $conn->prepare("INSERT INTO $table (username, email, password, profile_image) VALUES (?, ?, ?, ?)");
                    $stmt->bind_param("ssss", $username, $email, $hashed_password, $image_path);

                    if ($stmt->execute()) {
                        echo "<script>
                            Swal.fire({
                                title: 'Success!',
                                text: 'Registration successful!',
                                icon: 'success',
                                confirmButtonColor: '#3498db',
                                background: 'white',
                                backdrop: `rgba(44, 62, 80, 0.4)`,
                                timer: 2000,
                                showConfirmButton: false
                            }).then(() => {
                                window.location.href = 'index.php';
                            });
                        </script>";
                        exit();
                    } else {
                        $message = '<div class="alert">Error: ' . $stmt->error . '</div>';
                    }
                    $stmt->close();
                }
                $check_stmt->close();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="icon" type="image/png" href="../<?php echo htmlspecialchars($settings['site_logo']); ?>">
    <link rel="stylesheet" href="../assets/css">
    <title>Admin Registration - <?php echo htmlspecialchars($settings['site_name']); ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css">
    <!-- Add SweetAlert2 CSS and JS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.19/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.19/dist/sweetalert2.all.min.js"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin & Employee Registration - <?php echo htmlspecialchars($settings['site_name']); ?></title>
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #34495e;
            --accent-color: #3498db;
            --text-light: #ecf0f1;
            --text-dark: #2c3e50;
            --shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            margin: 0;
        }

        .container {
            background: white;
            padding: 2.5rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px;
        }

        h2 {
            color: var(--primary-color);
            text-align: center;
            margin-bottom: 2rem;
            font-size: 2rem;
            position: relative;
            padding-bottom: 1rem;
        }

        h2::after {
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

        input[type="text"],
        input[type="email"],
        input[type="password"],
        select {
            width: 100%;
            padding: 12px;
            margin-bottom: 1rem;
            border: 2px solid #e1e8ef;
            border-radius: 8px;
            font-size: 1rem;
            transition: var(--transition);
        }

        input:focus, select:focus {
            border-color: var(--accent-color);
            outline: none;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }

        .input-group {
            position: relative;
            margin-bottom: 1rem;
        }

        .input-group input {
            width: 100%;
            padding-right: 40px;
        }

        .eye-icon {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #718096;
            transition: var(--transition);
            padding: 5px;
        }

        .eye-icon:hover {
            color: var(--accent-color);
        }

        input[type="file"] {
            border: 2px dashed #e1e8ef;
            padding: 1rem;
            border-radius: 8px;
            width: 100%;
            margin-bottom: 1rem;
        }

        button[type="submit"] {
            background: var(--accent-color);
            color: white;
            border: none;
            padding: 12px;
            border-radius: 8px;
            width: 100%;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
            margin-bottom: 1rem;
        }

        button[type="submit"]:hover {
            background: #2980b9;
            transform: translateY(-2px);
        }

        .alert {
            background: #f8d7da;
            color: #721c24;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            text-align: center;
        }

        .btn-secondary {
            background: var(--secondary-color);
            transition: var(--transition);
        }

        .btn-secondary:hover {
            background: #2c3e50;
            transform: translateY(-2px);
        }

        @media (max-width: 768px) {
            body {
                padding: 1rem;
            }

            .container {
                padding: 1.5rem;
            }

            h2 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Register</h2>
        <?php 
        if (!empty($message)) {
            echo "<script>
                Swal.fire({
                    title: 'Error!',
                    text: '" . str_replace("'", "\\'", strip_tags($message)) . "',
                    icon: 'error',
                    confirmButtonColor: '#3498db',
                    background: 'white',
                    backdrop: `rgba(44, 62, 80, 0.4)`
                });
            </script>";
        }
        ?>
        <form method="POST" enctype="multipart/form-data" id="registerForm">
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['token']; ?>">
            <input type="text" name="username" placeholder="Username" required>
            <input type="email" name="email" placeholder="Email" required>

            <div class="input-group">
                <input type="password" id="password" name="password" placeholder="Password" required>
                <span class="eye-icon" onclick="togglePassword()">
                    <i class="bi bi-eye"></i>
                </span>
            </div>

            <select name="role" required>
                <option value="">Select Role</option>
                <option value="admin">Admin</option>
                <option value="employee">Employee</option>
            </select>
            <input type="file" name="profile_image" required>
            <button type="submit" name="register">Register</button>
            <a href="dashboard.php" class="btn btn-secondary w-100">🏠 Home</a>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Form validation with SweetAlert
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const username = document.querySelector('input[name="username"]').value;
            const email = document.querySelector('input[name="email"]').value;
            const password = document.querySelector('input[name="password"]').value;
            const role = document.querySelector('select[name="role"]').value;
            const profileImage = document.querySelector('input[name="profile_image"]').files[0];
            
            // Validate all fields
            if (!username || !email || !password || !role || !profileImage) {
                Swal.fire({
                    title: 'Error!',
                    text: 'Please fill in all fields',
                    icon: 'error',
                    confirmButtonColor: '#3498db',
                    background: 'white',
                    backdrop: `rgba(44, 62, 80, 0.4)`
                });
                return;
            }

            // Validate email format
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                Swal.fire({
                    title: 'Error!',
                    text: 'Please enter a valid email address',
                    icon: 'error',
                    confirmButtonColor: '#3498db',
                    background: 'white',
                    backdrop: `rgba(44, 62, 80, 0.4)`
                });
                return;
            }
            
            // Show loading state
            Swal.fire({
                title: 'Processing...',
                text: 'Creating your account',
                allowOutsideClick: false,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                },
                background: 'white',
                backdrop: `rgba(44, 62, 80, 0.4)`
            });
            
            // Submit the form
            this.submit();
        });

        // Password toggle function
        function togglePassword() {
            var passwordField = document.getElementById("password");
            var icon = document.querySelector(".eye-icon i");
            if (passwordField.type === "password") {
                passwordField.type = "text";
                icon.classList.replace("bi-eye", "bi-eye-slash");
            } else {
                passwordField.type = "password";
                icon.classList.replace("bi-eye-slash", "bi-eye");
            }
        }
    </script>
</body>
</html>
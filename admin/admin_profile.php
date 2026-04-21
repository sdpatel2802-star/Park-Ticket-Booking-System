<?php
session_start();
$conn = new mysqli("localhost", "root", "", "park_ticket_system");

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$admin_username = $_SESSION['admin'];

// Fetch admin data
$stmt = $conn->prepare("SELECT username, email, profile_image FROM admin WHERE username = ?");
$stmt->bind_param("s", $admin_username);
$stmt->execute();
$result = $stmt->get_result();
$admin = $result->fetch_assoc();
$stmt->close();

$profile_image = !empty($admin['profile_image']) ? $admin['profile_image'] : "default-avatar.png";
$username = $admin['username'];
$email = $admin['email'];

// Handle profile update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_username = $_POST["username"];
    $new_email = $_POST["email"];
    $new_password = !empty($_POST["password"]) ? password_hash($_POST["password"], PASSWORD_BCRYPT) : null;

    // Update username and email (and password if provided)
    if ($new_password) {
        $stmt = $conn->prepare("UPDATE admin SET username = ?, email = ?, password = ? WHERE username = ?");
        $stmt->bind_param("ssss", $new_username, $new_email, $new_password, $admin_username);
    } else {
        $stmt = $conn->prepare("UPDATE admin SET username = ?, email = ? WHERE username = ?");
        $stmt->bind_param("sss", $new_username, $new_email, $admin_username);
    }

    if ($stmt->execute()) {
        $_SESSION['admin'] = $new_username; // Update session username
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    title: 'Success!',
                    text: 'Profile updated successfully!',
                    icon: 'success'
                }).then((result) => {
                    window.location='admin_profile.php';
                });
            });
        </script>";
    } else {
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    title: 'Error!',
                    text: 'Failed to update profile.',
                    icon: 'error'
                });
            });
        </script>";
    }
    $stmt->close();

    // Handle profile image update
    if (isset($_FILES["profile_picture"]) && $_FILES["profile_picture"]["size"] > 0) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $image_name = time() . "_" . basename($_FILES["profile_picture"]["name"]);
        $target_file = $target_dir . $image_name;
        $image_ext = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $allowed_exts = ["jpg", "jpeg", "png", "gif"];
        $mime_type = mime_content_type($_FILES["profile_picture"]["tmp_name"]);

        if (!in_array($image_ext, $allowed_exts) || !str_starts_with($mime_type, "image/")) {
            echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        title: 'Error!',
                        text: 'Only JPG, JPEG, PNG & GIF files are allowed.',
                        icon: 'error'
                    });
                });
            </script>";
        } elseif ($_FILES["profile_picture"]["size"] > 2 * 1024 * 1024) {
            echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        title: 'Error!',
                        text: 'Image size must be less than 2MB.',
                        icon: 'error'
                    });
                });
            </script>";
        } elseif (move_uploaded_file($_FILES["profile_picture"]["tmp_name"], $target_file)) {
            $stmt = $conn->prepare("UPDATE admin SET profile_image = ? WHERE username = ?");
            $stmt->bind_param("ss", $target_file, $admin_username);
            if ($stmt->execute()) {
                echo "<script>
                    document.addEventListener('DOMContentLoaded', function() {
                        Swal.fire({
                            title: 'Success!',
                            text: 'Profile image updated!',
                            icon: 'success'
                        }).then((result) => {
                            window.location='admin_profile.php';
                        });
                    });
                </script>";
                exit();
            } else {
                echo "<script>
                    document.addEventListener('DOMContentLoaded', function() {
                        Swal.fire({
                            title: 'Error!',
                            text: 'Failed to update profile image in database.',
                            icon: 'error'
                        });
                    });
                </script>";
            }
            $stmt->close();
        } else {
            echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        title: 'Error!',
                        text: 'Failed to upload image.',
                        icon: 'error'
                    });
                });
            </script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Profile - <?php echo htmlspecialchars($settings['site_name']); ?></title>
    <!-- Add Favicon -->
    <link rel="icon" type="image/png" href="../<?php echo htmlspecialchars($settings['site_logo']); ?>">
    <link rel="stylesheet" href="../assets/css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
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

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1b4332 0%, #2d6a4f 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            margin: 0;
            position: relative;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image:
                url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%2340916c' opacity='0.1'%3E%3Cpath d='M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5-10-5-10 5z'/%3E%3C/svg%3E");
            animation: floatingLeaves 20s linear infinite;
            pointer-events: none;
            z-index: 0;
        }

        .profile-container {
            background: rgba(255, 255, 255, 0.98);
            padding: 2.5rem;
            border-radius: 15px;
            box-shadow: 0 8px 32px rgba(31, 38, 135, 0.3);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 2px solid rgba(255, 255, 255, 0.3);
            width: 100%;
            max-width: 500px;
            text-align: center;
            position: relative;
            z-index: 1;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: visible;
        }

        .profile-container:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
        }

        @keyframes floatingLeaves {
            0% {
                background-position: 0 0;
            }
            100% {
                background-position: 100% 100%;
            }
        }

        .profile-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, var(--accent-color), var(--success-color));
        }

        .profile-container:hover {
            transform: translateY(-10px);
            box-shadow: var(--hover-shadow);
        }

        h2 {
            color: var(--primary-color);
            font-size: 2rem;
            margin-bottom: 2rem;
            position: relative;
            padding-bottom: 1rem;
            transition: var(--transition);
        }

        h2:hover {
            color: var(--accent-color);
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 12px;
            margin-bottom: 1rem;
            border: 2px solid #e1e8ef;
            border-radius: 8px;
            font-size: 1rem;
            transition: var(--transition);
            color: var(--text-dark);
        }

        input:focus {
            border-color: var(--accent-color);
            outline: none;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
            color: var(--primary-color);
        }

        input::placeholder {
            color: #95a5a6;
        }

        button[type="submit"] {
            background: var(--accent-color);
            color: var(--text-light);
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            width: 100%;
            transition: var(--transition);
        }

        button[type="submit"]:hover {
            background: #2980b9;
            transform: translateY(-2px);
            box-shadow: var(--shadow);
        }

        .logout-link {
            display: inline-block;
            margin-top: 1.5rem;
            color: var(--text-dark);
            text-decoration: none;
            font-weight: 500;
            transition: var(--transition);
            padding: 8px 16px;
            border-radius: 6px;
        }

        .logout-link:hover {
            color: var(--accent-color);
            background: rgba(52, 152, 219, 0.1);
            transform: translateY(-2px);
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

        .profile-image-container {
            position: relative;
            width: 150px;
            height: 150px;
            margin: 0 auto 2rem;
        }

        .profile-image {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--accent-color);
            box-shadow: var(--shadow);
            transition: var(--transition);
        }

        .edit-icon {
            position: absolute;
            bottom: 0;
            right: 0;
            background: var(--accent-color);
            border: none;
            color: white;
            padding: 8px;
            border-radius: 50%;
            cursor: pointer;
            transition: var(--transition);
        }

        .edit-icon:hover {
            transform: scale(1.1);
            background: #2980b9;
        }

        input[type="file"] {
            display: none;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 12px;
            margin-bottom: 1rem;
            border: 2px solid #e1e8ef;
            border-radius: 8px;
            font-size: 1rem;
            transition: var(--transition);
        }

        input:focus {
            border-color: var(--accent-color);
            outline: none;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }

        .password-container {
            position: relative;
            margin-bottom: 1.5rem;
        }

        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            opacity: 0.7;
            transition: var(--transition);
            margin-top: -2px;
            /* Add margin to adjust eye icon position */
            font-size: 1.2rem;
            /* Slightly increase the size for better visibility */
            padding: 5px;
            /* Add padding for better touch target */
        }

        .toggle-password:hover {
            opacity: 1;
        }

        button[type="submit"] {
            background: var(--accent-color);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            width: 100%;
            transition: var(--transition);
        }

        button[type="submit"]:hover {
            background: #2980b9;
            transform: translateY(-2px);
        }

        .logout-link {
            display: inline-block;
            margin-top: 1.5rem;
            color: var(--text-dark);
            text-decoration: none;
            font-weight: 500;
            transition: var(--transition);
        }

        .logout-link:hover {
            color: var(--accent-color);
        }

        @media (max-width: 768px) {
            body {
                padding: 1rem;
            }

            .profile-container {
                padding: 1.5rem;
            }

            h2 {
                font-size: 1.5rem;
            }

            .profile-image-container {
                width: 120px;
                height: 120px;
            }
        }
    </style>
</head>

<body>
    <div class="profile-container">
        <h2>Edit Admin Profile</h2>

        <div class="profile-image-container">
            <img src="<?php echo htmlspecialchars($profile_image); ?>" class="profile-image" id="profilePreview">
            <button class="edit-icon" onclick="document.getElementById('profile_picture').click();">✏️</button>
        </div>

        <form method="POST" enctype="multipart/form-data">
            <input type="file" name="profile_picture" id="profile_picture" onchange="previewImage(event)">

            <input type="text" name="username" value="<?php echo htmlspecialchars($username); ?>" required>
            <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>

            <div class="password-container">
                <input type="password" id="password" name="password" placeholder="Enter new password (optional)">
                <span class="toggle-password" onclick="togglePassword()">👁️</span>
            </div>

            <button type="submit" name="update_profile">Update Profile</button>
        </form>

        <a class="logout-link" href="dashboard.php">Home</a>
    </div>

    <script>
        function previewImage(event) {
            var preview = document.getElementById('profilePreview');
            var file = event.target.files[0];
            if (file) {
                var reader = new FileReader();
                reader.onload = function () {
                    preview.src = reader.result;
                }
                reader.readAsDataURL(file);
            }
        }

        function togglePassword() {
            var passwordField = document.getElementById("password");
            passwordField.type = passwordField.type === "password" ? "text" : "password";
        }
    </script>
    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Add SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <title>Edit Admin Profile - Evergreen Park</title>
</body>

</html>
<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION['employee'])) {
    header("Location: login.php");
    exit();
}

$employee_id = $_SESSION['employee'];

// Fetch employee data
// Change 'profile_picture' to 'profile_image' in your SQL query
$stmt = $conn->prepare("SELECT id, username, email, profile_image FROM employee WHERE id = ?");
$stmt->bind_param("i", $employee_id);
$stmt->execute();
$result = $stmt->get_result();
$employee = $result->fetch_assoc();
$stmt->close();

// Set default profile image
$profile_picture = "https://cdn-icons-png.flaticon.com/512/149/149071.png"; // Default placeholder icon

// Fix profile image path
if (!empty($employee['profile_image'])) {
    $db_path = $employee['profile_image'];
    
    // Check multiple possible locations
    $locations = [
        "../" . $db_path,          // Relative to root (Park/uploads/employee/...)
        "../admin/" . $db_path,   // Relative to admin (Park/admin/uploads/...)
        "../employee/" . $db_path // Relative to employee (Park/employee/uploads/...)
    ];

    foreach ($locations as $path) {
        if (file_exists($path)) {
            $profile_picture = $path;
            break;
        }
    }
}

// Optional debug (remove later)
// echo "<p>Image Path: $profile_picture</p>";

$username = $employee['username'];
$email = $employee['email'];

// Handle profile update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_username = $_POST["username"];
    $new_email = $_POST["email"];
    $new_password = !empty($_POST["password"]) ? password_hash($_POST["password"], PASSWORD_BCRYPT) : null;

    if ($new_password) {
        $stmt = $conn->prepare("UPDATE employee SET username = ?, email = ?, password = ? WHERE id = ?");
        $stmt->bind_param("sssi", $new_username, $new_email, $new_password, $employee_id);
    } else {
        $stmt = $conn->prepare("UPDATE employee SET username = ?, email = ? WHERE id = ?");
        $stmt->bind_param("ssi", $new_username, $new_email, $employee_id);
    }

    if ($stmt->execute()) {
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    title: 'Success!',
                    text: 'Profile updated successfully!',
                    icon: 'success'
                }).then((result) => {
                    window.location='employee_profile.php';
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

    // Handle profile image upload
    if (isset($_FILES["profile_picture"]) && $_FILES["profile_picture"]["size"] > 0) {
        $target_dir = "../uploads/employee/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $image_name = time() . "_" . basename($_FILES["profile_picture"]["name"]);
        $target_file = $target_dir . $image_name;
        $db_path = "uploads/employee/" . $image_name;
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
            $stmt = $conn->prepare("UPDATE employee SET profile_image = ? WHERE id = ?");  // Changed from profile_picture to profile_image
            $stmt->bind_param("si", $db_path, $employee_id);
            if ($stmt->execute()) {
                echo "<script>
                    document.addEventListener('DOMContentLoaded', function() {
                        Swal.fire({
                            title: 'Success!',
                            text: 'Profile image updated!',
                            icon: 'success'
                        }).then((result) => {
                            window.location='employee_profile.php';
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
    <title>Employee Profile - <?php echo htmlspecialchars($settings['site_name']); ?></title>
    <link rel="icon" type="image/png" href="../<?php echo htmlspecialchars($settings['site_logo']); ?>">
    <link rel="stylesheet" href="../assets/css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- Add SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
        }

        @keyframes floatingLeaves {
            from {
                background-position: 0 0;
            }
            to {
                background-position: 100% 100%;
            }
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
            background: white;
            padding: 2.5rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px;
            text-align: center;
        }

        h2 {
            color: var(--primary-color);
            margin-bottom: 2rem;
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
            width: 35px;
            height: 35px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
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
            margin-bottom: 1rem;
        }

        button[type="submit"]:hover {
            background: #2980b9;
            transform: translateY(-2px);
        }

        .back-link {
            color: var(--text-dark);
            text-decoration: none;
            font-weight: 500;
            transition: var(--transition);
        }

        .back-link:hover {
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
        <h2>Edit Employee Profile</h2>

        <div class="profile-image-container">
            <img src="<?php echo htmlspecialchars($profile_picture); ?>" class="profile-image" id="profilePreview">
            <label for="profile_picture" class="edit-icon">
                <i class="fas fa-pencil-alt"></i>
            </label>
        </div>

        <form method="POST" enctype="multipart/form-data">
            <input type="file" name="profile_picture" id="profile_picture" accept="image/*"
                onchange="previewImage(event)">

            <input type="text" name="username" placeholder="Username" value="<?php echo htmlspecialchars($username); ?>"
                required>
            <input type="email" name="email" placeholder="Email" value="<?php echo htmlspecialchars($email); ?>"
                required>

            <div class="password-container">
                <input type="password" id="password" name="password" placeholder="Enter new password (optional)">
                <span class="toggle-password" onclick="togglePassword()">
                    <i class="fas fa-eye" id="toggleIcon"></i>
                </span>
            </div>

            <button type="submit" name="update_profile">Update Profile</button>
        </form>

        <a href="employee_panel.php" class="back-link">Back to Dashboard</a>
    </div>

    <script>
        function previewImage(event) {
            const preview = document.getElementById('profilePreview');
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function () {
                    preview.src = reader.result;
                }
                reader.readAsDataURL(file);
            }
        }

        function togglePassword() {
            const passwordField = document.getElementById("password");
            const toggleIcon = document.getElementById("toggleIcon");

            if (passwordField.type === "password") {
                passwordField.type = "text";
                toggleIcon.classList.remove("fa-eye");
                toggleIcon.classList.add("fa-eye-slash");
            } else {
                passwordField.type = "password";
                toggleIcon.classList.remove("fa-eye-slash");
                toggleIcon.classList.add("fa-eye");
            }
        }
    </script>
</body>

</html>
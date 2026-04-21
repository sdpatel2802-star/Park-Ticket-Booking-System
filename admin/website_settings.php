<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$message = "";
$message_type = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_settings'])) {
    $site_name = $_POST['site_name'];
    $about_us_title = $_POST['about_us_title'];
    $about_us_content = $_POST['about_us_content'];
    $contact_email = $_POST['contact_email'];
    $contact_phone = $_POST['contact_phone'];
    $facebook_link = $_POST['facebook_link'];
    $twitter_link = $_POST['twitter_link'];
    $instagram_link = $_POST['instagram_link'];

    $logo_path = $settings['site_logo']; // Default to existing logo

    // Handle logo upload
    if (isset($_FILES["site_logo"]) && $_FILES["site_logo"]["size"] > 0) {
        $target_dir = "../assets/image/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $image_name = time() . "_" . basename($_FILES["site_logo"]["name"]);
        $target_file = $target_dir . $image_name;
        $db_path = "assets/image/" . $image_name;
        
        $image_ext = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $allowed_exts = ["jpg", "jpeg", "png", "gif"];
        
        if (!in_array($image_ext, $allowed_exts)) {
            $message = "Only JPG, JPEG, PNG & GIF files are allowed for logo.";
            $message_type = "error";
        } elseif ($_FILES["site_logo"]["size"] > 2 * 1024 * 1024) { // 2MB limit
            $message = "Logo size must be less than 2MB.";
            $message_type = "error";
        } elseif (move_uploaded_file($_FILES["site_logo"]["tmp_name"], $target_file)) {
            // Delete old logo if it's not the default and not one of the initial gallery images
            if ($settings['site_logo'] != 'assets/image/EP.jpeg' && file_exists("../" . $settings['site_logo'])) {
                unlink("../" . $settings['site_logo']);
            }
            $logo_path = $db_path;
        } else {
            $message = "Failed to upload logo.";
            $message_type = "error";
        }
    }

    // Update database
    $update_stmt = $conn->prepare("UPDATE website_settings SET 
        site_name = ?, 
        site_logo = ?, 
        about_us_title = ?, 
        about_us_content = ?, 
        contact_email = ?, 
        contact_phone = ?, 
        facebook_link = ?, 
        twitter_link = ?, 
        instagram_link = ? 
        WHERE id = 1");
    $update_stmt->bind_param("sssssssss", 
        $site_name, 
        $logo_path, 
        $about_us_title, 
        $about_us_content, 
        $contact_email, 
        $contact_phone, 
        $facebook_link, 
        $twitter_link, 
        $instagram_link);

    if ($update_stmt->execute()) {
        $message = "Website settings updated successfully!";
        $message_type = "success";
        // Re-fetch settings to display updated values
        $settings_result = $conn->query($settings_query);
        $settings = $settings_result->fetch_assoc();
    } else {
        $message = "Failed to update website settings: " . $conn->error;
        $message_type = "error";
    }
    $update_stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Website Settings - Admin</title>
    <link rel="icon" type="image/png" href="../<?php echo htmlspecialchars($settings['site_logo']); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --primary-color: #2d6a4f;
            --secondary-color: #40916c;
            --accent-color: #52b788;
            --danger-color: #d62828;
            --text-light: #f8f9fa;
            --neu-background: #e8f3ec;
            --neu-shadow-dark: #b4c7be;
            --neu-shadow-light: #ffffff;
            --shadow: 0 2px 10px rgba(0, 0, 0, 0.15);
        }

        body {
            background: var(--neu-background);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }

        .header {
            background: var(--primary-color);
            color: var(--text-light);
            padding: 1.5rem;
            border-radius: 15px;
            margin-bottom: 2rem;
            box-shadow: 8px 8px 16px var(--neu-shadow-dark), -8px -8px 16px var(--neu-shadow-light);
            text-align: center;
        }

        .header nav {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            justify-content: center;
            margin-top: 1rem;
        }

        .header nav a {
            background: rgba(255, 255, 255, 0.1);
            padding: 0.8rem 1.2rem;
            border-radius: 10px;
            color: var(--text-light);
            text-decoration: none;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .header nav a:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-3px);
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
        }

        .settings-card {
            background: var(--neu-background);
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 8px 8px 16px var(--neu-shadow-dark), -8px -8px 16px var(--neu-shadow-light);
            margin-bottom: 3rem;
        }

        .settings-card h4 {
            color: var(--primary-color);
            margin-bottom: 1.5rem;
        }

        .form-label {
            font-weight: 600;
            color: var(--secondary-color);
        }

        .btn-custom {
            background: var(--primary-color);
            color: white;
            border: none;
            padding: 0.8rem 1.5rem;
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .btn-custom:hover {
            background: var(--secondary-color);
            color: white;
            transform: translateY(-2px);
        }

        .current-logo {
            max-width: 150px;
            height: auto;
            margin-top: 1rem;
            border-radius: 8px;
            box-shadow: var(--shadow);
        }
    </style>
</head>

<body>
    <header class="header">
        <h2>Manage Website Settings</h2>
        <nav>
            <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="add_images.php"><i class="fas fa-images"></i> Manage Gallery</a>
            <a href="../index.php" target="_blank"><i class="fas fa-eye"></i> View Site</a>
        </nav>
    </header>

    <div class="container">
        <div class="settings-card">
            <h4 class="mb-4"><i class="fas fa-cogs me-2"></i>General Settings</h4>
            <form action="website_settings.php" method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="site_name" class="form-label">Website Name</label>
                    <input type="text" class="form-control" id="site_name" name="site_name" value="<?php echo htmlspecialchars($settings['site_name']); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="site_logo" class="form-label">Website Logo</label>
                    <input type="file" class="form-control" id="site_logo" name="site_logo">
                    <small class="text-muted">Current Logo:</small><br>
                    <img src="../<?php echo htmlspecialchars($settings['site_logo']); ?>" alt="Current Logo" class="current-logo">
                </div>
                <div class="mb-3">
                    <label for="about_us_title" class="form-label">About Us Title</label>
                    <input type="text" class="form-control" id="about_us_title" name="about_us_title" value="<?php echo htmlspecialchars($settings['about_us_title']); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="about_us_content" class="form-label">About Us Content</label>
                    <textarea class="form-control" id="about_us_content" name="about_us_content" rows="5" required><?php echo htmlspecialchars($settings['about_us_content']); ?></textarea>
                </div>
                <div class="mb-3">
                    <label for="contact_email" class="form-label">Contact Email</label>
                    <input type="email" class="form-control" id="contact_email" name="contact_email" value="<?php echo htmlspecialchars($settings['contact_email']); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="contact_phone" class="form-label">Contact Phone</label>
                    <input type="text" class="form-control" id="contact_phone" name="contact_phone" value="<?php echo htmlspecialchars($settings['contact_phone']); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="facebook_link" class="form-label">Facebook Link</label>
                    <input type="url" class="form-control" id="facebook_link" name="facebook_link" value="<?php echo htmlspecialchars($settings['facebook_link']); ?>">
                </div>
                <div class="mb-3">
                    <label for="twitter_link" class="form-label">Twitter Link</label>
                    <input type="url" class="form-control" id="twitter_link" name="twitter_link" value="<?php echo htmlspecialchars($settings['twitter_link']); ?>">
                </div>
                <div class="mb-3">
                    <label for="instagram_link" class="form-label">Instagram Link</label>
                    <input type="url" class="form-control" id="instagram_link" name="instagram_link" value="<?php echo htmlspecialchars($settings['instagram_link']); ?>">
                </div>
                <button type="submit" name="update_settings" class="btn btn-custom w-100">
                    <i class="fas fa-save me-2"></i>Save Settings
                </button>
            </form>
        </div>
    </div>

    <?php if ($message): ?>
        <script>
            Swal.fire({
                title: '<?php echo $message_type == "success" ? "Success!" : "Error!"; ?>',
                text: '<?php echo $message; ?>',
                icon: '<?php echo $message_type; ?>',
                confirmButtonColor: '#2d6a4f'
            });
        </script>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// Ensure table exists
$table_sql = "CREATE TABLE IF NOT EXISTS gallery_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    image_path VARCHAR(255) NOT NULL,
    caption VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
$conn->query($table_sql);

// Check if initial data is needed
$check_query = "SELECT COUNT(*) as count FROM gallery_images";
$check_result = $conn->query($check_query);
$count = $check_result->fetch_assoc()['count'];

if ($count == 0) {
    $insert_sql = "INSERT INTO gallery_images (image_path, caption) VALUES
    ('assets/image/P.jpeg', 'Water Park Area'),
    ('assets/image/P1.jpeg', 'Adventure Zone'),
    ('assets/image/P6.jpeg', 'Kids Play Area'),
    ('assets/image/P3.jpeg', 'Garden View')";
    $conn->query($insert_sql);
}

$message = "";
$message_type = "";

// Handle image upload
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['upload_image'])) {
    $caption = $_POST['caption'];
    
    if (isset($_FILES["gallery_image"]) && $_FILES["gallery_image"]["size"] > 0) {
        $target_dir = "../assets/image/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $image_name = time() . "_" . basename($_FILES["gallery_image"]["name"]);
        $target_file = $target_dir . $image_name;
        $db_path = "assets/image/" . $image_name;
        
        $image_ext = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $allowed_exts = ["jpg", "jpeg", "png", "gif"];
        
        if (!in_array($image_ext, $allowed_exts)) {
            $message = "Only JPG, JPEG, PNG & GIF files are allowed.";
            $message_type = "error";
        } elseif ($_FILES["gallery_image"]["size"] > 5 * 1024 * 1024) {
            $message = "Image size must be less than 5MB.";
            $message_type = "error";
        } elseif (move_uploaded_file($_FILES["gallery_image"]["tmp_name"], $target_file)) {
            $stmt = $conn->prepare("INSERT INTO gallery_images (image_path, caption) VALUES (?, ?)");
            $stmt->bind_param("ss", $db_path, $caption);
            if ($stmt->execute()) {
                $message = "Image uploaded successfully!";
                $message_type = "success";
            } else {
                $message = "Failed to save image info to database.";
                $message_type = "error";
            }
            $stmt->close();
        } else {
            $message = "Failed to upload image.";
            $message_type = "error";
        }
    }
}

// Handle image deletion
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    
    // Get image path first
    $stmt = $conn->prepare("SELECT image_path FROM gallery_images WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $path = "../" . $row['image_path'];
        // Don't delete original assets if they are referenced elsewhere
        // But for this gallery, we can delete them if they are uploaded ones
        if (strpos($row['image_path'], 'assets/image/P') === false || strlen($row['image_path']) > 20) {
            if (file_exists($path)) {
                unlink($path);
            }
        }
        
        $delete_stmt = $conn->prepare("DELETE FROM gallery_images WHERE id = ?");
        $delete_stmt->bind_param("i", $id);
        $delete_stmt->execute();
        $delete_stmt->close();
        header("Location: add_images.php?deleted=1");
        exit();
    }
    $stmt->close();
}

if (isset($_GET['deleted'])) {
    $message = "Image deleted successfully!";
    $message_type = "success";
}

// Fetch images
$gallery_result = $conn->query("SELECT * FROM gallery_images ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="../<?php echo htmlspecialchars($settings['site_logo']); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Gallery - <?php echo htmlspecialchars($settings['site_name']); ?></title>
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
            max-width: 1000px;
            margin: 0 auto;
        }

        .upload-card {
            background: var(--neu-background);
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 8px 8px 16px var(--neu-shadow-dark), -8px -8px 16px var(--neu-shadow-light);
            margin-bottom: 3rem;
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 2rem;
        }

        .gallery-item {
            background: var(--neu-background);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 8px 8px 16px var(--neu-shadow-dark), -8px -8px 16px var(--neu-shadow-light);
            transition: transform 0.3s ease;
            position: relative;
        }

        .gallery-item:hover {
            transform: translateY(-5px);
        }

        .gallery-item img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .gallery-item .info {
            padding: 1rem;
            text-align: center;
        }

        .gallery-item .btn-delete {
            position: absolute;
            top: 10px;
            right: 10px;
            background: var(--danger-color);
            color: white;
            border: none;
            border-radius: 50%;
            width: 35px;
            height: 35px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
            transition: background 0.3s ease;
        }

        .gallery-item .btn-delete:hover {
            background: #b91d1d;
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
    </style>
</head>

<body>
    <header class="header">
        <h2>Manage Gallery Images</h2>
        <nav>
            <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="view_types_booking.php"><i class="fa-solid fa-ticket"></i> View Public Ticket</a>
            <a href="admin_price_update.php"><i class="fas fa-dollar-sign"></i> Change Ticket Price</a>
            <a href="../index.php" target="_blank"><i class="fas fa-eye"></i> View Site</a>
        </nav>
    </header>

    <div class="container">
        <div class="upload-card">
            <h4 class="mb-4"><i class="fas fa-upload me-2"></i>Upload New Image</h4>
            <form action="add_images.php" method="POST" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Select Image</label>
                        <input type="file" name="gallery_image" class="form-control" required>
                        <small class="text-muted">Allowed: JPG, PNG, GIF (Max 5MB)</small>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Image Caption</label>
                        <input type="text" name="caption" class="form-control" placeholder="e.g., Adventure Zone" required>
                    </div>
                </div>
                <button type="submit" name="upload_image" class="btn btn-custom w-100 mt-2">
                    <i class="fas fa-plus-circle me-2"></i>Add to Gallery
                </button>
            </form>
        </div>

        <h3 class="mb-4"><i class="fas fa-images me-2"></i>Current Gallery</h3>
        <div class="gallery-grid">
            <?php if ($gallery_result && $gallery_result->num_rows > 0): ?>
                <?php while ($row = $gallery_result->fetch_assoc()): ?>
                    <div class="gallery-item">
                        <a href="add_images.php?delete=<?php echo $row['id']; ?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this image?')">
                            <i class="fas fa-trash"></i>
                        </a>
                        <img src="../<?php echo htmlspecialchars($row['image_path']); ?>" alt="Gallery Image">
                        <div class="info">
                            <strong><?php echo htmlspecialchars($row['caption']); ?></strong>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <i class="fas fa-image fa-4x text-muted mb-3"></i>
                    <p class="text-muted">No images in gallery yet.</p>
                </div>
            <?php endif; ?>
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
<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$result = $conn->query("SELECT * FROM complaints ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Complaints - <?php echo htmlspecialchars($settings['site_name']); ?></title>
    <link rel="icon" type="image/png" href="../<?php echo htmlspecialchars($settings['site_logo']); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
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
            margin: 0;
            padding: 2rem;
            min-height: 100vh;
        }

        h1 {
            color: var(--primary-color);
            font-size: 2.2rem;
            position: relative;
            padding-bottom: 1rem;
        }

        h1::after {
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
            margin-bottom: 2rem;
            position: relative;
            padding-bottom: 1rem;
            text-align: center;
            width: 100%;
        }

        h1::after {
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

        .complaint-container {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            max-width: 700px;
            margin: 2rem auto;
            text-align: left;
            transition: var(--transition);
        }

        .complaint-container:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        .complaint-container h3 {
            color: var(--primary-color);
            font-size: 1.5rem;
            margin-bottom: 1rem;
            font-weight: 600;
        }

        .complaint-container p {
            color: var(--text-dark);
            line-height: 1.6;
            margin-bottom: 1rem;
        }

        .complaint-container img {
            max-width: 100%;
            height: auto;
            border-radius: 10px;
            cursor: pointer;
            transition: var(--transition);
            border: 2px solid #edf2f7;
        }

        .complaint-container img:hover {
            transform: scale(1.02);
        }

        .complaint-time {
            font-size: 0.9rem;
            color: #718096;
            margin-top: 1rem;
            border-top: 1px solid #edf2f7;
            padding-top: 1rem;
        }

        .back-btn,
        .download-btn {
            display: inline-block;
            padding: 0.8rem 1.5rem;
            background: var(--accent-color);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 500;
            transition: var(--transition);
            margin: 0.5rem;
        }

        .back-btn:hover,
        .download-btn:hover {
            background: #2980b9;
            transform: translateY(-2px);
            color: white;
        }

        .modal {
            background-color: rgba(0, 0, 0, 0.9);
            backdrop-filter: blur(5px);
        }

        .modal img {
            max-width: 95%;
            max-height: 95vh;
            border-radius: 15px;
            border: 3px solid white;
            box-shadow: 0 0 30px rgba(0, 0, 0, 0.3);
        }

        .modal-close {
            position: absolute;
            top: 20px;
            right: 30px;
            font-size: 40px;
            color: white;
            cursor: pointer;
            transition: var(--transition);
            z-index: 1001;
        }

        .modal-close:hover {
            color: var(--accent-color);
            transform: scale(1.1);
        }

                .image-container {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin: 1rem 0;
        }

        .image-container img {
            max-width: 90%;
            min-width: 300px;
            height: auto;
            max-height: 500px;
            object-fit: contain;
        }

        .image-container .download-btn {
            flex-shrink: 0;
            align-self: flex-start;
            margin-top: 0;
        }

        @media (max-width: 768px) {
            body {
                padding: 1rem;
            }

            h1 {
                font-size: 1.8rem;
            }

            .complaint-container {
                padding: 1.5rem;
                margin: 1rem auto;
            }

            .back-btn,
            .download-btn {
                padding: 0.6rem 1.2rem;
            }
        }
    </style>
</head>

<body>
    <div style="display: flex; align-items: center; margin-bottom: 1rem;">
        <a href="dashboard.php" class="back-btn" style="margin-right: auto;">🏠 Home</a>
        <h1 style="margin: 0; flex-grow: 1; text-align: center;">Admin - View Complaints</h1>
        <div style="width: 90px; text-align: right; color: var(--primary-color); font-weight: 500;">
            Total: <?php echo $result->num_rows; ?>
        </div>
    </div>

    <?php
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo '<div class="complaint-container">';
            echo '<h3>' . htmlspecialchars($row['name']) . '</h3>';
            echo '<p><strong>Email:</strong> ' . htmlspecialchars($row['email']) . '</p>';
            echo '<p>' . nl2br(htmlspecialchars($row['complaint'])) . '</p>';

            // Check if the photo exists
            if (!empty($row['photo'])) {
                $photoPath = '../' . htmlspecialchars($row['photo']);
                $fileName = basename($photoPath);
                echo '<p><strong>Image Name:</strong> ' . $fileName . '</p>';
                echo '<p>Click image to view full size:</p>';
                echo '<div class="image-container">';
                echo '<img src="' . $photoPath . '" alt="Complaint Photo" onclick="openModal(\'' . $photoPath . '\')" onerror="this.onerror=null;this.src=\'../uploads/default.jpg\'">';
                echo '<a href="' . $photoPath . '" download="' . $fileName . '" class="download-btn">⬇️ Save Image</a>';
                echo '</div>';
            } else {
                echo '<p>No photo available for this complaint.</p>';
            }
            echo '<p class="complaint-time">Submitted on: ' . date('d-m-Y H:i:s', strtotime($row['created_at'])) . '</p>';
            echo '</div>';
        }
    } else {
        echo "<p>No complaints submitted yet.</p>";
    }

    $conn->close();
    ?>

    <!-- Remove this line -->
    <!-- <a href="dashboard.php" class="back-btn">🏠 Home</a> -->

    <!-- Full Image Modal -->
    <div class="modal" id="imageModal">
        <span class="modal-close" onclick="closeModal()">&times;</span>
        <img id="modalImage" src="" alt="Complaint Photo">
    </div>

    <script>
        function openModal(imageSrc) {
            document.getElementById("modalImage").src = imageSrc;
            document.getElementById("imageModal").style.display = "flex";
        }

        function closeModal() {
            document.getElementById("imageModal").style.display = "none";
        }

        // Close modal when clicking outside the image
        document.getElementById("imageModal").addEventListener("click", function (event) {
            if (event.target === this) {
                closeModal();
            }
        });
    </script>
    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

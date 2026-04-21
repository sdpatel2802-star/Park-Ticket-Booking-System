<?php
require_once 'config.php';
session_start();

$successMessage = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $complaint = htmlspecialchars($_POST['complaint']);

    $photo = '';
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $file_ext = pathinfo($_FILES["photo"]["name"], PATHINFO_EXTENSION);
        $new_filename = uniqid("complaint_", true) . "." . $file_ext;
        $target_file = $target_dir . $new_filename;

        if (move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file)) {
            $photo = $target_file;
        } else {
            $successMessage = "<p style='color:red;'>Error uploading photo.</p>";
        }
    }

    if (!empty($name) && !empty($email) && !empty($complaint)) {
        $stmt = $conn->prepare("INSERT INTO complaints (name, email, complaint, photo) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $complaint, $photo);
        $stmt->execute();
        $stmt->close();
        $successMessage = "<p style='color: green;'>Complaint submitted successfully!</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Add this line -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <meta charset="UTF-8">
    <title>Submit Complaint - <?php echo htmlspecialchars($settings['site_name']); ?></title>
    <link rel="icon" type="image/png" href="<?php echo htmlspecialchars($settings['site_logo']); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #2d5a27, #1b4332);
            margin: 0;
            padding: 2rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
            position: relative;
        }

        /* Multiple Tree background pattern */
        body::before {
            content: '🌳';
            position: fixed;
            font-size: 35rem;
            opacity: 0.15;
            z-index: -1;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: rgba(255, 255, 255, 0.1);
            text-shadow: 0 0 100px rgba(45, 90, 39, 0.8);
            animation: treeFloat 10s ease-in-out infinite;
        }

        /* Multiple floating leaves */
        .floating-leaf {
            position: fixed;
            font-size: 2rem;
            opacity: 0.6;
            z-index: -1;
            pointer-events: none;
        }

        .leaf-1 { animation: leafFloat1 15s ease-in-out infinite; top: 10%; left: 10%; }
        .leaf-2 { animation: leafFloat2 12s ease-in-out infinite; top: 20%; right: 15%; }
        .leaf-3 { animation: leafFloat3 18s ease-in-out infinite; bottom: 15%; left: 20%; }
        .leaf-4 { animation: leafFloat4 14s ease-in-out infinite; bottom: 25%; right: 10%; }

        @keyframes leafFloat1 {
            0% { transform: translate(0, 0) rotate(0deg); }
            50% { transform: translate(100px, 50px) rotate(180deg); }
            100% { transform: translate(0, 0) rotate(360deg); }
        }

        @keyframes leafFloat2 {
            0% { transform: translate(0, 0) rotate(0deg); }
            50% { transform: translate(-80px, 100px) rotate(-180deg); }
            100% { transform: translate(0, 0) rotate(-360deg); }
        }

        @keyframes leafFloat3 {
            0% { transform: translate(0, 0) rotate(0deg); }
            50% { transform: translate(120px, -70px) rotate(180deg); }
            100% { transform: translate(0, 0) rotate(360deg); }
        }

        @keyframes leafFloat4 {
            0% { transform: translate(0, 0) rotate(0deg); }
            50% { transform: translate(-90px, -120px) rotate(-180deg); }
            100% { transform: translate(0, 0) rotate(-360deg); }
        }

        @keyframes treeFloat {
            0% { transform: translate(-50%, -50%) scale(1) rotate(-1deg); }
            50% { transform: translate(-50%, -50%) scale(1.05) rotate(1deg); }
            100% { transform: translate(-50%, -50%) scale(1) rotate(-1deg); }
        }

        @keyframes leafFloat {
            0% { transform: rotate(0deg) translateY(0); }
            50% { transform: rotate(10deg) translateY(-10px); }
            100% { transform: rotate(0deg) translateY(0); }
        }

        form {
            background: rgba(255, 255, 255, 0.95);
            padding: 2.5rem;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            width: 100%;
            max-width: 400px;
            position: relative;
            z-index: 1;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            animation: float 6s ease-in-out infinite;
        }

        h1 {
            color: #ffffff;
            font-size: 2.5rem;
            text-align: center;
            margin-bottom: 2rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
            position: relative;
            z-index: 1;
        }

        @keyframes float {
            0% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-15px);
            }

            100% {
                transform: translateY(0px);
            }
        }

        h1,
        h2 {
            color: #2d5a27;
            font-size: 1.8rem;
            text-align: center;
            margin-bottom: 2rem;
            position: relative;
        }

        h1::after,
        h2::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 3px;
            background: #2d5a27;
            border-radius: 2px;
        }

        label {
            display: block;
            margin: 1.5rem 0 0.5rem;
            color: #2d5a27;
            font-weight: 500;
        }

        input,
        textarea {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            box-sizing: border-box;
            transition: all 0.3s ease;
            background: #ffffff;
        }

        input:focus,
        textarea:focus {
            outline: none;
            border-color: #2d5a27;
            box-shadow: 0 0 0 2px rgba(45, 90, 39, 0.1);
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        input[type="submit"] {
            background: #2d5a27;
            color: white;
            border: none;
            padding: 1rem;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            margin-top: 2rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
        }

        input[type="submit"]:hover {
            background: #234620;
            transform: translateY(-2px);
        }

        .home-btn {
            display: inline-block;
            margin-top: 1.5rem;
            padding: 0.8rem 1.5rem;
            background: #1b4332;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            text-align: center;
            transition: all 0.3s ease;
        }

        .home-btn:hover {
            background: #15372a;
            transform: translateY(-2px);
        }

        .photo-upload-container {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 8px;
            border: 1px dashed #2d5a27;
            margin: 1rem 0;
        }

        .camera-btn {
            background: #2d5a27;
            color: white;
            border: none;
            padding: 0.8rem 1.2rem;
            border-radius: 8px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
        }

        .camera-btn:hover {
            background: #234620;
            transform: translateY(-2px);
        }

        .preview-container {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 1rem;
            margin: 1rem 0;
        }

        #camera-preview,
        #photo-canvas {
            width: 100%;
            border-radius: 8px;
            margin-bottom: 1rem;
        }

        .camera-btn {
            padding: 0.7rem 1.2rem;
            background: #3498db;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .camera-btn:hover {
            background: #2980b9;
        }

        .preview-container {
            display: none;
            text-align: center;
            margin: 1rem 0;
        }

        .preview-container.active {
            display: block;
        }

        #camera-preview,
        #photo-canvas {
            max-width: 100%;
            border-radius: 8px;
            margin-bottom: 1rem;
        }

        .camera-btn {
            padding: 0.7rem 1.2rem;
            background: #3498db;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .camera-btn:hover {
            background: #2980b9;
        }
    </style>
</head>

<body>
    <div class="floating-leaf leaf-1">🍃</div>
    <div class="floating-leaf leaf-2">🍃</div>
    <div class="floating-leaf leaf-3">🍃</div>
    <div class="floating-leaf leaf-4">🍃</div>

    <?php echo $successMessage; ?>

    <form action="complaint.php" method="post" enctype="multipart/form-data">
        <h2 class="text-center">Complaint Box</h2>
        <label for="name">Name:</label>
        <input type="text" name="name" id="name" required>

        <label for="email">Email:</label>
        <input type="email" name="email" id="email" required>

        <label for="complaint">Complaint:</label>
        <textarea name="complaint" id="complaint" required></textarea>

        <label for="photo">Upload Photo (optional):</label>
        <div class="photo-upload-container">
            <input type="file" name="photo" id="photo" accept="image/*">
            <button type="button" id="start-camera" class="camera-btn">
                <i class="fas fa-camera"></i> Use Camera
            </button>
        </div>

        <div class="preview-container">
            <video id="camera-preview" autoplay playsinline></video>
            <canvas id="photo-canvas"></canvas>
            <button type="button" id="capture-photo" class="camera-btn" style="display:none;">
                <i class="fas fa-camera"></i> Capture
            </button>
        </div>

        <input type="submit" value="Submit Complaint">
    </form>

    <a href="index.php" class="home-btn">Back to Home</a>

    <!-- Remove this entire section -->
    <!-- <div class="camera-container">
        <video id="camera-preview" autoplay></video>
        <canvas id="photo-canvas"></canvas>

        <div class="camera-buttons">
            <button id="start-camera" class="camera-btn">Start Camera</button>
            <button id="capture-photo" class="camera-btn" style="display:none;">Capture</button>
        </div>
    </div> -->

    <script>
        const cameraPreview = document.getElementById('camera-preview');
        const photoCanvas = document.getElementById('photo-canvas');
        const startCameraBtn = document.getElementById('start-camera');
        const captureBtn = document.getElementById('capture-photo');
        const fileInput = document.getElementById('photo');
        const previewContainer = document.querySelector('.preview-container');
        let stream;

        startCameraBtn.addEventListener('click', async () => {
            try {
                stream = await navigator.mediaDevices.getUserMedia({ video: true });
                cameraPreview.srcObject = stream;
                previewContainer.classList.add('active');
                cameraPreview.style.display = 'block';
                photoCanvas.style.display = 'none';
                captureBtn.style.display = 'inline-block';
            } catch (err) {
                alert('Camera access denied or not available.');
            }
        });

        captureBtn.addEventListener('click', () => {
            const ctx = photoCanvas.getContext('2d');
            photoCanvas.width = cameraPreview.videoWidth;
            photoCanvas.height = cameraPreview.videoHeight;
            ctx.drawImage(cameraPreview, 0, 0);

            photoCanvas.toBlob(blob => {
                const file = new File([blob], 'camera.jpg', { type: 'image/jpeg' });
                const dataTransfer = new DataTransfer();
                dataTransfer.items.add(file);
                fileInput.files = dataTransfer.files;
            }, 'image/jpeg');

            stream.getTracks().forEach(track => track.stop());
            cameraPreview.style.display = 'none';
            photoCanvas.style.display = 'block';
            captureBtn.style.display = 'none';
        });
    </script>
</body>

</html>
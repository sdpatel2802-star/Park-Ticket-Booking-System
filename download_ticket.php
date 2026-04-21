<?php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print Your Ticket - <?php echo htmlspecialchars($settings['site_name']); ?></title>
    <link rel="icon" type="image/png" href="<?php echo htmlspecialchars($settings['site_logo']); ?>">
    <style>
        :root {
            --primary-color: #2d5a27;    /* Dark forest green */
            --secondary-color: #1b4332;   /* Deep forest green */
            --accent-color: #40916c;      /* Medium forest green */
            --text-light: #ecf0f1;
            --background: #f5f7fa;
        }

        /* Remove the floating-tree related CSS and body::before tree */
        body {
            margin: 0;
            padding: 2rem;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        /* Add floating leaves */
        .floating-leaf {
            position: fixed;
            font-size: 3rem;
            opacity: 0.4;
            z-index: 0;
            color: rgba(255, 255, 255, 0.3);
            text-shadow: 0 0 20px rgba(45, 90, 39, 0.4);
            pointer-events: none;
            transform-origin: center;
        }

        .leaf-1 { 
            top: 15%; 
            left: 15%; 
            animation: leafFloat1 8s ease-in-out infinite;
        }
        .leaf-2 { 
            top: 25%; 
            right: 20%; 
            animation: leafFloat2 10s ease-in-out infinite;
        }
        .leaf-3 { 
            bottom: 20%; 
            left: 25%; 
            animation: leafFloat3 12s ease-in-out infinite;
        }
        .leaf-4 { 
            bottom: 30%; 
            right: 15%; 
            animation: leafFloat4 9s ease-in-out infinite;
        }

        @keyframes leafFloat1 {
            0% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-100px) rotate(180deg); }
            100% { transform: translateY(0) rotate(360deg); }
        }

        @keyframes leafFloat2 {
            0% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(80px) rotate(-180deg); }
            100% { transform: translateY(0) rotate(-360deg); }
        }

        @keyframes leafFloat3 {
            0% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-120px) rotate(180deg); }
            100% { transform: translateY(0) rotate(360deg); }
        }

        @keyframes leafFloat4 {
            0% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(90px) rotate(-180deg); }
            100% { transform: translateY(0) rotate(-360deg); }
        }

        /* Add tree background pattern */
        body::before {
            content: '🌳';
            position: fixed;
            font-size: 35rem;
            opacity: 0.1;
            z-index: 0;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: rgba(255, 255, 255, 0.1);
            text-shadow: 0 0 100px rgba(45, 90, 39, 0.8);
            animation: treeFloat 10s ease-in-out infinite;
        }

        @keyframes treeFloat {
            0% { transform: translate(-50%, -50%) scale(1) rotate(-1deg); }
            50% { transform: translate(-50%, -50%) scale(1.05) rotate(1deg); }
            100% { transform: translate(-50%, -50%) scale(1) rotate(-1deg); }
        }

        /* Multiple floating trees background */
        .floating-tree {
            position: fixed;
            font-size: 20rem;
            opacity: 0.1;
            z-index: 0;
            color: rgba(255, 255, 255, 0.1);
            text-shadow: 0 0 100px rgba(45, 90, 39, 0.8);
            pointer-events: none;
            transform-origin: center;
        }

        .tree-1 { 
            top: 10%; 
            left: 10%; 
            animation: treeFloat1 15s ease-in-out infinite;
        }
        .tree-2 { 
            top: 20%; 
            right: 15%; 
            animation: treeFloat2 12s ease-in-out infinite;
        }
        .tree-3 { 
            bottom: 15%; 
            left: 20%; 
            animation: treeFloat3 18s ease-in-out infinite;
        }
        .tree-4 { 
            bottom: 25%; 
            right: 10%; 
            animation: treeFloat4 14s ease-in-out infinite;
        }

        @keyframes treeFloat1 {
            0% { transform: translateY(0) scale(1) rotate(0deg); }
            50% { transform: translateY(-30px) scale(1.05) rotate(2deg); }
            100% { transform: translateY(0) scale(1) rotate(0deg); }
        }

        @keyframes treeFloat2 {
            0% { transform: translateY(0) scale(1) rotate(0deg); }
            50% { transform: translateY(30px) scale(1.05) rotate(-2deg); }
            100% { transform: translateY(0) scale(1) rotate(0deg); }
        }

        @keyframes treeFloat3 {
            0% { transform: translateY(0) scale(1) rotate(0deg); }
            50% { transform: translateY(-20px) scale(1.03) rotate(1deg); }
            100% { transform: translateY(0) scale(1) rotate(0deg); }
        }

        @keyframes treeFloat4 {
            0% { transform: translateY(0) scale(1) rotate(0deg); }
            50% { transform: translateY(20px) scale(1.03) rotate(-1deg); }
            100% { transform: translateY(0) scale(1) rotate(0deg); }
        }

        .container {
            background: rgba(255, 255, 255, 0.95);
            padding: 2.5rem;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 500px;
            text-align: center;
            position: relative;
            z-index: 1;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            animation: containerFloat 6s ease-in-out infinite;
        }

        @keyframes containerFloat {
            0% { transform: translateY(0); }
            50% { transform: translateY(-15px); }
            100% { transform: translateY(0); }
        }

        /* Add leaf decorations */
        .container::before,
        .container::after {
            content: '🍃';
            position: absolute;
            font-size: 2rem;
            opacity: 0.6;
            animation: leafFloat 6s ease-in-out infinite;
        }

        .container::before {
            top: -20px;
            left: -20px;
        }

        .container::after {
            bottom: -20px;
            right: -20px;
            transform: rotate(180deg);
        }

        @keyframes leafFloat {
            0% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-10px) rotate(10deg); }
            100% { transform: translateY(0) rotate(0deg); }
        }

        h1 {
            color: var(--primary-color);
            font-size: 2.5rem;
            margin-bottom: 2rem;
            position: relative;
            padding-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
        }

        h1::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: var(--accent-color);
            border-radius: 2px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .form-label {
            color: var(--secondary-color);
            font-weight: 600;
            font-size: 1.1rem;
            margin-bottom: 0.5rem;
            display: block;
            text-align: left;
        }

        .form-control {
            width: 100%;
            padding: 0.8rem;
            border: 2px solid #e1e8ed;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
            margin-bottom: 1.5rem;
        }

        .form-control:focus {
            border-color: var(--accent-color);
            outline: none;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }

        .btn {
            padding: 1rem 2rem;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-size: 1.1rem;
            margin: 0.5rem;
        }

        .btn-primary {
            background: var(--accent-color);
            border: none;
            color: white;
            width: 100%;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: var(--primary-color);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
        }

        .btn-secondary {
            background: rgba(27, 67, 50, 0.8);
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: var(--text-light);
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            margin-top: 1.5rem;
            transition: all 0.3s ease;
        }

        .btn-secondary:hover {
            background: var(--secondary-color);
            color: var(--text-light);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        @media (max-width: 768px) {
            body {
                padding: 1rem;
            }

            .container {
                padding: 1.5rem;
            }

            h1 {
                font-size: 2rem;
            }

            .btn {
                padding: 0.8rem 1.5rem;
                font-size: 1rem;
            }
        }
    </style>
</head>

<body>
    <div class="floating-leaf leaf-1">🍃</div>
    <div class="floating-leaf leaf-2">🍃</div>
    <div class="floating-leaf leaf-3">🍃</div>
    <div class="floating-leaf leaf-4">🍃</div>

    <div class="container">
        <h1>Print Your Ticket</h1>
        <form method="POST" action="fetch_ticket.php">
            <div class="mb-3">
                <label for="phone" class="form-label">Enter Phone Number:</label>
                <input type="text" class="form-control" id="phone" name="phone" required
                    placeholder="Enter your registered phone number">
            </div>
            <button type="submit" class="btn btn-primary">Download Ticket</button>
        </form>
        <a href="index.php" class="btn btn-secondary">
            <i class="fas fa-home"></i>
            Back to Home
        </a>
    </div>

    <!-- Keep Bootstrap JS -->
</body>

</html>

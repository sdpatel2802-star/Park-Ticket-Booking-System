<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// Handle form submission to make suggestion public
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['suggestion_id'])) {
    $suggestion_id = intval($_POST['suggestion_id']);

    // Update status to 'public'
    $stmt = $conn->prepare("UPDATE suggestions SET status = 'public' WHERE id = ?");
    $stmt->bind_param("i", $suggestion_id);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Suggestion made public successfully!";
    } else {
        $_SESSION['error'] = "Failed to update suggestion status.";
    }

    $stmt->close();
}

// Fetch all suggestions (both pending and public)
$sql = "SELECT * FROM suggestions ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Add Favicon -->
    <link rel="icon" type="image/png" href="../<?php echo htmlspecialchars($settings['site_logo']); ?>">
    <link rel="stylesheet" href="../assets/css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Suggestions - <?php echo htmlspecialchars($settings['site_name']); ?></title>
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #34495e;
            --accent-color: #3498db;
            --success-color: #2ecc71;
            --text-light: #ecf0f1;
            --text-dark: #2c3e50;
            --shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            padding: 2rem;
            min-height: 100vh;
        }

        .container {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            margin: 0 auto;
            max-width: 1200px;
        }

        h2 {
            color: var(--primary-color);
            font-size: 2rem;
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

        .alert {
            border-radius: 10px;
            padding: 1rem;
            margin-bottom: 1.5rem;
            font-weight: 500;
        }

        .table {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: var(--shadow);
        }

        .table thead th {
            background: var(--primary-color);
            color: var(--text-light);
            font-weight: 500;
            text-transform: uppercase;
            font-size: 0.9rem;
            padding: 1rem;
            border: none;
        }

        .table tbody td {
            padding: 1rem;
            vertical-align: middle;
            border-bottom: 1px solid #edf2f7;
            color: var(--text-dark);
        }

        .table tbody tr:hover {
            background-color: #f8fafc;
        }

        .public-suggestion {
            background-color: rgba(46, 204, 113, 0.1);
        }

        .public-suggestion:hover {
            background-color: rgba(46, 204, 113, 0.15) !important;
        }

        .btn-secondary {
            background: var(--accent-color);
            border: none;
            padding: 0.8rem 2rem;
            font-weight: 500;
            border-radius: 8px;
            transition: var(--transition);
        }

        .btn-secondary:hover {
            background: #2980b9;
            transform: translateY(-2px);
        }

        @media (max-width: 768px) {
            body {
                padding: 1rem;
            }

            .container {
                padding: 1rem;
            }

            h2 {
                font-size: 1.5rem;
            }

            .table {
                display: block;
                overflow-x: auto;
                white-space: nowrap;
            }

            .table thead th {
                padding: 0.75rem;
                font-size: 0.8rem;
            }

            .table tbody td {
                padding: 0.75rem;
                font-size: 0.9rem;
            }

            .btn-secondary {
                padding: 0.6rem 1.5rem;
            }
        }
    </style>
</head>

<body>

    <div class="container">
        <h2 class="text-center">User Suggestions</h2>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?php echo $_SESSION['success']; ?></div>
            <?php unset($_SESSION['success']); ?>
        <?php elseif (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger"><?php echo $_SESSION['error']; ?></div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Suggestion</th>
                    <th>Submitted On</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr
                        class="<?php echo isset($row['status']) && $row['status'] == 'public' ? 'public-suggestion' : ''; ?>">
                        <td><?php echo htmlspecialchars($row['id']); ?></td>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo htmlspecialchars($row['message']); ?></td>
                        <td><?php echo date('d-m-Y H:i:s', strtotime($row['created_at'])); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <div class="text-center mt-3">
            <a href="dashboard.php" class="btn btn-secondary">🏠 Home</a>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>

<?php
$conn->close();
?>
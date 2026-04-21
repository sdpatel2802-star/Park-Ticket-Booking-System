<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION['employee'])) {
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
    <link rel="stylesheet" href="../assets/css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
        <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #34495e;
            --accent-color: #3498db;
            --success-color: #2ecc71;
            --text-light: #ecf0f1;
            --background: #f5f7fa;
        }

        body {
            margin: 0;
            padding: 2rem;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            min-height: 100vh;
        }

        .container {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            margin: 2rem auto;
            max-width: 1200px;
        }

        h2 {
            color: var(--primary-color);
            font-size: 2rem;
            margin-bottom: 2rem;
            text-align: center;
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
            height: 4px;
            background: var(--accent-color);
            border-radius: 2px;
        }

        .btn-container {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .btn-secondary {
            background: var(--accent-color);
            border: none;
            padding: 0.8rem 1.5rem;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-secondary:hover {
            background: #2980b9;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(52, 152, 219, 0.2);
        }

        .table {
            border-radius: 8px;
            overflow: hidden;
            border: none;
        }

        .table thead th {
            background: var(--primary-color);
            color: var(--text-light);
            font-weight: 600;
            padding: 1rem;
            border: none;
        }

        .table tbody td {
            padding: 1rem;
            vertical-align: middle;
            border-color: #edf2f7;
        }

        .table tbody tr:hover {
            background-color: #f8fafc;
        }

        .complaint-photo {
            max-width: 150px;
            max-height: 150px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .complaint-photo:hover {
            transform: scale(1.1);
        }

        .alert {
            padding: 1rem;
            border-radius: 8px;
            font-weight: 500;
        }

        .alert-warning {
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #fde68a;
        }

        @media (max-width: 768px) {
            body {
                padding: 1rem;
            }

            .container {
                padding: 1rem;
                margin: 1rem;
            }

            .table-responsive {
                overflow-x: auto;
            }

            .complaint-photo {
                max-width: 100px;
                max-height: 100px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <h2 class="text-center">Public Complaints</h2>

        <!-- Buttons: Home -->
        <div class="btn-container">
            <a href="employee_panel.php" class="btn btn-secondary">Home</a>
        </div>

        <!-- Display Complaints -->
        <?php if ($result->num_rows > 0): ?>
            <table class="table table-bordered mt-3">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Complaint</th>
                        <th>Photo</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                            <td><?php echo nl2br(htmlspecialchars($row['complaint'])); ?></td>
                            <td>
                                <?php if (!empty($row['photo'])): ?>
                                    <img src="../<?php echo htmlspecialchars($row['photo']); ?>" class="complaint-photo"
                                        alt="Complaint Photo">
                                <?php else: ?>
                                    No Photo
                                <?php endif; ?>
                            </td>
                            <td><?php echo date("d-m-Y", strtotime($row['created_at'])); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="alert alert-warning text-center">No complaints found.</div>
        <?php endif; ?>
    </div>
</body>

</html>
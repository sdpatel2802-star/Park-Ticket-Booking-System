<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

try {
    // Query to count total employees
    $countQuery = "SELECT COUNT(*) AS total_employees FROM employee";
    $countStmt = $conn->prepare($countQuery);
    $countStmt->execute();
    $countResult = $countStmt->get_result();
    $total_employees = ($row = $countResult->fetch_assoc()) ? $row['total_employees'] : 0;
    $countStmt->close();

    // Query to get employee details
    $detailsQuery = "SELECT username, email, profile_image, created_at FROM employee";
    $detailsStmt = $conn->prepare($detailsQuery);
    $detailsStmt->execute();
    $detailsResult = $detailsStmt->get_result();

    // Store employee details in an array
    $employee_details = [];
    while ($row = $detailsResult->fetch_assoc()) {
        $employee_details[] = [
            'username' => htmlspecialchars($row['username']), // Prevent XSS
            'email' => htmlspecialchars($row['email']),
            'profile_image' => !empty($row['profile_image']) ? htmlspecialchars($row['profile_image']) : 'default-avatar.png',
            'created_at' => date('d-m-Y H:i:s', strtotime($row['created_at']))
        ];
    }
    $detailsStmt->close();
} catch (Exception $e) {
    die("Database connection failed: " . $e->getMessage());
}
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
    <title>Employee Details - <?php echo htmlspecialchars($settings['site_name']); ?></title>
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
            min-height: 100vh;
            margin: 0;
            padding: 2rem;
        }

        .container {
            background: white;
            padding: 2.5rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            max-width: 1000px;
            margin: 0 auto;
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
            height: 3px;
            background: var(--accent-color);
            border-radius: 2px;
        }

        h3 {
            color: var(--secondary-color);
            margin-bottom: 1.5rem;
            font-size: 1.5rem;
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin: 1.5rem 0;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: var(--shadow);
        }

        th {
            background: var(--primary-color);
            color: var(--text-light);
            font-weight: 500;
            text-transform: uppercase;
            font-size: 0.9rem;
            padding: 1rem;
            letter-spacing: 0.5px;
        }

        td {
            padding: 1rem;
            border-bottom: 1px solid #edf2f7;
            vertical-align: middle;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr:hover {
            background-color: #f8fafc;
        }

        img {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #fff;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            transition: var(--transition);
        }

        img:hover {
            transform: scale(1.1);
        }

        .no-data {
            padding: 2rem;
            text-align: center;
            color: #718096;
            font-style: italic;
        }

        .home-btn {
            display: inline-block;
            padding: 0.8rem 2rem;
            background: var(--success-color);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 500;
            transition: var(--transition);
            margin-top: 1.5rem;
        }

        .home-btn:hover {
            background: #27ae60;
            transform: translateY(-2px);
            color: white;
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

            td, th {
                padding: 0.75rem;
            }

            img {
                width: 50px;
                height: 50px;
            }
        }
    </style>
</head>

<body>
    <div class="container">

        <h2>Total employees: <?php echo $total_employees; ?></h2>

        <h3>employee Details:</h3>
        <table>
            <tr>
                <th>Profile Image</th>
                <th>Username</th>
                <th>Email</th>
                <th>Registered On</th>
            </tr>
            <?php
            if ($total_employees > 0) {
                foreach ($employee_details as $employee) {
                    echo "<tr>
                            <td><img src='" . $employee['profile_image'] . "' alt='Profile'></td>
                            <td>" . $employee['username'] . "</td>
                            <td>" . $employee['email'] . "</td>
                            <td>" . $employee['created_at'] . "</td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='4' class='no-data'>No employees found.</td></tr>";
            }
            ?>
        </table>

        <a href="dashboard.php" class="home-btn">🏠 Home</a> <!-- Home Button -->
    </div>
    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
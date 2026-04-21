<?php
require_once 'config.php';
session_start();
$conn = new mysqli("localhost", "root", "", "park_ticket_system");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch ticket details based on ticket ID from query string
if (isset($_GET['ticket_id']) && is_numeric($_GET['ticket_id'])) {
    $ticket_id = $_GET['ticket_id'];
    $stmt = $conn->prepare("SELECT * FROM tickets WHERE id = ?");
    $stmt->bind_param("i", $ticket_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        die("Ticket not found.");
    }

    $ticket_details = $result->fetch_assoc();
    $stmt->close();
} else {
    die("Invalid request. Ticket ID missing.");
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- Add Favicon -->
    <link rel="icon" type="image/png" href="<?php echo htmlspecialchars($settings['site_logo']); ?>">
    <link rel="stylesheet" href="assets/css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket Confirmation - <?php echo htmlspecialchars($settings['site_name']); ?></title>
        <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #34495e;
            --accent-color: #3498db;
            --text-light: #ecf0f1;
            --background: #f5f7fa;
            --success-color: #2ecc71;
        }

        body {
            margin: 0;
            padding: 2rem;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        h1 {
            color: var(--text-light);
            font-size: 2.5rem;
            margin-bottom: 2rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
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
            height: 4px;
            background: var(--accent-color);
            border-radius: 2px;
        }

        table {
            width: 100%;
            max-width: 800px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            margin: 2rem 0;
        }

        th, td {
            padding: 1.2rem;
            border: none;
            border-bottom: 1px solid #e1e8ed;
        }

        th {
            background: var(--background);
            color: var(--primary-color);
            font-weight: 600;
            width: 30%;
        }

        td {
            color: var(--secondary-color);
            font-size: 1.1rem;
        }

        tr:last-child th,
        tr:last-child td {
            border-bottom: none;
        }

        .button-container {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }

        .button {
            padding: 1rem 2rem;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            border: none;
            cursor: pointer;
        }

        .home-button {
            background: var(--accent-color);
            color: white;
        }

        .print-button {
            background: var(--success-color);
            color: white;
        }

        .button:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .home-button:hover {
            background: #2980b9;
        }

        .print-button:hover {
            background: #27ae60;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            h1 {
                color: var(--primary-color);
                text-shadow: none;
            }

            table {
                box-shadow: none;
            }

            .button-container {
                display: none;
            }
        }

        @media (max-width: 768px) {
            body {
                padding: 1rem;
            }

            h1 {
                font-size: 2rem;
            }

            table {
                font-size: 0.9rem;
            }

            th, td {
                padding: 0.8rem;
            }

            .button {
                padding: 0.8rem 1.5rem;
            }
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="ticket-details">
            <h1>Ticket Details</h1>
            <table class="table">
                <tr>
                    <th>Ticket ID:</th>
                    <td>#<?php echo $ticket_details['id']; ?></td>
                </tr>
                <tr>
                    <th>Name:</th>
                    <td><?php echo htmlspecialchars($ticket_details['name']); ?></td>
                </tr>
                <tr>
                    <th>Phone Number:</th>
                    <td><?php echo htmlspecialchars($ticket_details['phone']); ?></td>
                </tr>
                <tr>
                    <th>Visit Date:</th>
                    <td>
                        <?php
                        // Convert the visit_date to dd/mm/yyyy format for display
                        $visit_date = new DateTime($ticket_details['visit_date']);
                        echo htmlspecialchars($visit_date->format('d/m/Y'));
                        ?>
                    </td>
                </tr>
                <tr>
                    <th>Total Price</th>
                    <td>₹<?php echo htmlspecialchars($ticket_details['total_price']); ?></td>
                </tr>
            </table>
    </div>

    <div class="button-container">
        <a href="index.php" class="button home-button">🏠 Home</a>
        <button onclick="printTicket()" class="button print-button">Print Ticket</button>
    </div>

    <script>
        function printTicket() {
            window.print();
        }
    </script>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
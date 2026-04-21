<?php
require_once 'config.php';
session_start();

// Initialize ticket details
$ticket = null;
$error_message = "";

// Handle ticket fetch request
if (isset($_POST['phone']) && !empty($_POST['phone'])) {
    $phone = $_POST['phone'];

    // Fetch the most recent ticket for the entered phone number
    $stmt = $conn->prepare("SELECT * FROM tickets WHERE phone = ? ORDER BY id DESC LIMIT 1");
    $stmt->bind_param("s", $phone);
    $stmt->execute();
    $result = $stmt->get_result();
    $ticket = $result->fetch_assoc();
    $stmt->close();

    // Check if the ticket exists
    if (!$ticket) {
        $error_message = "❌ No ticket found for phone number: " . htmlspecialchars($phone);
    } elseif ($ticket['status'] === 'Cancelled') {
        // **Prevent downloading of canceled tickets**
        $error_message = "⚠️ This ticket has been CANCELLED and cannot be printed.";
        $ticket = null; // **Do not show ticket details**
    }
}

$conn->close();

// Function to format dates to dd/mm/yyyy
// Update the formatDate function to include the Gujarati day name
function formatDate($date, $includeTime = false)
{
    try {
        if ($date === null || $date == "0000-00-00" || empty($date)) {
            return date('d/m/Y');  // Return current date if no date provided
        }
        $timestamp = strtotime($date);
        if ($timestamp === false) {
            return date('d/m/Y');  // Return current date if invalid date
        }
        $dateTime = new DateTime($date);
        $gujaratiDay = getGujaratiDayName($date);
        return $includeTime
            ? date('d/m/Y H:i:s', $timestamp)
            : date('d/m/Y', $timestamp) . " ({$gujaratiDay})";
    } catch (Exception $e) {
        return date('d/m/Y');  // Return current date if any error occurs
    }
}

// Add this function if it doesn't exist
function getGujaratiDayName($date)
{
    $days = [
        'Sunday' => 'Sunday',
        'Monday' => 'Monday',
        'Tuesday' => 'Tuesday',
        'Wednesday' => 'Wednesday',
        'Thursday' => 'Thursday',
        'Friday' => 'Friday',
        'Saturday' => 'Saturday'
    ];
    return $days[date('l', strtotime($date))];
}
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
    <title><?php echo (isset($ticket['group']) && $ticket['group'] > 0) ? 'Group Ticket' : 'Individual Ticket'; ?> Details - <?php echo htmlspecialchars($settings['site_name']); ?></title>
    <style>
        :root {
            --primary-color: #2d5a27;    /* Forest green */
            --secondary-color: #1b4332;   /* Deep forest green */
            --accent-color: #40916c;      /* Medium forest green */
            --text-light: #ecf0f1;
            --background: #f0f7f0;        /* Light green tint */
            --leaf-shadow: rgba(45, 90, 39, 0.2);
        }

        body {
            margin: 0;
            padding: 2rem;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
            overflow-y: auto;
        }

        /* Update floating trees background */
        .floating-tree {
            position: fixed;
            font-size: 8rem;
            opacity: 0.15;
            z-index: 0;
            color: rgba(255, 255, 255, 0.2);
            text-shadow: 0 0 30px var(--leaf-shadow);
            pointer-events: none;
            transform-origin: center bottom;
        }

        .tree-1 { top: 10%; left: 5%; animation: treeFloat1 20s ease-in-out infinite; font-size: 10rem; }
        .tree-2 { top: 5%; right: 10%; animation: treeFloat2 25s ease-in-out infinite; font-size: 12rem; }
        .tree-3 { bottom: 5%; left: 15%; animation: treeFloat3 22s ease-in-out infinite; font-size: 9rem; }
        .tree-4 { bottom: 10%; right: 5%; animation: treeFloat4 18s ease-in-out infinite; font-size: 11rem; }

        @keyframes treeFloat1 {
            0% { transform: translateY(0) scale(1) rotate(-2deg); }
            50% { transform: translateY(-20px) scale(1.02) rotate(2deg); }
            100% { transform: translateY(0) scale(1) rotate(-2deg); }
        }

        @keyframes treeFloat2 {
            0% { transform: translateY(0) scale(1) rotate(2deg); }
            50% { transform: translateY(-15px) scale(1.01) rotate(-2deg); }
            100% { transform: translateY(0) scale(1) rotate(2deg); }
        }

        @keyframes treeFloat3 {
            0% { transform: translateY(0) scale(1) rotate(-1deg); }
            50% { transform: translateY(-25px) scale(1.03) rotate(1deg); }
            100% { transform: translateY(0) scale(1) rotate(-1deg); }
        }

        @keyframes treeFloat4 {
            0% { transform: translateY(0) scale(1) rotate(1deg); }
            50% { transform: translateY(-18px) scale(1.02) rotate(-1deg); }
            100% { transform: translateY(0) scale(1) rotate(1deg); }
        }

        /* Add floating leaves background */
        .floating-leaf {
            position: fixed;
            font-size: 2rem;
            opacity: 0.3;
            z-index: 0;
            color: rgba(255, 255, 255, 0.3);
            text-shadow: 0 0 20px var(--leaf-shadow);
            pointer-events: none;
            animation: leafFloat 10s ease-in-out infinite;
        }

        .leaf-1 { top: 15%; left: 15%; animation-delay: 0s; }
        .leaf-2 { top: 25%; right: 20%; animation-delay: -2s; }
        .leaf-3 { bottom: 20%; left: 25%; animation-delay: -4s; }
        .leaf-4 { bottom: 30%; right: 15%; animation-delay: -6s; }

        @keyframes leafFloat {
            0% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-100px) rotate(180deg); }
            100% { transform: translateY(0) rotate(360deg); }
        }

        .container {
            max-width: 800px;
            margin: 2rem auto;
            position: relative;
            z-index: 1;
            perspective: 1000px;
        }

        .card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            position: relative;
            transform-style: preserve-3d;
            animation: cardFloat 6s ease-in-out infinite;
        }

        @keyframes cardFloat {
            0% {
                transform: translateY(0) rotateX(2deg);
            }
            50% {
                transform: translateY(-15px) rotateX(-2deg);
            }
            100% {
                transform: translateY(0) rotateX(2deg);
            }
        }

        /* Add hover effect */
        .card:hover {
            animation-play-state: paused;
            transform: translateY(-10px) scale(1.01);
            transition: all 0.3s ease;
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.3);
        }

        /* Add leaf decorations to card */
        .card::before,
        .card::after {
            content: '🍃';
            position: absolute;
            font-size: 2rem;
            opacity: 0.6;
            animation: cardLeafFloat 6s ease-in-out infinite;
        }

        .card::before {
            top: -10px;
            left: -10px;
        }

        .card::after {
            bottom: -10px;
            right: -10px;
            transform: rotate(180deg);
        }

        @keyframes cardLeafFloat {
            0% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-10px) rotate(10deg); }
            100% { transform: translateY(0) rotate(0deg); }
        }

        .card-header {
            background: var(--primary-color);
            color: var(--text-light);
            padding: 1.5rem;
            border-bottom: none;
            position: relative;
            overflow: hidden;
        }

        .card-header::after {
            content: '🍃';
            position: absolute;
            right: -20px;
            bottom: -20px;
            font-size: 5rem;
            opacity: 0.1;
            transform: rotate(15deg);
        }

        .card-header h2 {
            margin: 0;
            font-size: 2rem;
            position: relative;
            padding-bottom: 1rem;
        }
        .card-header h2::after {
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
        .card-body {
            padding: 2rem;
        }
        .card-body p {
            font-size: 1.1rem;
            margin-bottom: 1rem;
            padding: 0.8rem;
            border-radius: 8px;
            background: var(--background);
        }
        .card-body strong {
            color: var(--primary-color);
            min-width: 120px;
            display: inline-block;
        }
        .btn {
            padding: 1rem 2rem;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s ease;
            margin: 0.5rem;
        }
        .btn-primary {
            background: var(--accent-color);
            border: none;
            box-shadow: 0 4px 15px var(--leaf-shadow);
        }

        .btn-primary:hover {
            background: var(--primary-color);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px var(--leaf-shadow);
        }

        .btn-secondary {
            background: rgba(27, 67, 50, 0.8);
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: var(--text-light);
        }

        .group-members-section {
            background: rgba(240, 247, 240, 0.8);
            border-radius: 15px;
            padding: 20px;
            margin: 20px 0;
            border: 1px solid rgba(64, 145, 108, 0.2);
            box-shadow: 0 10px 20px var(--leaf-shadow);
        }

        .table {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px var(--leaf-shadow);
        }

        .table th {
            background: var(--primary-color);
            color: var(--text-light);
            padding: 15px;
            font-weight: 600;
        }

        .table td {
            padding: 10px;
            vertical-align: middle;
        }
    </style>
</head>
<body>
    <div class="floating-tree tree-1">🍃</div>
    <div class="floating-tree tree-2">🍃</div>
    <div class="floating-tree tree-3">🍃</div>
    <div class="floating-tree tree-4">🍃</div>

    <div class="container mt-5">
        <div class="card">
            <div class="card-header text-center">
                <h2>Ticket Details</h2>
            </div>
            <div class="card-body">
                <?php if ($ticket): ?>
                    <p><strong>Name:</strong> <?php echo htmlspecialchars($ticket['name']); ?></p>
                    <p><strong>Phone:</strong> <?php echo htmlspecialchars($ticket['phone']); ?></p>
                    <?php if (isset($ticket['group']) && $ticket['group'] > 0): ?>
                        <p><strong>Group Members:</strong> <?php echo htmlspecialchars($ticket['group']); ?></p>
                        <?php
                        // Reestablish database connection for group members
                        $conn = new mysqli("localhost", "root", "", "park_ticket_system");
                        // Fetch group members details
                        $group_members_sql = "SELECT * FROM group_members WHERE ticket_id = ?";
                        $stmt = $conn->prepare($group_members_sql);
                        $stmt->bind_param("i", $ticket['id']);
                        $stmt->execute();
                        $group_members_result = $stmt->get_result();
                        if ($group_members_result && $group_members_result->num_rows > 0):
                        ?>
                            <div class="group-members-section">
                                <h4>Group Members List:</h4>
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>Name</th>
                                                <th>Phone</th>
                                                <th>Age Category</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php while($member = $group_members_result->fetch_assoc()): ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars($member['member_name']); ?></td>
                                                    <td><?php echo htmlspecialchars($member['member_phone']); ?></td>
                                                    <td><?php echo htmlspecialchars($member['age_category']); ?></td>
                                                </tr>
                                            <?php endwhile; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        <?php
                            $stmt->close();
                            $conn->close();
                        endif;
                        ?>
                    <?php else: ?>
                        <p><strong>Adults:</strong> <?php echo htmlspecialchars($ticket['adult']); ?></p>
                        <p><strong>Children:</strong> <?php echo htmlspecialchars($ticket['child']); ?></p>
                        <p><strong>Senior Citizens:</strong> <?php echo htmlspecialchars($ticket['senior']); ?></p>
                    <?php endif; ?>
                    <p><strong>Visit Date:</strong>
                        <?php echo formatDate($ticket['visit_date']); ?>
                    </p>
                    <p><strong>Total Price:</strong> ₹<?php echo htmlspecialchars($ticket['total_price']); ?></p>
                    <p><strong>Payment Status:</strong> <?php echo htmlspecialchars($ticket['payment_status']); ?></p>
                    <!-- Print and Home buttons -->
                    <button class="btn btn-primary no-print" onclick="window.print()">Print Ticket</button>
                    <a href="index.php" class="btn btn-secondary no-print">🏠 Home</a>
                <?php else: ?>
                    <p class="text-danger"><?php echo $error_message; ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
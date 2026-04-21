<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION['employee'])) {
    header("Location: login.php");
    exit();
}

// Function to format dates to dd/mm/yyyy
function formatDate($date, $includeTime = false)
{
    if ($date === null || $date == "0000-00-00" || empty($date)) {
        return "-";
    }
    $dateTime = new DateTime($date);
    $gujaratiDay = getGujaratiDayName($date);
    return $includeTime 
        ? $dateTime->format('d/m/Y H:i:s')
        : $dateTime->format('d/m/Y') . " ({$gujaratiDay})";
}

function getGujaratiDayName($date) {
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

// Fetch all tickets with pricing details
$query = "SELECT t.*, p.*,
    (t.adult * p.adult_price) as adult_total,
    (t.child * p.child_price) as child_total,
    (t.senior * p.senior_price) as senior_total,
    CASE DAYOFWEEK(t.visit_date)
        WHEN 1 THEN p.sunday_discount
        WHEN 2 THEN p.monday_discount
        WHEN 3 THEN p.tuesday_discount
        WHEN 4 THEN p.wednesday_discount
        WHEN 5 THEN p.thursday_discount
        WHEN 6 THEN p.friday_discount
        WHEN 7 THEN p.saturday_discount
    END as day_discount,
    (t.adult * p.adult_price + t.child * p.child_price + t.senior * p.senior_price) * 
    (1 - CASE DAYOFWEEK(t.visit_date)
        WHEN 1 THEN p.sunday_discount/100
        WHEN 2 THEN p.monday_discount/100
        WHEN 3 THEN p.tuesday_discount/100
        WHEN 4 THEN p.wednesday_discount/100
        WHEN 5 THEN p.thursday_discount/100
        WHEN 6 THEN p.friday_discount/100
        WHEN 7 THEN p.saturday_discount/100
        ELSE 0
    END) as final_price,
    t.id as ticket_id,
    t.cancel_date,
    t.purchase_date,
    t.payment_status,
    t.total_price
    FROM tickets t
    JOIN ticket_prices p ON p.id = (
        SELECT MAX(id) FROM ticket_prices
    )
    ORDER BY t.visit_date ASC";

$result = $conn->query($query);

// Separate active and canceled tickets
$active_tickets = [];
$canceled_tickets = [];

while ($row = $result->fetch_assoc()) {
    if (strtolower($row['status']) === 'cancelled') {
        $canceled_tickets[] = $row;
    } else {
        $active_tickets[] = $row;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="icon" type="image/png" href="../<?php echo htmlspecialchars($settings['site_logo']); ?>">
    <link rel="stylesheet" href="../assets/css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Tickets - <?php echo htmlspecialchars($settings['site_name']); ?></title>
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #34495e;
            --accent-color: #3498db;
            --success-color: #2ecc71;
            --danger-color: #e74c3c;
            --text-light: #ecf0f1;
            --shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            padding: 2rem 0;
            min-height: 100vh;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
            background: white;
            border-radius: 15px;
            box-shadow: var(--shadow);
        }

        h1 {
            color: var(--primary-color);
            margin-bottom: 2rem;
            font-weight: 600;
            position: relative;
            padding-bottom: 1rem;
            text-align: center;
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

        .table-section {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        h3 {
            margin-bottom: 1.5rem;
            font-weight: 600;
            color: var(--primary-color);
        }

        .table {
            margin-bottom: 0;
        }

        .table thead th {
            background: var(--primary-color);
            color: var(--text-light);
            font-weight: 500;
            border: none;
            padding: 1rem;
        }

        .table tbody td {
            padding: 1rem;
            vertical-align: middle;
        }

        .status-active {
            color: var(--success-color);
            font-weight: 500;
        }

        .status-cancelled {
            color: var(--danger-color);
            font-weight: 500;
        }

        .status-paid {
            background-color: rgba(46, 204, 113, 0.1);
            color: var(--success-color);
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 500;
        }

        .status-unpaid {
            background-color: rgba(231, 76, 60, 0.1);
            color: var(--danger-color);
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 500;
        }

        .status-refunded {
            background-color: rgba(52, 152, 219, 0.1);
            color: var(--accent-color);
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 500;
        }

        .btn-section {
            text-align: center;
            margin-top: 2rem;
        }

        .btn-secondary {
            background: var(--secondary-color);
            border: none;
            padding: 0.8rem 2rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-secondary:hover {
            background: var(--primary-color);
            transform: translateY(-2px);
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Ticket Management</h1>

        <!-- Active Tickets Section -->
        <div class="table-section">
            <h3 class="text-success">✅ Active Tickets</h3>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Ticket ID</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Adults (₹)</th>
                            <th>Children (₹)</th>
                            <th>Senior Citizens (₹)</th>
                            <th>Subtotal</th>
                            <th>Discount</th>
                            <th>Final Price</th>
                            <th>Visit Date</th>
                            <th>Status</th>
                            <th>Payment Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($active_tickets)): ?>
                            <?php 
                            $counter = 1;
                            foreach ($active_tickets as $row): 
                            ?>
                                <tr>
                                    <td><?= $counter++ ?></td>
                                    <td><?= htmlspecialchars($row['name']) ?></td>
                                    <td><?= htmlspecialchars($row['phone']) ?></td>
                                    <td><?= htmlspecialchars($row['adult']) ?> × ₹<?= htmlspecialchars($row['adult_price']) ?> = ₹<?= htmlspecialchars($row['adult_total']) ?></td>
                                    <td><?= htmlspecialchars($row['child']) ?> × ₹<?= htmlspecialchars($row['child_price']) ?> = ₹<?= htmlspecialchars($row['child_total']) ?></td>
                                    <td><?= htmlspecialchars($row['senior']) ?> × ₹<?= htmlspecialchars($row['senior_price']) ?> = ₹<?= htmlspecialchars($row['senior_total']) ?></td>
                                    <td>₹<?= htmlspecialchars($row['adult_total'] + $row['child_total'] + $row['senior_total']) ?></td>
                                    <td><?php 
                                        echo $row['day_discount'] > 0 
                                            ? "{$row['day_discount']}% OFF" 
                                            : "No Discount"; 
                                    ?></td>
                                    <td>₹<?= htmlspecialchars(number_format($row['final_price'], 2)) ?></td>
                                    <td><?= formatDate($row['visit_date']) ?></td>
                                    <td class="status-active"><?= htmlspecialchars($row['status']) ?></td>
                                    <td class="<?= strtolower($row['payment_status']) === 'paid' ? 'status-paid' : 'status-unpaid' ?>">
                                        <?= htmlspecialchars($row['payment_status']) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="12" class="text-center">No active tickets.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Canceled Tickets Section -->
        <div class="table-section">
            <h3 class="text-danger">❌ Canceled Tickets</h3>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Ticket ID</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Adults (₹)</th>
                            <th>Children (₹)</th>
                            <th>Senior Citizens (₹)</th>
                            <th>Subtotal</th>
                            <th>Discount</th>
                            <th>Final Price</th>
                            <th>Visit Date</th>
                            <th>Status</th>
                            <th>Payment Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($canceled_tickets)): ?>
                            <?php 
                            $counter = 1;
                            foreach ($canceled_tickets as $row): 
                            ?>
                                <tr>
                                    <td><?= $counter++ ?></td>
                                    <td><?= htmlspecialchars($row['name']) ?></td>
                                    <td><?= htmlspecialchars($row['phone']) ?></td>
                                    <td><?= htmlspecialchars($row['adult']) ?> × ₹<?= htmlspecialchars($row['adult_price']) ?> = ₹<?= htmlspecialchars($row['adult_total']) ?></td>
                                    <td><?= htmlspecialchars($row['child']) ?> × ₹<?= htmlspecialchars($row['child_price']) ?> = ₹<?= htmlspecialchars($row['child_total']) ?></td>
                                    <td><?= htmlspecialchars($row['senior']) ?> × ₹<?= htmlspecialchars($row['senior_price']) ?> = ₹<?= htmlspecialchars($row['senior_total']) ?></td>
                                    <td>₹<?= htmlspecialchars($row['adult_total'] + $row['child_total'] + $row['senior_total']) ?></td>
                                    <td><?php 
                                        echo $row['day_discount'] > 0 
                                            ? "{$row['day_discount']}% OFF" 
                                            : "No Discount"; 
                                    ?></td>
                                    <td>₹<?= htmlspecialchars(number_format($row['final_price'], 2)) ?></td>
                                    <td><?= formatDate($row['visit_date']) ?></td>
                                    <td class="status-cancelled"><?= htmlspecialchars($row['status']) ?></td>
                                    <td class="<?= strtolower($row['status']) === 'cancelled' ? 'status-refunded' : (strtolower($row['payment_status']) === 'paid' ? 'status-paid' : 'status-unpaid') ?>">
                                        <?= strtolower($row['status']) === 'cancelled' ? 'Refunded' : htmlspecialchars($row['payment_status']) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="12" class="text-center">No canceled tickets.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="btn-section">
            <a href="employee_panel.php" class="btn btn-secondary">Back to Employee Panel</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
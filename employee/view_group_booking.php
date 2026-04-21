<?php
session_start();
require_once '../config.php';

// Function to format dates with Gujarati day names
function formatDate($date, $includeTime = false) {
    try {
        if ($date === null || $date == "0000-00-00" || empty($date)) {
            return date('d/m/Y');
        }
        $timestamp = strtotime($date);
        if ($timestamp === false) {
            return date('d/m/Y');
        }
        $dateTime = new DateTime($date);
        $gujaratiDay = getGujaratiDayName($date);
        return $includeTime 
            ? date('d/m/Y H:i:s', $timestamp)
            : date('d/m/Y', $timestamp) . " ({$gujaratiDay})";
    } catch (Exception $e) {
        return date('d/m/Y');
    }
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

// Fetch all group tickets
$query = "SELECT t.*, p.*,
    (t.adult * p.adult_price) as adult_total,
    (t.child * p.child_price) as child_total,
    (t.senior * p.senior_price) as senior_total,
    CASE 
        WHEN (t.adult + t.child + t.senior) >= 20 THEN p.group_discount_20
        WHEN (t.adult + t.child + t.senior) >= 15 THEN p.group_discount_15
        WHEN (t.adult + t.child + t.senior) >= 10 THEN p.group_discount_10
        WHEN (t.adult + t.child + t.senior) >= 5 THEN p.group_discount_5
        ELSE 0
    END as group_discount,
    t.id as ticket_id,
    t.cancel_date,
    t.purchase_date,
    t.payment_status,
    t.total_price
    FROM tickets t
    JOIN ticket_prices p ON p.id = (
        SELECT MAX(id) FROM ticket_prices
    )
    WHERE t.is_group = 'Yes'
    ORDER BY t.visit_date ASC";

$result = $conn->query($query);

// Separate active and canceled group tickets
$active_group = [];
$canceled_group = [];

while ($row = $result->fetch_assoc()) {
    if (strtolower($row['status']) === 'cancelled') {
        $canceled_group[] = $row;
    } else {
        $active_group[] = $row;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Group Tickets - <?php echo htmlspecialchars($settings['site_name']); ?></title>
    <link rel="icon" type="image/png" href="../<?php echo htmlspecialchars($settings['site_logo']); ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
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
            background: #f0f2f5;
            padding: 2rem 0;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 1rem;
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
            box-shadow: var(--shadow);
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .table thead th {
            background: var(--primary-color);
            color: var(--text-light);
            font-weight: 500;
            border: none;
            padding: 1rem;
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

        .organization-info {
            font-size: 0.9rem;
            color: var(--secondary-color);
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

        @media (max-width: 992px) {
            .table-responsive {
                overflow-x: auto;
            }
            .container {
                padding: 0.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Group Tickets</h1>

        <!-- Active Group Tickets Section -->
        <div class="table-section">
            <h3 class="text-success">✅ Active Group Tickets</h3>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Ticket ID</th>
                            <th>Name</th>
                            <th>Contact Number</th>
                            <th>Adults (₹)</th>
                            <th>Children (₹)</th>
                            <th>Senior Citizens (₹)</th>
                            <th>Subtotal</th>
                            <th>Group Discount</th>
                            <th>Final Price</th>
                            <th>Visit Date</th>
                            <th>Status</th>
                            <th>Payment Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($active_group)): ?>
                            <?php 
                            $counter = 1;
                            foreach ($active_group as $row): 
                                $subtotal = $row['adult_total'] + $row['child_total'] + $row['senior_total'];
                                $final_price = $subtotal * (1 - ($row['group_discount'] / 100));
                            ?>
                                <tr>
                                    <td><?= $counter++ ?></td>
                                    <td><?= htmlspecialchars($row['name']) ?></td>
                                    <td><?= htmlspecialchars($row['phone']) ?></td>
                                    <td><?= $row['adult'] ?> × ₹<?= $row['adult_price'] ?> = ₹<?= $row['adult_total'] ?></td>
                                    <td><?= $row['child'] ?> × ₹<?= $row['child_price'] ?> = ₹<?= $row['child_total'] ?></td>
                                    <td><?= $row['senior'] ?> × ₹<?= $row['senior_price'] ?> = ₹<?= $row['senior_total'] ?></td>
                                    <td>₹<?= number_format($subtotal, 2) ?></td>
                                    <td><?= $row['group_discount'] ?>% OFF</td>
                                    <td>₹<?= number_format($final_price, 2) ?></td>
                                    <td><?= formatDate($row['visit_date']) ?></td>
                                    <td class="status-active"><?= htmlspecialchars($row['status']) ?></td>
                                    <td class="<?= strtolower($row['payment_status']) === 'paid' ? 'status-paid' : 'status-unpaid' ?>">
                                        <?= htmlspecialchars($row['payment_status']) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="12" class="text-center">No active group tickets found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Canceled Group Tickets Section -->
        <div class="table-section">
            <h3 class="text-danger">❌ Canceled Group Tickets</h3>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Ticket ID</th>
                            <th>Name</th>
                            <th>Contact Number</th>
                            <th>Adults (₹)</th>
                            <th>Children (₹)</th>
                            <th>Senior Citizens (₹)</th>
                            <th>Subtotal</th>
                            <th>Group Discount</th>
                            <th>Final Price</th>
                            <th>Visit Date</th>
                            <th>Status</th>
                            <th>Payment Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($canceled_group)): ?>
                            <?php 
                            $counter = 1;
                            foreach ($canceled_group as $row): 
                                $subtotal = $row['adult_total'] + $row['child_total'] + $row['senior_total'];
                                $final_price = $subtotal * (1 - ($row['group_discount'] / 100));
                            ?>
                                <tr>
                                    <td><?= $counter++ ?></td>
                                    <td><?= htmlspecialchars($row['name']) ?></td>
                                    <td><?= htmlspecialchars($row['phone']) ?></td>
                                    <td><?= $row['adult'] ?> × ₹<?= $row['adult_price'] ?> = ₹<?= $row['adult_total'] ?></td>
                                    <td><?= $row['child'] ?> × ₹<?= $row['child_price'] ?> = ₹<?= $row['child_total'] ?></td>
                                    <td><?= $row['senior'] ?> × ₹<?= $row['senior_price'] ?> = ₹<?= $row['senior_total'] ?></td>
                                    <td>₹<?= number_format($subtotal, 2) ?></td>
                                    <td><?= $row['group_discount'] ?>% OFF</td>
                                    <td>₹<?= number_format($final_price, 2) ?></td>
                                    <td><?= formatDate($row['visit_date']) ?></td>
                                    <td class="status-cancelled"><?= htmlspecialchars($row['status']) ?></td>
                                    <td class="status-refunded">Refunded</td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="12" class="text-center">No canceled group tickets found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="btn-section">
            <a href="view_types_booking.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Admin Panel
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
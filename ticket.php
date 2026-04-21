<?php
require_once 'config.php';
// Start session
session_start();

// Function to format dates to dd/mm/yyyy
function formatDate($date)
{
    try {
        if ($date === null || $date == "0000-00-00" || empty($date)) {
            return date('d/m/Y');  // Return current date if no date provided
        }
        $timestamp = strtotime($date);
        if ($timestamp === false) {
            return date('d/m/Y');  // Return current date if invalid date
        }
        return date('d/m/Y', $timestamp);  // Format the valid date
    } catch (Exception $e) {
        return date('d/m/Y');  // Return current date if any error occurs
    }
}

// Fetch the latest ticket purchase details
$sql = "SELECT t.*, p.*, 
        (t.adult * p.adult_price) as adult_total,
        (t.child * p.child_price) as child_total,
        (t.senior * p.senior_price) as senior_total,
        CASE 
            WHEN t.is_group = 'yes' THEN
                CASE
                    WHEN (t.adult + t.child + t.senior) >= 20 THEN p.group_discount_20
                    WHEN (t.adult + t.child + t.senior) >= 15 THEN p.group_discount_15
                    WHEN (t.adult + t.child + t.senior) >= 10 THEN p.group_discount_10
                    WHEN (t.adult + t.child + t.senior) >= 5 THEN p.group_discount_5
                    ELSE 0
                END
            ELSE 0
        END as applied_group_discount
        FROM tickets t 
        JOIN ticket_prices p ON p.id = (SELECT MAX(id) FROM ticket_prices)
        WHERE t.id = ?";

$stmt = $conn->prepare($sql);
$ticket_id = isset($_SESSION['ticket_id']) ? $_SESSION['ticket_id'] : 0;
$stmt->bind_param("i", $ticket_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows > 0) {
    $ticket = $result->fetch_assoc();
    
    // Calculate subtotal before discount
    $subtotal = ($ticket['adult_total'] + $ticket['child_total'] + $ticket['senior_total']);
    
    // Get the discount for the visit date
    $visit_date = new DateTime($ticket['visit_date']);
    $day_columns = ['sunday_discount', 'monday_discount', 'tuesday_discount', 'wednesday_discount', 'thursday_discount', 'friday_discount', 'saturday_discount'];
    $applied_discount = $ticket[$day_columns[$visit_date->format('w')]];
    
    // Calculate final price with all discounts
    $discount_amount = 0;
    $final_price = $subtotal;
    $group_discount_amount = 0;
    $day_discount_amount = 0;
    
    // Apply group discount if applicable
    if ($ticket['is_group'] === 'yes' && $ticket['applied_group_discount'] > 0) {
        $group_discount_amount = ($subtotal * $ticket['applied_group_discount'] / 100);
        $discount_amount += $group_discount_amount;
        $final_price -= $group_discount_amount;
    }
    // Apply day discount only for non-group tickets
    else if ($applied_discount > 0) {
        $day_discount_amount = ($final_price * $applied_discount / 100);
        $discount_amount += $day_discount_amount;
        $final_price -= $day_discount_amount;
    }
    
    // Update the total_price in the database
    $update_sql = "UPDATE tickets SET total_price = ? WHERE id = ?";
    $stmt = $conn->prepare($update_sql);
    $stmt->bind_param("di", $final_price, $ticket['id']);
    $stmt->execute();
    $stmt->close();
    
    // Update the ticket array with new total_price
    $ticket['total_price'] = $final_price;
} else {
    die("No ticket details found. Please try again or contact support.");
}
// Remove the $conn->close() from here
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="icon" type="image/png" href="<?php echo htmlspecialchars($settings['site_logo']); ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket Details - <?php echo htmlspecialchars($settings['site_name']); ?></title>
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #34495e;
            --accent-color: #3498db;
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
            max-width: 800px;
            margin: 2rem auto;
        }

        .card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            overflow: hidden;
        }

        .card-header {
            background: var(--primary-color);
            color: var(--text-light);
            padding: 1.5rem;
            border-bottom: none;
        }

        .card-header h2 {
            margin: 0;
            font-size: 2rem;
            position: relative;
            padding-bottom: 1rem;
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
        
        .table {
            background: white;
            border-radius: 8px;
            overflow: hidden;
        }
        
        .table th {
            background: var(--primary-color);
            color: var(--text-light);
            padding: 12px;
        }
        
        .table td {
            padding: 10px;
            vertical-align: middle;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }
            .card {
                box-shadow: none;
            }
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="card">
            <div class="card-header text-center">
                <h2>Ticket Details</h2>
            </div>
            <div class="card-body">
                <p><strong>Ticket Type:</strong> <?php echo htmlspecialchars($ticket['is_group'] === 'yes' ? 'Group Ticket' : 'Individual Ticket'); ?></p>
                <p><strong>Name:</strong> <?php echo htmlspecialchars($ticket['name']); ?></p>
                <p><strong>Phone:</strong> <?php echo htmlspecialchars($ticket['phone']); ?></p>
                
                
                <?php if ($ticket['is_group'] === 'yes'): ?>
                    <p><strong>Adults:</strong> <?php echo htmlspecialchars($ticket['adult']); ?> × ₹<?php echo htmlspecialchars($ticket['adult_price']); ?> = ₹<?php echo htmlspecialchars($ticket['adult_total']); ?></p>
                    <p><strong>Children:</strong> <?php echo htmlspecialchars($ticket['child']); ?> × ₹<?php echo htmlspecialchars($ticket['child_price']); ?> = ₹<?php echo htmlspecialchars($ticket['child_total']); ?></p>
                    <p><strong>Senior Citizens:</strong> <?php echo htmlspecialchars($ticket['senior']); ?> × ₹<?php echo htmlspecialchars($ticket['senior_price']); ?> = ₹<?php echo htmlspecialchars($ticket['senior_total']); ?></p>
                    <p><strong>Subtotal:</strong> ₹<?php echo htmlspecialchars($subtotal); ?></p>
                    
                    <?php if ($ticket['applied_group_discount'] > 0): ?>
                    <p><strong>Group Discount:</strong> <?php echo htmlspecialchars($ticket['applied_group_discount']); ?>% OFF (- ₹<?php echo htmlspecialchars($group_discount_amount); ?>)</p>
                    <?php endif; ?>
                <?php else: ?>
                    <p><strong>Adults:</strong> <?php echo htmlspecialchars($ticket['adult']); ?> × ₹<?php echo htmlspecialchars($ticket['adult_price']); ?> = ₹<?php echo htmlspecialchars($ticket['adult_total']); ?></p>
                    <p><strong>Children:</strong> <?php echo htmlspecialchars($ticket['child']); ?> × ₹<?php echo htmlspecialchars($ticket['child_price']); ?> = ₹<?php echo htmlspecialchars($ticket['child_total']); ?></p>
                    <p><strong>Senior Citizens:</strong> <?php echo htmlspecialchars($ticket['senior']); ?> × ₹<?php echo htmlspecialchars($ticket['senior_price']); ?> = ₹<?php echo htmlspecialchars($ticket['senior_total']); ?></p>
                    <p><strong>Subtotal:</strong> ₹<?php echo htmlspecialchars($subtotal); ?></p>
                    
                    <?php if ($applied_discount > 0): ?>
                    <p><strong>Day Discount:</strong> <?php echo htmlspecialchars($applied_discount); ?>% OFF (- ₹<?php echo htmlspecialchars($day_discount_amount); ?>)</p>
                    <?php endif; ?>
                <?php endif; ?>
                
                <p><strong>Visit Date:</strong> <?php echo htmlspecialchars(formatDate($ticket['visit_date'])); ?></p>
                <p><strong>Final Price:</strong> ₹<?php echo htmlspecialchars($final_price); ?></p>
                <p><strong>Payment Status:</strong> <?php echo htmlspecialchars($ticket['payment_status']); ?></p>

                <button class="btn btn-primary no-print" onclick="window.print()">Print Ticket</button>
                <a href="index.php" class="btn btn-secondary no-print">🏠 Home</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<style>
    .group-members-section {
        margin: 20px 0;
        padding: 15px;
        background: var(--background);
        border-radius: 8px;
    }
    
    .group-members-section h4 {
        color: var(--primary-color);
        margin-bottom: 15px;
    }
</style>
<?php
// Close the database connection at the very end of the file
$conn->close();
?>
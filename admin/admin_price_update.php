<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$message = "";
$message_type = "";

// Handle price updates
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $adult_price = $_POST['adult_price'];
    $child_price = $_POST['child_price'];
    $senior_price = $_POST['senior_price'];
    $group_adult_price = $_POST['group_adult_price'];
    $group_child_price = $_POST['group_child_price'];
    $group_senior_price = $_POST['group_senior_price'];
    $group_discount_5 = $_POST['group_discount_5'];
    $group_discount_10 = $_POST['group_discount_10'];
    $group_discount_15 = $_POST['group_discount_15'];
    $group_discount_20 = $_POST['group_discount_20'];
    $monday_discount = $_POST['monday_discount'];
    $tuesday_discount = $_POST['tuesday_discount'];
    $wednesday_discount = $_POST['wednesday_discount'];
    $thursday_discount = $_POST['thursday_discount'];
    $friday_discount = $_POST['friday_discount'];
    $saturday_discount = $_POST['saturday_discount'];
    $sunday_discount = $_POST['sunday_discount'];

    $stmt = $conn->prepare("UPDATE ticket_prices SET 
        adult_price = ?, child_price = ?, senior_price = ?, 
        group_adult_price = ?, group_child_price = ?, group_senior_price = ?, 
        group_discount_5 = ?, group_discount_10 = ?, group_discount_15 = ?, group_discount_20 = ?, 
        monday_discount = ?, tuesday_discount = ?, wednesday_discount = ?, 
        thursday_discount = ?, friday_discount = ?, saturday_discount = ?, sunday_discount = ? 
        WHERE id = (SELECT MAX(id) FROM (SELECT id FROM ticket_prices) as temp)");
    
    $stmt->bind_param("ddddddddddddddddd", 
        $adult_price, $child_price, $senior_price, 
        $group_adult_price, $group_child_price, $group_senior_price, 
        $group_discount_5, $group_discount_10, $group_discount_15, $group_discount_20, 
        $monday_discount, $tuesday_discount, $wednesday_discount, 
        $thursday_discount, $friday_discount, $saturday_discount, $sunday_discount
    );

    if ($stmt->execute()) {
        $_SESSION['success'] = "Prices and discounts updated successfully!";
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    } else {
        $error = "Failed to update prices.";
    }
    $stmt->close();
}

// Fetch current prices
$prices_result = $conn->query("SELECT * FROM ticket_prices ORDER BY id DESC LIMIT 1");
$prices = $prices_result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Ticket Prices - <?php echo htmlspecialchars($settings['site_name']); ?></title>
    <link rel="icon" type="image/png" href="../<?php echo htmlspecialchars($settings['site_logo']); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #34495e;
            --accent-color: #3498db;
            --text-light: #ecf0f1;
            --text-dark: #2c3e50;
            --shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            padding: 2rem 1rem;
        }

        .container {
            background: white;
            padding: 2.5rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px;
        }

        h2 {
            color: var(--primary-color);
            font-size: 1.8rem;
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

        .form-label {
            color: var(--text-dark);
            font-weight: 500;
            margin-bottom: 0.5rem;
        }

        .form-control {
            padding: 0.8rem;
            border: 2px solid #e1e8ef;
            border-radius: 8px;
            transition: var(--transition);
        }

        .form-control:focus {
            border-color: var(--accent-color);
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }

        .mb-3 {
            margin-bottom: 1.5rem !important;
        }

        .btn {
            padding: 0.8rem 1.5rem;
            font-weight: 500;
            border-radius: 8px;
            transition: var(--transition);
        }

        .btn-primary {
            background: var(--accent-color);
            border: none;
        }

        .btn-primary:hover {
            background: #2980b9;
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: var(--secondary-color);
            border: none;
            width: 100%;
            margin-top: 1rem;
        }

        .btn-secondary:hover {
            background: var(--primary-color);
            transform: translateY(-2px);
        }

        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            font-weight: 500;
        }

        .alert-danger {
            background-color: #fee2e2;
            color: #dc2626;
            border: 1px solid #fecaca;
        }

        @media (max-width: 576px) {
            .container {
                padding: 1.5rem;
            }

            h2 {
                font-size: 1.5rem;
            }
        }
    </style>
    <script>
        // Function to show alert on successful price update
        function showAlert(message) {
            alert(message);
        }
    </script>
</head>

<body>

    <div class="container">
        <h2 class="text-center">Update Ticket Prices</h2>

        <?php if (isset($_SESSION['success'])): ?>
            <script>
                window.onload = function () {
                    showAlert("<?php echo addslashes($_SESSION['success']); ?>");
                };
            </script>
            <?php unset($_SESSION['success']); // Clear the success message after displaying it ?>
        <?php elseif (isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <!-- Regular Ticket Prices -->
            <h4 class="mb-3">Regular Ticket Prices</h4>
            <div class="mb-3">
                <label class="form-label">Adult Price (₹):</label>
                <input type="number" step="0.01" name="adult_price"
                    value="<?php echo htmlspecialchars($prices['adult_price']); ?>" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Child Price (₹):</label>
                <input type="number" step="0.01" name="child_price"
                    value="<?php echo htmlspecialchars($prices['child_price']); ?>" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Senior Citizens Price (₹):</label>
                <input type="number" step="0.01" name="senior_price"
                    value="<?php echo htmlspecialchars($prices['senior_price']); ?>" class="form-control" required>
            </div>
            
            <!-- Group Ticket Prices -->
            <h4 class="mb-3">Group Ticket Base Prices</h4>
            <div class="mb-3">
                <label class="form-label">Group Adult Price (₹):</label>
                <input type="number" step="0.01" name="group_adult_price"
                    value="<?php echo htmlspecialchars($prices['group_adult_price'] ?? $prices['adult_price']); ?>" class="form-control" required>
                <small class="text-muted">Base price per adult for group bookings</small>
            </div>
            <div class="mb-3">
                <label class="form-label">Group Child Price (₹):</label>
                <input type="number" step="0.01" name="group_child_price"
                    value="<?php echo htmlspecialchars($prices['group_child_price'] ?? $prices['child_price']); ?>" class="form-control" required>
                <small class="text-muted">Base price per child for group bookings</small>
            </div>
            <div class="mb-3">
                <label class="form-label">Group Senior Price (₹):</label>
                <input type="number" step="0.01" name="group_senior_price"
                    value="<?php echo htmlspecialchars($prices['group_senior_price'] ?? $prices['senior_price']); ?>" class="form-control" required>
                <small class="text-muted">Base price per senior citizen for group bookings</small>
            </div>

            <!-- Group Size Discounts -->
            <h4 class="mb-3">Group Size Discounts</h4>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">5-9 Members Discount (%):</label>
                    <input type="number" step="0.01" min="0" max="100" name="group_discount_5"
                        value="<?php echo htmlspecialchars($prices['group_discount_5'] ?? 5); ?>" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">10-14 Members Discount (%):</label>
                    <input type="number" step="0.01" min="0" max="100" name="group_discount_10"
                        value="<?php echo htmlspecialchars($prices['group_discount_10'] ?? 10); ?>" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">15-19 Members Discount (%):</label>
                    <input type="number" step="0.01" min="0" max="100" name="group_discount_15"
                        value="<?php echo htmlspecialchars($prices['group_discount_15'] ?? 15); ?>" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">20+ Members Discount (%):</label>
                    <input type="number" step="0.01" min="0" max="100" name="group_discount_20"
                        value="<?php echo htmlspecialchars($prices['group_discount_20'] ?? 20); ?>" class="form-control" required>
                </div>
            </div>
            <small class="text-muted d-block mb-3">Set different discount percentages based on group size</small>

            <h4 class="mb-3">Day-wise Discounts</h4>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Monday Discount (%):</label>
                    <input type="number" step="0.01" min="0" max="100" name="monday_discount"
                        value="<?php echo htmlspecialchars($prices['monday_discount']); ?>" class="form-control" required>
                    <small class="text-muted">Enter discount percentage for Monday (0-100)</small>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tuesday Discount (%):</label>
                    <input type="number" step="0.01" min="0" max="100" name="tuesday_discount"
                        value="<?php echo htmlspecialchars($prices['tuesday_discount']); ?>" class="form-control" required>
                    <small class="text-muted">Enter discount percentage for Tuesday (0-100)</small>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Wednesday Discount (%):</label>
                    <input type="number" step="0.01" min="0" max="100" name="wednesday_discount"
                        value="<?php echo htmlspecialchars($prices['wednesday_discount']); ?>" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Thursday Discount (%):</label>
                    <input type="number" step="0.01" min="0" max="100" name="thursday_discount"
                        value="<?php echo htmlspecialchars($prices['thursday_discount']); ?>" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Friday Discount (%):</label>
                    <input type="number" step="0.01" min="0" max="100" name="friday_discount"
                        value="<?php echo htmlspecialchars($prices['friday_discount']); ?>" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Saturday Discount (%):</label>
                    <input type="number" step="0.01" min="0" max="100" name="saturday_discount"
                        value="<?php echo htmlspecialchars($prices['saturday_discount']); ?>" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Sunday Discount (%):</label>
                    <input type="number" step="0.01" min="0" max="100" name="sunday_discount"
                        value="<?php echo htmlspecialchars($prices['sunday_discount']); ?>" class="form-control" required>
                    <small class="text-muted">Enter discount percentage for Sunday (0-100)</small>
                </div>
            </div>
            <small class="text-muted d-block mb-3">Set different discount percentages for each day of the week (0 means no discount)</small>
            <button type="submit" class="btn btn-primary w-100">Update Prices</button>
        </form>

        <div class="text-center mt-3">
            <a href="dashboard.php" class="btn btn-secondary">🏠 Home</a>
        </div>
    </div>
    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
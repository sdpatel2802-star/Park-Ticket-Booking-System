<?php
require_once 'config.php';
session_start();

// Fetch current ticket prices
$sql = "SELECT * FROM ticket_prices LIMIT 1";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $prices = $result->fetch_assoc();
    $current_day = date('w');
    $day_columns = ['sunday_discount', 'monday_discount', 'tuesday_discount', 'wednesday_discount', 'thursday_discount', 'friday_discount', 'saturday_discount'];
    $today_discount = $prices[$day_columns[$current_day]];
} else {
    die("No ticket prices found in the database.");
}

// Handle form submissions
// Process ticket purchase
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['booking_type'])) {
        $_SESSION['booking_type'] = $_POST['booking_type'];
        header("Location: purchase_ticket.php");
        exit();
    } else {
        // Process ticket purchase
        $name = $_POST['name'];
        $phone = $_POST['phone'];
        $visit_date = $_POST['visit_date'];
        $totalPrice = (float) $_POST['total_price'];
        $is_group = (isset($_SESSION['booking_type']) && $_SESSION['booking_type'] == 'group') ? 'yes' : 'no';
        
        if ($is_group == 'yes') {
            $adult = (int) $_POST['adult'];
            $child = (int) $_POST['child'];
            $senior = (int) $_POST['senior'];
            $total_members = $adult + $child + $senior;
            
            if ($total_members < 5) {
                echo "<script>alert('Group booking requires minimum 5 members'); window.location.href='" . $_SERVER['PHP_SELF'] . "';</script>";
                exit();
            }
            $purchase_date = date('Y-m-d');
            $is_group = 'yes';
            
            // First check if prepare statement succeeds
            $stmt = $conn->prepare("INSERT INTO tickets (name, phone, adult, child, senior, visit_date, purchase_date, total_price, payment_status, is_group, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Pending', ?, 'Active')");
            
            if ($stmt === false) {
                die("Prepare failed: " . $conn->error);
            }
            
            if (!$stmt->bind_param("ssiiiisds", $name, $phone, $adult, $child, $senior, $visit_date, $purchase_date, $totalPrice, $is_group)) {
                die("Binding parameters failed: " . $stmt->error);
            }
        } else {
            // Individual booking
            $adult = (int) $_POST['ind_adult'];
            $child = (int) $_POST['ind_child'];
            $senior = (int) $_POST['ind_senior'];
            
            if ($adult + $child + $senior === 0) {
                echo "<script>alert('Please select at least one ticket'); window.location.href='" . $_SERVER['PHP_SELF'] . "';</script>";
                exit();
            }
            $purchase_date = date('Y-m-d');
            $is_group = 'no';
            
            // First check if prepare statement succeeds
            $stmt = $conn->prepare("INSERT INTO tickets (name, phone, adult, child, senior, visit_date, purchase_date, total_price, payment_status, is_group, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Pending', ?, 'Active')");
            
            if ($stmt === false) {
                die("Prepare failed: " . $conn->error);
            }
            
            if (!$stmt->bind_param("ssiiiisds", $name, $phone, $adult, $child, $senior, $visit_date, $purchase_date, $totalPrice, $is_group)) {
                die("Binding parameters failed: " . $stmt->error);
            }
        }
        
        if ($stmt->execute()) {
            $ticket_id = $stmt->insert_id;
            $stmt->close();
            $_SESSION['ticket_id'] = $ticket_id;
            header("Location: Payment_Gateway/index.php?amount=" . urlencode($totalPrice) . "&ticket_id=" . urlencode($ticket_id));
            exit();
        } else {
            echo "<script>alert('Error: " . $stmt->error . "'); window.location.href='" . $_SERVER['PHP_SELF'] . "';</script>";
            $stmt->close();
            exit();
        }
    }
}

// Add reset functionality
if (isset($_GET['reset'])) {
    unset($_SESSION['booking_type']);
    unset($_SESSION['age']);
    header("Location: select_booking_type.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Purchase Ticket - <?php echo htmlspecialchars($settings['site_name']); ?></title>
    <!-- Add Favicon -->
    <link rel="icon" type="image/png" href="<?php echo htmlspecialchars($settings['site_logo']); ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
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

        form {
            background: white;
            padding: 2.5rem;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 600px;
        }

        label {
            color: var(--secondary-color);
            font-weight: 600;
            display: block;
            margin-bottom: 0.5rem;
        }

        input[type="text"],
        input[type="date"],
        input[type="number"] {
            width: 100%;
            padding: 0.8rem;
            border: 2px solid #e1e8ed;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
            margin-bottom: 1.5rem;
        }

        input:focus {
            border-color: var(--accent-color);
            outline: none;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }

        .button-container {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }

        input[type="submit"],
        .home-button {
            padding: 1rem 2rem;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s ease;
            text-align: center;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            flex: 1;
        }

        input[type="submit"] {
            background: var(--success-color);
            color: white;
            border: none;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background: #27ae60;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(46, 204, 113, 0.2);
        }

        .home-button {
            background: var(--accent-color);
            color: white;
        }

        .home-button:hover {
            background: #2980b9;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(52, 152, 219, 0.2);
            color: white;
            text-decoration: none;
        }

        .total-price {
            background: var(--background);
            padding: 1rem;
            border-radius: 8px;
            text-align: center;
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--primary-color);
            margin: 1.5rem 0;
            border: 2px solid #e1e8ed;
        }

        .ticket-note {
            color: #e74c3c;
            font-style: italic;
            font-weight: 500;
            margin-top: 1rem;
            text-align: center;
        }

        @media (max-width: 768px) {
            body {
                padding: 1rem;
            }

            h1 {
                font-size: 2rem;
            }

            form {
                padding: 1.5rem;
            }

            .button-container {
                flex-direction: column;
            }
        }
    </style>
    <script>
        function calculateGroupTotal() {
            const groupAdult = parseInt(document.getElementById('group_adult').value) || 0;
            const groupChild = parseInt(document.getElementById('group_child').value) || 0;
            const groupSenior = parseInt(document.getElementById('group_senior').value) || 0;
            const totalGroupMembers = groupAdult + groupChild + groupSenior;
            
            document.getElementById('group_total').innerText = `Total Group Members: ${totalGroupMembers}`;
            calculateTotal();
        }

        
            function calculateTotal() {
                const visitDate = document.getElementById('visit_date').value;
                if (!visitDate) {
                    document.getElementById('totalPrice').innerText = "Please select a visit date";
                    document.getElementById('total_price').value = 0;
                    return;
                }
            
                const visitDay = new Date(visitDate).getDay();
                const dayDiscount = <?php echo json_encode($prices[$day_columns[date('w')]]); ?> || 0;
                let tuesdayDiscount = 0;
                
                // Apply Tuesday discount only for individual bookings
                if (visitDay === 2 && '<?php echo $_SESSION['booking_type']; ?>' !== 'group') {
                    tuesdayDiscount = 30;
                }
            
                <?php if (isset($_SESSION['booking_type']) && $_SESSION['booking_type'] == 'group'): ?>
                // Group booking calculation
                const adultPrice = <?php echo $prices['adult_price']; ?>;
                const childPrice = <?php echo $prices['child_price']; ?>;
                const seniorPrice = <?php echo $prices['senior_price']; ?>;
                
                const adultCount = parseInt(document.getElementById('adult').value) || 0;
                const childCount = parseInt(document.getElementById('child').value) || 0;
                const seniorCount = parseInt(document.getElementById('senior').value) || 0;
                
                const totalMembers = adultCount + childCount + seniorCount;
                
                if (totalMembers < 5) {
                    document.getElementById('totalPrice').innerText = "Group booking requires minimum 5 members";
                    document.getElementById('total_price').value = 0;
                    return;
                }
                
                let totalPrice = (adultCount * adultPrice) + (childCount * childPrice) + (seniorCount * seniorPrice);
                
                // Apply group discount
                let groupDiscount = 0;
                if (totalMembers >= 20) groupDiscount = <?php echo $prices['group_discount_20']; ?>;
                else if (totalMembers >= 15) groupDiscount = <?php echo $prices['group_discount_15']; ?>;
                else if (totalMembers >= 10) groupDiscount = <?php echo $prices['group_discount_10']; ?>;
                else if (totalMembers >= 5) groupDiscount = <?php echo $prices['group_discount_5']; ?>;
                
                if (groupDiscount > 0) {
                    totalPrice = totalPrice * (1 - groupDiscount / 100);
                }

                // Apply daily discount for group bookings
                if (dayDiscount > 0) {
                    totalPrice = totalPrice * (1 - dayDiscount / 100);
                }
                
                <?php else: ?>
                // Individual booking calculation
                const adultPrice = <?php echo $prices['adult_price']; ?>;
                const childPrice = <?php echo $prices['child_price']; ?>;
                const seniorPrice = <?php echo $prices['senior_price']; ?>;
                
                const adultCount = parseInt(document.getElementById('ind_adult').value) || 0;
                const childCount = parseInt(document.getElementById('ind_child').value) || 0;
                const seniorCount = parseInt(document.getElementById('ind_senior').value) || 0;
                
                let totalPrice = (adultCount * adultPrice) + (childCount * childPrice) + (seniorCount * seniorPrice);
                
                if (totalPrice <= 0) {
                    document.getElementById('totalPrice').innerText = "Please select at least one ticket";
                    document.getElementById('total_price').value = 0;
                    return;
                }
                
                // Apply Tuesday discount only for individual bookings
                if (tuesdayDiscount > 0) {
                    totalPrice = totalPrice * (1 - tuesdayDiscount / 100);
                }
                
                // Remove daily discount for individual bookings
                <?php endif; ?>
                
                totalPrice = Math.round(totalPrice * 100) / 100; // Round to 2 decimal places
                let discountText = '';
                
                if (tuesdayDiscount > 0 && dayDiscount > 0 && '<?php echo $_SESSION['booking_type']; ?>' === 'group') {
                    discountText = ` (Tuesday ${tuesdayDiscount}% + Daily ${dayDiscount}% OFF)`;
                } else if (tuesdayDiscount > 0) {
                    discountText = ` (Tuesday ${tuesdayDiscount}% OFF)`;
                } else if (dayDiscount > 0 && '<?php echo $_SESSION['booking_type']; ?>' === 'group') {
                    discountText = ` (Daily ${dayDiscount}% OFF)`;
                }
                
                document.getElementById('totalPrice').innerText = `Total Price: ₹${totalPrice.toFixed(2)}${discountText}`;
                document.getElementById('total_price').value = totalPrice;
            }

            // Add date validation
            // Add date validation
            window.addEventListener('load', function() {
                const dateInput = document.getElementById('visit_date');
                const today = new Date();
                const maxDate = new Date();
                maxDate.setDate(maxDate.getDate() + 30);
                
                // Format today's date with time set to start of day
                today.setHours(0, 0, 0, 0);
                const todayFormatted = today.toISOString().split('T')[0];
                const maxDateFormatted = maxDate.toISOString().split('T')[0];
                
                // Set min attribute to today and max to 30 days from now
                dateInput.min = todayFormatted;
                dateInput.max = maxDateFormatted;

                // If there's a previously selected date, validate it
                if (dateInput.value) {
                    const selectedDate = new Date(dateInput.value);
                    if (selectedDate < today) {
                        dateInput.value = ''; // Clear invalid date
                        calculateTotal(); // Recalculate total
                    }
                }
            });

            // Additional validation on date change
            document.getElementById('visit_date').addEventListener('change', function() {
                const selectedDate = new Date(this.value);
                const today = new Date();
                today.setHours(0, 0, 0, 0);
                
                if (selectedDate < today) {
                    alert('Please select a future date');
                    this.value = todayFormatted; // Set to today instead of clearing
                    calculateTotal();
                    return;
                }
            });

            // Add form validation
            document.getElementById('ticketForm').addEventListener('submit', function(event) {
                event.preventDefault();
                const totalPrice = parseFloat(document.getElementById('total_price').value);
                
                if (totalPrice <= 0) {
                    alert('Please ensure all required fields are filled correctly');
                    return;
                }
                
                if (confirm('Are you sure you want to proceed with the payment of ₹' + totalPrice.toFixed(2) + '?')) {
                    this.submit();
                }
            });
       
    </script>

</head>

<body>
    <h1>Purchase Park Tickets</h1>
    <?php if ($today_discount > 0 && isset($_SESSION['booking_type']) && $_SESSION['booking_type'] == 'group'): ?>
        <div
            style="color: #2ecc71; background: white; padding: 10px 20px; border-radius: 8px; margin-bottom: 20px; text-align: center;">
            <strong>Today's Special Discount: <?php echo $today_discount; ?>% OFF! 🎉</strong>
        </div>
    <?php endif; ?>
    <?php if (!isset($_SESSION['booking_type'])): ?>
    <!-- Booking Type Selection Form -->
    <!-- Removed as per your request -->
    <?php else: ?>
    <form id="ticketForm" method="post" oninput="calculateTotal()">
        <div class="booking-type-header">
            <h2><?php echo ucfirst($_SESSION['booking_type']); ?> Booking</h2>
            <a href="?reset=1" class="change-type-btn"><i class="fas fa-exchange-alt"></i> Change Booking Type</a>
        </div>

        <label for="name">Name:</label>
        <input type="text" id="name" name="name" required>

        <label for="phone">Phone:</label>
        <input type="text" id="phone" name="phone" required>

        <?php if ($_SESSION['booking_type'] == 'group'): ?>
        <!-- Group Booking Fields -->
        <div class="ticket-type-selection">
            <div class="ticket-input-group">
                <label for="adult">
                    Adult Tickets
                    <span class="price-tag">₹<?php echo $prices['adult_price']; ?></span>
                </label>
                <input type="number" id="adult" name="adult" min="0" value="0" required>
                <span class="age-info">Age 18-59</span>
            </div>

            <div class="ticket-input-group">
                <label for="child">
                    Child Tickets
                    <span class="price-tag">₹<?php echo $prices['child_price']; ?></span>
                </label>
                <input type="number" id="child" name="child" min="0" value="0" required>
                <span class="age-info">Age 5-17</span>
            </div>

            <div class="ticket-input-group">
                <label for="senior">
                    Senior Tickets
                    <span class="price-tag">₹<?php echo $prices['senior_price']; ?></span>
                </label>
                <input type="number" id="senior" name="senior" min="0" value="0" required>
                <span class="age-info">Age 60+</span>
            </div>
        </div>

        <div class="group-note">
            <p><i class="fas fa-info-circle"></i> Group Booking Discounts:</p>
            <ul>
                <li>5-9 members: <?php echo $prices['group_discount_5']; ?>% off</li>
                <li>10-14 members: <?php echo $prices['group_discount_10']; ?>% off</li>
                <li>15-19 members: <?php echo $prices['group_discount_15']; ?>% off</li>
                <li>20+ members: <?php echo $prices['group_discount_20']; ?>% off</li>
            </ul>
        </div>

        <?php else: ?>
        <!-- Individual Booking Fields -->
        <div class="ticket-type-selection">
            <div class="ticket-input-group">
                <label for="ind_adult">
                    Adult Tickets
                    <span class="price-tag">₹<?php echo $prices['adult_price']; ?></span>
                </label>
                <input type="number" id="ind_adult" name="ind_adult" min="0" value="0" oninput="calculateTotal()">
                <span class="age-info">Age 18-59</span>
            </div>
        
            <div class="ticket-input-group">
                <label for="ind_child">
                    Child Tickets
                    <span class="price-tag">₹<?php echo $prices['child_price']; ?></span>
                </label>
                <input type="number" id="ind_child" name="ind_child" min="0" value="0" oninput="calculateTotal()">
                <span class="age-info">Age 5-17</span>
            </div>
        
            <div class="ticket-input-group">
                <label for="ind_senior">
                    Senior Tickets
                    <span class="price-tag">₹<?php echo $prices['senior_price']; ?></span>
                </label>
                <input type="number" id="ind_senior" name="ind_senior" min="0" value="0" oninput="calculateTotal()">
                <span class="age-info">Age 60+</span>
            </div>
        </div>
        <?php endif; ?>

        <label for="visit_date">Visit Date:</label>
        <input type="date" id="visit_date" name="visit_date" required>

        <input type="hidden" id="total_price" name="total_price" value="0">
        <div class="total-price" id="totalPrice">Total Price: ₹0</div>

        <div class="button-container">
            <input type="submit" value="Purchase Ticket">
            <a href="select_booking_type.php" class="home-button">🏠 Home</a>
        </div>
    </form>
    <?php endif; ?>

    
    <style>
        .booking-type-form {
            text-align: center;
        }
        
        .booking-type-btn {
            background: var(--accent-color);
            color: white;
            border: none;
            padding: 1.5rem 2rem;
            margin: 1rem;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1.2rem;
            transition: all 0.3s ease;
            width: 100%;
            max-width: 300px;
        }

        .booking-type-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(52, 152, 219, 0.2);
        }

        .booking-type-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .change-type-btn {
            color: var(--accent-color);
            text-decoration: none;
            font-size: 0.9rem;
        }

        .radio-group {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            margin: 1rem 0;
        }

        .radio-group label {
            margin-left: 0.5rem;
        }

        .group-note {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            border: 2px solid #e1e8ed;
        }

        .ticket-input-group {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }

        .ticket-input-group:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .group-note {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 8px;
            margin: 1.5rem 0;
            border: 2px solid #e1e8ed;
        }

        .group-note p {
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .group-note ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .group-note li {
            padding: 0.5rem 0;
            color: var(--secondary-color);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .group-note li::before {
            content: '🎟️';
            font-size: 1.2rem;
        }

        .price-tag {
            background: var(--accent-color);
            color: white;
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
        }

        .price-tag::after {
            content: 'per person';
            font-size: 0.8rem;
            opacity: 0.9;
        }

        .age-info {
            font-size: 0.9rem;
            color: #6c757d;
            margin-top: 0.5rem;
            display: block;
        }

        .total-price {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 1.5rem;
            border-radius: 12px;
            text-align: center;
            font-size: 1.4rem;
            font-weight: 600;
            margin: 2rem 0;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            border: none;
        }

        .button-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin-top: 2rem;
        }

        @media (max-width: 768px) {
            .button-container {
                grid-template-columns: 1fr;
            }
        }

    .discount-badge {
        background: #e74c3c;
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.9rem;
        margin-left: 1rem;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }

    .price-breakdown {
        background: #f8f9fa;
        padding: 1rem;
        border-radius: 8px;
        margin-top: 1rem;
    }

    .tooltip {
        position: relative;
        display: inline-block;
        cursor: help;
    }

    .tooltip:hover::after {
        content: attr(data-tooltip);
        position: absolute;
        bottom: 100%;
        left: 50%;
        transform: translateX(-50%);
        background: rgba(0,0,0,0.8);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 4px;
        font-size: 0.9rem;
        white-space: nowrap;
    }

    </style>

    <script>
    // Add this to your JavaScript
    function validateForm() {
        const visitDate = new Date(document.getElementById('visit_date').value);
        const phone = document.getElementById('phone').value;
        
        // Phone validation
        const phoneRegex = /^[0-9]{10}$/;
        if (!phoneRegex.test(phone)) {
            alert('Please enter a valid 10-digit phone number');
            return false;
        }
        
        // Visit date validation (must be within next 30 days)
        const today = new Date();
        const maxDate = new Date();
        maxDate.setDate(maxDate.getDate() + 30);
        
        if (visitDate < today) {
            alert('Please select a future date');
            return false;
        }
        
        if (visitDate > maxDate) {
            alert('Bookings are only allowed up to 30 days in advance');
            return false;
        }
        
        // For individual booking, ensure at least one ticket is selected
        <?php if (!isset($_SESSION['booking_type']) || $_SESSION['booking_type'] != 'group'): ?>
        const adultCount = parseInt(document.getElementById('ind_adult').value) || 0;
        const childCount = parseInt(document.getElementById('ind_child').value) || 0;
        const seniorCount = parseInt(document.getElementById('ind_senior').value) || 0;
        
        if (adultCount + childCount + seniorCount === 0) {
            alert('Please select at least one ticket');
            return false;
        }
        <?php endif; ?>
        
        return true;
    }
    </script>
</body>
</html>



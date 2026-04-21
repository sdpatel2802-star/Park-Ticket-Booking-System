<?php
require_once 'config.php';
session_start();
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
    <title>Book Ticket - <?php echo htmlspecialchars($settings['site_name']); ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        h1 {
            text-align: center;
            color: #333;
        }

        form {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 350px;
            /* Set a fixed width */
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-size: 12px;
            /* Adjust font size */
        }

        input[type="text"],
        input[type="date"],
        input[type="number"],
        select {
            width: calc(100% - 16px);
            /* Ensures full width minus padding */
            padding: 8px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 15px;
            height: 20px;
            /* Set a fixed height */
        }

        .total-price {
            margin-bottom: 20px;
            font-size: 20px;
            /* Increase font size */
            font-weight: bold;
            color: #333;
            text-align: center;
            padding: 10px;
            background-color: #e9ecef;
            border-radius: 4px;
            width: 94%;
        }

        input[type="submit"] {
            width: 100%;
            padding: 15px;
            /* Increase padding */
            background-color: #28a745;
            border: none;
            border-radius: 6px;
            /* Slightly rounded corners */
            color: #fff;
            font-size: 18px;
            /* Increase font size */
            cursor: pointer;
            height: 50px;
            /* Increase height */
            font-weight: bold;
        }

        input[type="submit"]:hover {
            background-color: #218838;
        }
    </style>
</head>

<body>
    <div>
        <h1>Purchase Park Tickets</h1>
        <form action="purchase_ticket.php" method="post">
            <label for="name"><b>Name:</b></label>
            <input type="text" id="name" name="name" required><br><br>

            <label for="phone"><b>Phone:</b></label>
            <input type="text" id="phone" name="phone" required><br><br>

            <label for="adult"><b>Number of Adults (₹200 Per Ticket, 16 Years To 60 Years):</b></label>
            <input type="number" id="adult" name="adult" min="0" required><br><br>

            <label for="child"><b>Number of Children (₹100 per ticket, 5 Years To 15 Years):</b></label>
            <input type="number" id="child" name="child" min="0" required><br><br>

            <label for="senior"><b>Number of Senior Citizens (₹150 per ticket, Above 60 Years):</b></label>
            <input type="number" id="senior" name="senior" min="0" required><br><br>

            <label for="visit_date"><b>Visit Date:</b></label>
            <input type="date" id="visit_date" name="visit_date" required><br><br>

            <!-- Display total price -->
            <div class="total-price">
                Total Price: ₹<span id="totalPrice">0</span>
            </div>

            <input type="submit" value="Purchase Ticket">
        </form>
    </div>

    <script>
        // Price per ticket type
        const adultPrice = 200;
        const childPrice = 100;
        const seniorPrice = 150;

        // Get input fields
        const adultInput = document.getElementById('adult');
        const childInput = document.getElementById('child');
        const seniorInput = document.getElementById('senior');
        const totalPriceElement = document.getElementById('totalPrice');

        // Function to calculate total price
        function calculateTotalPrice() {
            const adults = parseInt(adultInput.value) || 0;
            const children = parseInt(childInput.value) || 0;
            const seniors = parseInt(seniorInput.value) || 0;

            const totalPrice = (adults * adultPrice) + (children * childPrice) + (seniors * seniorPrice);
            totalPriceElement.textContent = totalPrice;
        }

        // Add event listeners to input fields
        adultInput.addEventListener('input', calculateTotalPrice);
        childInput.addEventListener('input', calculateTotalPrice);
        seniorInput.addEventListener('input', calculateTotalPrice);
    </script>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
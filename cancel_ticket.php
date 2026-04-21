<?php
require_once 'config.php';
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cancel Ticket - <?php echo htmlspecialchars($settings['site_name']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- Add Favicon -->
    <link rel="icon" type="image/png" href="<?php echo htmlspecialchars($settings['site_logo']); ?>">
    <!-- Add SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.19/dist/sweetalert2.min.css">
    <style>
        :root {
            --primary-color: #2d5a27;    /* Dark forest green */
            --secondary-color: #1b4332;   /* Deep forest green */
            --accent-color: #40916c;      /* Medium forest green */
            --text-light: #ecf0f1;
            --background: #f5f7fa;
        }

        /* Add floating leaves background */
        .floating-leaf {
            position: fixed;
            font-size: 3rem;
            opacity: 0.3;
            z-index: 0;
            color: rgba(255, 255, 255, 0.3);
            text-shadow: 0 0 20px rgba(45, 90, 39, 0.4);
            pointer-events: none;
            animation: leafFloat 15s ease-in-out infinite;
            transform-origin: center;
            display: block;
        }

        .leaf-1 { 
            top: 15%; 
            left: 15%; 
            animation-delay: 0s; 
            font-size: 2.5rem;
        }
        .leaf-2 { 
            top: 25%; 
            right: 20%; 
            animation-delay: -3s; 
            font-size: 3rem;
        }
        .leaf-3 { 
            bottom: 20%; 
            left: 25%; 
            animation-delay: -6s;
            font-size: 2rem;
        }
        .leaf-4 { 
            bottom: 30%; 
            right: 15%; 
            animation-delay: -9s;
            font-size: 2.8rem;
        }

        @keyframes leafFloat {
            0% { 
                transform: translate(0, 0) rotate(0deg) scale(1);
                opacity: 0.3;
            }
            25% {
                transform: translate(20px, -50px) rotate(90deg) scale(1.1);
                opacity: 0.5;
            }
            50% { 
                transform: translate(-10px, -100px) rotate(180deg) scale(1);
                opacity: 0.3;
            }
            75% {
                transform: translate(-30px, -50px) rotate(270deg) scale(0.9);
                opacity: 0.5;
            }
            100% { 
                transform: translate(0, 0) rotate(360deg) scale(1);
                opacity: 0.3;
            }
        }

        body {
            margin: 0;
            padding: 2rem;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            min-height: 100vh;
            position: relative;
            overflow-y: auto;
            overflow-x: hidden;
        }

        .container {
            max-width: 500px;
            width: 100%;
            padding: 20px;
            position: relative;
            z-index: 1;
            margin: 2rem auto;
            height: auto;
            min-height: auto;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
        }

        .card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            padding: 2.5rem;
            border: 1px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            position: relative;
            margin: 1rem;
            transition: transform 0.3s ease;
            height: auto;
            min-height: fit-content;
            overflow: visible;
        }

        .text-center {
            margin: 1.5rem 0;
            text-align: center;
            width: 100%;
        }

        .btn {
            display: inline-block;
            padding: 12px 25px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
            margin: 0.5rem;
            text-decoration: none;
            color: #fff;
        }

        .ticket-details {
            background: rgba(248, 249, 250, 0.9);
            border-radius: 10px;
            padding: 25px;
            margin: 2rem 0;
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
            height: auto;
            overflow: visible;
        }

        /* Add margin to form groups */
        .form-group {
            margin-bottom: 1.5rem;
        }

        /* Add margin to buttons container */
        .text-center {
            margin: 1.5rem 0;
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

        h2 {
            color: var(--primary-color);
            font-size: 2.5rem;
            font-weight: 600;
            text-align: center;
            margin-bottom: 25px;
            position: relative;
            padding-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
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
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .form-label {
            font-weight: 500;
            color: #34495e;
            margin-bottom: 8px;
        }

        .form-control {
            border-radius: 8px;
            border: 2px solid #e9ecef;
            padding: 12px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #4a90e2;
            box-shadow: 0 0 0 0.2rem rgba(74, 144, 226, 0.25);
        }

        .btn {
            padding: 12px 25px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background-color: #4a90e2;
            border: none;
        }

        .btn-primary:hover {
            background-color: #357abd;
            transform: translateY(-2px);
        }

        .btn-danger {
            background-color: #dc3545;
            border: none;
        }

        .btn-secondary {
            background-color: #6c757d;
            border: none;
        }

        .ticket-details {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-top: 20px;
        }

        .ticket-details p {
            margin-bottom: 10px;
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #e9ecef;
        }

        .ticket-details strong {
            color: #2c3e50;
        }

        .amount {
            font-size: 1.2em;
            color: #2ecc71;
        }

        .deduction {
            color: #e74c3c;
        }

        .alert {
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }

        .alert-success {
            background-color: #d4edda;
            border-color: #c3e6cb;
            color: #155724;
        }

        .alert-danger {
            background-color: #f8d7da;
            border-color: #f5c6cb;
            color: #721c24;
        }

        .alert-warning {
            background-color: #fff3cd;
            border-color: #ffeeba;
            color: #856404;
        }
    </style>
</head>

<body>
    <div class="floating-leaf leaf-1">🍃</div>
    <div class="floating-leaf leaf-2">🍃</div>
    <div class="floating-leaf leaf-3">🍃</div>
    <div class="floating-leaf leaf-4">🍃</div>

    <div class="container">
        <div class="card">
            <?php
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $mobile = trim($_POST['mobile']);

                if (empty($mobile)) {
                    echo '<div class="alert alert-danger">Mobile number is required.</div>';
                } else {
                    // Select only active tickets
                    $stmt = $conn->prepare("SELECT * FROM tickets WHERE phone = ? AND status = 'active'");
                    $stmt->bind_param("s", $mobile);
                    $stmt->execute();
                    $result = $stmt->get_result();

                    if ($result->num_rows === 0) {
                        echo '<div class="alert alert-danger">No active ticket found for this mobile number.</div>';
                        echo '<div class="text-center">';
                        echo '<a href="cancel_ticket.php" class="btn btn-secondary"><i class="fas fa-home me-2"></i>Back</a>';
                        echo '</div>';
                    } else {
                        $ticket = $result->fetch_assoc();
                        $original_amount = $ticket['total_price'];
                        $deduction = 0.20 * $original_amount;
                        $refund = $original_amount - $deduction;

                        if (isset($_POST['confirm_cancel'])) {
                            // Cancel ticket
                            $update = $conn->prepare("UPDATE tickets SET status = 'cancelled' WHERE phone = ?");
                            $update->bind_param("s", $mobile);
                            $update->execute();

                            echo '<div class="alert alert-success">Ticket cancelled successfully!</div>';
                            echo '<div class="text-center">';
                            echo '<a href="cancel_ticket.php" class="btn btn-secondary"><i class="fas fa-home me-2"></i>Back</a>';
                            echo '</div>';
                        } else {
                            // Show ticket details for confirmation
                            echo '<div class="ticket-details">';
                            echo '<h3>Ticket Details</h3>';
                            echo '<p><strong>Mobile Number:</strong> ' . htmlspecialchars($ticket['phone']) . '</p>';
                            echo '<p><strong>Name:</strong> ' . htmlspecialchars($ticket['name']) . '</p>';
                            echo '<p><strong>Visit Date:</strong> ' . date('d-m-Y', strtotime($ticket['visit_date'])) . '</p>';
                            echo '<p><strong>Original Amount:</strong> <span class="amount">₹' . number_format($original_amount, 2) . '</span></p>';
                            echo '<p><strong>Deduction (20%):</strong> <span class="deduction">₹' . number_format($deduction, 2) . '</span></p>';
                            echo '<p><strong>Refund Amount:</strong> <span class="amount">₹' . number_format($refund, 2) . '</span></p>';
                            echo '</div>';

                            echo '<div class="alert alert-warning mt-4">';
                            echo '<strong>Warning:</strong> Are you sure you want to cancel this ticket? This action cannot be undone.';
                            echo '</div>';

                            echo '<form method="POST" action="cancel_ticket.php" class="mt-4">';
                            echo '<input type="hidden" name="mobile" value="' . htmlspecialchars($mobile) . '">';
                            echo '<input type="hidden" name="confirm_cancel" value="1">';
                            echo '<div class="text-center">';
                            echo '<button type="submit" class="btn btn-danger me-2"><i class="fas fa-times-circle me-2"></i>Confirm Cancellation</button>';
                            echo '<a href="cancel_ticket.php" class="btn btn-secondary"><i class="fas fa-home me-2"></i>Back</a>';
                            echo '</div>';
                            echo '</form>';
                        }
                    }
                }
            } else {
                ?>
                <h2>Cancel Ticket</h2>
                <form method="POST" action="cancel_ticket.php">
                    <div class="form-group">
                        <label for="mobile" class="form-label">Enter Mobile Number to Cancel Ticket:</label>
                        <input type="tel" class="form-control" id="mobile" name="mobile" pattern="[0-9]{10}"
                            title="Please enter a valid 10-digit mobile number" placeholder="Enter 10-digit mobile number"
                            required>
                    </div>
                    <div class="text-center">
                        <button type="submit" class="btn btn-danger me-2">
                            <i class="fas fa-times-circle me-2"></i>Find Ticket
                        </button>
                        <a href="index.php" class="btn btn-secondary">
                            <i class="fas fa-home me-2"></i>Home
                        </a>
                    </div>
                </form>
                <?php
            }
            ?>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Add SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.19/dist/sweetalert2.all.min.js"></script>
    <script>
        // Add event listener to the form
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');
            if (form) {
                form.addEventListener('submit', function(e) {
                    // Check if this is the cancellation confirmation form
                    if (form.querySelector('input[name="confirm_cancel"]')) {
                        e.preventDefault();
                        
                        Swal.fire({
                            title: 'Are you sure?',
                            text: "You won't be able to revert this cancellation!",
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#dc3545',
                            cancelButtonColor: '#6c757d',
                            confirmButtonText: 'Yes, cancel ticket!',
                            cancelButtonText: 'No, keep ticket'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                form.submit();
                            }
                        });
                    }
                });
            }
        });
    </script>
</body>
</html>
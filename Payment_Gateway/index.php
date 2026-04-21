<?php
// Start session
session_start();
$conn = new mysqli("localhost", "root", "", "park_ticket_system");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch current ticket prices
$sql = "SELECT * FROM ticket_prices LIMIT 1";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $prices = $result->fetch_assoc();
} else {
    die("No ticket prices found in the database.");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $adult = (int) $_POST['adult'];
    $child = (int) $_POST['child'];
    $senior = (int) $_POST['senior'];
    $visit_date = $_POST['visit_date'];

    // Calculate total price in PHP
    $totalPrice = ($adult * $prices['adult_price']) +
        ($child * $prices['child_price']) +
        ($senior * $prices['senior_price']);

        
    // Insert data into the database
    $stmt = $conn->prepare("INSERT INTO tickets (name, phone, adult, child, senior, visit_date, total_price, payment_status) VALUES (?, ?, ?, ?, ?, ?, ?, 'Pending')");
    $stmt->bind_param("ssiiisd", $name, $phone, $adult, $child, $senior, $visit_date, $totalPrice);

    if ($stmt->execute()) {
        // Redirect to the payment page with correct total price
        header("Location: ../Payment_Gateway/index.php?amount=$totalPrice");
        exit();
    } else {
        echo "<script>alert('Error: " . $stmt->error . "');</script>";
    }

    $stmt->close();
}

$conn->close();


// Get the total amount from the query parameter
$totalPrice = isset($_GET['amount']) ? $_GET['amount'] : 0;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Methods</title>
    <!-- <link rel="stylesheet" href="style.css"> -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <script src="https://unpkg.com/html5-qrcode/minified/html5-qrcode.min.js"></script>
    <style>
        * {
    margin: 0;
    padding: 0;
}

body {
    overflow-x: hidden;
    background:rgb(255, 255, 255);
}

#bg-div {
    margin: 0;
    margin-top: 100px;
    margin-bottom: 100px;
}

#border-btm {
    padding-bottom: 20px;
    margin-bottom: 0px;
    box-shadow: 0px 35px 2px -35px lightgray;
}

#test {
    margin-top: 0px;
    margin-bottom: 40px;
    border: 1px solid #FFE082;
    border-radius: 0.25rem;
    width: 60px;
    height: 30px;
    background-color: #FFECB3;
}

.active1 {
    color: #00C853 !important;
    font-weight: bold;
}

.bar4 {
    width: 35px;
    height: 5px;
    background-color: #ffffff;
    margin: 6px 0;
}

.list-group .tabs {
    color: #000000;
}

#menu-toggle {
    height: 50px;
}

#new-label {
    padding: 2px;
    font-size: 10px;
    font-weight: bold;
    background-color: red;
    color: #ffffff;
    border-radius: 5px;
    margin-left: 5px;
}

#sidebar-wrapper {
    min-height: 100vh;
    margin-left: -15rem;
    -webkit-transition: margin .25s ease-out;
    -moz-transition: margin .25s ease-out;
    -o-transition: margin .25s ease-out;
    transition: margin .25s ease-out;
}

#sidebar-wrapper .sidebar-heading {
    padding: 0.875rem 1.25rem;
    font-size: 1.2rem;
}

#sidebar-wrapper .list-group {
    width: 15rem;
}

#page-content-wrapper {
    min-width: 100vw;
    padding-left: 20px;
    padding-right: 20px;
}

#wrapper.toggled #sidebar-wrapper {
    margin-left: 0;
}

.list-group-item.active {
    z-index: 2;
    color: #fff;
    background-color: #fff !important;
    border-color: #fff !important;
}

@media (min-width: 768px) {
    #sidebar-wrapper {
        margin-left: 0;
    }

    #page-content-wrapper {
        min-width: 0;
        width: 100%;
    }

    #wrapper.toggled #sidebar-wrapper {
        margin-left: -15rem;
        display: none;
    }
}

.card0 {
    margin-top: 10px;
    margin-bottom: 10px;
}

.top-highlight {
    color: #00C853;
    font-weight: bold;
    font-size: 20px;
}

.form-card input,
.form-card textarea {
    padding: 10px 15px 5px 15px;
    border: none;
    border: 1px solid lightgrey;
    border-radius: 6px;
    margin-bottom: 25px;
    margin-top: 2px;
    width: 100%;
    box-sizing: border-box;
    font-family: arial;
    color: #2C3E50;
    font-size: 14px;
    letter-spacing: 1px;
}

.form-card input:focus,
.form-card textarea:focus {
    -moz-box-shadow: 0px 0px 0px 1.5px skyblue !important;
    -webkit-box-shadow: 0px 0px 0px 1.5px skyblue !important;
    box-shadow: 0px 0px 0px 1.5px skyblue !important;
    font-weight: bold;
    border: 1px solid skyblue;
    outline-width: 0;
}

input.btn-success {
    height: 50px;
    color: #ffffff;
    opacity: 0.9;
}

#below-btn a {
    font-weight: bold;
    color:rgb(0, 0, 0);
}

.input-group {
    position: relative;
    width: 100%;
    overflow: hidden;
}

.input-group input {
    position: relative;
    height: 90px;
    margin-left: 1px;
    margin-right: 1px;
    border-radius: 6px;
    padding-top: 30px;
    padding-left: 25px;
}

.input-group label {
    position: absolute;
    height: 24px;
    background: none;
    border-radius: 6px;
    line-height: 48px;
    font-size: 15px;
    color: gray;
    width: 100%;
    font-weight: 100;
    padding-left: 25px;
}

input:focus+label {
    color: #1E88E5;
}

#qr {
    margin-bottom: 150px;
    margin-top: 50px;
}


    </style>
</head>

<body>
    <div class="container-fluid px-0" id="bg-div">
        <div class="row justify-content-center">
            <div class="col-lg-9 col-12">
                <div class="card card0">
                    <div class="d-flex" id="wrapper">
                        <!-- Sidebar -->
                        <div class="bg-light border-right" id="sidebar-wrapper">
                            <div class="sidebar-heading pt-5 pb-4"><strong>PAY WITH</strong></div>
                            <div class="list-group list-group-flush">
                                <a data-toggle="tab" href="#menu1" id="tab1" class="tabs list-group-item bg-light">
                                    <div class="list-div my-2">
                                        <div class="fa fa-home"></div> &nbsp;&nbsp; Bank
                                    </div>
                                </a>
                                <a data-toggle="tab" href="#menu2" id="tab2" class="tabs list-group-item active1">
                                    <div class="list-div my-2">
                                        <div class="fa fa-credit-card"></div> &nbsp;&nbsp; Card
                                    </div>
                                </a>
                                <a data-toggle="tab" href="#menu3" id="tab3" class="tabs list-group-item bg-light">
                                    <div class="list-div my-2">
                                        <div class="fa fa-qrcode"></div> &nbsp;&nbsp;&nbsp; Visa QR <span
                                            id="new-label">NEW</span>
                                    </div>
                                </a>
                                <a data-toggle="tab" href="#menu4" id="tab4" class="tabs list-group-item bg-light">
                                    <div class="list-div my-2">
                                        <div class="fa fa-mobile-alt"></div> &nbsp;&nbsp; UPI
                                    </div>
                                </a>
                            </div>
                        </div>
                        <!-- Page Content -->
                        <div id="page-content-wrapper">
                            <div class="row pt-3" id="border-btm">
                                <div class="col-4">
                                    <button class="btn btn-success mt-4 ml-3 mb-3" id="menu-toggle">
                                        <div class="bar4"></div>
                                        <div class="bar4"></div>
                                        <div class="bar4"></div>
                                    </button>
                                </div>
                                <div class="col-8">
                                    <div class="row justify-content-right">
                                        <div class="col-12">
                                            <p class="mb-0 mr-4 mt-4 text-right">customer@email.com</p>
                                        </div>
                                    </div>
                                    <div class="row justify-content-right">
                                        <div class="col-12">
                                            <p class="mb-0 mr-4 text-right">Pay <span class="top-highlight">INR
                                                    <?php echo $totalPrice; ?></span></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-content">
                                <div id="menu1" class="tab-pane">
                                    <!-- Bank Payment Section -->
                                    <div class="row justify-content-center">
                                        <div class="col-11">
                                            <div class="form-card">
                                                <h3 class="mt-0 mb-4 text-center">Enter bank details to pay</h3>
                                                <form action="../ticket.php" method="POST">
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <div class="input-group">
                                                                <input type="text" id="bk_nm" name="bk_nm" placeholder="BBB Bank" required>
                                                                <label>BANK NAME</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <div class="input-group">
                                                                <input type="text" name="ben_nm" id="ben-nm" placeholder="John Smith" required>
                                                                <label>BENEFICIARY NAME</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="input-group">
                                                                <input type="text" name="scode" placeholder="ABCDAB1S" class="placeicon" minlength="8" maxlength="11" required>
                                                                <label>SWIFT CODE</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <input type="hidden" name="amount" value="<?php echo $totalPrice; ?>"> <!-- Hidden amount field -->
                                                    <button type="submit" class="btn btn-success placeicon">Pay INR <?php echo $totalPrice; ?></button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div id="menu2" class="tab-pane in active">
                                    <!-- Card Payment Section -->
                                    <div class="row justify-content-center">
                                        <div class="col-11">
                                            <div class="form-card">
                                                <h3 class="mt-0 mb-4 text-center">Enter your card details to pay</h3>
                                                <form action="../ticket.php" method="POST">
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <div class="input-group">
                                                                <input type="text" id="cr_no" name="cr_no" placeholder="0000 0000 0000 0000" minlength="16" maxlength="16" required>
                                                                <label>CARD NUMBER</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-6">
                                                            <div class="input-group">
                                                                <input type="text" name="exp" id="exp" placeholder="MM/YY" minlength="5" maxlength="5" required>
                                                                <label>CARD EXPIRY</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-6">
                                                            <div class="input-group">
                                                                <input type="password" name="cvcpwd" placeholder="&#9679;&#9679;&#9679;" class="placeicon" minlength="3" maxlength="3" required>
                                                                <label>CVV</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <input type="hidden" name="amount" value="<?php echo $totalPrice; ?>"> <!-- Hidden amount field -->
                                                    <button type="submit" class="btn btn-success placeicon">Pay INR <?php echo $totalPrice; ?></button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- QR Code Payment Section -->
                                <div id="menu3" class="tab-pane">
                                    <div class="row justify-content-center">
                                        <div class="col-11">
                                            <h3 class="mt-0 mb-4 text-center">Scan the QR code to pay</h3>

                                            <!-- QR Code Image -->
                                            <div class="text-center">
                                                <img src="../Payment_Gateway/QR.jpg" alt="QR Code" id="qr-image" style="width: 200px; height: 200px;">
                                            </div>

                                            <!-- QR Code Scanner -->
                                            <div id="qr-reader" style="width: 300px; margin-top: 20px;"></div>
                                            <div id="qr-reader-results"></div>
                                            <input type="hidden" name="amount" value="<?php echo $totalPrice; ?>">
                                            <!-- Hidden amount field -->
                                        </div>
                                    </div>
                                </div>

                                <!-- UPI Payment Section -->
                                <div id="menu4" class="tab-pane">
                                    <div class="row justify-content-center">
                                        <div class="col-11">
                                            <div class="form-card">
                                                <h3 class="mt-0 mb-4 text-center">Enter your UPI details to pay</h3>
                                                <form action="../ticket.php" method="POST">
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <div class="input-group">
                                                                <input type="text" id="upi-id" name="upi_id" placeholder="your-upi-id@bank" required>
                                                                <label>UPI ID</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <input type="hidden" name="amount" value="<?php echo $totalPrice; ?>"> <!-- Hidden amount field -->
                                                    <button type="submit" class="btn btn-success placeicon">Pay INR <?php echo $totalPrice; ?></button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
    <!-- Add SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.19/dist/sweetalert2.min.css">
    <style>
        $(document).ready(function () {
            // Menu Toggle Script
            $("#menu-toggle").click(function (e) {
                e.preventDefault();
                $("#wrapper").toggleClass("toggled");
            });

            // Tab Activation
            $(".tabs").click(function () {
                $(".tabs").removeClass("active1 bg-light");
                $(this).addClass("active1").removeClass("bg-light");
            });

            // QR Code Scanner Initialization
            function startQRCodeScanner() {
                const html5QrCode = new Html5Qrcode("qr-reader");

                const qrCodeSuccessCallback = (decodedText) => {
                    document.getElementById("qr-reader-results").innerText = `QR Code scanned: ${decodedText}`;

                    // Extract amount from QR code
                    const match = decodedText.match(/pay:(\d+)/);
                    if (match) {
                        let scannedAmount = match[1];

                        // Redirect to view_ticket.php after scanning
                        window.location.href = `../view_ticket.php?amount=${scannedAmount}`;
                    }
                };

                const config = { fps: 10, qrbox: 250 };

                html5QrCode.start(
                    { facingMode: "environment" },
                    config,
                    qrCodeSuccessCallback
                ).catch(err => {
                    console.error("Failed to start scanning:", err);
                });
            }

            // Initialize QR scanner when QR tab is shown
            $('#tab3').on('click', function() {
                setTimeout(startQRCodeScanner, 500);
            });
        });
    </style>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Methods</title>
    <!-- <link rel="stylesheet" href="style.css"> -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <script src="https://unpkg.com/html5-qrcode/minified/html5-qrcode.min.js"></script>
    <style>
        * {
    margin: 0;
    padding: 0;
}

body {
    overflow-x: hidden;
    background:rgb(255, 255, 255);
}

#bg-div {
    margin: 0;
    margin-top: 100px;
    margin-bottom: 100px;
}

#border-btm {
    padding-bottom: 20px;
    margin-bottom: 0px;
    box-shadow: 0px 35px 2px -35px lightgray;
}

#test {
    margin-top: 0px;
    margin-bottom: 40px;
    border: 1px solid #FFE082;
    border-radius: 0.25rem;
    width: 60px;
    height: 30px;
    background-color: #FFECB3;
}

.active1 {
    color: #00C853 !important;
    font-weight: bold;
}

.bar4 {
    width: 35px;
    height: 5px;
    background-color: #ffffff;
    margin: 6px 0;
}

.list-group .tabs {
    color: #000000;
}

#menu-toggle {
    height: 50px;
}

#new-label {
    padding: 2px;
    font-size: 10px;
    font-weight: bold;
    background-color: red;
    color: #ffffff;
    border-radius: 5px;
    margin-left: 5px;
}

#sidebar-wrapper {
    min-height: 100vh;
    margin-left: -15rem;
    -webkit-transition: margin .25s ease-out;
    -moz-transition: margin .25s ease-out;
    -o-transition: margin .25s ease-out;
    transition: margin .25s ease-out;
}

#sidebar-wrapper .sidebar-heading {
    padding: 0.875rem 1.25rem;
    font-size: 1.2rem;
}

#sidebar-wrapper .list-group {
    width: 15rem;
}

#page-content-wrapper {
    min-width: 100vw;
    padding-left: 20px;
    padding-right: 20px;
}

#wrapper.toggled #sidebar-wrapper {
    margin-left: 0;
}

.list-group-item.active {
    z-index: 2;
    color: #fff;
    background-color: #fff !important;
    border-color: #fff !important;
}

@media (min-width: 768px) {
    #sidebar-wrapper {
        margin-left: 0;
    }

    #page-content-wrapper {
        min-width: 0;
        width: 100%;
    }

    #wrapper.toggled #sidebar-wrapper {
        margin-left: -15rem;
        display: none;
    }
}

.card0 {
    margin-top: 10px;
    margin-bottom: 10px;
}

.top-highlight {
    color: #00C853;
    font-weight: bold;
    font-size: 20px;
}

.form-card input,
.form-card textarea {
    padding: 10px 15px 5px 15px;
    border: none;
    border: 1px solid lightgrey;
    border-radius: 6px;
    margin-bottom: 25px;
    margin-top: 2px;
    width: 100%;
    box-sizing: border-box;
    font-family: arial;
    color: #2C3E50;
    font-size: 14px;
    letter-spacing: 1px;
}

.form-card input:focus,
.form-card textarea:focus {
    -moz-box-shadow: 0px 0px 0px 1.5px skyblue !important;
    -webkit-box-shadow: 0px 0px 0px 1.5px skyblue !important;
    box-shadow: 0px 0px 0px 1.5px skyblue !important;
    font-weight: bold;
    border: 1px solid skyblue;
    outline-width: 0;
}

input.btn-success {
    height: 50px;
    color: #ffffff;
    opacity: 0.9;
}

#below-btn a {
    font-weight: bold;
    color:rgb(0, 0, 0);
}

.input-group {
    position: relative;
    width: 100%;
    overflow: hidden;
}

.input-group input {
    position: relative;
    height: 90px;
    margin-left: 1px;
    margin-right: 1px;
    border-radius: 6px;
    padding-top: 30px;
    padding-left: 25px;
}

.input-group label {
    position: absolute;
    height: 24px;
    background: none;
    border-radius: 6px;
    line-height: 48px;
    font-size: 15px;
    color: gray;
    width: 100%;
    font-weight: 100;
    padding-left: 25px;
}

input:focus+label {
    color: #1E88E5;
}

#qr {
    margin-bottom: 150px;
    margin-top: 50px;
}


    </style>
</head>

<body>
    <div class="container-fluid px-0" id="bg-div">
        <div class="row justify-content-center">
            <div class="col-lg-9 col-12">
                <div class="card card0">
                    <div class="d-flex" id="wrapper">
                        <!-- Sidebar -->
                        <div class="bg-light border-right" id="sidebar-wrapper">
                            <div class="sidebar-heading pt-5 pb-4"><strong>PAY WITH</strong></div>
                            <div class="list-group list-group-flush">
                                <a data-toggle="tab" href="#menu1" id="tab1" class="tabs list-group-item bg-light">
                                    <div class="list-div my-2">
                                        <div class="fa fa-home"></div> &nbsp;&nbsp; Bank
                                    </div>
                                </a>
                                <a data-toggle="tab" href="#menu2" id="tab2" class="tabs list-group-item active1">
                                    <div class="list-div my-2">
                                        <div class="fa fa-credit-card"></div> &nbsp;&nbsp; Card
                                    </div>
                                </a>
                                <a data-toggle="tab" href="#menu3" id="tab3" class="tabs list-group-item bg-light">
                                    <div class="list-div my-2">
                                        <div class="fa fa-qrcode"></div> &nbsp;&nbsp;&nbsp; Visa QR <span
                                            id="new-label">NEW</span>
                                    </div>
                                </a>
                                <a data-toggle="tab" href="#menu4" id="tab4" class="tabs list-group-item bg-light">
                                    <div class="list-div my-2">
                                        <div class="fa fa-mobile-alt"></div> &nbsp;&nbsp; UPI
                                    </div>
                                </a>
                            </div>
                        </div>
                        <!-- Page Content -->
                        <div id="page-content-wrapper">
                            <div class="row pt-3" id="border-btm">
                                <div class="col-4">
                                    <button class="btn btn-success mt-4 ml-3 mb-3" id="menu-toggle">
                                        <div class="bar4"></div>
                                        <div class="bar4"></div>
                                        <div class="bar4"></div>
                                    </button>
                                </div>
                                <div class="col-8">
                                    <div class="row justify-content-right">
                                        <div class="col-12">
                                            <p class="mb-0 mr-4 mt-4 text-right">customer@email.com</p>
                                        </div>
                                    </div>
                                    <div class="row justify-content-right">
                                        <div class="col-12">
                                            <p class="mb-0 mr-4 text-right">Pay <span class="top-highlight">INR
                                                    <?php echo $totalPrice; ?></span></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-content">
                                <div id="menu1" class="tab-pane">
                                    <!-- Bank Payment Section -->
                                    <div class="row justify-content-center">
                                        <div class="col-11">
                                            <div class="form-card">
                                                <h3 class="mt-0 mb-4 text-center">Enter bank details to pay</h3>
                                                <form action="../ticket.php" method="POST">
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <div class="input-group">
                                                                <input type="text" id="bk_nm" name="bk_nm" placeholder="BBB Bank" required>
                                                                <label>BANK NAME</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <div class="input-group">
                                                                <input type="text" name="ben_nm" id="ben-nm" placeholder="John Smith" required>
                                                                <label>BENEFICIARY NAME</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="input-group">
                                                                <input type="text" name="scode" placeholder="ABCDAB1S" class="placeicon" minlength="8" maxlength="11" required>
                                                                <label>SWIFT CODE</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <input type="hidden" name="amount" value="<?php echo $totalPrice; ?>"> <!-- Hidden amount field -->
                                                    <button type="submit" class="btn btn-success placeicon">Pay INR <?php echo $totalPrice; ?></button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div id="menu2" class="tab-pane in active">
                                    <!-- Card Payment Section -->
                                    <div class="row justify-content-center">
                                        <div class="col-11">
                                            <div class="form-card">
                                                <h3 class="mt-0 mb-4 text-center">Enter your card details to pay</h3>
                                                <form action="../ticket.php" method="POST">
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <div class="input-group">
                                                                <input type="text" id="cr_no" name="cr_no" placeholder="0000 0000 0000 0000" minlength="16" maxlength="16" required>
                                                                <label>CARD NUMBER</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-6">
                                                            <div class="input-group">
                                                                <input type="text" name="exp" id="exp" placeholder="MM/YY" minlength="5" maxlength="5" required>
                                                                <label>CARD EXPIRY</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-6">
                                                            <div class="input-group">
                                                                <input type="password" name="cvcpwd" placeholder="&#9679;&#9679;&#9679;" class="placeicon" minlength="3" maxlength="3" required>
                                                                <label>CVV</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <input type="hidden" name="amount" value="<?php echo $totalPrice; ?>"> <!-- Hidden amount field -->
                                                    <button type="submit" class="btn btn-success placeicon">Pay INR <?php echo $totalPrice; ?></button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- QR Code Payment Section -->
                                <div id="menu3" class="tab-pane">
                                    <div class="row justify-content-center">
                                        <div class="col-11">
                                            <h3 class="mt-0 mb-4 text-center">Scan the QR code to pay</h3>

                                            <!-- QR Code Image -->
                                            <div class="text-center">
                                                <img src="../Payment_Gateway/QR.jpg" alt="QR Code" id="qr-image" style="width: 200px; height: 200px;">
                                            </div>

                                            <!-- QR Code Scanner -->
                                            <div id="qr-reader" style="width: 300px; margin-top: 20px;"></div>
                                            <div id="qr-reader-results"></div>
                                            <input type="hidden" name="amount" value="<?php echo $totalPrice; ?>">
                                            <!-- Hidden amount field -->
                                        </div>
                                    </div>
                                </div>

                                <!-- UPI Payment Section -->
                                <div id="menu4" class="tab-pane">
                                    <div class="row justify-content-center">
                                        <div class="col-11">
                                            <div class="form-card">
                                                <h3 class="mt-0 mb-4 text-center">Enter your UPI details to pay</h3>
                                                <form action="../ticket.php" method="POST">
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <div class="input-group">
                                                                <input type="text" id="upi-id" name="upi_id" placeholder="your-upi-id@bank" required>
                                                                <label>UPI ID</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <input type="hidden" name="amount" value="<?php echo $totalPrice; ?>"> <!-- Hidden amount field -->
                                                    <button type="submit" class="btn btn-success placeicon">Pay INR <?php echo $totalPrice; ?></button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
    <!-- Add SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.19/dist/sweetalert2.all.min.js"></script>
    <script>
        $(document).ready(function () {
            // Menu Toggle Script
            $("#menu-toggle").click(function (e) {
                e.preventDefault();
                $("#wrapper").toggleClass("toggled");
            });

            // Tab Activation
            $(".tabs").click(function () {
                $(".tabs").removeClass("active1 bg-light");
                $(this).addClass("active1").removeClass("bg-light");
            });

            // QR Code Scanner Initialization
            function startQRCodeScanner() {
                const html5QrCode = new Html5Qrcode("qr-reader");

                const qrCodeSuccessCallback = (decodedText) => {
                    document.getElementById("qr-reader-results").innerText = `QR Code scanned: ${decodedText}`;

                    // Extract amount from QR code
                    const match = decodedText.match(/pay:(\d+)/);
                    if (match) {
                        let scannedAmount = match[1];

                        // Redirect to view_ticket.php after scanning
                        window.location.href = `../view_ticket.php?amount=${scannedAmount}`;
                    }
                };

                const config = { fps: 10, qrbox: 250 };

                html5QrCode.start(
                    { facingMode: "environment" },
                    config,
                    qrCodeSuccessCallback
                ).catch(err => {
                    console.error("Failed to start scanning:", err);
                });
            }

            // Initialize QR scanner when QR tab is shown
            $('#tab3').on('click', function() {
                setTimeout(startQRCodeScanner, 500);
            });

            // Add form submission handlers for all payment forms
            $('form').on('submit', function(e) {
                e.preventDefault();
                const formData = new FormData(this);
                
                // Show processing alert
                Swal.fire({
                    title: 'Processing Payment',
                    text: 'Please wait while we process your payment...',
                    icon: 'info',
                    allowOutsideClick: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                // Simulate payment processing (you should replace this with actual payment processing)
                setTimeout(() => {
                    // Success scenario
                    Swal.fire({
                        title: 'Payment Successful!',
                        text: 'Your ticket has been booked successfully.',
                        icon: 'success',
                        confirmButtonText: 'View Ticket'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Submit the form to generate ticket
                            this.submit();
                        }
                    });
                }, 2000);
            });

            // Add validation for card number input
            $('#cr_no').on('input', function() {
                let value = $(this).val().replace(/\D/g, '');
                if (value.length > 16) {
                    value = value.substr(0, 16);
                }
                $(this).val(value);
                
                if (value.length === 16) {
                    // Basic Luhn algorithm check
                    if (!isValidCreditCard(value)) {
                        Swal.fire({
                            title: 'Invalid Card',
                            text: 'Please enter a valid card number',
                            icon: 'error'
                        });
                    }
                }
            });

            // Add validation for expiry date
            $('#exp').on('input', function() {
                let value = $(this).val().replace(/\D/g, '');
                if (value.length > 4) {
                    value = value.substr(0, 4);
                }
                if (value.length > 2) {
                    value = value.substr(0, 2) + '/' + value.substr(2);
                }
                $(this).val(value);
            });

            // Credit card validation function
            function isValidCreditCard(number) {
                let sum = 0;
                let isEven = false;
                
                for (let i = number.length - 1; i >= 0; i--) {
                    let digit = parseInt(number[i]);
                    
                    if (isEven) {
                        digit *= 2;
                        if (digit > 9) {
                            digit -= 9;
                        }
                    }
                    
                    sum += digit;
                    isEven = !isEven;
                }
                
                return sum % 10 === 0;
            }
        });
    </script>
</body>
</html>

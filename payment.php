<?php
// Start the session
session_start();

// Include the database connection file
require_once 'dbconnect.php';

// Check if the logged-in user is a customer
if (!isset($_SESSION['active_user_id']) || $_SESSION['active_user_role'] != 'customer') {
    echo "<script>alert('Please log in to make a payment.'); window.location.href='login.php';</script>";
    exit();
}

// Get the current customer name from the session
$current_user_name = $_SESSION['active_user_name'];

// Get the booking ID from the URL
$booking_id = isset($_GET['booking_id']) ? intval($_GET['booking_id']) : 0;

// Check the booking status before allowing payment
$check_sql = "SELECT booking_status, total_amount FROM tour_bookings WHERE booking_id = ? AND customer_id = ?";
$stmt_check = $globe_conn->prepare($check_sql);

// Execute the booking status check
if ($stmt_check) {
    $stmt_check->bind_param("ii", $booking_id, $_SESSION['active_user_id']);
    $stmt_check->execute();
    $result = $stmt_check->get_result();

    // Check if the booking ID is valid
    if ($result->num_rows == 0) {
        echo "<script>alert('Invalid Booking ID!'); window.location.href='my_bookings.php';</script>";
        exit();
    }

    // Get booking details from the database
    $booking_data = $result->fetch_assoc();
    $current_status = $booking_data['booking_status'];
    $amount = $booking_data['total_amount'];

    // Stop payment if the booking is still pending
    if (strtolower($current_status) == 'pending') {
        echo "<script>alert('Please wait until an Admin or Staff confirms your booking before making the payment.'); window.location.href='my_bookings.php';</script>";
        exit();

    // Stop payment if the booking is already paid
    } elseif (strtolower($current_status) == 'paid') {
        echo "<script>alert('This booking has already been paid.'); window.location.href='my_bookings.php';</script>";
        exit();

    // Stop payment if the booking is cancelled
    } elseif (strtolower($current_status) == 'cancelled') {
        echo "<script>alert('This booking has been cancelled and cannot be paid.'); window.location.href='my_bookings.php';</script>";
        exit();
    }
    
    // Close the booking check statement
    $stmt_check->close();
}

// Check if the payment form was submitted
if (isset($_POST['process_payment'])) {
    
    // Update the booking status as Paid
    $update_sql = "UPDATE tour_bookings SET booking_status = 'Paid' WHERE booking_id = ? AND customer_id = ?";
    $stmt = $globe_conn->prepare($update_sql);
    
    // Execute the payment update query
    if ($stmt) {
        $stmt->bind_param("ii", $booking_id, $_SESSION['active_user_id']);

        // Show success or error message after payment
        if ($stmt->execute()) {
            echo "<script>alert('Payment Successful! Your booking is now Paid.'); window.location.href = 'my_bookings.php';</script>";
        } else {
            echo "<script>alert('Payment processing failed. Please try again.');</script>";
        }

        // Close the prepared statement
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Secure Payment - GlobeTrek</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #F8FAFC;
            color: #1E293B;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            margin: 0;
        }

        header {
            background-color: rgba(255, 255, 255, 0.98);
            padding: 15px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 15px rgba(0, 75, 135, 0.08);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .logo h2 {
            color: #004B87;
            margin: 0;
            font-size: 24px;
            font-weight: 800;
        }

            .logo h2 .trek-text {
                color: #10B981;
            }

        .logo > span {
            color: #64748b;
            font-size: 10px;
            display: block;
            margin-top: -4px;
            letter-spacing: 1.5px;
            font-weight: 600;
        }

        nav ul {
            list-style: none;
            display: flex;
            gap: 35px;
            margin: 0;
            padding: 0;
            align-items: center;
        }

            nav ul li a {
                text-decoration: none;
                color: #1E293B;
                font-weight: 500;
                font-size: 14px;
                transition: 0.3s;
            }

                nav ul li a:hover {
                    color: #004B87;
                    font-weight: 700;
                }

        .profile-dropdown {
            position: relative;
            display: inline-block;
        }

        .profile-btn {
            background: transparent;
            border: none;
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            color: #004B87;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 14px;
            padding: 5px 0;
            transition: 0.3s;
        }

            .profile-btn:hover {
                color: #10B981;
            }

            .profile-btn .avatar {
                background-color: #e0f2fe;
                color: #004B87;
                width: 35px;
                height: 35px;
                border-radius: 50%;
                display: flex;
                justify-content: center;
                align-items: center;
                font-size: 16px;
            }

        .dropdown-menu {
            display: none;
            position: absolute;
            right: 0;
            top: 130%;
            background-color: #ffffff;
            min-width: 240px;
            box-shadow: 0px 10px 30px rgba(0, 75, 135, 0.1);
            border-radius: 12px;
            overflow: hidden;
            z-index: 1001;
            border-top: 4px solid #10B981;
        }

            .dropdown-menu.show {
                display: block;
                animation: fadeIn 0.3s ease;
            }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .dropdown-menu a {
            color: #1E293B;
            padding: 14px 20px;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 13px;
            font-weight: 500;
            transition: 0.3s;
            border-bottom: 1px solid #f1f5f9;
        }

            .dropdown-menu a:hover {
                background-color: #f8fafc;
                color: #004B87;
                padding-left: 25px;
            }

            .dropdown-menu a i {
                font-size: 16px;
                color: #10B981;
                width: 20px;
                text-align: center;
            }

        .dropdown-menu .logout-link {
            color: #ef4444;
            border-bottom: none;
        }

            .dropdown-menu .logout-link i {
                color: #ef4444;
            }

            .dropdown-menu .logout-link:hover {
                background-color: #fef2f2;
                color: #dc2626;
            }

        .menu-toggle {
            display: none;
            font-size: 28px;
            color: #004B87;
            cursor: pointer;
            transition: 0.3s;
        }

        @media (max-width: 900px) {
            .menu-toggle {
                display: block;
                margin-left: auto;
            }

            nav ul.nav-list {
                display: flex;
                flex-direction: column;
                gap: 20px;
                position: absolute;
                top: 70px;
                left: -100%;
                width: 100%;
                background-color: rgba(255, 255, 255, 0.98);
                padding: 30px 0;
                box-shadow: 0 10px 15px rgba(0, 75, 135, 0.1);
                transition: left 0.4s ease-in-out;
                text-align: center;
                z-index: 999;
            }

                nav ul.nav-list.active {
                    left: 0;
                }

                nav ul.nav-list li a {
                    font-size: 18px;
                    display: block;
                    padding: 10px;
                }

            .profile-dropdown .dropdown-menu {
                position: static;
                box-shadow: none;
                border-top: none;
                min-width: 100%;
            }

                .profile-dropdown .dropdown-menu a {
                    justify-content: center;
                }
        }

        .main-content {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 60px 20px;
        }

        .form-container {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0px 15px 35px rgba(0, 75, 135, 0.08);
            width: 100%;
            max-width: 600px;
            border-top: 5px solid #10B981;
        }

        .header-section {
            text-align: center;
            margin-bottom: 30px;
        }

            .header-section h2 {
                color: #004B87;
                margin: 0 0 5px 0;
                font-size: 28px;
                font-weight: 800;
            }

            .header-section p {
                color: #64748b;
                margin: 0;
                font-size: 15px;
            }

        .amount-display {
            background-color: #F8FAFC;
            border: 2px dashed #10B981;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 30px;
        }

            .amount-display span {
                display: block;
                color: #64748b;
                font-size: 13px;
                text-transform: uppercase;
                font-weight: 700;
                margin-bottom: 5px;
            }

            .amount-display h3 {
                color: #10B981;
                font-size: 28px;
                margin: 0;
                font-weight: 800;
            }

        .input-group {
            margin-bottom: 20px;
            text-align: left;
            width: 100%;
        }

            .input-group label {
                display: block;
                margin-bottom: 8px;
                color: #1E293B;
                font-weight: 600;
                font-size: 13px;
                text-transform: uppercase;
                letter-spacing: 0.5px;
            }

            .input-group input, .input-group textarea, .input-group select {
                width: 100%;
                padding: 14px 15px;
                border: 2px solid #e2e8f0;
                border-radius: 8px;
                font-size: 14px;
                font-family: 'Poppins', sans-serif;
                transition: 0.3s;
                color: #1E293B;
                background-color: #F8FAFC;
            }

                .input-group input:focus, .input-group textarea:focus, .input-group select:focus {
                    border-color: #004B87;
                    background-color: #ffffff;
                    outline: none;
                    box-shadow: 0 0 0 3px rgba(0, 75, 135, 0.1);
                }

        .input-row {
            display: flex;
            gap: 20px;
            width: 100%;
        }

            .input-row .input-group {
                flex: 1;
            }

        .card-icons {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            justify-content: center;
            font-size: 30px;
            color: #cbd5e1;
        }

            .card-icons i.active {
                color: #004B87;
            }

        .btn-submit {
            width: 100%;
            padding: 15px;
            background-color: #F59E0B;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 15px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 10px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
        }

            .btn-submit:hover {
                background-color: #d97706;
                transform: translateY(-2px);
                box-shadow: 0 6px 20px rgba(245, 158, 11, 0.4);
            }

        .cancel-link {
            display: block;
            text-align: center;
            margin-top: 25px;
            color: #64748b;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: color 0.3s;
        }

            .cancel-link:hover {
                color: #EF4444;
            }

        .main-footer {
            background-color: #004B87;
            color: #e2e8f0;
            padding: 50px 20px 20px;
            margin-top: auto;
            width: 100%;
        }

        .footer-content {
            max-width: 1150px;
            margin: 0 auto;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 30px;
            margin-bottom: 30px;
        }

        .footer-col {
            flex: 1;
            min-width: 250px;
        }

            .footer-col h3 {
                color: #ffffff;
                font-size: 24px;
                font-weight: 800;
                margin: 0 0 15px 0;
            }

            .footer-col h4 {
                color: #10B981;
                font-size: 16px;
                font-weight: 700;
                margin: 0 0 15px 0;
                text-transform: uppercase;
            }

            .footer-col p {
                font-size: 13px;
                line-height: 1.6;
                color: #cbd5e1;
            }

            .footer-col ul {
                list-style: none;
                padding: 0;
                margin: 0;
            }

                .footer-col ul li {
                    margin-bottom: 10px;
                }

                    .footer-col ul li a {
                        color: #cbd5e1;
                        text-decoration: none;
                        font-size: 13px;
                        transition: 0.3s;
                    }

                        .footer-col ul li a:hover {
                            color: #10B981;
                            padding-left: 5px;
                        }

        .social-links {
            display: flex;
            gap: 15px;
        }

            .social-links a {
                display: flex;
                justify-content: center;
                align-items: center;
                width: 35px;
                height: 35px;
                background-color: rgba(255,255,255,0.1);
                color: #ffffff;
                border-radius: 50%;
                transition: 0.3s;
                text-decoration: none;
            }

                .social-links a:hover {
                    background-color: #10B981;
                    transform: translateY(-3px);
                }

        .footer-bottom {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
            font-size: 13px;
            color: #94a3b8;
        }

        @media (max-width: 600px) {
            .input-row {
                flex-direction: column;
                gap: 0;
            }

            .form-container {
                padding: 30px 20px;
            }

            .header-section h2 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>

    <!-- Header section starts here -->
    <header>

        <!-- Website logo -->
        <div class="logo">
            <h2>GLOBE<span class="trek-text">TREK</span></h2>
            <span>ADVENTURES</span>
        </div>

        <!-- Mobile menu icon -->
        <div class="menu-toggle" id="mobile-menu">
            <i class="fa-solid fa-bars"></i>
        </div>

        <!-- Navigation menu -->
        <nav>
            <ul class="nav-list" id="nav-list">
                <li><a href="index.php">Home</a></li>
                <li><a href="packages.php">Destination</a></li>
                <li><a href="index.php#about">About Us</a></li>
                <li><a href="contact_support.php">Contact Us</a></li>
                
                <!-- Customer profile dropdown -->
                <li class="profile-dropdown">
                    <button class="profile-btn" onclick="toggleDropdown()">
                        <div class="avatar"><i class="fa-solid fa-user"></i></div>
                        <span>Hi, <?php echo htmlspecialchars($current_user_name); ?></span>
                        <i class="fa-solid fa-chevron-down" style="font-size: 12px; margin-left: 5px;"></i>
                    </button>

                    <!-- Dropdown menu links -->
                    <div class="dropdown-menu" id="adminDropdown">
                        <a href="profile.php"><i class="fa-solid fa-user-pen"></i> My Profile</a>
                        <a href="my_bookings.php"><i class="fa-solid fa-cart-flatbed-suitcase"></i> My Bookings</a>
                        <a href="login.php?logout=true" class="logout-link"><i class="fa-solid fa-arrow-right-from-bracket"></i> Logout</a>
                    </div>
                </li>
            </ul>
        </nav>
    </header>

    <!-- Main content section -->
    <div class="main-content">

        <!-- Payment form container -->
        <div class="form-container">

            <!-- Payment page heading -->
            <div class="header-section">
                <h2>Secure Checkout</h2>
                <p>Complete your payment to confirm booking #GT-<?php echo str_pad($booking_id, 4, '0', STR_PAD_LEFT); ?></p>
            </div>

            <!-- Display total payment amount -->
            <div class="amount-display">
                <span>Total Amount Due</span>
                <h3>LKR <?php echo number_format($amount, 2); ?></h3>
            </div>

            <!-- Accepted card icons -->
            <div class="card-icons">
                <i class="fa-brands fa-cc-visa active"></i>
                <i class="fa-brands fa-cc-mastercard active"></i>
            </div>

            <!-- Payment form -->
            <form action="" method="POST">

                <!-- Cardholder name input -->
                <div class="input-group">
                    <label>Cardholder Name</label>
                    <input type="text" name="card_name" required placeholder="Name on card" value="<?php echo htmlspecialchars($current_user_name); ?>">
                </div>

                <!-- Card number input -->
                <div class="input-group">
                    <label>Card Number</label>
                    <input type="text" name="card_number" required placeholder="0000 0000 0000 0000" maxlength="19">
                </div>

                <!-- Expiry date and CVV inputs -->
                <div class="input-row">
                    <div class="input-group">
                        <label>Expiry Date</label>
                        <input type="text" name="expiry" required placeholder="MM/YY" maxlength="5">
                    </div>
                    <div class="input-group">
                        <label>CVV / CVC</label>
                        <input type="password" name="cvv" required placeholder="123" maxlength="3">
                    </div>
                </div>

                <!-- Submit payment button -->
                <button type="submit" name="process_payment" class="btn-submit">
                    <i class="fa-solid fa-lock"></i> Pay LKR <?php echo number_format($amount, 2); ?>
                </button>
            </form>
            
            <!-- Cancel payment link -->
            <a href="my_bookings.php" class="cancel-link">Cancel Payment</a>
        </div>
    </div>

    <!-- Footer section starts here -->
    <footer class="main-footer">
        <div class="footer-content">

            <!-- Footer company details -->
            <div class="footer-col">
                <h3>GLOBE<span class="trek-text" style="color: #10B981;">TREK</span></h3>
                <p>Discover unforgettable adventures, explore breathtaking destinations, and create lifelong memories with Sri Lanka's trusted travel partner.</p>
            </div>

            <!-- Footer quick links -->
            <div class="footer-col">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="packages.php">Destinations</a></li>
                    <li><a href="index.php#about">About Us</a></li>
                    <li><a href="contact_support.php">Contact Support</a></li>
                </ul>
            </div>

            <!-- Footer social media links -->
            <div class="footer-col">
                <h4>Follow Us</h4>
                <div class="social-links">
                    <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#"><i class="fa-brands fa-x-twitter"></i></a>
                    <a href="#"><i class="fa-brands fa-youtube"></i></a>
                </div>
            </div>
        </div>

        <!-- Footer bottom text -->
        <div class="footer-bottom">
            <p>&copy; 2026 GlobeTrek Adventures. All rights reserved. | Engineered by Isuru Akash.</p>
        </div>
    </footer>

    <script>
        // Show or hide the profile dropdown menu
        function toggleDropdown() {
            document.getElementById("adminDropdown").classList.toggle("show");
        }

        // Close the dropdown when clicking outside the profile area
        window.onclick = function (event) {
            if (!event.target.closest('.profile-dropdown')) {
                var dropdowns = document.getElementsByClassName("dropdown-menu");

                // Hide all opened dropdown menus
                for (var i = 0; i < dropdowns.length; i++) {
                    if (dropdowns[i].classList.contains('show')) {
                        dropdowns[i].classList.remove('show');
                    }
                }
            }
        }

        // Run the mobile menu code after the page loads
        document.addEventListener('DOMContentLoaded', function () {
            const mobileMenuBtn = document.getElementById('mobile-menu');
            const navList = document.getElementById('nav-list');
            const menuIcon = mobileMenuBtn.querySelector('i');

            // Open and close the mobile navigation menu
            if (mobileMenuBtn && navList) {
                mobileMenuBtn.addEventListener('click', function () {
                    navList.classList.toggle('active');

                    // Change the menu icon when opening or closing
                    if (navList.classList.contains('active')) {
                        menuIcon.classList.remove('fa-bars');
                        menuIcon.classList.add('fa-xmark');
                    } else {
                        menuIcon.classList.remove('fa-xmark');
                        menuIcon.classList.add('fa-bars');
                    }
                });
            }
        });
    </script>
</body>
</html>
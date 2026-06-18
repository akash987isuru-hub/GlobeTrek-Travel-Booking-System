<?php
// Start the session to check the logged-in user
session_start();

// Include the database connection file
require_once 'dbconnect.php';

// Check whether the user is logged in and has the customer role
if (!isset($_SESSION['active_user_id']) || $_SESSION['active_user_role'] != 'customer') {
    header("Location: login.php");
    exit();
}

// Store current user details from the session
$current_user_id = $_SESSION['active_user_id'];
$current_user_name = $_SESSION['active_user_name'];

// Check if the customer clicked the cancel booking option
if (isset($_GET['cancel_id'])) {
    $cancel_id = intval($_GET['cancel_id']);

    // Change the booking status to Cancelled
    $cancel_sql = "UPDATE tour_bookings SET booking_status = 'Cancelled' WHERE booking_id = ? AND customer_id = ?";
    $stmt = $globe_conn->prepare($cancel_sql);

    // Execute the cancel booking query
    if ($stmt) {
        $stmt->bind_param("ii", $cancel_id, $current_user_id);

        // Show success or error message after cancelling
        if ($stmt->execute()) {
            echo "<script>alert('Your booking has been cancelled successfully.'); window.location.href = 'my_bookings.php';</script>";
        } else {
            echo "<script>alert('Error cancelling booking.');</script>";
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
    <title>My Bookings - GlobeTrek</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #F8FAFC;
            margin: 0;
            padding: 0;
            color: #1E293B;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            overflow-x: hidden;
            width: 100%;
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

        .btn-red {
            background-color: #fff;
            color: #F59E0B !important;
            padding: 8px 20px;
            border-radius: 30px;
            font-weight: bold;
            text-decoration: none;
            transition: 0.3s;
            border: 2px solid #F59E0B;
        }

            .btn-red:hover {
                background-color: #F59E0B;
                color: white !important;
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
                background-color: transparent;
                border-top: none;
                min-width: 100%;
            }

                .profile-dropdown .dropdown-menu a {
                    justify-content: center;
                }
        }

        .main-content {
            flex: 1;
            padding: 40px 20px 80px;
        }

        .container {
            max-width: 1050px;
            margin: 0 auto;
            width: 100%;
        }

        .page-header {
            margin-bottom: 30px;
            text-align: center;
        }

            .page-header h1 {
                color: #004B87;
                margin: 0 0 5px 0;
                font-size: 32px;
                font-weight: 800;
            }

            .page-header p {
                color: #64748b;
                margin: 0;
                font-size: 15px;
            }

        .table-container {
            background-color: #ffffff;
            padding: 30px 40px;
            border-radius: 15px;
            box-shadow: 0px 10px 30px rgba(0, 75, 135, 0.06);
            border-top: 5px solid #10B981;
            width: 100%;
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
            display: block;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 700px;
        }

        th, td {
            padding: 18px 15px;
            text-align: left;
            border-bottom: 1px solid #f1f5f9;
        }

        th {
            color: #64748b;
            font-weight: 600;
            font-size: 13px;
            text-transform: uppercase;
        }

        td {
            font-size: 14px;
            color: #1E293B;
        }

        tr:hover td {
            background-color: #f8fafc;
        }

        .status-pending { color: #F59E0B; font-weight: 700; }
        .status-confirmed { color: #004B87; font-weight: 700; }
        .status-paid { color: #10B981; font-weight: 700; }
        .status-cancelled { color: #EF4444; font-weight: 700; }

        .action-buttons {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .btn-pay {
            background-color: #F59E0B;
            color: white;
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 5px;
            font-size: 12px;
            font-weight: bold;
            transition: 0.3s;
            text-transform: uppercase;
            display: inline-block;
        }

            .btn-pay:hover {
                background-color: #d97706;
            }

        .btn-cancel {
            background-color: #EF4444;
            color: white;
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 5px;
            font-size: 12px;
            font-weight: bold;
            transition: 0.3s;
            text-transform: uppercase;
            display: inline-block;
        }

            .btn-cancel:hover {
                background-color: #dc2626;
            }

        .empty-cart {
            text-align: center;
            padding: 50px 20px;
        }

            .empty-cart i {
                font-size: 60px;
                color: #cbd5e1;
                margin-bottom: 20px;
            }

            .empty-cart a {
                background-color: #10B981;
                color: white;
                padding: 12px 30px;
                border-radius: 30px;
                text-decoration: none;
                font-weight: 600;
                transition: 0.3s;
                display: inline-block;
                margin-top: 15px;
            }

                .empty-cart a:hover {
                    background-color: #059669;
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

        @media (max-width: 768px) {
            .table-container {
                padding: 20px 15px;
            }

            .page-header h1 {
                font-size: 26px;
            }
        }
    </style>
</head>
<body>

    <!-- Website header section -->
    <header>
        <!-- Website logo -->
        <div class="logo">
            <h2>GLOBE<span class="trek-text">TREK</span></h2>
            <span>ADVENTURES</span>
        </div>

        <!-- Mobile menu icon -->
        <div class="menu-toggle" id="mobile-menu"><i class="fa-solid fa-bars"></i></div>

        <!-- Navigation menu -->
        <nav>
            <ul class="nav-list" id="nav-list">
                <li><a href="index.php">Home</a></li>
                <li><a href="packages.php">Destination</a></li>
                <li><a href="index.php#about">About Us</a></li>
                <li><a href="contact_support.php">Contact Us</a></li>
                
                <!-- Customer profile dropdown menu -->
                <li class="profile-dropdown">
                    <button class="profile-btn" onclick="toggleDropdown()">
                        <div class="avatar"><i class="fa-solid fa-user"></i></div>
                        <span>Hi, <?php echo htmlspecialchars($current_user_name); ?></span>
                        <i class="fa-solid fa-chevron-down" style="font-size: 12px; margin-left: 5px;"></i>
                    </button>

                    <!-- Dropdown links for customer account -->
                    <div class="dropdown-menu" id="adminDropdown">
                        <a href="profile.php"><i class="fa-solid fa-user-pen"></i> My Profile</a>
                        <a href="my_bookings.php" style="color: #004B87; font-weight: 700;"><i class="fa-solid fa-cart-flatbed-suitcase"></i> My Bookings</a>
                        <a href="login.php?logout=true" class="logout-link"><i class="fa-solid fa-arrow-right-from-bracket"></i> Logout</a>
                    </div>
                </li>
            </ul>
        </nav>
    </header>

    <!-- Main content area -->
    <div class="main-content">
        <div class="container">

            <!-- Page title section -->
            <div class="page-header">
                <h1>My Trips</h1>
                <p>View your recent booking requests and manage your payments.</p>
            </div>

            <!-- Booking table section -->
            <div class="table-container">
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Booking ID</th>
                                <th>Destination</th>
                                <th>Travel Date</th>
                                <th>Guests</th>
                                <th>Total Amount</th>
                                <th>Status</th>
                                <th>Action</th> 
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Select booking details related to the logged-in customer
                            $booking_sql = "SELECT b.booking_id, p.destination_name, b.travel_date, b.number_of_guests, b.total_amount, b.booking_status 
                                            FROM tour_bookings b 
                                            JOIN tour_packages p ON b.package_id = p.package_id 
                                            WHERE b.customer_id = ? ORDER BY b.booking_id DESC";
                            $stmt = $globe_conn->prepare($booking_sql);
                            
                            // Run the booking select query
                            if($stmt) {
                                $stmt->bind_param("i", $current_user_id);
                                $stmt->execute();
                                $result = $stmt->get_result();

                                // Check whether bookings are available
                                if ($result->num_rows > 0):
                                    while ($row = $result->fetch_assoc()):
                                        $status = $row['booking_status'];
                                        $status_class = '';
                                        
                                        // Set CSS class according to booking status
                                        if ($status == 'Pending') $status_class = 'status-pending';
                                        elseif ($status == 'Confirmed') $status_class = 'status-confirmed';
                                        elseif ($status == 'Paid') $status_class = 'status-paid';
                                        else $status_class = 'status-cancelled';
                                ?>
                                    <!-- Display one booking record -->
                                    <tr>
                                        <td><strong style="color: #004B87;">#GT-<?php echo str_pad($row['booking_id'], 4, '0', STR_PAD_LEFT); ?></strong></td>
                                        <td><strong><?php echo htmlspecialchars($row['destination_name']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($row['travel_date']); ?></td>
                                        <td><?php echo htmlspecialchars($row['number_of_guests']); ?></td>
                                        <td><strong>LKR <?php echo number_format($row['total_amount'], 2); ?></strong></td>
                                        <td class="<?php echo $status_class; ?>"><?php echo htmlspecialchars($status); ?></td>
                                        <td>
                                            <!-- Show actions according to the booking status -->
                                            <?php if($status == 'Pending'): ?>
                                                <div class="action-buttons">
                                                    <span style="color: #F59E0B; font-size: 12px; font-weight: bold; margin-right: 10px;">Awaiting</span>
                                                    <a href="my_bookings.php?cancel_id=<?php echo $row['booking_id']; ?>" class="btn-cancel" onclick="return confirm('Are you sure you want to cancel this booking?');">Cancel</a>
                                                </div>
                                            <?php elseif($status == 'Confirmed'): ?>
                                                <div class="action-buttons">
                                                    <a href="payment.php?booking_id=<?php echo $row['booking_id']; ?>&amount=<?php echo $row['total_amount']; ?>" class="btn-pay">Pay Now</a>
                                                    <a href="my_bookings.php?cancel_id=<?php echo $row['booking_id']; ?>" class="btn-cancel" onclick="return confirm('Are you sure you want to cancel this booking?');">Cancel</a>
                                                </div>
                                            <?php elseif($status == 'Paid'): ?>
                                                <span style="color: #10B981; font-size: 13px; font-weight: bold;"><i class="fa-solid fa-check-circle"></i> Paid</span>
                                            <?php else: ?>
                                                <span style="color: #94a3b8; font-size: 13px; font-style: italic;">Cancelled</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php 
                                    endwhile; 
                                else: 
                                ?>
                                    <!-- Message shown when there are no bookings -->
                                    <tr>
                                        <td colspan="7">
                                            <div class="empty-cart">
                                                <i class="fa-solid fa-suitcase-rolling"></i>
                                                <p>You haven't booked any trips yet.</p>
                                                <a href="packages.php">Find a Destination</a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php 
                                endif; 

                                // Close the prepared statement
                                $stmt->close();
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer section -->
    <footer class="main-footer">
        <div class="footer-content">

            <!-- Footer company information -->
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

        <!-- Footer copyright text -->
        <div class="footer-bottom">
            <p>&copy; 2026 GlobeTrek Adventures. All rights reserved. | Engineered by Isuru Akash.</p>
        </div>
    </footer>

    <script>
        // Run JavaScript after the page is fully loaded
        document.addEventListener('DOMContentLoaded', function () {
            const mobileMenuBtn = document.getElementById('mobile-menu');
            const navList = document.getElementById('nav-list');

            // Open and close the mobile navigation menu
            if (mobileMenuBtn && navList) {
                mobileMenuBtn.addEventListener('click', function () {
                    navList.classList.toggle('active');
                });
            }
        });

        // Show or hide the profile dropdown menu
        function toggleDropdown() { document.getElementById("adminDropdown").classList.toggle("show"); }

        // Close the dropdown when clicking outside the profile area
        window.onclick = function (event) {
            if (!event.target.closest('.profile-dropdown')) {
                var dropdowns = document.getElementsByClassName("dropdown-menu");

                // Remove the show class from all opened dropdown menus
                for (var i = 0; i < dropdowns.length; i++) {
                    if (dropdowns[i].classList.contains('show')) dropdowns[i].classList.remove('show');
                }
            }
        }
    </script>
</body>
</html>
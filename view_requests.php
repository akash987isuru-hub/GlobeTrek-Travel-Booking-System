<?php
// Start the session
session_start();

// Include the database connection file
require_once 'dbconnect.php';

// Check if the user is logged in as admin or staff
if(!isset($_SESSION['active_user_id']) || ($_SESSION['active_user_role'] != 'admin' && $_SESSION['active_user_role'] != 'staff')) {
    echo "<script>alert('Access Denied! Only Admin and Staff can view requests.'); window.location.href='index.php';</script>";
    exit();
}

// Store current user details from the session
$is_logged_in = true;
$current_user_name = $_SESSION['active_user_name'];
$current_user_role = $_SESSION['active_user_role'];

// Check if booking status update form is submitted
if(isset($_POST['update_status'])) {

    // Get booking ID and new status from the form
    $booking_id = $_POST['booking_id'];
    $new_status = $_POST['status']; 

    // Update the booking status in the database
    $update_sql = "UPDATE tour_bookings SET booking_status = ? WHERE booking_id = ?";
    $stmt = $globe_conn->prepare($update_sql);
    
    // Execute the update query
    if($stmt) {
        $stmt->bind_param("si", $new_status, $booking_id);

        // Show success or error message
        if($stmt->execute()) {
            echo "<script>alert('Success! Booking has been " . $new_status . ".'); window.location.href = 'view_requests.php';</script>";
        } else {
            echo "<script>alert('Error updating booking status.');</script>";
        }

        // Close the prepared statement
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Customer Requests - GlobeTrek</title>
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

                nav ul li a:hover, nav ul li a.active-page {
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
                text-align: center;
                z-index: 999;
                box-shadow: 0 10px 15px rgba(0, 75, 135, 0.1);
                transition: left 0.4s ease-in-out;
            }

                nav ul.nav-list.active {
                    left: 0;
                }

            .profile-dropdown .dropdown-menu {
                position: static;
                box-shadow: none;
                border: none;
            }

                .profile-dropdown .dropdown-menu a {
                    justify-content: center;
                }
        }

        .main-content {
            flex: 1;
            padding: 50px 20px;
            display: flex;
            justify-content: center;
            width: 100%;
        }

        .container {
            max-width: 1150px;
            width: 100%;
        }

        .table-container {
            background-color: #ffffff;
            padding: 35px 20px;
            border-radius: 15px;
            box-shadow: 0px 10px 30px rgba(0, 75, 135, 0.05);
            margin-bottom: 40px;
            width: 100%;
            overflow: hidden;
        }

            .table-container h3 {
                color: #004B87;
                margin-top: 0;
                margin-bottom: 5px;
                font-size: 24px;
                font-weight: 800;
                text-transform: uppercase;
            }

            .table-container p {
                color: #64748b;
                margin-bottom: 25px;
                font-size: 15px;
            }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
            display: block;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }

        th, td {
            padding: 16px 15px;
            text-align: left;
            border-bottom: 1px solid #f1f5f9;
        }

        th {
            background-color: #f8fafc;
            color: #004B87;
            font-weight: 700;
            font-size: 13px;
            text-transform: uppercase;
            border-bottom: 2px solid #e2e8f0;
        }

        td {
            font-size: 14px;
            color: #475569;
            vertical-align: middle;
        }

        tr:hover td {
            background-color: #f8fafc;
        }

        .status-badge {
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 800;
            color: white;
            display: inline-block;
            text-transform: uppercase;
        }

        .pending {
            background-color: #F59E0B;
        }

        .confirmed {
            background-color: #10B981;
        }

        .cancelled {
            background-color: #EF4444;
        }

        .action-btns {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .btn-approve, .btn-reject {
            border: none;
            padding: 8px 15px;
            border-radius: 6px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
            font-size: 12px;
            text-transform: uppercase;
            color: white;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            text-decoration: none;
            font-family: 'Poppins', sans-serif;
        }

        .btn-approve {
            background-color: #10B981;
        }

            .btn-approve:hover {
                background-color: #059669;
                transform: translateY(-2px);
            }

        .btn-reject {
            background-color: #EF4444;
        }

            .btn-reject:hover {
                background-color: #dc2626;
                transform: translateY(-2px);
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
    </style>
</head>
<body>

    <!-- Header section starts here -->
    <header>

        <!-- Website logo -->
        <div class="logo"><h2>GLOBE<span class="trek-text">TREK</span></h2><span>ADVENTURES</span></div>

        <!-- Mobile menu icon -->
        <div class="menu-toggle" id="mobile-menu"><i class="fa-solid fa-bars"></i></div>

        <!-- Navigation menu -->
        <nav>
            <ul class="nav-list" id="nav-list">
                <li><a href="index.php">Home</a></li>
                <li><a href="packages.php">Destination</a></li>
                <li><a href="index.php#about">About Us</a></li>

                <!-- Admin or staff profile dropdown -->
                <li class="profile-dropdown">
                    <button class="profile-btn" onclick="toggleDropdown()">
                        <div class="avatar"><i class="fa-solid fa-user-tie"></i></div>
                        <span>Hi, <?php echo htmlspecialchars($current_user_name); ?></span>
                        <i class="fa-solid fa-chevron-down" style="font-size: 12px; margin-left: 5px;"></i>
                    </button>

                    <!-- Dashboard and logout links -->
                    <div class="dropdown-menu" id="adminDropdown">

                                <!-- Show admin dashboard link for admin -->
                                <?php if ($current_user_role == 'admin'): ?>
                                    <a href="admin_dashboard.php"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
                                    <a href="login.php?logout=true" class="logout-link"><i class="fa-solid fa-arrow-right-from-bracket"></i> Logout</a>
                                <?php endif; ?>
                                
                                <!-- Show staff dashboard link for staff -->
                                <?php if ($current_user_role == 'staff'): ?>
                                <a href="staff_dashboard.php"><i class="fa-solid fa-calendar-check"></i> Dashboard</a>
                                <a href="login.php?logout=true" class="logout-link"><i class="fa-solid fa-arrow-right-from-bracket"></i> Logout</a>
                                <?php endif; ?>
                            </div>
                </li>
            </ul>
        </nav>
    </header>

    <!-- Main content section -->
    <div class="main-content">
        <div class="container">
            
            <!-- Booking requests table container -->
            <div class="table-container" style="border-top-color: #10B981;">
                <h3><i class="fa-solid fa-calendar-check" style="margin-right: 10px;"></i> Manage Customer Bookings</h3>
                <p>Review new booking requests, approve travel arrangements, or cancel invalid requests.</p>
                
                <!-- Responsive table wrapper -->
                <div class="table-responsive">
                    <table>

                        <!-- Table heading -->
                        <thead>
                            <tr>
                                <th>Booking ID</th>
                                <th>Customer Name</th>
                                <th>Destination</th>
                                <th>Travel Date</th>
                                <th>Guests</th>
                                <th>Total (LKR)</th>
                                <th>Status</th>
                                <th>Action</th> 
                            </tr>
                        </thead>

                        <!-- Table body -->
                        <tbody>
                            <?php
                            // Select all booking request details
                            $requests_sql = "SELECT b.booking_id, u.full_name, p.destination_name, b.travel_date, b.number_of_guests, b.total_amount, b.booking_status 
                                             FROM tour_bookings b 
                                             JOIN tour_packages p ON b.package_id = p.package_id 
                                             JOIN users u ON b.customer_id = u.user_id 
                                             ORDER BY b.booking_id DESC";
                            $result = $globe_conn->query($requests_sql);

                            // Check if booking requests are available
                            if ($result && $result->num_rows > 0):
                                while ($row = $result->fetch_assoc()):
                            ?>

                                <!-- Display one booking request row -->
                                <tr>
                                    <td style="font-weight: 800; color: #004B87;">#GT-<?php echo str_pad($row['booking_id'], 4, '0', STR_PAD_LEFT); ?></td>
                                    <td><strong><?php echo htmlspecialchars($row['full_name']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($row['destination_name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['travel_date']); ?></td>
                                    <td><?php echo htmlspecialchars($row['number_of_guests']); ?></td>
                                    <td><strong><?php echo number_format($row['total_amount'], 2); ?></strong></td>
                                    <td>

                                        <!-- Show booking status badge -->
                                        <?php if(strtolower($row['booking_status']) == 'pending'): ?>
                                            <span class="status-badge pending">Pending</span>
                                        <?php elseif(strtolower($row['booking_status']) == 'confirmed'): ?>
                                            <span class="status-badge confirmed"><i class="fa-solid fa-check"></i> Confirmed</span>
                                        <?php else: ?>
                                            <span class="status-badge cancelled"><?php echo htmlspecialchars($row['booking_status']); ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td>

                                        <!-- Show action buttons only for pending bookings -->
                                        <?php if(strtolower($row['booking_status']) == 'pending'): ?>
                                            <div class="action-btns">

                                                <!-- Approve booking form -->
                                                <form action="" method="POST" style="display:inline;">
                                                    <input type="hidden" name="booking_id" value="<?php echo $row['booking_id']; ?>">
                                                    <input type="hidden" name="status" value="Confirmed">
                                                    <button type="submit" name="update_status" class="btn-approve"><i class="fa-solid fa-check"></i> Approve</button>
                                                </form>

                                                <!-- Reject booking form -->
                                                <form action="" method="POST" style="display:inline;">
                                                    <input type="hidden" name="booking_id" value="<?php echo $row['booking_id']; ?>">
                                                    <input type="hidden" name="status" value="Cancelled">
                                                    <button type="submit" name="update_status" class="btn-reject" onclick="return confirm('Are you sure you want to cancel this booking?');"><i class="fa-solid fa-xmark"></i> Reject</button>
                                                </form>
                                            </div>
                                        <?php else: ?>

                                            <!-- Message shown when no action is available -->
                                            <span style="color: #94a3b8; font-size: 12px; font-style: italic;">No actions available</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; else: ?>

                                <!-- Message shown when there are no booking requests -->
                                <tr><td colspan="8" style="text-align:center; color: #64748b; padding: 30px;">No booking requests found in the system.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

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
        function toggleDropdown() { document.getElementById("adminDropdown").classList.toggle("show"); }

        // Close the dropdown when clicking outside the profile area
        window.onclick = function (event) {
            if (!event.target.closest('.profile-dropdown')) {
                var d = document.getElementById("adminDropdown");

                // Hide the dropdown if it is open
                if (d && d.classList.contains('show')) d.classList.remove('show');
            }
        }

        // Run mobile menu code after the page loads
        document.addEventListener('DOMContentLoaded', function () {
            const mobileMenuBtn = document.getElementById('mobile-menu');
            const navList = document.getElementById('nav-list');

            // Open and close the mobile navigation menu
            if (mobileMenuBtn && navList) {
                mobileMenuBtn.addEventListener('click', function () { navList.classList.toggle('active'); });
            }
        });
    </script>
</body>
</html>
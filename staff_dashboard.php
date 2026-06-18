<?php
// Stop browser caching to show updated data
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

// Start the session
session_start();

// Include the database connection file
require_once 'dbconnect.php';

// Check if the user is logged in as staff or admin
if (!isset($_SESSION['active_user_id']) || ($_SESSION['active_user_role'] != 'staff' && $_SESSION['active_user_role'] != 'admin')) {
    echo "<script>alert('Access Denied! Only Staff members can view this dashboard.'); window.location.href='index.php';</script>";
    exit();
}

// Store current user details
$is_logged_in = true;
$current_user_name = $_SESSION['active_user_name'];
$current_user_role = $_SESSION['active_user_role'];

// Check if a customer delete request is available
if (isset($_GET['delete_customer'])) {
    $del_id = intval($_GET['delete_customer']);
    
    // Check the selected user's role before deleting
    $check_role_sql = "SELECT user_role FROM users WHERE user_id = ?";
    $stmt_check = $globe_conn->prepare($check_role_sql);
    
    // Execute the role checking query
    if ($stmt_check) {
        $stmt_check->bind_param("i", $del_id);
        $stmt_check->execute();
        $res_check = $stmt_check->get_result();
        
        // Check if the selected user exists
        if ($res_check && $res_check->num_rows > 0) {
            $user_info = $res_check->fetch_assoc();
            
            // Delete only customer accounts
            if (strtolower($user_info['user_role']) == 'customer') {
                $del_sql = "DELETE FROM users WHERE user_id = ?";
                $stmt_del = $globe_conn->prepare($del_sql);
                $stmt_del->bind_param("i", $del_id);

                // Show success message after deleting
                if ($stmt_del->execute()) {
                    echo "<script>alert('Customer has been successfully removed from the system.'); window.location.href = 'staff_dashboard.php';</script>";
                    exit();
                }

                // Close delete statement
                $stmt_del->close();
            } else {
                echo "<script>alert('Error: You can only delete customer accounts from this modal.'); window.location.href = 'staff_dashboard.php';</script>";
                exit();
            }
        }

        // Close role check statement
        $stmt_check->close();
    }
}

// Set default report values
$total_bookings = 0;
$total_customers = 0;

// Count confirmed bookings
$book_query = "SELECT COUNT(booking_id) AS total FROM tour_bookings WHERE booking_status = 'Confirmed'";
$book_result = $globe_conn->query($book_query);

// Store total confirmed bookings
if ($book_result && $book_result->num_rows > 0) {
    $row = $book_result->fetch_assoc();
    $total_bookings = $row['total'] ? $row['total'] : 0;
}

// Count total customer accounts
$cust_query = "SELECT COUNT(user_id) AS total FROM users WHERE user_role='customer'";
$cust_result = $globe_conn->query($cust_query);

// Store total customer count
if ($cust_result && $cust_result->num_rows > 0) {
    $row = $cust_result->fetch_assoc();
    $total_customers = $row['total'] ? $row['total'] : 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Staff Dashboard - GlobeTrek</title>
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
            cursor: pointer;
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

        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
            flex: 1;
            width: 100%;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,75,135,0.04);
            border-left: 6px solid #10B981;
        }

            .page-header h1 {
                color: #004B87;
                font-size: 28px;
                font-weight: 800;
                margin-bottom: 5px;
                margin-top: 0;
            }

            .page-header p {
                color: #64748b;
                font-size: 15px;
                margin: 0;
            }

        .section-title {
            color: #004B87;
            font-size: 20px;
            font-weight: 800;
            margin-bottom: 20px;
            text-transform: uppercase;
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 10px;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-bottom: 40px;
        }

        .dash-card {
            background-color: #ffffff;
            border-radius: 15px;
            padding: 40px 20px;
            text-align: center;
            text-decoration: none;
            color: #1E293B;
            box-shadow: 0px 10px 30px rgba(0, 75, 135, 0.05);
            transition: all 0.3s ease;
            border-top: 5px solid #004B87;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

            .dash-card:hover {
                transform: translateY(-5px);
                box-shadow: 0px 15px 40px rgba(0, 75, 135, 0.1);
            }

            .dash-card i {
                font-size: 45px;
                margin-bottom: 20px;
                transition: transform 0.3s ease;
            }

            .dash-card:hover i {
                transform: scale(1.1);
            }

            .dash-card h4 {
                font-size: 20px;
                font-weight: 700;
                margin: 0 0 10px 0;
                color: #004B87;
            }

            .dash-card p {
                font-size: 14px;
                color: #64748b;
                line-height: 1.5;
                margin: 0;
            }

        .card-bookings {
            border-top-color: #10B981;
        }

            .card-bookings i {
                color: #10B981;
            }

            .card-bookings:hover h4 {
                color: #10B981;
            }

        .card-messages {
            border-top-color: #004B87;
        }

            .card-messages i {
                color: #004B87;
            }

            .card-messages:hover h4 {
                color: #004B87;
            }

        .card-customers {
            border-top-color: #F59E0B;
        }

            .card-customers i {
                color: #F59E0B;
            }

            .card-customers:hover h4 {
                color: #F59E0B;
            }

        .btn-delete-user {
            background-color: #EF4444;
            color: white;
            padding: 6px 12px;
            border-radius: 5px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: 0.3s;
            border: none;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
        }

            .btn-delete-user:hover {
                background-color: #dc2626;
                transform: translateY(-2px);
            }

        .modal {
            display: none;
            position: fixed;
            z-index: 2000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(30, 41, 59, 0.8);
            backdrop-filter: blur(4px);
        }

        .modal-content {
            background-color: #ffffff;
            margin: 5% auto;
            padding: 35px;
            border-radius: 15px;
            width: 90%;
            max-width: 1000px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.2);
            animation: slideDown 0.3s ease-out;
            border-top: 5px solid #10B981;
        }

        @keyframes slideDown {
            from {
                transform: translateY(-30px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .close-modal {
            color: #94a3b8;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
            line-height: 1;
        }

            .close-modal:hover {
                color: #EF4444;
            }

        .modal-content h3 {
            color: #004B87;
            font-size: 20px;
            font-weight: 800;
            margin-top: 0;
            margin-bottom: 25px;
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            display: block;
            max-height: 500px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 700px;
        }

        th, td {
            padding: 16px 15px;
            text-align: left;
            border-bottom: 1px solid #f1f5f9;
        }

        th {
            color: #004B87;
            font-weight: 700;
            font-size: 13px;
            text-transform: uppercase;
            background-color: #f8fafc;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        td {
            font-size: 14px;
            color: #475569;
        }

        tr:hover td {
            background-color: #f8fafc;
        }

        .status-pending {
            color: #F59E0B;
            font-weight: bold;
        }

        .status-confirmed {
            color: #10B981;
            font-weight: bold;
        }

        .status-cancelled {
            color: #EF4444;
            font-weight: bold;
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

        @media (max-width: 900px) {
            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .modal-content {
                margin: 15% auto;
                padding: 20px;
                width: 95%;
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
        <div class="menu-toggle" id="mobile-menu"><i class="fa-solid fa-bars"></i></div>

        <!-- Navigation menu -->
        <nav>
            <ul class="nav-list" id="nav-list">
                <li><a href="index.php">Home</a></li>
                <li><a href="packages.php">Destination</a></li>
                <li><a href="index.php#about">About Us</a></li>

                <!-- Staff profile dropdown -->
                <li class="profile-dropdown">
                    <button class="profile-btn" onclick="toggleDropdown()">
                        <div class="avatar"><i class="fa-solid fa-user-tie"></i></div>
                        <span>Hi, <?php echo htmlspecialchars($current_user_name); ?></span>
                        <i class="fa-solid fa-chevron-down" style="font-size: 12px; margin-left: 5px;"></i>
                    </button>

                    <!-- Staff dropdown menu -->
                    <div class="dropdown-menu" id="adminDropdown">
                        <a href="staff_dashboard.php"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
                                <a href="login.php?logout=true" class="logout-link"><i class="fa-solid fa-arrow-right-from-bracket"></i> Logout</a>
                    </div>
                </li>
            </ul>
        </nav>
    </header>

    <!-- Main dashboard container -->
    <div class="container">

        <!-- Dashboard welcome area -->
        <div class="page-header">
            <div>
                <h1>Staff Workspace</h1>
                <p>Welcome back, <?php echo htmlspecialchars($current_user_name); ?>. Manage bookings, messages, and customers here.</p>
            </div>

            <!-- Confirmed bookings count -->
            <div style="text-align: right;">
                <div style="font-size: 24px; font-weight: 800; color: #10B981;"><?php echo $total_bookings; ?></div>
                <div style="font-size: 12px; font-weight: 600; color: #64748b; text-transform: uppercase;">Confirmed Bookings</div>
            </div>
        </div>

        <!-- Dashboard module title -->
        <h3 class="section-title">Workspace Modules</h3>
        
        <!-- Dashboard module cards -->
        <div class="dashboard-grid">

            <!-- Customer bookings module -->
            <a href="view_requests.php" class="dash-card card-bookings">
                <i class="fa-solid fa-calendar-check"></i>
                <h4>Customer Bookings</h4>
                <p>Review and manage incoming customer tour bookings and updates.</p>
            </a>

            <!-- Support messages module -->
            <a href="view_messages.php" class="dash-card card-messages">
                <i class="fa-solid fa-envelope-open-text"></i>
                <h4>Support Messages</h4>
                <p>Read and reply to customer inquiries and support tickets.</p>
            </a>

            <!-- Customer details module -->
            <a onclick="openCustomersModal()" class="dash-card card-customers">
                <i class="fa-solid fa-address-book"></i>
                <h4>Customer Details</h4>
                <p>View the directory of all registered customers in the system.</p>
            </a>
        </div>
    </div>

    <!-- Modal section starts here -->

    <!-- Recent bookings modal -->
    <div id="bookingsModal" class="modal">
        <div class="modal-content">

            <!-- Close bookings modal button -->
            <span class="close-modal" onclick="closeBookingsModal()">&times;</span>

            <!-- Recent bookings modal title -->
            <h3 style="margin-bottom: 5px;"><i class="fa-solid fa-list-check" style="margin-right: 10px;"></i> Recent Bookings</h3>
            <p style="color: #64748b; font-size: 14px; margin-top: 0; margin-bottom: 20px;">Overview of the last 20 bookings made by customers.</p>

            <!-- Recent bookings table -->
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Booking ID</th>
                            <th>Customer Name</th>
                            <th>Destination</th>
                            <th>Travel Date</th>
                            <th>Total Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Select recent booking details
                        $all_bookings_sql = "SELECT b.booking_id, t.full_name, p.destination_name, b.travel_date, b.total_amount, b.booking_status 
                                            FROM tour_bookings b 
                                            LEFT JOIN users t ON b.customer_id = t.user_id 
                                            LEFT JOIN tour_packages p ON b.package_id = p.package_id 
                                            ORDER BY b.booking_id DESC LIMIT 20";

                        $result = $globe_conn->query($all_bookings_sql);

                        // Display bookings if available
                        if ($result && $result->num_rows > 0):
                            while ($row = $result->fetch_assoc()):

                                // Set status color class
                                $status_lower = strtolower($row['booking_status']);
                                $status_class = ($status_lower == 'pending') ? 'status-pending' : (($status_lower == 'cancelled') ? 'status-cancelled' : 'status-confirmed');
                                
                                // Handle deleted user or deleted package names
                                $display_name = !empty($row['full_name']) ? htmlspecialchars($row['full_name']) : '<span style="color:#EF4444; font-weight:600; font-style:italic;">Deleted User</span>';
                                $display_pkg = !empty($row['destination_name']) ? htmlspecialchars($row['destination_name']) : '<span style="color:#EF4444; font-weight:600; font-style:italic;">Deleted Package</span>';
                        ?>

                        <!-- Display one booking row -->
                        <tr>
                            <td style="font-weight: 800; color: #004B87;">#GT-<?php echo str_pad($row['booking_id'], 4, '0', STR_PAD_LEFT); ?></td>
                            <td><?php echo $display_name; ?></td>
                            <td><strong><?php echo $display_pkg; ?></strong></td>
                            <td><?php echo htmlspecialchars($row['travel_date']); ?></td>
                            <td><strong>LKR <?php echo number_format($row['total_amount'], 2); ?></strong></td>
                            <td class="<?php echo $status_class; ?>"><?php echo ucfirst(htmlspecialchars($row['booking_status'])); ?></td>
                        </tr>

                        <?php endwhile; else: ?>

                        <!-- Message shown when no bookings are found -->
                        <tr><td colspan="6" style="text-align:center; padding: 30px; color:#64748b;">No bookings found in the system.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Registered customers modal -->
    <div id="customersModal" class="modal">
        <div class="modal-content" style="border-top-color: #F59E0B;">

            <!-- Close customers modal button -->
            <span class="close-modal" onclick="closeCustomersModal()">&times;</span>

            <!-- Customer details modal title -->
            <h3 style="margin-bottom: 5px;"><i class="fa-solid fa-address-book" style="margin-right: 10px;"></i> Customer Details</h3>
            <p style="color: #64748b; font-size: 14px; margin-top: 0; margin-bottom: 20px;">Contact directory of all registered customers in the system.</p>

            <!-- Customer details table -->
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Customer ID</th>
                            <th>Full Name</th>
                            <th>Email Address</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Select all customer details
                        $customers_sql = "SELECT user_id, full_name, email_address FROM users WHERE user_role = 'customer' ORDER BY user_id DESC";
                        $cust_result = $globe_conn->query($customers_sql);

                        // Display customers if available
                        if ($cust_result && $cust_result->num_rows > 0):
                            while ($cust = $cust_result->fetch_assoc()):
                        ?>

                            <!-- Display one customer row -->
                            <tr>
                                <td><strong style="color: #004B87;">#CUST-<?php echo str_pad($cust['user_id'], 4, '0', STR_PAD_LEFT); ?></strong></td>
                                <td><strong><?php echo htmlspecialchars($cust['full_name']); ?></strong></td>
                                <td><?php echo htmlspecialchars($cust['email_address']); ?></td>
                                <td>
                                    <a href="staff_dashboard.php?delete_customer=<?php echo $cust['user_id']; ?>" class="btn-delete-user" onclick="return confirm('Are you sure you want to delete this customer? This action cannot be undone.');">
                                        <i class="fa-solid fa-trash-can"></i> Delete
                                    </a>
                                </td>
                            </tr>

                        <?php endwhile; else: ?>

                            <!-- Message shown when no customers are found -->
                            <tr><td colspan="4" style="text-align:center; color:#64748b; padding: 30px;">No registered customers found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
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
        // Open the bookings modal
        function openBookingsModal() { document.getElementById("bookingsModal").style.display = "block"; }

        // Close the bookings modal
        function closeBookingsModal() { document.getElementById("bookingsModal").style.display = "none"; }

        // Open the customers modal
        function openCustomersModal() { document.getElementById("customersModal").style.display = "block"; }

        // Close the customers modal
        function closeCustomersModal() { document.getElementById("customersModal").style.display = "none"; }

        // Show or hide the profile dropdown menu
        function toggleDropdown() { document.getElementById("adminDropdown").classList.toggle("show"); }

        // Close dropdowns and modals when clicking outside
        window.onclick = function (event) {

            // Close profile dropdown when clicking outside
            if (!event.target.closest('.profile-dropdown')) {
                var d = document.getElementById("adminDropdown");
                if (d && d.classList.contains('show')) d.classList.remove('show');
            }

            // Close bookings modal when clicking outside modal content
            if (event.target == document.getElementById("bookingsModal")) { closeBookingsModal(); }

            // Close customers modal when clicking outside modal content
            if (event.target == document.getElementById("customersModal")) { closeCustomersModal(); }
        }

        // Run mobile menu code after page loads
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
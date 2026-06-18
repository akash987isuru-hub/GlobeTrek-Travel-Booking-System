<?php
session_start();
require_once 'dbconnect.php';

// Check whether the user is logged in or browsing as a guest
$is_logged_in = isset($_SESSION['active_user_id']);
$current_user_role = $is_logged_in ? $_SESSION['active_user_role'] : 'guest';
$current_user_id = $is_logged_in ? $_SESSION['active_user_id'] : 0;
$current_user_name = $is_logged_in ? $_SESSION['active_user_name'] : ''; 

// Get the selected package ID from the URL
$package_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Save a new customer review to the database
if (isset($_POST['submit_review'])) {
    // Only logged-in customers can submit reviews
    if (!$is_logged_in || $current_user_role != 'customer') {
        echo "<script>alert('Only customers can submit reviews. Please log in with a customer account.'); window.location.href='login.php';</script>";
        exit();
    }

    // Get rating and review text from the form
    $rating = intval($_POST['rating']);
    $review_text = trim($_POST['review_text']);

    // Validate rating and review text before saving
    if ($rating >= 1 && $rating <= 5 && !empty($review_text)) {
        $rev_insert_sql = "INSERT INTO package_reviews (package_id, customer_name, rating, review_text) VALUES (?, ?, ?, ?)";
        $rev_stmt = $globe_conn->prepare($rev_insert_sql);
        
        if ($rev_stmt) {
            // Bind review data to the SQL query
            $rev_stmt->bind_param("isis", $package_id, $current_user_name, $rating, $review_text);
            // Execute the query and show success or error message
            if ($rev_stmt->execute()) {
                echo "<script>alert('Thank you! Your review has been published.'); window.location.href = 'book_package.php?id=".$package_id."';</script>";
            } else {
                echo "<script>alert('Error submitting review.');</script>";
            }
            $rev_stmt->close();
        }
    }
}

// Get selected package details from the database
$pkg_sql = "SELECT * FROM tour_packages WHERE package_id = ?";
$stmt = $globe_conn->prepare($pkg_sql);
$stmt->bind_param("i", $package_id);
$stmt->execute();
$result = $stmt->get_result();
$package = $result->fetch_assoc();

// Redirect user if the package does not exist
if(!$package){
    echo"<script>alert('Invalid Package Selected!'); window.location.href = 'packages.php'; </script>";
    exit();
}

// Store package details in variables
$pkg_name = isset($package['destination_name']) ? $package['destination_name'] : (isset($package['package_name']) ? $package['package_name'] : 'Tour Package');
$pkg_price = isset($package['price_per_person']) ? $package['price_per_person'] : (isset($package['price']) ? $package['price'] : 0);
$pkg_desc = isset($package['package_description']) ? $package['package_description'] : (isset($package['description']) ? $package['description'] : 'No description available for this package.');
$img_file = !empty($package['image_name']) ? trim($package['image_name']) : '';

// Get package duration
$pkg_duration = isset($package['duration_days']) ? $package['duration_days'] : (isset($package['duration']) ? $package['duration'] : '1');

// Display Day or Days based on duration count
$duration_text = ($pkg_duration == 1) ? $pkg_duration . ' Day' : $pkg_duration . ' Days';

// Save customer booking details to the database
if (isset($_POST['confirm_booking'])) {
    // Only logged-in customers can book packages
    if (!$is_logged_in || $current_user_role != 'customer') {
        echo "<script>alert('Only customers can book packages. Please log in with a customer account.'); window.location.href='login.php';</script>";
        exit();
    }

    // Get booking details from the form
    $travel_date = $_POST['travel_date'];
    $num_guests = intval($_POST['guests']);
    $acc_type = $_POST['accommodation'];
    
    // Get selected transportation description with vehicle count
    $trans_type = $_POST['trans_desc']; 
    
    $total_amount = floatval($_POST['hidden_total']);
    $status = 'Pending';

    // Insert booking data into the database
    $insert_sql = "INSERT INTO tour_bookings (customer_id, package_id, travel_date, number_of_guests, accommodation, transportation, total_amount, booking_status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $insert_stmt = $globe_conn->prepare($insert_sql);

    if($insert_stmt){
        // Bind booking values to the SQL query
        $insert_stmt->bind_param("iisissds", $current_user_id, $package_id, $travel_date, $num_guests, $acc_type, $trans_type, $total_amount, $status);

        // Execute booking query
        if($insert_stmt->execute()){
            echo"<script>alert('Booking Successful! Your request is now pending confirmation.'); window.location.href = 'my_bookings.php';</script>";
        } else{
            echo "<script>alert('Booking failed: " . $insert_stmt->error . "');</script>";
        }
        $insert_stmt->close();
    }
}

// Get package reviews from the database
$reviews = [];
$avg_rating = 0;

$review_sql = "SELECT * FROM package_reviews WHERE package_id = ? ORDER BY review_date DESC";
$rev_stmt = $globe_conn->prepare($review_sql);

if ($rev_stmt) {
    $rev_stmt->bind_param("i", $package_id);
    $rev_stmt->execute();
    $rev_result = $rev_stmt->get_result();
    
    $total_stars = 0;

    // Store all reviews in an array and calculate total stars
    while($row = $rev_result->fetch_assoc()) {
        $reviews[] = $row;
        $total_stars += $row['rating'];
    }
    $rev_stmt->close();

    // Calculate average rating
    if (count($reviews) > 0) {
        $avg_rating = round($total_stars / count($reviews), 1);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book Package - GlobeTrek</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #F8FAFC;
            color: #1E293B;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            margin: 0;
            padding: 0;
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
                
        .btn-primary-nav {
            background-color: #10B981;
            color: white !important;
            padding: 10px 25px;
            border-radius: 30px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.3s;
            border: none;
        }

            .btn-primary-nav:hover {
                background-color: #059669;
                transform: translateY(-2px);
                box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4);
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

            .menu-toggle:hover {
                color: #10B981;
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
            padding: 60px 20px;
            display: flex;
            justify-content: center;
            align-items: flex-start;
        }

        .container-wrapper {
            display: flex;
            gap: 40px;
            max-width: 1100px;
            width: 100%;
            align-items: flex-start;
        }

        .booking-container {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0px 15px 35px rgba(0, 75, 135, 0.08);
            flex: 1;
            border-top: 5px solid #10B981;
        }

        .header-section {
            text-align: center;
            margin-bottom: 25px;
        }

            .header-section h2 {
                color: #004B87;
                margin: 0 0 5px 0;
                font-size: 28px;
                font-weight: 800;
            }

        .pkg-summary {
            background-color: #F8FAFC;
            border: 1px solid #e2e8f0;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 30px;
            text-align: center;
        }

        .img-wrapper {
            position: relative;
            margin-bottom: 15px;
        }

        .pkg-img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 8px;
            background-color: #e2e8f0;
            display: block;
        }

        .duration-badge {
            position: absolute;
            top: 10px;
            left: 10px;
            background-color: rgba(16, 185, 129, 0.9);
            color: #ffffff;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 700;
            box-shadow: 0 4px 6px rgba(0,0,0,0.15);
            backdrop-filter: blur(4px);
        }

        .pkg-summary h3 {
            margin: 0 0 10px 0;
            color: #004B87;
            font-size: 22px;
            font-weight: 700;
        }

        .avg-rating-badge {
            display: inline-block;
            background: #FEF3C7;
            color: #D97706;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 15px;
        }

            .avg-rating-badge i {
                color: #F59E0B;
                margin-right: 5px;
            }

        .pkg-desc-text {
            color: #475569;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 20px;
            text-align: center;
        }

        .pkg-price-badge {
            color: #ffffff;
            font-weight: bold;
            font-size: 15px;
            display: inline-block;
            background: #F59E0B;
            padding: 8px 20px;
            border-radius: 25px;
            text-transform: uppercase;
            box-shadow: 0 4px 10px rgba(245, 158, 11, 0.3);
        }

        .input-group {
            margin-bottom: 20px;
            text-align: left;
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
                box-sizing: border-box;
                font-size: 14px;
                color: #1E293B;
                background-color: #F8FAFC;
                transition: 0.3s;
                font-family: 'Poppins', sans-serif;
            }

                .input-group input:focus, .input-group textarea:focus, .input-group select:focus {
                    border-color: #004B87;
                    background-color: #ffffff;
                    outline: none;
                    box-shadow: 0 0 0 3px rgba(0, 75, 135, 0.1);
                }

        .total-box {
            background-color: #004B87;
            color: white;
            padding: 18px 20px;
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 16px;
            margin-bottom: 25px;
            box-shadow: 0 5px 15px rgba(0, 75, 135, 0.2);
            font-weight: 600;
        }

            .total-box span {
                font-weight: bold;
                font-size: 22px;
                color: #10B981;
            }

        .btn-submit {
            width: 100%;
            padding: 15px;
            background-color: #10B981;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 15px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
        }

            .btn-submit:hover {
                background-color: #059669;
                transform: translateY(-2px);
                box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4);
            }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 25px;
            color: #64748b;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: 0.3s;
        }

            .back-link:hover {
                color: #F59E0B;
            }

        .reviews-container {
            flex: 1;
            background-color: #ffffff;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0px 15px 35px rgba(0, 75, 135, 0.08);
            border-top: 5px solid #F59E0B;
            max-height: 950px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
        }

            .reviews-container::-webkit-scrollbar {
                width: 6px;
            }

            .reviews-container::-webkit-scrollbar-track {
                background: #f1f5f9;
                border-radius: 10px;
            }

            .reviews-container::-webkit-scrollbar-thumb {
                background: #cbd5e1;
                border-radius: 10px;
            }

        .reviews-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            border-bottom: 2px solid #f1f5f9;
            padding-bottom: 15px;
        }

            .reviews-header h3 {
                color: #004B87;
                font-size: 22px;
                font-weight: 800;
                margin: 0;
            }

            .reviews-header span {
                color: #64748b;
                font-size: 14px;
                font-weight: 500;
                background: #e2e8f0;
                padding: 4px 10px;
                border-radius: 15px;
            }

        .review-card {
            background-color: #F8FAFC;
            border: 1px solid #e2e8f0;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            transition: 0.3s;
        }

            .review-card:hover {
                transform: translateY(-3px);
                box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            }

        .reviewer-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .reviewer-name {
            font-weight: 700;
            color: #1E293B;
            font-size: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

            .reviewer-name i {
                color: #004B87;
                font-size: 18px;
                background: #e0f2fe;
                padding: 8px;
                border-radius: 50%;
            }

        .review-date {
            font-size: 12px;
            color: #94a3b8;
        }

        .stars {
            color: #F59E0B;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .review-text {
            color: #475569;
            font-size: 14px;
            line-height: 1.6;
            margin: 0;
            font-style: italic;
        }

        .no-reviews {
            text-align: center;
            color: #64748b;
            padding: 20px 0;
        }

            .no-reviews i {
                font-size: 40px;
                color: #cbd5e1;
                margin-bottom: 15px;
            }

        .add-review-section {
            margin-top: 30px;
            padding-top: 30px;
            border-top: 2px dashed #e2e8f0;
        }

            .add-review-section h4 {
                color: #004B87;
                font-size: 18px;
                font-weight: 800;
                margin-top: 0;
                margin-bottom: 20px;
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
            .container-wrapper {
                flex-direction: column;
                align-items: center;
            }

            .booking-container, .reviews-container {
                max-width: 100%;
            }

            .reviews-container {
                max-height: none;
            }
        }
    </style>
</head>
<body>

    <header>
        <div class="logo">
            <h2>GLOBE<span class="trek-text">TREK</span></h2>
            <span>ADVENTURES</span>
        </div>
        
        <div class="menu-toggle" id="mobile-menu">
            <i class="fa-solid fa-bars"></i>
        </div>

        <nav>
            <ul class="nav-list" id="nav-list">
                <?php if($is_logged_in): ?>
                    <!-- Menu items for logged-in users -->
                    <li><a href="index.php">Home</a></li>
                    <li><a href="packages.php">Destination</a></li>
                    <li><a href="index.php#about">About Us</a></li>
                    
                    <?php if($current_user_role == 'customer'): ?>
                        <!-- Customer navigation links -->
                        <li><a href="contact_support.php">Contact Us</a></li>
                        <li class="profile-dropdown">
                            <button class="profile-btn" onclick="toggleDropdown()">
                                <div class="avatar"><i class="fa-solid fa-user"></i></div>
                                <span>Hi, <?php echo htmlspecialchars($current_user_name); ?></span>
                                <i class="fa-solid fa-chevron-down" style="font-size: 12px; margin-left: 5px;"></i>
                            </button>

                            <!-- Customer profile dropdown -->
                            <div class="dropdown-menu" id="adminDropdown">
                                <a href="profile.php"><i class="fa-solid fa-user-pen"></i> My Profile</a>
                                <a href="my_bookings.php"><i class="fa-solid fa-cart-flatbed-suitcase"></i> My Bookings</a>
                                <a href="login.php?logout=true" class="logout-link"><i class="fa-solid fa-arrow-right-from-bracket"></i> Logout</a>
                            </div>
                        </li>
                    <?php else: ?>
                        <!-- Admin or staff dropdown -->
                        <li class="profile-dropdown">
                            <button class="profile-btn" onclick="toggleDropdown()">
                                <div class="avatar"><i class="fa-solid fa-user-tie"></i></div>
                                <span>Hi, <?php echo htmlspecialchars($current_user_name); ?></span>
                                <i class="fa-solid fa-chevron-down" style="font-size: 12px; margin-left: 5px;"></i>
                            </button>
                            <div class="dropdown-menu" id="adminDropdown">
                                <?php if ($current_user_role == 'admin'): ?>
                                    <a href="admin_dashboard.php"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
                                <?php endif; ?>
                                <?php if ($current_user_role == 'staff'): ?>
                                    <a href="staff_dashboard.php"><i class="fa-solid fa-calendar-check"></i> Dashboard</a>
                                <?php endif; ?>
                                <a href="login.php?logout=true" class="logout-link"><i class="fa-solid fa-arrow-right-from-bracket"></i> Logout</a>
                            </div>
                        </li>
                    <?php endif; ?>
                <?php else: ?>
                    <!-- Menu items for guests -->
                    <li><a href="index.php">Home</a></li>
                    <li><a href="packages.php">Destination</a></li>
                    <li><a href="index.php#about">About Us</a></li>                   
                    <li><a href="login.php" class="btn-primary-nav">Login</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <!-- Main booking page content -->
    <div class="main-content">
        <div class="container-wrapper">
            
            <div class="booking-container">
                <div class="header-section">
                    <h2>Confirm Booking</h2>
                </div>

                <div class="pkg-summary">
                    <div class="img-wrapper">
                        <span class="duration-badge"><i class="fa-regular fa-clock"></i> <?php echo htmlspecialchars($duration_text); ?></span>
                        
                        <?php if($img_file): ?>
                            <img src="images/<?php echo htmlspecialchars($img_file); ?>" alt="<?php echo htmlspecialchars($pkg_name); ?>" class="pkg-img">
                        <?php else: ?>
                            <img src="images/hero-bg.jpeg" alt="Placeholder" class="pkg-img">
                        <?php endif; ?>
                    </div>
                    
                    <h3><?php echo htmlspecialchars($pkg_name); ?></h3>
                    
                    <!-- Show average rating if reviews are available -->
                    <?php if(count($reviews) > 0): ?>
                        <div class="avg-rating-badge">
                            <i class="fa-solid fa-star"></i> <?php echo number_format($avg_rating, 1); ?> / 5.0 (<?php echo count($reviews); ?> Reviews)
                        </div>
                    <?php endif; ?>
                    
                    <p class="pkg-desc-text"><?php echo htmlspecialchars($pkg_desc); ?></p>
                    <div class="pkg-price-badge">Price per person: LKR <span id="base_price"><?php echo $pkg_price; ?></span></div>
                </div>

                <!-- Booking form -->
                <form action="" method="POST">
                    <div class="input-group">
                        <label>Travel Date</label>
                        <input type="date" name="travel_date" required min="<?php echo date('Y-m-d'); ?>">
                    </div>
                    <div class="input-group">
                        <label>Number of Guests</label>
                        <input type="number" name="guests" id="guest_count" min="1" max="20" value="1" required oninput="calculateTotal()">
                    </div>

                    <div class="input-group">
                        <label>Accommodation</label>
                        <select name="accommodation" id="acc_type" onchange="calculateTotal()" required>
                            <option value="Standard" data-price="0">Standard Hotel (Included)</option>
                            <option value="Luxury" data-price="5000">Luxury Hotel (+ LKR 5,000 per person)</option>
                            <option value="Villa" data-price="8000">Private Villa (+ LKR 8,000 per person)</option>
                        </select>
                    </div>

                    <div class="input-group">
                        <label>Transportation</label>
                        <select name="transportation" id="trans_type" onchange="calculateTotal()" required>
                            <option value="Standard Coach" data-price="0" data-capacity="100">Standard Coach (Included)</option>
                            <option value="Private Car" data-price="3000" data-capacity="3">Private Car (+ LKR 3,000 per Car - Max 3 Persons)</option>
                            <option value="Luxury Van" data-price="5000" data-capacity="6">Luxury Van (+ LKR 5,000 per Van - Max 6 Persons)</option>
                        </select>
                        <!-- Vehicle count message will be shown here -->
                        <small id="vehicle_note" style="color: #10B981; font-weight: 700; display: none; margin-top: 8px; font-size: 13px;"></small>
                    </div>

                    <input type="hidden" name="hidden_total" id="hidden_total" value="<?php echo $pkg_price; ?>">
                    <input type="hidden" name="trans_desc" id="trans_desc" value="Standard Coach">

                    <!-- Total amount display -->
                    <div class="total-box">
                        Total Amount: <span>LKR <span id="display_total"><?php echo number_format((float)$pkg_price, 2); ?></span></span>
                    </div>
                    
                    <!-- Show booking button only for customers -->
                    <?php if ($is_logged_in && $current_user_role == 'customer'): ?>
                        <button type="submit" name="confirm_booking" class="btn-submit"><i class="fa-solid fa-check-circle" style="margin-right: 8px;"></i> Confirm Booking</button>
                    <?php else: ?>
                        <a href="login.php" onclick="alert('Only customers can book packages. Please log in with a customer account.');" class="btn-submit" style="background-color: #ef4444; display: block; text-align: center; text-decoration: none; box-sizing: border-box;">
                            <i class="fa-solid fa-lock" style="margin-right: 8px;"></i> Login to Book
                        </a>
                    <?php endif; ?>
                    
                </form>
                <a href="packages.php" class="back-link"><i class="fa-solid fa-arrow-left" style="margin-right: 5px;"></i> Cancel & Go Back</a>
            </div>

            <div class="reviews-container">
                <div class="reviews-header">
                    <h3>Customer Reviews</h3>
                    <span><?php echo count($reviews); ?> Reviews</span>
                </div>

                <div style="flex: 1; overflow-y: auto; padding-right: 5px;">
                    <?php if (count($reviews) > 0): ?>
                        <?php foreach ($reviews as $rev): ?>
                            <div class="review-card">
                                <div class="reviewer-info">
                                    <div class="reviewer-name">
                                        <i class="fa-solid fa-user-circle"></i> 
                                        <?php echo htmlspecialchars($rev['customer_name']); ?>
                                    </div>
                                    <div class="review-date">
                                        <?php echo date('M d, Y', strtotime($rev['review_date'])); ?>
                                    </div>
                                </div>
                                <div class="stars">
                                    <?php 
                                        for($i=1; $i<=5; $i++){
                                            if($i <= $rev['rating']) echo '<i class="fa-solid fa-star"></i>';
                                            else echo '<i class="fa-regular fa-star"></i>';
                                        }
                                    ?>
                                </div>
                                <p class="review-text">"<?php echo htmlspecialchars($rev['review_text']); ?>"</p>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="no-reviews">
                            <i class="fa-regular fa-comment-dots"></i>
                            <h4>No reviews yet</h4>
                            <p>Be the first to experience and review this package!</p>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="add-review-section">
                    <h4><i class="fa-solid fa-pen-to-square" style="color: #F59E0B;"></i> Write a Review</h4>
                    <form action="" method="POST">
                        <div class="input-group">
                            <label>Rate your experience</label>
                            <select name="rating" required>
                                <option value="" disabled selected>-- Select Stars --</option>
                                <option value="5">⭐⭐⭐⭐⭐ (5/5) - Excellent</option>
                                <option value="4">⭐⭐⭐⭐ (4/5) - Very Good</option>
                                <option value="3">⭐⭐⭐ (3/5) - Good</option>
                                <option value="2">⭐⭐ (2/5) - Fair</option>
                                <option value="1">⭐ (1/5) - Poor</option>
                            </select>
                        </div>
                        <div class="input-group">
                            <label>Your Review</label>
                            <textarea name="review_text" rows="3" required placeholder="Share your thoughts about this destination..."></textarea>
                        </div>
                        
                        <?php if ($is_logged_in && $current_user_role == 'customer'): ?>
                            <button type="submit" name="submit_review" class="btn-submit" style="background-color: #004B87; box-shadow: none;">
                                <i class="fa-solid fa-paper-plane"></i> Submit Review
                            </button>
                        <?php else: ?>
                            <a href="login.php" onclick="alert('Only customers can submit reviews. Please log in with a customer account.');" class="btn-submit" style="background-color: #64748b; box-shadow: none; display: block; text-align: center; text-decoration: none; box-sizing: border-box;">
                                <i class="fa-solid fa-lock"></i> Login to Review
                            </a>
                        <?php endif; ?>
                        
                    </form>
                </div>

            </div>

        </div>
    </div>

    <footer class="main-footer">
        <div class="footer-content">
            <div class="footer-col">
                <h3>GLOBE<span class="trek-text" style="color: #10B981;">TREK</span></h3>
                <p>Discover unforgettable adventures, explore breathtaking destinations, and create lifelong memories with Sri Lanka's trusted travel partner.</p>
            </div>
            <div class="footer-col">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="packages.php">Destinations</a></li>
                    <li><a href="index.php#about">About Us</a></li>
                    <li><a href="contact_support.php">Contact Support</a></li>
                </ul>
            </div>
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
        <div class="footer-bottom">
            <p>&copy; 2026 GlobeTrek Adventures. All rights reserved. | Engineered by Isuru Akash.</p>
        </div>
    </footer>

    <script>
        // Calculate total booking amount based on guests, accommodation, and transport
        function calculateTotal() {
            var basePrice = parseFloat(document.getElementById('base_price').innerText);
            var guests = parseInt(document.getElementById('guest_count').value);
            if (isNaN(guests) || guests < 1) { guests = 1; }

            // Set guests to 1 if the input is invalid
            var accSelect = document.getElementById("acc_type");
            var accExtra = parseFloat(accSelect.options[accSelect.selectedIndex].getAttribute("data-price"));

            // Get accommodation extra price per person
            var transSelect = document.getElementById("trans_type");
            var transPrice = parseFloat(transSelect.options[transSelect.selectedIndex].getAttribute("data-price"));
            var transCapacity = parseInt(transSelect.options[transSelect.selectedIndex].getAttribute("data-capacity"));
            var transName = transSelect.options[transSelect.selectedIndex].value;

            var vehicleCount = 1;
            var totalTransCost = 0;
            var finalTransDesc = transName;

            if (transPrice > 0) {
                // Calculate required vehicle count based on guest count and vehicle capacity
                vehicleCount = Math.ceil(guests / transCapacity);
                totalTransCost = vehicleCount * transPrice;
                finalTransDesc = vehicleCount + " x " + transName;

                // Show vehicle count and transport cost note
                var vNote = document.getElementById("vehicle_note");
                vNote.style.display = "block";
                vNote.innerHTML = "<i class='fa-solid fa-car-side'></i> " + vehicleCount + " Vehicle(s) Required (+ LKR " + totalTransCost.toLocaleString('en-US') + ")";
            } else {
                // Hide vehicle note for standard coach
                document.getElementById("vehicle_note").style.display = "none";
                finalTransDesc = transName;
            }

            // Store final transportation description in hidden input
            document.getElementById('trans_desc').value = finalTransDesc;

            // Calculate final total amount
            var finalTotal = ((basePrice + accExtra) * guests) + totalTransCost;

            // Display final total amount
            document.getElementById('display_total').innerText = finalTotal.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            document.getElementById('hidden_total').value = finalTotal;
        }

        // Show or hide profile dropdown menu
        function toggleDropdown() { document.getElementById("adminDropdown").classList.toggle("show"); }

        // Close dropdown when user clicks outside it
        window.onclick = function (event) {
            if (!event.target.closest('.profile-dropdown')) {
                var dropdowns = document.getElementsByClassName("dropdown-menu");
                for (var i = 0; i < dropdowns.length; i++) {
                    if (dropdowns[i].classList.contains('show')) dropdowns[i].classList.remove('show');
                }
            }
        }

        // Mobile menu toggle function
        document.addEventListener('DOMContentLoaded', function () {
            const mobileMenuBtn = document.getElementById('mobile-menu');
            const navList = document.getElementById('nav-list');
            const menuIcon = mobileMenuBtn.querySelector('i');

            if (mobileMenuBtn && navList) {
                mobileMenuBtn.addEventListener('click', function () {
                    navList.classList.toggle('active');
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
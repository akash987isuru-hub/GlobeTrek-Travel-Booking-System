<?php
// Start the session
session_start();

// Load database connection file
include('dbconnect.php');

// Show all PHP errors
error_reporting(E_ALL);

// Check whether a user is logged in or not
$is_logged_in = isset($_SESSION['active_user_id']);

// Get current user role, or set as guest if not logged in
$current_user_role = $is_logged_in ? $_SESSION['active_user_role'] : 'guest';

// Get current user name, or keep empty if not logged in
$current_user_name = $is_logged_in ? $_SESSION['active_user_name'] : '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GlobeTrek Adventures</title> 
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #F8FAFC;
            color: #1E293B;
            overflow-x: hidden;
            scroll-behavior: smooth;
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

        .btn-primary {
            background-color: #10B981;
            color: white !important;
            padding: 10px 25px;
            border-radius: 30px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.3s;
            border: none;
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
        }

            .btn-primary:hover {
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

        .hero {
            background: linear-gradient(to left, rgba(0,75,135,0.85) 0%, rgba(0,75,135,0.4) 100%), url('images/background.jpg') center/cover no-repeat;
            height: 90vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: flex-start;
            color: white;
            padding: 0 10%;
            position: relative;
        }

            .hero h1 {
                font-size: 55px;
                margin: 0 0 20px 0;
                font-weight: 800;
                max-width: 600px;
                line-height: 1.1;
            }

            .hero p {
                font-size: 16px;
                max-width: 500px;
                margin-bottom: 40px;
                color: #f1f5f9;
                line-height: 1.6;
            }

        .hero-buttons {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .btn-outline {
            background-color: transparent;
            color: white;
            padding: 12px 25px;
            border-radius: 8px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.3s;
            border: 2px solid white;
            display: flex;
            align-items: center;
            gap: 10px;
        }

            .btn-outline:hover {
                background-color: white;
                color: #004B87;
            }

            .btn-outline i {
                color: #10B981;
            }

        .search-wrapper {
            position: absolute;
            bottom: -35px;
            left: 10%;
            width: 80%;
            display: flex;
            justify-content: flex-start;
        }

        form.search-bar {
            margin: 0;
            background: white;
            padding: 10px 10px 10px 25px;
            border-radius: 50px;
            display: flex;
            align-items: center;
            box-shadow: 0 10px 30px rgba(0, 75, 135, 0.1);
            width: 100%;
            max-width: 500px;
        }

        .search-bar i.icon-loc {
            color: #10B981;
            font-size: 18px;
            margin-right: 15px;
        }

        .search-field {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

            .search-field label {
                font-size: 11px;
                color: #64748b;
                font-weight: 600;
                margin-bottom: 2px;
                text-transform: uppercase;
            }

            .search-field input {
                border: none;
                outline: none;
                font-size: 15px;
                font-family: 'Poppins', sans-serif;
                color: #004B87;
                font-weight: 500;
                width: 100%;
            }

        .search-btn {
            background: #10B981;
            color: white;
            border: none;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            font-size: 18px;
            cursor: pointer;
            transition: 0.3s;
            margin-left: 10px;
        }

            .search-btn:hover {
                background: #059669;
            }

        .section-header {
            text-align: center;
            margin: 100px 0 50px;
            scroll-margin-top: 100px;
        }

            .section-header span {
                color: #10B981;
                font-style: italic;
                font-size: 16px;
                font-weight: 500;
            }

            .section-header h2 {
                color: #004B87;
                font-size: 36px;
                margin: 5px 0 0 0;
                font-weight: 800;
            }

        .categories {
            display: flex;
            justify-content: center;
            gap: 35px;
            max-width: 1200px;
            margin: 0 auto 80px;
            flex-wrap: wrap;
        }

        .cat-item {
            text-align: center;
            cursor: pointer;
            transition: 0.3s;
            width: 220px;
            text-decoration: none;
            display: block;
        }

            .cat-item:hover {
                transform: translateY(-10px);
            }

        .cat-img {
            width: 100%;
            height: 220px;
            border-radius: 24px;
            object-fit: cover;
            margin-bottom: 20px;
            box-shadow: 0 12px 25px rgba(0,75,135,0.15);
        }

        .cat-item h4 {
            margin: 0;
            font-size: 16px;
            color: #004B87;
            font-weight: 700;
            transition: 0.3s;
        }

        .cat-item:hover h4 {
            color: #10B981;
        }

        .about-section {
            padding: 80px 20px;
            background-color: #ffffff;
            scroll-margin-top: 80px;
        }

        .about-container {
            max-width: 1100px;
            margin: 0 auto;
            display: flex;
            gap: 50px;
            align-items: center;
        }

        .about-images {
            flex: 1;
            position: relative;
        }

        .img-main {
            width: 100%;
            border-radius: 20px;
            box-shadow: 0 15px 30px rgba(0,75,135,0.1);
        }

        .experience-badge {
            position: absolute;
            bottom: -20px;
            left: -20px;
            background: #004B87;
            color: white;
            padding: 20px 30px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 10px 20px rgba(0, 75, 135, 0.3);
        }

            .experience-badge h3 {
                margin: 0;
                font-size: 32px;
                font-weight: 800;
            }

            .experience-badge p {
                margin: 0;
                font-size: 14px;
                font-weight: 500;
                text-transform: uppercase;
            }

        .about-content {
            flex: 1;
        }

            .about-content .sub-heading {
                color: #10B981;
                font-style: italic;
                font-size: 16px;
                font-weight: 600;
            }

            .about-content h2 {
                color: #004B87;
                font-size: 36px;
                margin: 10px 0 20px;
                font-weight: 800;
                line-height: 1.2;
            }

            .about-content p {
                color: #475569;
                font-size: 15px;
                line-height: 1.7;
                margin-bottom: 30px;
            }

        .about-features {
            display: flex;
            flex-direction: column;
            gap: 20px;
            margin-bottom: 30px;
        }

        .feature-row {
            display: flex;
            align-items: flex-start;
            gap: 15px;
        }

            .feature-row i {
                font-size: 24px;
                color: #10B981;
                background: #e6f8f0;
                padding: 15px;
                border-radius: 50%;
            }

        .feature-text h4 {
            margin: 0 0 5px;
            color: #004B87;
            font-size: 18px;
        }

        .feature-text p {
            margin: 0;
            font-size: 13px;
            color: #64748b;
            line-height: 1.5;
        }

        .stats-wrapper {
            max-width: 1000px;
            margin: 60px auto 0;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,75,135,0.05);
            display: flex;
            justify-content: space-around;
            padding: 40px 20px;
            text-align: center;
        }

        .stat-box h3 {
            color: #004B87;
            font-size: 36px;
            margin: 0 0 5px;
            font-weight: 800;
        }

        .stat-box p {
            color: #64748b;
            margin: 0;
            font-size: 14px;
            font-weight: 500;
            text-transform: uppercase;
        }

        .packages-container {
            max-width: 1250px;
            margin: 0 auto 80px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 30px;
            padding: 0 20px;
        }

        .card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,75,135,0.04);
            transition: 0.3s ease;
            border: 1px solid #e2e8f0;
        }

            .card:hover {
                transform: translateY(-8px);
                box-shadow: 0 15px 30px rgba(0,75,135,0.1);
            }

        .card-img {
            height: 220px;
            width: 100%;
            overflow: hidden;
            position: relative;
        }

            .card-img img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                transition: 0.5s ease;
            }

        .card:hover .card-img img {
            transform: scale(1.05);
        }

        .price-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(245, 158, 11, 0.95);
            backdrop-filter: blur(5px);
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 700;
            color: #ffffff;
            font-size: 14px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .card-body {
            padding: 25px;
        }

        .card-title {
            font-size: 18px;
            color: #004B87;
            margin: 0 0 10px 0;
            font-weight: 700;
            line-height: 1.4;
        }

        .card-text {
            color: #64748b;
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .card-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13px;
            color: #475569;
            font-weight: 500;
            margin-bottom: 20px;
        }

            .card-meta i {
                color: #94a3b8;
                margin-right: 5px;
            }

        .rating i {
            color: #F59E0B;
        }

        .location {
            color: #64748b;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

            .location i {
                color: #F59E0B;
            }

        .card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid #e2e8f0;
            padding-top: 20px;
        }

        .card-price {
            font-size: 18px;
            font-weight: 800;
            color: #004B87;
        }

            .card-price span {
                font-size: 12px;
                color: #64748b;
                font-weight: 500;
            }

        .btn-book {
            background: transparent;
            color: #004B87;
            font-weight: 600;
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 5px;
            font-size: 13px;
            border: 1px solid #004B87;
            transition: 0.3s;
        }

            .btn-book:hover {
                background: #10B981;
                color: white;
                border-color: #10B981;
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

        .video-modal {
            display: none;
            position: fixed;
            z-index: 2000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.85);
            justify-content: center;
            align-items: center;
            backdrop-filter: blur(5px);
        }

        .modal-content {
            position: relative;
            width: 80%;
            max-width: 900px;
            background: #000;
            border-radius: 10px;
            padding: 5px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.5);
            animation: zoomIn 0.3s ease;
        }

            .modal-content video {
                width: 100%;
                max-height: 80vh;
                border-radius: 8px;
                outline: none;
            }

        @keyframes zoomIn {
            from {
                transform: scale(0.8);
                opacity: 0;
            }

            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        .close-video {
            position: absolute;
            top: -45px;
            right: 0;
            color: #ffffff;
            font-size: 40px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

            .close-video:hover {
                color: #10B981;
            }

        @media (max-width: 900px) {
            .menu-toggle {
                display: block;
                margin-left: auto;
            }

            .hero {
                align-items: center;
                text-align: center;
                padding: 0 20px;
            }

                .hero h1 {
                    font-size: 40px;
                }

            .search-wrapper {
                left: 5%;
                width: 90%;
                justify-content: center;
            }

            .search-bar {
                max-width: 100%;
            }

            .about-container {
                flex-direction: column;
            }

            .experience-badge {
                left: 20px;
                bottom: -20px;
            }

            .stats-wrapper {
                flex-wrap: wrap;
                gap: 30px;
            }

            .stat-box {
                width: 45%;
            }

            .categories {
                gap: 20px;
            }

            .cat-item {
                width: 45%;
            }
        }

        @media (max-width: 500px) {
            .cat-item {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    
    <!-- Header and navigation bar -->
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
                <?php if($is_logged_in): ?>
                    <!-- Menu for logged-in users -->
                    <li><a href="index.php" class="active-page">Home</a></li>
                    <li><a href="packages.php">Destination</a></li>
                    <li><a href="#about">About Us</a></li>
                    
                    <?php if($current_user_role == 'customer'): ?>
                        <!-- Customer menu links -->
                        <li><a href="contact_support.php">Contact Us</a></li>
                        <li class="profile-dropdown">
                            <button class="profile-btn" onclick="toggleDropdown()">
                                <div class="avatar"><i class="fa-solid fa-user"></i></div>
                                <span>Hi, <?php echo htmlspecialchars($current_user_name); ?></span>
                                <i class="fa-solid fa-chevron-down" style="font-size: 12px; margin-left: 5px;"></i>
                            </button>

                            <!-- Customer dropdown menu -->
                            <div class="dropdown-menu" id="adminDropdown">
                                <a href="profile.php"><i class="fa-solid fa-user-pen"></i> My Profile</a>
                                <a href="my_bookings.php"><i class="fa-solid fa-cart-flatbed-suitcase"></i> My Bookings</a>
                                <a href="login.php?logout=true" class="logout-link"><i class="fa-solid fa-arrow-right-from-bracket"></i> Logout</a>
                            </div>
                        </li>
                        
                    <?php else: ?>
                        <!-- Admin or staff profile dropdown -->
                        <li class="profile-dropdown">
                            <button class="profile-btn" onclick="toggleDropdown()">
                                <div class="avatar"><i class="fa-solid fa-user-tie"></i></div>
                                <span>Hi, <?php echo htmlspecialchars($current_user_name); ?></span>
                                <i class="fa-solid fa-chevron-down" style="font-size: 12px; margin-left: 5px;"></i>
                            </button>

                            <!-- Admin or staff dropdown menu -->
                            <div class="dropdown-menu" id="adminDropdown">
                                <?php if ($current_user_role == 'admin'): ?>
                                    <!-- Admin dashboard and logout links -->
                                    <a href="admin_dashboard.php"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
                                    <a href="login.php?logout=true" class="logout-link"><i class="fa-solid fa-arrow-right-from-bracket"></i> Logout</a>
                                <?php endif; ?>
                                
                                <?php if ($current_user_role == 'staff'): ?>
                                <!-- Staff dashboard and logout links -->
                                <a href="staff_dashboard.php"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
                                <a href="login.php?logout=true" class="logout-link"><i class="fa-solid fa-arrow-right-from-bracket"></i> Logout</a>
                                <?php endif; ?>
                            </div>
                        </li>
                    <?php endif; ?>
                <?php else: ?>
                    <!-- Menu for guest users -->
                    <li><a href="index.php" class="active-page">Home</a></li>
                    <li><a href="packages.php">Destination</a></li>
                    <li><a href="#about">About Us</a></li>
                    <li><a href="login.php" class="btn-primary" style="padding: 10px 25px; border-radius: 30px;">Login</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <!-- Hero section -->
    <section class="hero">
        <h1>Explore the World, One Trip at a Time</h1>
        <p>Experience the world like never before. GlobeTrek is your ultimate travel companion, offering curated tours, seamless bookings, and memories that last forever.</p>
        
        <!-- Hero buttons -->
        <div class="hero-buttons">
            <a href="packages.php" class="btn-primary">Start Your Journey</a>
            <a href="javascript:void(0)" class="btn-outline" onclick="openVideoModal()"><i class="fa-solid fa-play"></i> Play Video</a>
        </div>

        <!-- Search bar -->
        <div class="search-wrapper">
            <form action="packages.php" method="GET" class="search-bar">
                <i class="fa-solid fa-location-dot icon-loc"></i>
                <div class="search-field">
                    <label>Location</label>
                    <input type="text" name="search" placeholder="Where do you want to go?" required>
                </div>
                <button type="submit" class="search-btn"><i class="fa-solid fa-magnifying-glass"></i></button>
            </form>
        </div>
    </section>

    <!-- Tour categories heading -->
    <div class="section-header" style="margin-top: 120px;">
        <span>Wonderful place for you</span>
        <h2>Tour Categories</h2>
    </div>
    
    <!-- Tour categories section -->
    <div class="categories">
        <a href="packages.php" class="cat-item"><img src="images/adventure.jpg" alt="Adventure Tours" class="cat-img"><h4>Adventure Tours</h4></a>
        <a href="packages.php" class="cat-item"><img src="images/cultural.jpg" alt="Cultural Tours" class="cat-img"><h4>Cultural Tours</h4></a>
        <a href="packages.php" class="cat-item"><img src="images/beach.jpg" alt="Beach Getaways" class="cat-img"><h4>Beach Getaways</h4></a>
        <a href="packages.php" class="cat-item"><img src="images/wildlife.webp" alt="Wildlife Expeditions" class="cat-img"><h4>Wildlife Expeditions</h4></a>
    </div>

    <!-- About section -->
    <section id="about" class="about-section">
        <div class="about-container">

            <!-- About image area -->
            <div class="about-images">
                <img src="images/hero-bg.jpeg" alt="About GlobeTrek" class="img-main">
                <div class="experience-badge">
                    <h3>5+</h3><p>Years of<br>Experience</p>
                </div>
            </div>

            <!-- About content area -->
            <div class="about-content">
                <span class="sub-heading">About Company</span>
                <h2>Great Opportunity for Adventure & Travels in Sri Lanka</h2>
                <p>Your gateway to Sri Lanka's best-kept secrets. Whether you crave the thrill of misty mountain trails or the serenity of untouched beaches, GlobeTrek is here to turn your dream vacation into reality.</p>
                
                <!-- About feature list -->
                <div class="about-features">
                    <div class="feature-row"><i class="fa-solid fa-map-location-dot"></i><div class="feature-text"><h4>Trusted Travel Guides</h4><p>Wander off the beaten path. Let our passionate local experts show you the true culture, rich heritage, and hidden wonders of our island.</p></div></div>
                    <div class="feature-row"><i class="fa-solid fa-bullseye"></i><div class="feature-text"><h4>Mission & Vision</h4><p>To deliver premium, eco-friendly travel experiences that celebrate the natural beauty and vibrant spirit of Sri Lanka.</p></div></div>
                </div>

                <a href="packages.php" class="btn-primary">Start Your Journey</a>
            </div>
        </div>

        <!-- Statistics section -->
        <div class="stats-wrapper">
            <div class="stat-box"><h3>10k+</h3><p>Happy Travelers</p></div>
            <div class="stat-box"><h3>20+</h3><p>Tour Packages</p></div>
            <div class="stat-box"><h3>50+</h3><p>Expert Guides</p></div>
            <div class="stat-box"><h3>15+</h3><p>Awards Won</p></div>
        </div>
    </section>

    <!-- Popular tour section heading -->
    <div class="section-header" id="destination">
        <span>Wonderful place for you</span>
        <h2>Most Popular Tour</h2>
    </div>

    <!-- Popular tour packages section -->
    <div class="packages-container">
        <?php 
            // Get one latest package from each category
            $sql = "
                (SELECT * FROM tour_packages WHERE LOWER(category) = 'adventure' ORDER BY package_id DESC LIMIT 1) UNION ALL
                (SELECT * FROM tour_packages WHERE LOWER(category) = 'cultural' ORDER BY package_id DESC LIMIT 1) UNION ALL
                (SELECT * FROM tour_packages WHERE LOWER(category) = 'beach' ORDER BY package_id DESC LIMIT 1) UNION ALL
                (SELECT * FROM tour_packages WHERE LOWER(category) = 'wildlife' ORDER BY package_id DESC LIMIT 1)
            ";

            // Execute package query
            $result = $globe_conn->query($sql);

            if($result && $result->num_rows > 0):
                while($row = $result->fetch_assoc()):
                    // Get package details safely
                    $pkg_name = isset($row['destination_name']) ? $row['destination_name'] : $row['package_name'];
                    $pkg_desc = isset($row['package_description']) ? $row['package_description'] : $row['description'];
                    $img_file = !empty($row['image_name']) ? trim($row['image_name']) : '';
                    $duration = isset($row['duration_days']) ? $row['duration_days'] : '3';
                    $price = isset($row['price_per_person']) ? number_format($row['price_per_person'], 0) : '15000';
        ?>

        <!-- Single package card -->
        <div class="card">
            <div class="card-img">
                <?php if($img_file): ?><img src="images/<?php echo htmlspecialchars($img_file); ?>" alt="Image"><?php else: ?><img src="images/hero-bg.jpeg" alt="Image"><?php endif; ?>
                <div class="price-badge">LKR <?php echo $price; ?></div>
            </div>

            <div class="card-body">
                <div class="location"><i class="fa-solid fa-location-dot"></i> Sri Lanka</div>
                <h3 class="card-title"><?php echo htmlspecialchars($pkg_name); ?></h3>
                <p class="card-text"><?php echo htmlspecialchars(substr($pkg_desc, 0, 90)); ?>...</p>
                <div class="card-meta">
                    <span><i class="fa-regular fa-clock"></i> <?php echo htmlspecialchars($duration); ?> Days</span>
                    <span class="rating"><i class="fa-solid fa-star"></i> 4.8</span>
                </div>
                <div class="card-footer">
                    <div class="card-price">LKR <?php echo $price; ?> <span>/ person</span></div>
                    <a href="book_package.php?id=<?php echo isset($row['package_id']) ? $row['package_id'] : ''; ?>" class="btn-book">More Details</a>
                </div>
            </div>
        </div> 
        <?php endwhile; else: ?><p style="text-align: center; width: 100%;">No packages available.</p><?php endif; ?>
    </div>

    <!-- Video modal popup -->
    <div id="videoModal" class="video-modal">
        <div class="modal-content">
            <span class="close-video" onclick="closeVideoModal()">&times;</span>
            <video id="promoVideo" controls><source src="video/GLOBETREK ADVENTURE.mp4" type="video/mp4">Your browser does not support video.</video>
        </div>
    </div>

    <!-- Footer section -->
    <footer class="main-footer">
        <div class="footer-content">

            <!-- Footer brand details -->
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

            <!-- Footer social links -->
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
        // Run this code after the page is fully loaded
        document.addEventListener('DOMContentLoaded', function () {
            const mobileMenuBtn = document.getElementById('mobile-menu');
            const navList = document.getElementById('nav-list');
            const menuIcon = mobileMenuBtn.querySelector('i');

            // Toggle mobile navigation menu
            if (mobileMenuBtn && navList) {
                mobileMenuBtn.addEventListener('click', function () {
                    navList.classList.toggle('active');

                    // Change menu icon when opening or closing menu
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

        // Show or hide profile dropdown menu
        function toggleDropdown() { document.getElementById("adminDropdown").classList.toggle("show"); }

        // Open video modal and play video
        function openVideoModal() { document.getElementById("videoModal").style.display = "flex"; document.getElementById("promoVideo").play(); }

        // Close video modal and reset video
        function closeVideoModal() { document.getElementById("videoModal").style.display = "none"; var video = document.getElementById("promoVideo"); if (video) { video.pause(); video.currentTime = 0; } }

        // Close modal or dropdown when clicking outside
        window.onclick = function (event) {
            var modal = document.getElementById("videoModal");

            // Close video modal when clicking outside video box
            if (event.target == modal) { closeVideoModal(); }

            // Close profile dropdown when clicking outside it
            if (!event.target.closest('.profile-dropdown')) {
                var dropdowns = document.getElementsByClassName("dropdown-menu");
                for (var i = 0; i < dropdowns.length; i++) {
                    if (dropdowns[i].classList.contains('show')) dropdowns[i].classList.remove('show');
                }
            }
        }
    </script>
</body>
</html>
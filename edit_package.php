<?php
// start the session
session_start();

// Include database connection file
require_once 'dbconnect.php';

// If user is not logged in OR is not an admin/staff, send them back to home/index
if (!isset($_SESSION['active_user_id']) || ($_SESSION['active_user_role'] != 'admin' && $_SESSION['active_user_role'] != 'staff')) {
    echo "<script>alert('Access Denied!'); window.location.href='index.php';</script>";
    exit();
}

// Get the package id from the URL
$pkg_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Grab the logged in user's details for the navbar
$is_logged_in = true;
$current_user_name = $_SESSION['active_user_name'];
$current_user_role = $_SESSION['active_user_role'];

// Update package logic - runs when form is submitted
if (isset($_POST['update_package_btn'])) {
    // Get updated package details from the form
    $dest_name = trim($_POST['dest_name']);
    $duration = trim($_POST['duration']);
    $price = trim($_POST['price']);
    $description = trim($_POST['description']);

    // SQL query to update package details
    $update_sql = "UPDATE tour_packages SET destination_name=?, duration_days=?, price_per_person=?, package_description=? WHERE package_id=?";
    $stmt = $globe_conn->prepare($update_sql);

    if ($stmt) {
        // Bind form values to the SQL query
        $stmt->bind_param("sidsi", $dest_name, $duration, $price, $description, $pkg_id);
        
        // Execute update query
        if ($stmt->execute()) {
            echo "<script>alert('Package updated successfully.'); window.location.href = 'packages.php';</script>";
        } else {
            echo "<script>alert('Error updating package: " . $stmt->error . "');</script>";
        }

        // Close the prepared statement
        $stmt->close();
    }
}

// Fetch existing package data from the database
$sql = "SELECT * FROM tour_packages WHERE package_id = ?";
$stmt = $globe_conn->prepare($sql);
$stmt->bind_param("i", $pkg_id);
$stmt->execute();
$result = $stmt->get_result();
$package = $result->fetch_assoc();

// Redirect if package is not found
if(!$package){
    echo "<script>alert('Invalid Package!'); window.location.href = 'packages.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Package - GlobeTrek</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <style>
        * {
            box-sizing: border-box;
        }
/
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #F8FAFC;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            margin: 0;
            color: #1E293B;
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
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 60px 20px;
            width: 100%;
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

            .input-group input, .input-group textarea {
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

                .input-group input:focus, .input-group textarea:focus {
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
            margin-top: 10px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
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
            transition: color 0.3s;
        }

            .back-link:hover {
                color: #F59E0B;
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
                <li><a href="index.php">Home</a></li>
                <li><a href="packages.php">Destination</a></li>
                <li><a href="index.php#about">About Us</a></li>
                
                <!-- Profile dropdown area -->
                <li class="profile-dropdown">
                    <button class="profile-btn" onclick="toggleDropdown()">
                        <div class="avatar"><i class="fa-solid fa-user-tie"></i></div>
                        <span>Hi, <?php echo htmlspecialchars($current_user_name); ?></span>
                        <i class="fa-solid fa-chevron-down" style="font-size: 12px; margin-left: 5px;"></i>
                    </button>
                    
                    <!-- Dropdown links for admin or staff -->
                    <div class="dropdown-menu" id="adminDropdown">
                                <?php if ($current_user_role == 'admin'): ?>
                                    <a href="admin_dashboard.php"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
                                    <a href="login.php?logout=true" class="logout-link"><i class="fa-solid fa-arrow-right-from-bracket"></i> Logout</a>
                                <?php endif; ?>
                                
                                <?php if ($current_user_role == 'staff'): ?>
                                <a href="staff_dashboard.php"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
                                <a href="login.php?logout=true" class="logout-link"><i class="fa-solid fa-arrow-right-from-bracket"></i> Logout</a>
                                <?php endif; ?>
                            </div>
                </li>
            </ul>
        </nav>
    </header>

    <!-- Main content area -->
    <div class="main-content">
        <!-- Edit package form box -->
        <div class="form-container">
            <div class="header-section">
                <h2>Edit Tour Package</h2>
                <p>Update details for package ID #<?php echo str_pad($pkg_id, 4, '0', STR_PAD_LEFT); ?></p>
            </div>
            
            <!-- Package update form -->
            <form action="" method="POST">
                <!-- Destination name input -->
                <div class="input-group">
                    <label>Destination Name</label>
                    <input type="text" name="dest_name" value="<?php echo htmlspecialchars($package['destination_name']); ?>" required>
                </div>

                <!-- Duration and price inputs -->
                <div class="input-row">
                    <div class="input-group">
                        <label>Duration (Days)</label>
                        <input type="number" name="duration" value="<?php echo htmlspecialchars($package['duration_days']); ?>" required min="1">
                    </div>
                    <div class="input-group">
                        <label>Price Per Person (LKR)</label>
                        <input type="number" step="0.01" name="price" value="<?php echo htmlspecialchars($package['price_per_person']); ?>" required min="0">
                    </div>
                </div>

                <!-- Package description input -->
                <div class="input-group">
                    <label>Package Description</label>
                    <textarea name="description" rows="4" required><?php echo htmlspecialchars($package['package_description']); ?></textarea>
                </div>

                <!-- Update package button -->
                <button type="submit" name="update_package_btn" class="btn-submit"><i class="fa-solid fa-pen-to-square"></i> Update Package</button>
            </form>

            <!-- Back link -->
            <a href="packages.php" class="back-link"><i class="fa-solid fa-arrow-left" style="margin-right: 5px;"></i> Cancel & Go Back</a>
        </div>
    </div>

    <!-- Footer section -->
    <footer class="main-footer">
        <div class="footer-content">
            <!-- Footer brand description -->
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
        // Show or hide the profile dropdown menu
        function toggleDropdown() {
            document.getElementById("adminDropdown").classList.toggle("show");
        }

        // Close dropdown when clicking outside the profile area
        window.onclick = function (event) {
            if (!event.target.closest('.profile-dropdown')) {
                var dropdowns = document.getElementsByClassName("dropdown-menu");
                for (var i = 0; i < dropdowns.length; i++) {
                    var openDropdown = dropdowns[i];
                    if (openDropdown.classList.contains('show')) {
                        openDropdown.classList.remove('show');
                    }
                }
            }
        }

        // --- Mobile Menu Toggle Logic ---
        document.addEventListener('DOMContentLoaded', function () {
            const mobileMenuBtn = document.getElementById('mobile-menu');
            const navList = document.getElementById('nav-list');
            const menuIcon = mobileMenuBtn.querySelector('i');

            if (mobileMenuBtn && navList) {
                mobileMenuBtn.addEventListener('click', function () {
                    // Open or close mobile navigation
                    navList.classList.toggle('active');

                    // Change menu icon when menu opens or closes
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
<?php
// Start the session to use logged-in user details
session_start();
// Connect this page with the database connection file
require_once 'dbconnect.php';

// Only allow Administrators to access this page
if (!isset($_SESSION['active_user_id']) || $_SESSION['active_user_role'] != 'admin') {
    echo "<script>alert('Access Denied! Only Administrators can view the dashboard.'); window.location.href='index.php';</script>";
    exit();
}

// Store current admin details from the session
$is_logged_in = true;
$current_user_name = $_SESSION['active_user_name'];
$current_user_role = $_SESSION['active_user_role'];

// --- Add new staff logic ---
if (isset($_POST['add_staff_btn'])) {
    $staff_name = trim($_POST['staff_name']);
    $staff_email = trim($_POST['staff_email']);
    $staff_pass = trim($_POST['staff_pass']);
    $staff_role = 'staff';

    // Encrypt the password before saving it
    $hashed_password = password_hash($staff_pass, PASSWORD_DEFAULT);

    // Prepare the SQL query to insert a new staff user
    $insert_sql = "INSERT INTO users(full_name, email_address, account_password, user_role) VALUES (?,?,?,?)";
    $stmt = $globe_conn->prepare($insert_sql);

    if ($stmt) {
        $stmt->bind_param("ssss", $staff_name, $staff_email, $hashed_password, $staff_role);
        if ($stmt->execute()) {
            echo "<script>alert('Success! New staff member added.'); window.location.href = 'admin_dashboard.php';</script>";
        } else {
            echo "<script>alert('Error: Email might already be registered.');</script>";
        }
        $stmt->close();
    }
}

// --- Delete user logic ---
if (isset($_GET['delete_user'])) {
    // Get the selected user ID from the URL
    $del_id = intval($_GET['delete_user']);
    
    // Check the role before deleting the user
    $check_role_sql = "SELECT user_role FROM users WHERE user_id = ?";
    $stmt_check = $globe_conn->prepare($check_role_sql);
    
    if ($stmt_check) {
        $stmt_check->bind_param("i", $del_id);
        $stmt_check->execute();
        $res_check = $stmt_check->get_result();
        
        if ($res_check && $res_check->num_rows > 0) {
            $user_info = $res_check->fetch_assoc();
            
            if (strtolower($user_info['user_role']) != 'admin') {
                // Delete only non-admin users
                $del_sql = "DELETE FROM users WHERE user_id = ?";
                $stmt_del = $globe_conn->prepare($del_sql);
                $stmt_del->bind_param("i", $del_id);
                if ($stmt_del->execute()) {
                    echo "<script>alert('User has been successfully removed from the system.'); window.location.href = 'admin_dashboard.php';</script>";
                    exit();
                }
                $stmt_del->close();
            } else {
                echo "<script>alert('Error: You cannot delete an Administrator account.'); window.location.href = 'admin_dashboard.php';</script>";
                exit();
            }
        }
        $stmt_check->close();
    }
}

// --- Add new package ---
if (isset($_POST['add_package_btn'])) {
    $dest_name = trim($_POST['dest_name']);
    $category = trim($_POST['category']);
    $duration = trim($_POST['duration']);
    $price = trim($_POST['price']);
    $description = trim($_POST['description']);
    $image_name = "";

    // Image Upload Logic
    // Check whether an image file was uploaded
    if (isset($_FILES['package_image']) && $_FILES['package_image']['error'] == 0) {
        $target_dir = "images/"; // Folder to save images
        
        // Generate a unique name for the image to prevent overwriting
        $file_extension = pathinfo($_FILES["package_image"]["name"], PATHINFO_EXTENSION);
        $image_name = "pkg_" . time() . "_" . rand(100, 999) . "." . $file_extension;
        $target_file = $target_dir . $image_name;

        // Save the uploaded image in the images folder
        if (!move_uploaded_file($_FILES["package_image"]["tmp_name"], $target_file)) {
            echo "<script>alert('Warning: Failed to upload the image.');</script>";
            $image_name = ""; // Fallback to empty if upload fails
        }
    }

    // Insert into database (Updated to include image_name)
    $insert_sql = "INSERT INTO tour_packages (destination_name, category, duration_days, price_per_person, package_description, image_name) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $globe_conn->prepare($insert_sql);

    if ($stmt) {
        // Changed bind_param to "ssidss" to include the image string
        $stmt->bind_param("ssidss", $dest_name, $category, $duration, $price, $description, $image_name);
        if ($stmt->execute()) {
            echo "<script>alert('Success! New tour package has been published.'); window.location.href = 'admin_dashboard.php';</script>";
        } else {
            echo "<script>alert('Error adding package: " . $stmt->error . "');</script>";
        }
        $stmt->close();
    }
}

// --- Delete package logic ---
if (isset($_GET['delete_package'])) {
    // Get the package ID from the URL
    $del_pkg_id = intval($_GET['delete_package']);
    $del_sql = "DELETE FROM tour_packages WHERE package_id = ?";
    $stmt_del = $globe_conn->prepare($del_sql);
    if ($stmt_del) {
        $stmt_del->bind_param("i", $del_pkg_id);
        if ($stmt_del->execute()) {
            echo "<script>alert('Package has been successfully deleted.'); window.location.href = 'admin_dashboard.php';</script>";
            exit();
        }
        $stmt_del->close();
    }
}

// Set default values for dashboard summary cards
$total_revenue = 0;
$total_bookings = 0;
$total_customers = 0;
$total_packages = 0;

// Total Revenue: Only sums up bookings that have been actually 'Paid' by the customer
$rev_query = "SELECT SUM(total_amount) AS total FROM tour_bookings WHERE booking_status = 'Paid'";
$rev_result = $globe_conn->query($rev_query);
if ($rev_result && $rev_result->num_rows > 0) {
    $row = $rev_result->fetch_assoc();
    $total_revenue = $row['total'] ? $row['total'] : 0;
}

// Total Bookings: Counts active bookings (Pending, Confirmed, Paid). If Cancelled, it drops!
$book_query = "SELECT COUNT(booking_id) AS total FROM tour_bookings WHERE booking_status IN ('Pending', 'Confirmed', 'Paid')";
$book_result = $globe_conn->query($book_query);
if ($book_result && $book_result->num_rows > 0) {
    $row = $book_result->fetch_assoc();
    $total_bookings = $row['total'] ? $row['total'] : 0;
}

// Registered Customers
$cust_query = "SELECT COUNT(user_id) AS total FROM users WHERE user_role='customer'";
$cust_result = $globe_conn->query($cust_query);
if ($cust_result && $cust_result->num_rows > 0) {
    $row = $cust_result->fetch_assoc();
    $total_customers = $row['total'] ? $row['total'] : 0;
}

// Active Packages
$pkg_query = "SELECT COUNT(package_id) AS total FROM tour_packages";
$pkg_result = $globe_conn->query($pkg_query);
if ($pkg_result && $pkg_result->num_rows > 0) {
    $row = $pkg_result->fetch_assoc();
    $total_packages = $row['total'] ? $row['total'] : 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - GlobeTrek</title>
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
            margin-bottom: 30px;
        }

            .page-header h1 {
                color: #004B87;
                font-size: 32px;
                font-weight: 800;
                margin-bottom: 5px;
                margin-top: 0;
            }

            .page-header p {
                color: #64748b;
                font-size: 15px;
                margin: 0;
            }

        .btn-backup {
            background-color: #EF4444;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            font-weight: 700;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 10px rgba(239, 68, 68, 0.3);
            transition: 0.3s;
        }

            .btn-backup:hover {
                background-color: #dc2626;
                transform: translateY(-2px);
                box-shadow: 0 6px 15px rgba(239, 68, 68, 0.4);
            }

        .section-title {
            color: #004B87;
            font-size: 20px;
            font-weight: 800;
            margin-bottom: 20px;
            margin-top: 40px;
            text-transform: uppercase;
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 10px;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background-color: #ffffff;
            padding: 30px 20px;
            border-radius: 15px;
            box-shadow: 0px 10px 25px rgba(0, 75, 135, 0.04);
            text-align: center;
            border-top: 5px solid #004B87;
            transition: 0.3s;
            position: relative;
        }

            .stat-card h3 {
                color: #64748b;
                font-size: 13px;
                text-transform: uppercase;
                letter-spacing: 1px;
                margin-bottom: 15px;
            }

            .stat-card .value {
                color: #004B87;
                font-size: 28px;
                font-weight: 800;
                margin: 0;
            }

            .stat-card i {
                font-size: 24px;
                margin-bottom: 10px;
                color: #10B981;
            }

            .stat-card.clickable {
                cursor: pointer;
            }

                .stat-card.clickable:hover {
                    transform: translateY(-5px);
                    box-shadow: 0px 15px 35px rgba(0, 75, 135, 0.1);
                    border-color: #10B981 !important;
                }

        .click-hint {
            font-size: 11px;
            color: #94a3b8;
            margin-top: 15px;
            font-weight: 600;
            text-transform: uppercase;
            opacity: 0;
            transition: 0.3s;
        }

        .stat-card.clickable:hover .click-hint {
            opacity: 1;
            color: #10B981;
        }

        .flex-wrapper {
            display: flex;
            gap: 30px;
            margin-bottom: 40px;
            width: 100%;
            align-items: flex-start;
            flex-wrap: wrap;
        }

        .form-section {
            background-color: #ffffff;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0px 10px 25px rgba(0, 0, 0, 0.03);
            flex: 1;
            min-width: 320px;
            border-top: 5px solid #10B981;
        }

        .table-section {
            background-color: #ffffff;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0px 10px 25px rgba(0, 0, 0, 0.03);
            flex: 2;
            min-width: 320px;
            border-top: 5px solid #004B87;
            overflow: hidden;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .dash-card {
            background-color: #ffffff;
            border-radius: 15px;
            padding: 30px 20px;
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
                font-size: 40px;
                margin-bottom: 15px;
                transition: transform 0.3s ease;
            }

            .dash-card:hover i {
                transform: scale(1.1);
            }

            .dash-card h4 {
                font-size: 18px;
                font-weight: 700;
                margin: 0 0 10px 0;
                color: #004B87;
            }

            .dash-card p {
                font-size: 13px;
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
            max-height: 450px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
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
            color: #004B87;
            font-weight: bold;
        }

        .status-paid {
            color: #10B981;
            font-weight: bold;
        }

        .status-cancelled {
            color: #EF4444;
            font-weight: bold;
        }

        .input-group {
            margin-bottom: 15px;
        }

            .input-group label {
                display: block;
                margin-bottom: 5px;
                color: #1E293B;
                font-weight: 600;
                font-size: 12px;
                text-transform: uppercase;
            }

            .input-group input, .input-group select, .input-group textarea {
                width: 100%;
                padding: 14px;
                border: 2px solid #e2e8f0;
                border-radius: 8px;
                font-size: 13px;
                font-family: 'Poppins', sans-serif;
                transition: 0.3s;
                box-sizing: border-box;
                background-color: #fff;
            }

            .input-group input[type="file"] {
                padding: 10px;
                background-color: #f8fafc;
            }

                .input-group input:focus, .input-group select:focus, .input-group textarea:focus {
                    border-color: #004B87;
                    outline: none;
                    box-shadow: 0 0 0 3px rgba(0, 75, 135, 0.1);
                }

        .password-wrapper {
            position: relative;
        }

            .password-wrapper input {
                padding-right: 40px;
            }

        .eye-icon {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #64748b;
            font-size: 16px;
        }

        .btn-submit {
            width: 100%;
            padding: 15px;
            background-color: #10B981;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 700;
            text-transform: uppercase;
            transition: 0.3s;
        }

            .btn-submit:hover {
                background-color: #059669;
            }

        .badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-weight: 700;
            font-size: 11px;
            text-transform: uppercase;
            color: white;
            display: inline-block;
        }

        .role-admin {
            background-color: #EF4444;
        }

        .role-staff {
            background-color: #004B87;
        }

        .role-customer {
            background-color: #F59E0B;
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

        .btn-edit-pkg {
            background-color: #004B87;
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

            .btn-edit-pkg:hover {
                background-color: #003366;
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

        @media (max-width: 900px) {
            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

                .page-header h1 {
                    font-size: 26px;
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
    
    <!-- Main header section with logo and navigation menu -->
    <header>
        <div class="logo">
            <h2>GLOBE<span class="trek-text">TREK</span></h2>
            <span>ADVENTURES</span>
        </div>
        <div class="menu-toggle" id="mobile-menu"><i class="fa-solid fa-bars"></i></div>
        <nav>
            <ul class="nav-list" id="nav-list">
                <li><a href="index.php">Home</a></li>
                <li><a href="packages.php">Destination</a></li>
                <li><a href="index.php#about">About Us</a></li>
                
                <li class="profile-dropdown">
                    <button class="profile-btn" onclick="toggleDropdown()">
                        <div class="avatar"><i class="fa-solid fa-user-tie"></i></div>
                        <span>Hi, <?php echo htmlspecialchars($current_user_name); ?></span>
                        <i class="fa-solid fa-chevron-down" style="font-size: 12px; margin-left: 5px;"></i>
                    </button>
                    <div class="dropdown-menu" id="adminDropdown">
                        <a href="admin_dashboard.php" style="color: #004B87; font-weight: 700;"><i class="fa-solid fa-table-columns"></i> Dashboard</a>
                        <a href="login.php?logout=true" class="logout-link"><i class="fa-solid fa-arrow-right-from-bracket"></i> Logout</a>
                    </div>
                </li>
            </ul>
        </nav>
    </header>

    <div class="container">
        <!-- Page title and system backup button -->
        <div class="page-header">
            <div>
                <h1>Admin Dashboard</h1>
                <p>Welcome back, <?php echo htmlspecialchars($current_user_name); ?>. Here is the overview of GlobeTrek system.</p>
            </div>
            <div>
                <button class="btn-backup" onclick="downloadBackup()">
                    <i class="fa-solid fa-database"></i> System Backup
                </button>
            </div>
        </div>

        <h3 class="section-title">Business Overview</h3>
        <!-- Dashboard summary cards -->
        <div class="summary-grid">
            <div class="stat-card" style="border-top-color: #10B981;">
                <i class="fa-solid fa-money-bill-trend-up"></i>
                <h3>Total Revenue</h3>
                <div class="value" style="color: #10B981;">LKR <?php echo number_format($total_revenue, 2); ?></div>
            </div>
            
            <div class="stat-card clickable" style="border-top-color: #004B87;" onclick="openBookingsModal()">
                <i class="fa-solid fa-suitcase-rolling"></i>
                <h3>Total Bookings</h3>
                <div class="value"><?php echo $total_bookings; ?></div>
                <div class="click-hint">Click to View Table <i class="fa-solid fa-arrow-right"></i></div>
            </div>

            <div class="stat-card clickable" style="border-top-color: #F59E0B;" onclick="openCustomersModal()">
                <i class="fa-solid fa-users"></i>
                <h3>Registered Customers</h3>
                <div class="value" style="color: #F59E0B;"><?php echo $total_customers; ?></div>
                <div class="click-hint">Click to View Directory <i class="fa-solid fa-arrow-right"></i></div>
            </div>

            <div class="stat-card clickable" style="border-top-color: #004B87;" onclick="window.location.href='#packages-section'">
                <i class="fa-solid fa-map-location-dot"></i>
                <h3>Active Packages</h3>
                <div class="value" style="color: #004B87;"><?php echo $total_packages; ?></div>
                <div class="click-hint">Scroll Down to Manage <i class="fa-solid fa-arrow-down"></i></div>
            </div>
        </div>

        <h3 class="section-title">System Users & Staff</h3>
        <div class="flex-wrapper">
            
            <!-- Form to create a new staff account -->
            <div class="form-section">
                <h3 style="margin-top:0; color:#004B87; text-transform: uppercase; font-size: 18px; margin-bottom: 20px;">Add New Staff</h3>
                <form action="" method="POST">
                    <div class="input-group">
                        <label>Full Name</label>
                        <input type="text" name="staff_name" required placeholder="Ex: Kamal Perera">
                    </div>
                    <div class="input-group">
                        <label>Email Address</label>
                        <input type="email" name="staff_email" required placeholder="staff@globetrek.com">
                    </div>
                    <div class="input-group">
                        <label>Temporary Password</label>
                        <div class="password-wrapper">
                            <input type="password" name="staff_pass" id="staff_pass" required placeholder="••••••••">
                            <i class="fa-solid fa-eye eye-icon" id="eye_icon" onclick="togglePassword()"></i>
                        </div>
                    </div>
                    <button type="submit" name="add_staff_btn" class="btn-submit">
                        <i class="fa-solid fa-user-plus" style="margin-right: 8px;"></i> Create Account
                    </button>
                </form>
            </div>

            <!-- Table showing all users in the system -->
            <div class="table-section">
                <h3 style="margin-top:0; color:#004B87; text-transform: uppercase; font-size: 18px; margin-bottom: 20px;">All System Users</h3>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>User ID</th>
                                <th>Full Name</th>
                                <th>Email Address</th>
                                <th>Role</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Get all users from the database
                            $users_sql = "SELECT user_id, full_name, email_address, user_role FROM users ORDER BY user_id ASC"; 
                            $result = $globe_conn->query($users_sql);

                            if ($result && $result->num_rows > 0):
                                while ($row = $result->fetch_assoc()):
                                    if (strtolower($row['user_role']) == 'admin') {
                                        $role_class = 'role-admin';
                                    } elseif (strtolower($row['user_role']) == 'staff') {
                                        $role_class = 'role-staff';
                                    } else {
                                        $role_class = 'role-customer';
                                    }
                            ?>
                            <tr>
                                <td style="font-weight: 800; color: #004B87;">#<?php echo $row['user_id']; ?></td>
                                <td><strong><?php echo htmlspecialchars($row['full_name']); ?></strong></td>
                                <td><?php echo htmlspecialchars($row['email_address']); ?></td>
                                <td><span class="badge <?php echo $role_class; ?>"><?php echo strtoupper(htmlspecialchars($row['user_role'])); ?></span></td>
                                <td>
                                    <?php if (strtolower($row['user_role']) != 'admin'): ?>
                                        <a href="admin_dashboard.php?delete_user=<?php echo $row['user_id']; ?>" class="btn-delete-user" onclick="return confirm('Are you sure you want to delete this user?');">
                                            <i class="fa-solid fa-trash-can"></i> Delete
                                        </a>
                                    <?php else: ?>
                                        <span style="color: #94a3b8; font-size: 12px; font-style: italic;">No Action</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endwhile; else: ?>
                            <tr><td colspan="5" style="text-align:center; color:#64748b; padding: 30px;">No users found.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <h3 class="section-title" id="packages-section">Manage Tour Packages</h3>
        <div class="flex-wrapper">
            
            <!-- Form to publish a new tour package -->
            <div class="form-section" style="border-top-color: #F59E0B;">
                <h3 style="margin-top:0; color:#004B87; text-transform: uppercase; font-size: 18px; margin-bottom: 20px;">Publish New Package</h3>
                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="input-group">
                        <label>Destination Name</label>
                        <input type="text" name="dest_name" required placeholder="e.g. Yala Safari">
                    </div>
                    
                    <div class="input-group">
                        <label>Package Image</label>
                        <input type="file" name="package_image" accept="image/png, image/jpeg, image/jpg" required>
                    </div>

                    <div class="input-group">
                        <label>Package Category</label>
                        <select name="category" required>
                            <option value="" disabled selected>-- Select a Category --</option>
                            <option value="Adventure">Adventure Tours</option>
                            <option value="Cultural">Cultural Tours</option>
                            <option value="Beach">Beach Getaways</option>
                            <option value="Wildlife">Wildlife Expeditions</option>
                        </select>
                    </div>
                    <div style="display: flex; gap: 15px;">
                        <div class="input-group" style="flex: 1;">
                            <label>Duration (Days)</label>
                            <input type="number" name="duration" required min="1" placeholder="e.g. 3">
                        </div>
                        <div class="input-group" style="flex: 1;">
                            <label>Price (LKR)</label>
                            <input type="number" step="0.01" name="price" required min="0" placeholder="15000">
                        </div>
                    </div>
                    <div class="input-group">
                        <label>Package Description</label>
                        <textarea name="description" rows="3" required placeholder="Describe the tour highlights..." style="resize: vertical;"></textarea>
                    </div>
                    <button type="submit" name="add_package_btn" class="btn-submit" style="background-color: #F59E0B; margin-top: 5px;">
                        <i class="fa-solid fa-cloud-arrow-up" style="margin-right: 8px;"></i> Publish Package
                    </button>
                </form>
            </div>

            <!-- Table showing active tour packages -->
            <div class="table-section" style="border-top-color: #004B87;">
                <h3 style="margin-top:0; color:#004B87; text-transform: uppercase; font-size: 18px; margin-bottom: 20px;">Active Packages List</h3>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Package ID</th>
                                <th>Destination</th>
                                <th>Category</th>
                                <th>Price (LKR)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Get all active packages from the database
                            $pkg_sql = "SELECT package_id, destination_name, category, price_per_person FROM tour_packages ORDER BY package_id ASC"; 
                            $pkg_result = $globe_conn->query($pkg_sql);

                            if ($pkg_result && $pkg_result->num_rows > 0):
                                while ($pkg = $pkg_result->fetch_assoc()):
                            ?>
                            <tr>
                                <td style="font-weight: 800; color: #004B87;">#PKG-<?php echo $pkg['package_id']; ?></td>
                                <td><strong><?php echo htmlspecialchars($pkg['destination_name']); ?></strong></td>
                                <td><span class="badge" style="background-color: #10B981;"><?php echo strtoupper(htmlspecialchars($pkg['category'])); ?></span></td>
                                <td><?php echo number_format($pkg['price_per_person'], 2); ?></td>
                            </tr>
                            <?php endwhile; else: ?>
                            <tr><td colspan="5" style="text-align:center; color:#64748b; padding: 30px;">No active packages found.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <h3 class="section-title">Management Modules</h3>
        <!-- Quick links for admin management modules -->
        <div class="dashboard-grid">
            <a href="view_requests.php" class="dash-card card-bookings">
                <i class="fa-solid fa-calendar-check"></i>
                <h4>Customer Bookings</h4>
                <p>Review, approve, or reject incoming customer tour bookings.</p>
            </a>

            <a href="view_messages.php" class="dash-card card-messages">
                <i class="fa-solid fa-envelope-open-text"></i>
                <h4>Support Messages</h4>
                <p>Read and reply to customer inquiries and support tickets.</p>
            </a>
        </div>
    </div>

    <!-- Popup modal to display recent bookings -->
    <div id="bookingsModal" class="modal">
        <div class="modal-content">
            <span class="close-modal" onclick="closeBookingsModal()">&times;</span>
            <h3 style="margin-bottom: 5px;"><i class="fa-solid fa-list-check" style="margin-right: 10px;"></i> Recent Bookings</h3>
            <p style="color: #64748b; font-size: 14px; margin-top: 0; margin-bottom: 20px;">Overview of the last 20 bookings made by customers.</p>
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
                        // Get recent booking details with customer and package names
                        $all_bookings_sql = "SELECT b.booking_id, t.full_name, p.destination_name, b.travel_date, b.total_amount, b.booking_status 
                                            FROM tour_bookings b 
                                            LEFT JOIN users t ON b.customer_id = t.user_id 
                                            LEFT JOIN tour_packages p ON b.package_id = p.package_id 
                                            ORDER BY b.booking_id DESC LIMIT 20";

                        $result = $globe_conn->query($all_bookings_sql);

                        if ($result && $result->num_rows > 0):
                            while ($row = $result->fetch_assoc()):
                                $status_lower = strtolower($row['booking_status']);
                                
                                // Modal color logic mapping
                                if ($status_lower == 'pending') { $status_class = 'status-pending'; }
                                elseif ($status_lower == 'confirmed') { $status_class = 'status-confirmed'; }
                                elseif ($status_lower == 'paid') { $status_class = 'status-paid'; }
                                else { $status_class = 'status-cancelled'; }
                                
                                $display_name = !empty($row['full_name']) ? htmlspecialchars($row['full_name']) : '<span style="color:#EF4444; font-weight:600; font-style:italic;">Deleted User</span>';
                                $display_pkg = !empty($row['destination_name']) ? htmlspecialchars($row['destination_name']) : '<span style="color:#EF4444; font-weight:600; font-style:italic;">Deleted Package</span>';
                        ?>
                        <tr>
                            <td style="font-weight: 800; color: #004B87;">#GT-<?php echo str_pad($row['booking_id'], 4, '0', STR_PAD_LEFT); ?></td>
                            <td><?php echo $display_name; ?></td>
                            <td><strong><?php echo $display_pkg; ?></strong></td>
                            <td><?php echo htmlspecialchars($row['travel_date']); ?></td>
                            <td><strong>LKR <?php echo number_format($row['total_amount'], 2); ?></strong></td>
                            <td class="<?php echo $status_class; ?>"><?php echo ucfirst(htmlspecialchars($row['booking_status'])); ?></td>
                        </tr>
                        <?php endwhile; else: ?>
                        <tr><td colspan="6" style="text-align:center; padding: 30px; color:#64748b;">No bookings found in the system.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Popup modal to display registered customers -->
    <div id="customersModal" class="modal">
        <div class="modal-content" style="border-top-color: #F59E0B;">
            <span class="close-modal" onclick="closeCustomersModal()">&times;</span>
            <h3 style="margin-bottom: 5px;"><i class="fa-solid fa-address-book" style="margin-right: 10px;"></i> Registered Customers Directory</h3>
            <p style="color: #64748b; font-size: 14px; margin-top: 0; margin-bottom: 20px;">Contact details of all registered customers in the system.</p>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Customer ID</th>
                            <th>Full Name</th>
                            <th>Email Address</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Get only customer accounts from the database
                        $customers_sql = "SELECT user_id, full_name, email_address FROM users WHERE user_role = 'customer' ORDER BY user_id DESC";
                        $cust_result = $globe_conn->query($customers_sql);

                        if ($cust_result && $cust_result->num_rows > 0):
                            while ($cust = $cust_result->fetch_assoc()):
                        ?>
                            <tr>
                                <td><strong style="color: #004B87;">#CUST-<?php echo str_pad($cust['user_id'], 4, '0', STR_PAD_LEFT); ?></strong></td>
                                <td><strong><?php echo htmlspecialchars($cust['full_name']); ?></strong></td>
                                <td><?php echo htmlspecialchars($cust['email_address']); ?></td>
                            </tr>
                        <?php endwhile; else: ?>
                            <tr><td colspan="4" style="text-align:center; color:#64748b; padding: 30px;">No registered customers found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Footer section -->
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
        // Show or hide the staff password field
        function togglePassword() {
            var passInput = document.getElementById("staff_pass");
            var eyeIcon = document.getElementById("eye_icon");
            if (passInput.type === "password") {
                passInput.type = "text";
                eyeIcon.classList.remove("fa-eye");
                eyeIcon.classList.add("fa-eye-slash");
            } else {
                passInput.type = "password";
                eyeIcon.classList.remove("fa-eye-slash");
                eyeIcon.classList.add("fa-eye");
            }
        }

        // Modal Logic for Bookings
        function openBookingsModal() { document.getElementById("bookingsModal").style.display = "block"; }
        function closeBookingsModal() { document.getElementById("bookingsModal").style.display = "none"; }

        // Modal Logic for Customers
        function openCustomersModal() { document.getElementById("customersModal").style.display = "block"; }
        function closeCustomersModal() { document.getElementById("customersModal").style.display = "none"; }

        // Create a simple simulated database backup file
        function downloadBackup() {
            alert('Database backup initiated. Downloading SQL dump...');
            var element = document.createElement('a');
            var fileContent = "-- GlobeTrek Database Backup\n-- Date: " + new Date().toLocaleDateString() + "\n-- This is a simulated backup file for academic purposes.\n\nCREATE DATABASE IF NOT EXISTS globetrek_system_db;";
            element.setAttribute('href', 'data:text/plain;charset=utf-8,' + encodeURIComponent(fileContent));
            element.setAttribute('download', 'globetrek_backup_' + new Date().getTime() + '.sql');
            element.style.display = 'none';
            document.body.appendChild(element);
            element.click();
            document.body.removeChild(element);
        }

        // Show or hide the admin profile dropdown menu
        function toggleDropdown() { document.getElementById("adminDropdown").classList.toggle("show"); }
        // Close dropdowns and modals when the user clicks outside them
        window.onclick = function (event) {
            if (!event.target.closest('.profile-dropdown')) {
                var d = document.getElementById("adminDropdown");
                if (d && d.classList.contains('show')) d.classList.remove('show');
            }
            if (event.target == document.getElementById("bookingsModal")) { closeBookingsModal(); }
            if (event.target == document.getElementById("customersModal")) { closeCustomersModal(); }
        }

        // Run mobile menu code after the page is loaded
        document.addEventListener('DOMContentLoaded', function () {
            const mobileMenuBtn = document.getElementById('mobile-menu');
            const navList = document.getElementById('nav-list');
            if (mobileMenuBtn && navList) {
                mobileMenuBtn.addEventListener('click', function () { navList.classList.toggle('active'); });
            }
        });
    </script>
</body>
</html>
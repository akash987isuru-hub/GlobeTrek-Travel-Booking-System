<?php
session_start();
require_once 'dbconnect.php';

// Check if the logged-in user is a customer
if (!isset($_SESSION['active_user_id']) || $_SESSION['active_user_role'] != 'customer') {
    echo "<script>alert('Please log in as a customer to access support.'); window.location.href='login.php';</script>";
    exit();
}

// Store current customer details from the session
$is_logged_in = true;
$current_user_role = 'customer';
$current_user_name = $_SESSION['active_user_name'];
$current_user_id = $_SESSION['active_user_id'];

// Handle new support message
if (isset($_POST['send_new_msg'])) {
    // Get subject and message from the form
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);
    
    // Check if subject and message are not empty
    if (!empty($subject) && !empty($message)) {
        // Insert new support ticket into database
        $insert_sql = "INSERT INTO support_messages (customer_id, customer_name, subject, message_text) VALUES (?, ?, ?, ?)"; 
        $stmt = $globe_conn->prepare($insert_sql);

        if ($stmt) {
            // Bind values to the SQL query
            $stmt->bind_param("isss", $current_user_id, $current_user_name, $subject, $message);

            // Execute query and refresh page
            if ($stmt->execute()) {
                echo "<script>alert('Message sent successfully! Check your chat history below.'); window.location.href = 'contact_support.php';</script>";
            }

            $stmt->close();
        }
    }
}

// Handle customer reply in existing chat
if (isset($_POST['send_reply'])) {
    // Get reply text and message ID
    $reply_text = trim($_POST['reply_text']);
    $msg_id = $_POST['msg_id'];
    $role = 'customer';

    // Check if reply is not empty
    if (!empty($reply_text)) {
        // Insert customer reply into database
        $insert_reply = "INSERT INTO message_replies (message_id, sender_role, reply_text) VALUES (?, ?, ?)";
        $stmt = $globe_conn->prepare($insert_reply);

        if ($stmt) {
            // Bind reply details to query
            $stmt->bind_param("iss", $msg_id, $role, $reply_text);
            $stmt->execute();
            $stmt->close();

            // Refresh page to show new reply
            echo "<script>window.location.href = 'contact_support.php';</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Support - GlobeTrek</title>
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
            width: 100vw;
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

        .container {
            width: 100%;
            max-width: 900px;
            margin: 40px auto;
            padding: 0 15px;
            display: flex;
            flex-direction: column;
            gap: 30px;
            flex: 1;
        }

        .form-section, .table-section {
            background-color: #ffffff;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0px 10px 25px rgba(0, 0, 0, 0.03);
            width: 100%;
            max-width: 100%;
            overflow: hidden;
        }

        .form-section {
            border-top: 5px solid #10B981;
        }

        .table-section {
            border-top: 5px solid #004B87;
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

        .header-section p {
            color: #64748b;
            margin: 0;
            font-size: 14px;
        }

        .input-group {
            margin-bottom: 20px;
        }

        .input-group label {
            display: block;
            margin-bottom: 8px;
            color: #1E293B;
            font-weight: 700;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .input-group input, .input-group textarea {
            width: 100%;
            padding: 15px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 14px;
            font-family: 'Poppins', sans-serif;
            transition: 0.3s;
            background-color: #F8FAFC;
        }

        .input-group input:focus, .input-group textarea:focus {
            border-color: #10B981;
            outline: none;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
            background-color: #fff;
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
            transition: 0.3s;
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
        }

        .btn-submit:hover {
            background-color: #059669;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4);
        }

        .table-section h3 {
            color: #004B87;
            margin-top: 0;
            margin-bottom: 20px;
            font-size: 20px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 500px;
        }

        th, td {
            padding: 15px 12px;
            text-align: left;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        th {
            color: #004B87;
            font-weight: 700;
            font-size: 12px;
            text-transform: uppercase;
            background-color: #f8fafc;
            border-bottom: 2px solid #e2e8f0;
        }

        th:nth-child(1) {
            width: 20%;
        }

        th:nth-child(2) {
            width: 30%;
        }

        th:nth-child(3) {
            width: 30%;
        }

        th:nth-child(4) {
            width: 20%;
        }

        td {
            font-size: 13px;
            color: #475569;
        }

        .main-row:hover td {
            background-color: #f8fafc;
        }

        .btn-open-chat {
            background-color: #004B87;
            color: white;
            padding: 8px 12px;
            border-radius: 5px;
            font-weight: 700;
            cursor: pointer;
            border: none;
            text-transform: uppercase;
            font-size: 11px;
            transition: 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-family: 'Poppins', sans-serif;
        }

        .btn-open-chat:hover {
            background-color: #003366;
            transform: translateY(-2px);
        }

        .reply-row {
            display: none;
            background-color: #F8FAFC;
        }

        .reply-box {
            padding: 20px;
            background-color: #ffffff;
            border-radius: 12px;
            border-left: 5px solid #004B87;
            margin: 10px 0;
        }

        .chat-box {
            max-height: 350px;
            overflow-y: auto;
            padding-right: 10px;
            margin-bottom: 15px;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .chat-box::-webkit-scrollbar {
            width: 6px;
        }

        .chat-box::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 10px;
        }

        .chat-box::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }

        .bubble {
            padding: 12px 18px;
            border-radius: 15px;
            width: fit-content;
            max-width: 85%;
            font-size: 13px;
            line-height: 1.6;
        }

        .bubble.customer {
            background-color: #10B981;
            color: #ffffff;
            margin-left: auto;
            border-bottom-right-radius: 0;
        }

        .bubble.customer .sender-name {
            color: #d1fae5;
        }

        .bubble.admin {
            background-color: #e0f2fe;
            color: #004B87;
            margin-right: auto;
            border-bottom-left-radius: 0;
        }

        .bubble.admin .sender-name {
            color: #0284c7;
        }

        .sender-name {
            font-size: 11px;
            font-weight: 800;
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .reply-form {
            display: flex;
            gap: 10px;
            align-items: flex-end;
        }

        .reply-form input {
            flex: 1;
            padding: 12px 15px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            outline: none;
            background-color: #F8FAFC;
        }

        .reply-form input:focus {
            border-color: #004B87;
            background-color: #ffffff;
        }

        .btn-submit-reply {
            background-color: #004B87;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
            font-family: 'Poppins', sans-serif;
            text-transform: uppercase;
            font-size: 12px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-submit-reply:hover {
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

        @media (max-width: 600px) {
            .container {
                margin: 20px auto;
                gap: 20px;
                padding: 0 10px;
            }

            .form-section, .table-section {
                padding: 20px 15px;
            }

            .header-section h2 {
                font-size: 24px;
            }

            .reply-form {
                flex-direction: column;
            }

            .btn-submit-reply {
                width: 100%;
                justify-content: center;
            }

            .reply-box {
                padding: 15px 10px;
            }

            .bubble {
                max-width: 95%;
            }
        }
    </style>
</head>
<body>

    <!-- Header and navigation bar -->
    <header>
        <div class="logo">
            <h2>GLOBE<span class="trek-text">TREK</span></h2>
            <span>ADVENTURES</span>
        </div>

        <!-- Mobile menu button -->
        <div class="menu-toggle" id="mobile-menu">
            <i class="fa-solid fa-bars"></i>
        </div>

        <nav>
            <ul class="nav-list" id="nav-list">
                <?php if($is_logged_in): ?>
                    <!-- Navigation links for logged-in customer -->
                    <li><a href="index.php">Home</a></li>
                    <li><a href="packages.php">Destination</a></li>
                    <li><a href="index.php#about">About Us</a></li>
                    
                    <?php if($current_user_role == 'customer'): ?>
                        <li><a href="contact_support.php" class="active-page">Contact Us</a></li>

                        <!-- Customer profile dropdown -->
                        <li class="profile-dropdown">
                            <button class="profile-btn" onclick="toggleDropdown()">
                                <div class="avatar"><i class="fa-solid fa-user"></i></div>
                                <span>Hi, <?php echo htmlspecialchars($current_user_name); ?></span>
                                <i class="fa-solid fa-chevron-down" style="font-size: 12px; margin-left: 5px;"></i>
                            </button>

                            <div class="dropdown-menu" id="adminDropdown">
                                <a href="profile.php"><i class="fa-solid fa-user-pen"></i> My Profile</a>
                                <a href="my_bookings.php"><i class="fa-solid fa-cart-flatbed-suitcase"></i> My Bookings</a>
                                <a href="login.php?logout=true" class="logout-link"><i class="fa-solid fa-arrow-right-from-bracket"></i> Logout</a>
                            </div>
                        </li>
                        
                    <?php else: ?>
                        <!-- Admin and staff profile dropdown -->
                        <li class="profile-dropdown">
                            <button class="profile-btn" onclick="toggleDropdown()">
                                <div class="avatar"><i class="fa-solid fa-user-tie"></i></div>
                                <span>Hi, <?php echo htmlspecialchars($current_user_name); ?></span>
                                <i class="fa-solid fa-chevron-down" style="font-size: 12px; margin-left: 5px;"></i>
                            </button>

                            <div class="dropdown-menu" id="adminDropdown">
                                <?php if ($current_user_role == 'admin'): ?>
                                    <a href="system_reports.php"><i class="fa-solid fa-chart-line"></i> System Reports</a>
                                    <a href="manage_staff.php"><i class="fa-solid fa-users-gear"></i> Manage Staff</a>
                                    <a href="add_package.php"><i class="fa-solid fa-square-plus"></i> Add Package</a>
                                <?php endif; ?>

                                <a href="view_requests.php"><i class="fa-solid fa-calendar-check"></i> Customer Bookings</a>
                                <a href="view_messages.php"><i class="fa-solid fa-envelope-open-text"></i> Support Messages</a>
                                <a href="login.php?logout=true" class="logout-link"><i class="fa-solid fa-arrow-right-from-bracket"></i> Logout</a>
                            </div>
                        </li>
                    <?php endif; ?>
                <?php else: ?>
                    <!-- Guest menu for logged-out users -->
                    <li><a href="index.php">Home</a></li>
                    <li><a href="packages.php">Destination</a></li>
                    <li><a href="index.php#about">About Us</a></li>
                    <li><a href="login.php" class="btn-primary" style="padding: 10px 25px; border-radius: 30px;">Login</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <!-- Main page content -->
    <div class="container">
        
        <!-- New support message form -->
        <div class="form-section">
            <div class="header-section">
                <h2>Get in Touch</h2>
                <p>Hi <?php echo htmlspecialchars($current_user_name); ?>, how can we help you today?</p>
            </div>

            <form action="" method="POST">
                <div class="input-group">
                    <label>Subject</label>
                    <input type="text" name="subject" required placeholder="What is this regarding?">
                </div>

                <div class="input-group">
                    <label>Your Message</label>
                    <textarea name="message" rows="4" required placeholder="Type your message or inquiry here..."></textarea>
                </div>

                <button type="submit" name="send_new_msg" class="btn-submit">
                    <i class="fa-solid fa-paper-plane"></i> Send Message
                </button>
            </form>
        </div>

        <!-- Support tickets table -->
        <div class="table-section">
            <h3><i class="fa-regular fa-comments"></i> My Support Tickets</h3>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Ticket ID</th>
                            <th>Subject</th>
                            <th>Message</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        // Get all support tickets for the current customer
                        $msg_sql = "SELECT * FROM support_messages WHERE customer_id = ? ORDER BY message_id DESC";
                        $stmt_msg = $globe_conn->prepare($msg_sql);
                        $stmt_msg->bind_param("i", $current_user_id);
                        $stmt_msg->execute();
                        $result = $stmt_msg->get_result();

                        if ($result && $result->num_rows > 0):
                            while ($row = $result->fetch_assoc()):
                                // Get message ID safely
                                $msg_id = isset($row['message_id']) ? $row['message_id'] : $row['id'];
                        ?>
                            <!-- Main ticket row -->
                            <tr class="main-row">
                                <td style="color: #004B87; font-weight: 800;">#TKT-<?php echo str_pad($msg_id, 4, '0', STR_PAD_LEFT); ?></td>
                                <td><strong><?php echo htmlspecialchars($row['subject']); ?></strong></td>
                                <td style="color: #64748b; font-style: italic;">"<?php echo htmlspecialchars(substr($row['message_text'], 0, 30)) . '...'; ?>"</td>
                                <td>
                                    <button class="btn-open-chat" onclick="toggleReply(<?php echo $msg_id; ?>)">
                                        <i class="fa-solid fa-up-right-and-down-left-from-center"></i> Open
                                    </button>
                                </td>
                            </tr>

                            <!-- Hidden chat reply row -->
                            <tr id="reply-row-<?php echo $msg_id; ?>" class="reply-row">
                                <td colspan="4" style="padding: 0 10px 10px 10px; border-bottom: none;">
                                    <div class="reply-box">

                                        <!-- Chat conversation area -->
                                        <div class="chat-box">
                                            
                                            <!-- Customer first message -->
                                            <div class="bubble customer">
                                                <div class="sender-name">You <i class="fa-solid fa-user"></i></div>
                                                <?php echo nl2br(htmlspecialchars($row['message_text'])); ?>
                                            </div>

                                            <!-- Old admin reply from support_messages table -->
                                            <?php if(!empty($row['admin_reply'])): ?>
                                                <div class="bubble admin">
                                                    <div class="sender-name"><i class="fa-solid fa-headset"></i> Support Team</div>
                                                    <?php echo nl2br(htmlspecialchars($row['admin_reply'])); ?>
                                                </div>
                                            <?php endif; ?>

                                            <?php
                                            // Get all replies for this support ticket
                                            $reply_sql = "SELECT * FROM message_replies WHERE message_id = ? ORDER BY reply_date ASC";
                                            $reply_stmt = $globe_conn->prepare($reply_sql);
                                            $reply_stmt->bind_param("i", $msg_id);
                                            $reply_stmt->execute();
                                            $reply_result = $reply_stmt->get_result();

                                            if($reply_result && $reply_result->num_rows > 0):
                                                while($reply = $reply_result->fetch_assoc()):
                                                    // Check whether reply is from admin/staff or customer
                                                    $is_admin = ($reply['sender_role'] == 'admin' || $reply['sender_role'] == 'staff');
                                            ?>
                                                <!-- Display each chat reply -->
                                                <div class="bubble <?php echo $is_admin ? 'admin' : 'customer'; ?>">
                                                    <div class="sender-name">
                                                        <?php if($is_admin): ?>
                                                            <i class="fa-solid fa-headset"></i> Support Team
                                                        <?php else: ?>
                                                            You <i class="fa-solid fa-user"></i>
                                                        <?php endif; ?>
                                                    </div>
                                                    <?php echo nl2br(htmlspecialchars($reply['reply_text'])); ?>
                                                </div>
                                            <?php 
                                                endwhile;
                                            endif;
                                            ?>
                                        </div>

                                        <!-- Reply form -->
                                        <form action="" method="POST" class="reply-form">
                                            <input type="hidden" name="msg_id" value="<?php echo $msg_id; ?>">
                                            <input type="text" name="reply_text" required autocomplete="off" placeholder="Type your reply...">
                                            <button type="submit" name="send_reply" class="btn-submit-reply">
                                                <i class="fa-regular fa-paper-plane"></i> Send
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php 
                            endwhile; 
                        else: 
                        ?>
                            <!-- Message when there are no support tickets -->
                            <tr>
                                <td colspan="4" style="text-align:center; padding: 40px; color: #64748b;">
                                    You have no active support tickets.
                                </td>
                            </tr>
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
        // Show or hide profile dropdown menu
        function toggleDropdown() { 
            document.getElementById("adminDropdown").classList.toggle("show"); 
        }

        // Close dropdown when clicking outside it
        window.onclick = function (event) {
            if (!event.target.closest('.profile-dropdown')) {
                var dropdowns = document.getElementsByClassName("dropdown-menu");

                for (var i = 0; i < dropdowns.length; i++) {
                    if (dropdowns[i].classList.contains('show')) {
                        dropdowns[i].classList.remove('show');
                    }
                }
            }
        }

        // Open or close the selected support chat
        function toggleReply(id) {
            var row = document.getElementById('reply-row-' + id);

            if (row.style.display === 'none' || row.style.display === '') {
                row.style.display = 'table-row';

                // Scroll chat box to the latest message
                var chatBox = row.querySelector('.chat-box');
                if (chatBox) { 
                    chatBox.scrollTop = chatBox.scrollHeight; 
                }
            } else {
                row.style.display = 'none';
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
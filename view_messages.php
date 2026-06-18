<?php
// Start the session
session_start();

// Include the database connection file
require_once 'dbconnect.php';

// Check if the user is logged in as admin or staff
if (!isset($_SESSION['active_user_id']) || ($_SESSION['active_user_role'] != 'admin' && $_SESSION['active_user_role'] != 'staff')) {
    echo "<script>alert('Access Denied!'); window.location.href='index.php';</script>";
    exit();
}

// Store current user details from the session
$current_user_name = $_SESSION['active_user_name'];
$current_user_role = $_SESSION['active_user_role'];

// Check if admin or staff submitted a reply
if (isset($_POST['send_admin_reply'])) {
    $reply_text = trim($_POST['reply_text']);
    $msg_id = $_POST['msg_id'];

    // Get the logged-in user's role
    $role = $_SESSION['active_user_role'];
    
    // Check if the reply is not empty
    if (!empty($reply_text)) {

        // Insert the reply into the database
        $insert_reply = "INSERT INTO message_replies (message_id, sender_role, reply_text) VALUES (?, ?, ?)";
        $stmt = $globe_conn->prepare($insert_reply);

        // Execute the insert reply query
        if ($stmt) {
            $stmt->bind_param("iss", $msg_id, $role, $reply_text);
            $stmt->execute();

            // Close the prepared statement
            $stmt->close();

            // Reload the messages page
            echo "<script>window.location.href = 'view_messages.php';</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Support Messages - GlobeTrek</title>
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
            transition: 0.3s;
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
            min-width: 260px;
            border-radius: 12px;
            box-shadow: 0px 10px 30px rgba(0, 75, 135, 0.1);
            z-index: 1001;
            border-top: 4px solid #10B981;
            overflow: hidden;
        }

            .dropdown-menu.show {
                display: block;
                animation: fadeIn 0.3s ease;
            }

            .dropdown-menu a {
                color: #1E293B;
                padding: 14px 20px;
                text-decoration: none;
                display: flex;
                align-items: center;
                gap: 15px;
                font-size: 13.5px;
                font-weight: 500;
                border-bottom: 1px solid #f1f5f9;
                transition: 0.2s;
            }

                .dropdown-menu a i {
                    font-size: 16px;
                    color: #10B981;
                    width: 20px;
                    text-align: center;
                }

                .dropdown-menu a:hover {
                    background-color: #f8fafc;
                    color: #004B87;
                    padding-left: 25px;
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
            margin-bottom: 50px;
            border-top: 5px solid #004B87;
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
            -webkit-overflow-scrolling: touch;
            display: block;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }

        th, td {
            padding: 18px 15px;
            text-align: left;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: top;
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
        }

        .main-row:hover td {
            background-color: #f8fafc;
        }

        .btn-reply {
            background-color: #10B981;
            color: white;
            padding: 8px 15px;
            border-radius: 5px;
            font-weight: 700;
            cursor: pointer;
            border: none;
            text-transform: uppercase;
            font-size: 12px;
            transition: 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-family: 'Poppins', sans-serif;
        }

            .btn-reply:hover {
                background-color: #059669;
                transform: translateY(-2px);
                box-shadow: 0 4px 10px rgba(16, 185, 129, 0.3);
            }

        .reply-row {
            display: none;
            background-color: #F8FAFC;
        }

        .reply-box {
            padding: 25px 15px;
            background-color: #ffffff;
            border-radius: 12px;
            border-left: 5px solid #10B981;
            margin: 10px 0;
        }

        .chat-box {
            max-height: 350px;
            overflow-y: auto;
            padding-right: 15px;
            margin-bottom: 20px;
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
            padding: 15px 20px;
            border-radius: 15px;
            width: fit-content;
            max-width: 85%;
            font-size: 14px;
            line-height: 1.6;
            position: relative;
        }

            .bubble.customer {
                background-color: #f1f5f9;
                color: #1E293B;
                margin-right: auto;
                border-bottom-left-radius: 0;
                border: 1px solid #e2e8f0;
            }

                .bubble.customer .sender-name {
                    color: #64748b;
                }

            .bubble.admin {
                background-color: #e0f2fe;
                color: #004B87;
                margin-left: auto;
                border-bottom-right-radius: 0;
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
                font-size: 14px;
                outline: none;
                transition: 0.3s;
                background-color: #F8FAFC;
            }

                .reply-form input:focus {
                    border-color: #10B981;
                    background-color: #ffffff;
                    box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
                }

        .btn-submit-reply {
            background-color: #004B87;
            color: white;
            border: none;
            padding: 12px 25px;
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
            .table-container h3 {
                font-size: 20px;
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
                <li><a href="#about">About Us</a></li>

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
                                <a href="staff_dashboard.php"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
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

            <!-- Support messages table container -->
            <div class="table-container">
                <h3>Customer Support Messages</h3>
                <p>Click on 'Open Chat' to view the conversation history and send a response to the customer.</p>
                
                <!-- Responsive table wrapper -->
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th style="width: 15%;">Msg ID</th>
                                <th style="width: 20%;">Customer Name</th>
                                <th style="width: 25%;">Subject</th>
                                <th style="width: 25%;">Latest Message</th>
                                <th style="width: 15%;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Select all support messages
                            $msg_sql = "SELECT * FROM support_messages ORDER BY 1 DESC";
                            $result = $globe_conn->query($msg_sql);

                            // Check if messages are available
                            if ($result && $result->num_rows > 0):
                                while ($row = $result->fetch_assoc()):

                                    // Get message ID from available column
                                    $msg_id = isset($row['message_id']) ? $row['message_id'] : $row['id'];
                            ?>

                                <!-- Display one message row -->
                                <tr class="main-row">
                                    <td style="color: #004B87; font-weight: 800;">#MSG-<?php echo str_pad($msg_id, 4, '0', STR_PAD_LEFT); ?></td>
                                    <td><strong><?php echo htmlspecialchars($row['customer_name']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($row['subject']); ?></td>
                                    <td style="color: #64748b; font-style: italic;">"<?php echo htmlspecialchars(substr($row['message_text'], 0, 40)) . '...'; ?>"</td>
                                    <td>
                                        <!-- Button to open chat thread -->
                                        <button class="btn-reply" onclick="toggleReply(<?php echo $msg_id; ?>)">
                                            <i class="fa-regular fa-comments"></i> Open Chat
                                        </button>
                                    </td>
                                </tr>

                                <!-- Hidden chat reply row -->
                                <tr id="reply-row-<?php echo $msg_id; ?>" class="reply-row">
                                    <td colspan="5" style="padding: 0 10px 10px 10px; border-bottom: none;">
                                        <div class="reply-box">

                                            <!-- Chat conversation area -->
                                            <div class="chat-box">
                                                
                                                <!-- Original customer message -->
                                                <div class="bubble customer">
                                                    <div class="sender-name"><i class="fa-solid fa-user"></i> <?php echo htmlspecialchars($row['customer_name']); ?></div>
                                                    <?php echo nl2br(htmlspecialchars($row['message_text'])); ?>
                                                </div>

                                                <!-- Old admin reply if available -->
                                                <?php if(!empty($row['admin_reply'])): ?>
                                                    <div class="bubble admin">
                                                        <div class="sender-name"><i class="fa-solid fa-headset"></i> Support Team</div>
                                                        <?php echo nl2br(htmlspecialchars($row['admin_reply'])); ?>
                                                    </div>
                                                <?php endif; ?>

                                                <?php
                                                // Select all replies related to this message
                                                $reply_sql = "SELECT * FROM message_replies WHERE message_id = ? ORDER BY reply_date ASC";
                                                $reply_stmt = $globe_conn->prepare($reply_sql);
                                                $reply_stmt->bind_param("i", $msg_id);
                                                $reply_stmt->execute();
                                                $reply_result = $reply_stmt->get_result();

                                                // Display threaded replies
                                                if($reply_result && $reply_result->num_rows > 0):
                                                    while($reply = $reply_result->fetch_assoc()):

                                                        // Check if the reply sender is admin or staff
                                                        $is_admin = ($reply['sender_role'] == 'admin' || $reply['sender_role'] == 'staff');
                                                ?>

                                                    <!-- Display one chat message bubble -->
                                                    <div class="bubble <?php echo $is_admin ? 'admin' : 'customer'; ?>">
                                                        <div class="sender-name">
                                                            <?php if($is_admin): ?>
                                                                <i class="fa-solid fa-headset"></i> Support Team
                                                            <?php else: ?>
                                                                <i class="fa-solid fa-user"></i> <?php echo htmlspecialchars($row['customer_name']); ?>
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

                                                <!-- Hidden message ID -->
                                                <input type="hidden" name="msg_id" value="<?php echo $msg_id; ?>">

                                                <!-- Reply input field -->
                                                <input type="text" name="reply_text" required autocomplete="off" placeholder="Type your reply to <?php echo htmlspecialchars($row['customer_name']); ?>...">

                                                <!-- Send reply button -->
                                                <button type="submit" name="send_admin_reply" class="btn-submit-reply">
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
                                <!-- Message shown when no support messages are found -->
                                <tr><td colspan="5" style="text-align:center; padding: 40px; color: #64748b;">No messages found in the system.</td></tr>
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
                var dropdowns = document.getElementsByClassName("dropdown-menu");

                // Hide all opened dropdown menus
                for (var i = 0; i < dropdowns.length; i++) {
                    if (dropdowns[i].classList.contains('show')) dropdowns[i].classList.remove('show');
                }
            }
        }

        // Show or hide the selected chat reply row
        function toggleReply(id) {
            var row = document.getElementById('reply-row-' + id);

            // Open the chat row if it is hidden
            if (row.style.display === 'none' || row.style.display === '') {
                row.style.display = 'table-row';
                var chatBox = row.querySelector('.chat-box');

                // Scroll chat to the latest message
                if (chatBox) { chatBox.scrollTop = chatBox.scrollHeight; }
            } else {

                // Hide the chat row
                row.style.display = 'none';
            }
        }

        // Run mobile menu code after the page loads
        document.addEventListener('DOMContentLoaded', function () {
            const mobileMenuBtn = document.getElementById('mobile-menu');
            const navList = document.getElementById('nav-list');
            const menuIcon = mobileMenuBtn.querySelector('i');

            // Open and close the mobile navigation menu
            if (mobileMenuBtn && navList) {
                mobileMenuBtn.addEventListener('click', function () {
                    navList.classList.toggle('active');

                    // Change menu icon when opening or closing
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